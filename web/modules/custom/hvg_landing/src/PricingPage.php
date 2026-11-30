<?php

namespace Drupal\hvg_landing;

use Drupal\Component\Uuid\Php as Uuid;

/**
 * Builds the "Pricing" Canvas page for HiveLog.
 */
final class PricingPage {

  /**
   * Component tree items, in order.
   *
   * @var array<int, array<string, mixed>>
   */
  private array $tree = [];

  /**
   * The UUID generator.
   */
  private Uuid $uuid;

  /**
   * Creates the Pricing page unless it already exists.
   *
   * @return string
   *   A status message.
   */
  public static function create(): string {
    $alias = \Drupal::entityTypeManager()
      ->getStorage('path_alias')
      ->loadByProperties(['alias' => '/pricing']);

    if ($alias) {
      return 'A page already exists at /pricing; left untouched.';
    }

    // Also check for existing pages with this path directly.
    $pages = \Drupal::entityTypeManager()
      ->getStorage('canvas_page')
      ->loadByProperties([]);
    foreach ($pages as $page) {
      if (method_exists($page, 'getPathAlias') && '/pricing' === $page->getPathAlias()) {
        return 'A page already exists at /pricing; left untouched.';
      }
    }

    $builder = new self();
    $page = \Drupal::entityTypeManager()
      ->getStorage('canvas_page')
      ->create([
        'title' => 'Pricing',
        'status' => TRUE,
        'path' => ['alias' => '/pricing'],
        'components' => $builder->build(),
      ]);
    $page->save();

    return 'Created the Pricing page at /pricing.';
  }

  /**
   * Builds the component tree for the Pricing page.
   *
   * @return array<int, array<string, mixed>>
   *   Canvas component tree items.
   */
  public function build(): array {
    $this->uuid = new Uuid();
    $this->tree = [];

    // === Hero: Pricing overview ===
    $hero = $this->add('cta', [
      'heading_text' => 'Simple pricing for every beekeeper',
      'level' => 1,
      'text' => 'Start free and scale as your apiary grows. HiveLog is open-source, so you can always self-host — or let us host it for you.',
      'text_align' => 'center',
      'background_color' => 'primary',
      'overlay_opacity' => '0%',
    ]);

    // === Section: Pricing tiers ===
    $s = $this->section('100');
    $this->heading('Choose your plan', $s, 'header_slot');
    $this->text(
      'HiveLog offers a generous free tier plus optional upgrades for professional beekeepers who need more capacity and advanced integrations.',
      $s
    );

    // Pricing cards row (33-33-33 grid).
    $pricingGrid = $this->section('33-33-33');

    $this->add('card-pricing', [
      'heading_text' => 'Free',
      'description' => 'For backyard and hobby beekeepers.',
      'price' => '0',
      'currency_code' => 'EUR',
      'currency_symbol' => '€',
      'symbol_position' => 'after',
      'text' => '<ul><li>Up to 1 apiary</li><li>Up to 10 hives</li><li>Full inspection logging</li><li>Queen tracking</li><li>Seasonal calendar</li><li>Inventory management</li><li>Harvest tracking</li><li>Self-hosted or hosted</li></ul>',
      'button_url' => '/demo/start',
      'button_label' => 'Start free',
      'promote' => FALSE,
    ], $pricingGrid, 'main_slot');

    $this->add('card-pricing', [
      'heading_text' => 'Hobby',
      'description' => 'For serious hobbyists who need more.',
      'price' => '9',
      'currency_code' => 'EUR',
      'currency_symbol' => '€',
      'symbol_position' => 'after',
      'text' => '<ul><li>Up to 3 apiaries</li><li>Up to 50 hives</li><li>All Free features</li><li>Sensor integrations (HiveScale, Nanoprobe)</li><li>Priority email support</li><li>Automated data backups</li></ul>',
      'button_url' => '/contact',
      'button_label' => 'Contact us',
      'promote' => TRUE,
    ], $pricingGrid, 'main_slot');

    $this->add('card-pricing', [
      'heading_text' => 'Professional',
      'description' => 'For commercial apiaries and researchers.',
      'price' => '29',
      'currency_code' => 'EUR',
      'currency_symbol' => '€',
      'symbol_position' => 'after',
      'text' => '<ul><li>Unlimited apiaries</li><li>Unlimited hives</li><li>All Hobby features</li><li>AI-powered insights (Nexus)</li><li>API access &amp; integrations</li><li>Dedicated support</li><li>Custom data exports</li></ul>',
      'button_url' => '/contact',
      'button_label' => 'Contact sales',
      'promote' => FALSE,
    ], $pricingGrid, 'main_slot');

    // === Section: Self-host option ===
    $s = $this->section('100', 'muted');
    $this->heading('Prefer to self-host?', $s, 'header_slot');
    $this->text(
      "HiveLog is open-source under the GPL. You can download it, deploy it on your own server, and run it for free — no limits on apiaries or hives. Our hosted service simply handles the infrastructure so you can focus on your bees.",
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'computer-tower',
      'Your data, your control',
      'Deploy HiveLog on any server you own. Full control over your data and infrastructure.',
      $grid
    );
    $this->card(
      'code',
      'Open-source core',
      'GPL licensed. Auditable, extensible, and free to modify under the terms of the license.',
      $grid
    );
    $this->card(
      'cloud',
      'Managed hosting available',
      "Don't want to manage servers? We'll host HiveLog for you — contact us using our Contact form.",
      $grid
    );

    // === Section: Feature comparison (side-by-side columns) ===
    $comp = $this->section('100');
    $this->heading('Feature comparison', $comp, 'header_slot');
    $this->text(
      "Everything HiveLog does, broken down by plan — so you know exactly what you get.",
      $comp
    );

    // Canvas strips nested sections during validation. Use the 50-50 section grid
    // with card-icon children to achieve side-by-side layout.
    $cols = $this->section('50-50');

    // Left: All plans include — muted background.
    $this->cardWithBg(
      'shield-check',
      'All plans include',
      "Inspection and hive logging. Queen tracking and lineage. Seasonal calendar and checklists. Inventory and financial reporting. Harvest tracking. Contact form support.",
      $cols,
      'muted'
    );

    // Right: Upgrade to get — primary background.
    $this->cardWithBg(
      'rocket',
      'Upgrade to get',
      "Sensor device integration. AI-powered insights (Nexus). API access and external integrations. Unlimited apiaries and hives. Priority email support. Automated data backups.",
      $cols,
      'primary'
    );

    // === CTA section ===
    $ctaSection = $this->section('100', 'muted');
    $this->heading('Questions about pricing?', $ctaSection, 'header_slot');
    $this->text(
      "<a href=\"/contact\" style=\"color: inherit; font-weight: 600;\">Contact us</a> and we'll help you find the right plan for your apiary.",
      $ctaSection
    );

    $cta = $this->add('cta', [
      'heading_text' => '',
      'level' => 2,
      'text' => '',
      'text_align' => 'center',
      'background_color' => 'accent',
      'overlay_opacity' => '0%',
    ], $ctaSection, 'main_slot');

    $this->button('Contact us', '/contact', 'primary-inverted', $cta);
    $this->button('View features list', '/features', 'secondary-inverted', $cta);

    return $this->tree;
  }

  /**
   * Appends a Beeswax component to the tree.
   *
   * @return string
   *   The new item's UUID.
   */
  private function add(string $name, array $inputs, ?string $parent = NULL, ?string $slot = NULL): string {
    $uuid = $this->uuid->generate();
    $item = [
      'uuid' => $uuid,
      'component_id' => match (TRUE) {
        str_starts_with($name, 'block.') => $name,
        str_starts_with($name, 'hvg_landing.') => "sdc.$name",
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

  /**
   * Adds a centered level-2 heading.
   */
  private function heading(string $text, string $parent, string $slot): void {
    $this->add('heading', [
      'heading_text' => $text,
      'level' => 2,
      'text_size' => 'heading-responsive-6xl',
      'text_color' => 'default',
      'align' => 'center',
    ], $parent, $slot);
  }

  /**
   * Adds a centered intro paragraph to a section's main slot.
   */
  private function text(string $text, string $parent): void {
    if (empty(trim($text))) {
      return;
    }
    $this->add('text', [
      'text' => [
        'value' => "<p class=\"text-align-center\">$text</p>",
        'format' => 'canvas_html_block',
      ],
      'text_size' => 'text-lg',
      'text_color' => 'default',
    ], $parent, 'main_slot');
  }

  /**
   * Adds a section with the given grid layout.
   */
  private function section(string $columns, ?string $background = NULL, string $width = '90%'): string {
    return $this->add('section', [
      'width' => $width,
      'columns' => $columns,
      'mobile_columns' => '1',
      'margin_block_start' => '0',
      'margin_block_end' => '0',
      'padding_block_start' => '64',
      'padding_block_end' => '32',
      'background_color' => $background,
      'section_header' => TRUE,
      'section_footer' => FALSE,
    ], NULL, 'main_slot');
  }

  /**
   * Adds a button to a CTA's actions slot.
   */
  private function button(string $label, string $href, string $variant, ?string $parent = NULL): void {
    if ($parent === NULL) {
      return;
    }
    $this->add('button', [
      'variant' => $variant,
      'label' => $label,
      'href' => $href,
      'size' => 'large',
      'icon' => NULL,
      'mobile_width' => FALSE,
      'icon_first' => FALSE,
      'disabled' => FALSE,
    ], $parent, 'actions');
  }

  /**
   * Adds an icon card to a section's main slot.
   */
  private function card(string $icon, string $title, string $description, string $parent): void {
    $this->add('card-icon', [
      'icon' => $icon,
      'icon_size' => 'large',
      'icon_align' => 'center',
      'icon_style' => 'primary_background',
      'border_radius' => 'medium',
      'background_color' => 'muted',
      'text' => $title,
      'description' => $description,
      'text_align' => 'center',
    ], $parent, 'main_slot');
  }

  /**
   * Adds a card-icon with a custom background color for feature cards.
   */
  private function cardWithBg(string $icon, string $title, string $description, string $parent, string $bg): void {
    $this->add('card-icon', [
      'icon' => $icon,
      'icon_size' => 'large',
      'icon_align' => 'center',
      'icon_style' => match ($bg) {
        'muted' => 'secondary_background',
        'primary' => 'primary_background',
        default => 'secondary_background',
      },
      'border_radius' => 'medium',
      'background_color' => $bg,
      'text' => $title,
      'description' => $description,
      'text_align' => 'center',
    ], $parent, 'main_slot');
  }

}
