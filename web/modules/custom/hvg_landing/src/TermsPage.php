<?php

namespace Drupal\hvg_landing;

use Drupal\Component\Uuid\Php as Uuid;

/**
 * Creates the Terms of Service Canvas page at /terms-of-service.
 */
final class TermsPage {

  /** @var array<int, array<string, mixed>> */
  private array $tree = [];

  private Uuid $uuid;

  public static function create(): void {
    $alias = \Drupal::entityTypeManager()
      ->getStorage('path_alias')
      ->loadByProperties(['alias' => '/terms-of-service']);

    if ($alias) {
      return;
    }

    $builder = new self();
    $page = \Drupal::entityTypeManager()
      ->getStorage('canvas_page')
      ->create([
        'title' => 'Terms of Service',
        'status' => TRUE,
        'path' => ['alias' => '/terms-of-service'],
        'components' => $builder->build(),
      ]);
    $page->save();
  }

  /**
   * Builds the component tree for the Terms of Service page.
   */
  private function build(): array {
    // Helper to add a section and return its UUID.
    $s = fn(string $cols, ?string $bg = NULL): string => $this->add('section', [
      'width' => '90%', 'columns' => $cols, 'mobile_columns' => '1',
      'margin_block_start' => '0', 'margin_block_end' => '0',
      'padding_block_start' => '64', 'padding_block_end' => '32',
      'background_color' => $bg, 'section_header' => TRUE, 'section_footer' => FALSE,
    ]);

    // Helper to add a heading into a section's header_slot.
    $h = function(string $text, string $parent): void {
      $this->add('heading', [
        'heading_text' => $text, 'level' => 2,
        'text_size' => 'heading-responsive-6xl', 'text_color' => 'default', 'align' => 'center',
      ], $parent, 'header_slot');
    };

    // Helper to add centered body text.
    $t = function(string $text, string $parent): void {
      if (trim($text) === '') return;
      $this->add('text', [
        'text' => ['value' => "<p class=\"text-align-center\">$text</p>", 'format' => 'canvas_html_block'],
        'text_size' => 'text-lg', 'text_color' => 'default',
      ], $parent, 'main_slot');
    };

    // Hero section — primary background.
    $hero = $s('100', 'primary');
    $h('Terms of Service', $hero);
    $t('Last updated: June 2025. Please read these terms carefully.', $hero);

    // 1. Introduction
    $s1 = $s('100'); $h('1. Introduction', $s1);
    $t('HiveLog ("we", "our", "us") provides apiary management software and related services. By accessing or using HiveLog, you agree to be bound by these Terms of Service. If you do not agree, please do not use the service.', $s1);

    // 2. Use of Service
    $s2 = $s('100'); $h('2. Use of Service', $s2);
    $t('You may use HiveLog only for lawful purposes and in accordance with these Terms. You are responsible for maintaining the confidentiality of your account credentials and for all activity under your account.', $s2);

    // 3. Accounts
    $s3 = $s('100'); $h('3. Accounts', $s3);
    $t('To access certain features, you must create an account. You agree to provide accurate information and keep it updated. You are responsible for all activity under your account.', $s3);

    // 4. Fees and Payment
    $s4 = $s('100'); $h('4. Fees and Payment', $s4);
    $t('HiveLog offers a free tier for individual beekeepers. Premium features require a paid subscription billed at the rates displayed at checkout. All fees are in EUR. You are responsible for all charges incurred with your account.', $s4);

    // 5. Privacy
    $s5 = $s('100'); $h('5. Privacy', $s5);
    $t('Your use of HiveLog is also governed by our Privacy Policy, which describes how we collect and protect your data. By using HiveLog, you consent to the practices described therein.', $s5);

    // 6. Intellectual Property
    $s6 = $s('100'); $h('6. Intellectual Property', $s6);
    $t('The HiveLog service, including its source code (under GPL), design, logos, and content, is protected by intellectual property laws. You may not copy, modify, or distribute any part of HiveLog without express written permission.', $s6);

    // 7. Termination
    $s7 = $s('100'); $h('7. Termination', $s7);
    $t('We may suspend or terminate your account at any time for violation of these Terms. Upon termination, your right to use the service ends immediately. We will make reasonable efforts to allow you to export your data before account closure.', $s7);

    // 8. Limitation of Liability
    $s8 = $s('100'); $h('8. Limitation of Liability', $s8);
    $t('HiveLog is provided "as is" without warranties. To the maximum extent permitted by law, HiveLog shall not be liable for any indirect, incidental, or consequential damages arising from your use of the service.', $s8);

    // 9. Contact
    $s9 = $s('100'); $h('9. Contact', $s9);
    $t('If you have questions about these Terms, please contact us ing the button below.', $s9);

    // CTA section — muted background.
    $ctaSec = $s('100', 'muted');
    $h('Have questions?', $ctaSec);
    $t('We are happy to help. Reach out to our team and we will get back to you promptly.', $ctaSec);

    // CTA component with buttons.
    $cta = $this->add('cta', [
      'heading_text' => '', 'level' => 2, 'text' => '',
      'text_align' => 'center', 'background_color' => 'accent', 'overlay_opacity' => '0%',
    ], $ctaSec, 'main_slot');

    $this->add('button', [
      'variant' => 'primary-inverted', 'label' => 'Contact us', 'href' => '/contact',
      'size' => 'large', 'icon' => NULL, 'mobile_width' => FALSE, 'icon_first' => FALSE, 'disabled' => FALSE,
    ], $cta, 'actions');

    $this->add('button', [
      'variant' => 'secondary-inverted', 'label' => 'View features', 'href' => '/features',
      'size' => 'large', 'icon' => NULL, 'mobile_width' => FALSE, 'icon_first' => FALSE, 'disabled' => FALSE,
    ], $cta, 'actions');

    return $this->tree;
  }

  /**
   * Appends a component to the tree and returns its UUID.
   */
  private function add(string $name, array $inputs, ?string $parent = NULL, ?string $slot = NULL): string {
    $uuid = \Drupal::service('uuid')->generate();
    $item = [
      'uuid' => $uuid,
      'component_id' => match (TRUE) {
        str_starts_with($name, 'block.') => $name,
        default => "sdc.beeswax.$name",
      },
      'inputs' => array_filter($inputs, fn($v) => $v !== NULL),
    ];
    if ($parent) {
      $item = ['parent_uuid' => $parent, 'slot' => $slot] + $item;
    }
    $this->tree[] = $item;
    return $uuid;
  }

}
