<?php

/**
 * @file
 * Purges spam contact submissions and their Easy Email log entries (shh).
 *
 * Dry run (default), lists what would be deleted:
 *   drush --uri=<site-uri> php:script scripts/purge-shh-contact-spam.php
 *
 * Delete for real:
 *   PURGE_EXECUTE=1 drush --uri=<site-uri> php:script \
 *     scripts/purge-shh-contact-spam.php
 *
 * Deletes every submission of the "contact" webform created before CUTOFF,
 * plus the Easy Email entries whose subject matches a deleted submission and
 * that were created within 5 minutes of it. Other mail (update notices,
 * password resets) is left alone. Deletion is permanent: take a database
 * backup first.
 */

use Drupal\Core\Database\Database;

// Submissions created on or after this time are kept.
const CUTOFF = '2026-12-08 00:00:00';

$execute = getenv('PURGE_EXECUTE') === '1';
$cutoff = strtotime(CUTOFF);
$etm = \Drupal::entityTypeManager();
$db = Database::getConnection();

$sids = $db->select('webform_submission', 's')
  ->fields('s', ['sid', 'created'])
  ->condition('webform_id', 'contact')
  ->condition('created', $cutoff, '<')
  ->execute()
  ->fetchAllKeyed();

$subjects = [];
foreach ($db->select('webform_submission_data', 'd')
  ->fields('d', ['sid', 'value'])
  ->condition('webform_id', 'contact')
  ->condition('name', 'subject')
  ->condition('sid', array_keys($sids) ?: [0], 'IN')
  ->execute() as $row) {
  $subjects[$row->sid] = $row->value;
}

$mail_ids = [];
foreach ($sids as $sid => $created) {
  if (!isset($subjects[$sid])) {
    continue;
  }
  $ids = $db->select('easy_email', 'e')
    ->fields('e', ['id'])
    ->condition('subject', $subjects[$sid])
    ->condition('created', [$created - 300, $created + 300], 'BETWEEN')
    ->execute()
    ->fetchCol();
  foreach ($ids as $id) {
    $mail_ids[$id] = $id;
  }
}

print "Submissions to delete: " . count($sids) . "\n";
print "Easy Email entries to delete: " . count($mail_ids) . "\n";
print "Easy Email entries kept: "
  . ($db->select('easy_email')->countQuery()->execute()->fetchField()
    - count($mail_ids)) . "\n";

if (!$execute) {
  print "Dry run only. Set PURGE_EXECUTE=1 to delete.\n";
  return;
}

foreach (array_chunk(array_keys($sids), 50) as $chunk) {
  $storage = $etm->getStorage('webform_submission');
  $storage->delete($storage->loadMultiple($chunk));
}
foreach (array_chunk(array_values($mail_ids), 50) as $chunk) {
  $storage = $etm->getStorage('easy_email');
  $storage->delete($storage->loadMultiple($chunk));
}
print "Deleted.\n";
