<?php

namespace Drupal\hvg_landing;

/**
 * Creates the Contact Canvas page at /contact.
 */
final class ContactPage {

  /** @var array<int, array<string, mixed>> */
  private array $tree = [];

  public static function create(): void {
    $alias = \Drupal::entityTypeManager()
      ->getStorage('path_alias')
      ->loadByProperties(['alias' => '/contact']);

    if ($alias) {
      return;
    }

    $builder = new self();
    $page = \Drupal::entityTypeManager()
      ->getStorage('canvas_page')
      ->create([
        'title' => 'Contact',
        'status' => TRUE,
        'path' => ['alias' => '/contact'],
        'components' => $builder->build(),
      ]);
    $page->save();
  }

  /**
   * Builds the component tree for the Contact page.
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
    $h('Contact Us', $hero);
    $t('Use our contact form or explore HiveLog below.', $hero);

    // Contact form section — instruct user to use webform directly.
    $formSec = $s('100');
    $h('Get in touch', $formSec);
    $t('Visit our contact page below and fill out the form. Our team will get back to you promptly.', $formSec);

    // CTA section with contact button.
    $ctaSec = $s('100', 'muted');
    $h('Get in touch', $ctaSec);
    $t('Use our contact form to send us a message, or explore HiveLog below.', $ctaSec);

    $cta = $this->add('cta', [
      'heading_text' => '', 'level' => 2, 'text' => '',
      'text_align' => 'center', 'background_color' => 'accent', 'overlay_opacity' => '0%',
    ], $ctaSec, 'main_slot');

    $this->add('button', [
      'variant' => 'primary-inverted', 'label' => 'Contact form', 'href' => '/webform/contact_form',
      'size' => 'large', 'icon' => NULL, 'mobile_width' => FALSE, 'icon_first' => FALSE, 'disabled' => FALSE,
    ], $cta, 'actions');

    $this->add('button', [
      'variant' => 'secondary-inverted', 'label' => 'View features', 'href' => '/features',
      'size' => 'large', 'icon' => NULL, 'mobile_width' => FALSE, 'icon_first' => FALSE, 'disabled' => FALSE,
    ], $cta, 'actions');

    $this->add('button', [
      'variant' => 'secondary-inverted', 'label' => 'Pricing', 'href' => '/pricing',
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
