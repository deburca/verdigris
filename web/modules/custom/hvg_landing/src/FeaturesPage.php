<?php

namespace Drupal\hvg_landing;

use Drupal\Component\Uuid\Php as Uuid;

/**
 * Builds the "Features" Canvas page for HiveLog.
 */
final class FeaturesPage {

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
   * Creates the Features page unless it already exists.
   *
   * @return string
   *   A status message.
   */
  public static function create(): string {
    $alias = \Drupal::entityTypeManager()
      ->getStorage('path_alias')
      ->loadByProperties(['alias' => '/features']);

    if ($alias) {
      return 'A page already exists at /features; left untouched.';
    }

    $builder = new self();
    $page = \Drupal::entityTypeManager()
      ->getStorage('canvas_page')
      ->create([
        'title' => 'Features',
        'status' => TRUE,
        'path' => ['alias' => '/features'],
        'components' => $builder->build(),
      ]);
    $page->save();

    return 'Created the Features page at /features.';
  }

  /**
   * Builds the component tree for the Features page.
   *
   * @return array<int, array<string, mixed>>
   *   Canvas component tree items.
   */
  public function build(): array {
    $this->uuid = new Uuid();
    $this->tree = [];

    // === Hero: Feature overview heading ===
    $hero = $this->add('cta', [
      'heading_text' => 'Everything an apiary needs',
      'level' => 1,
      'text' => 'From hive inspection to financial reporting, HiveLog brings every aspect of beekeeping management into one connected system — available on the web and offline in the field.',
      'text_align' => 'center',
      'background_color' => 'primary',
      'overlay_opacity' => '0%',
    ]);

    // === Section 1: Apiary & Hive Management ===
    $s = $this->section('100');
    $this->heading('Apiary and hive management', $s, 'header_slot');
    $this->text(
      'Organise your apiaries with hierarchical structure, track active and retired hives, and navigate them on embedded Leaflet maps — all linked by CBR numbers that identify every hive across seasons.',
      $s
    );

    // Feature sub-items as icon cards.
    $grid = $this->section('33-33-33');
    $this->card(
      'map-trifold',
      'Apiary maps',
      'Interactive Leaflet maps with custom markers for each apiary and real-time hive positions.',
      $grid
    );
    $this->card(
      'plant',
      'Hive hierarchy',
      'Parent-child relationships between hives, active/retired status tracking, CBR number management.',
      $grid
    );
    $this->card(
      'notebook',
      'Structured logs',
      'Every inspection stored as a searchable record with photos, weight data and queen observations.',
      $grid
    );

    // === Section 2: Queen Tracking ===
    $s = $this->section('100', 'muted');
    $this->heading('Queen tracking', $s, 'header_slot');
    $this->text(
      'Follow queen lineage across generations, log observations about laying patterns and behaviour, and schedule replacements before productivity declines affect your apiary.',
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'tree-structure',
      'Queen lineage',
      'Track breeding lines and genetic origins across multiple generations of queens.',
      $grid
    );
    $this->card(
      'magnifying-glass',
      'Observation logs',
      'Record laying patterns, swarm behaviour, and seasonal health markers for each queen.',
      $grid
    );
    $this->card(
      'alarm',
      'Replacement scheduling',
      'Automated alerts when queens exceed expected service life or show declining performance.',
      $grid
    );

    // === Section 3: Seasonal Calendar ===
    $s = $this->section('100');
    $this->heading('Seasonal calendar', $s, 'header_slot');
    $this->text(
      'Plan ahead with week-scoped checklists tied to your apiary\'s needs. Get automated varroa treatment schedules, feeding reminders and harvest windows — then report tasks done or ignored.',
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'calendar',
      'Week-scoped checklists',
      'Tasks and checklists scoped to specific weeks, tied to seasonal milestones.',
      $grid
    );
    $this->card(
      'check-circle',
      'Report workflows',
      'Mark tasks as done or ignored; track completion rates across seasons.',
      $grid
    );
    $this->card(
      'warning',
      'Overdue alerts',
      'Automated flags for tasks that haven\'t been completed on schedule.',
      $grid
    );

    // === Section 4: Inspections & Activity Logs ===
    $s = $this->section('100', 'muted');
    $this->heading('Inspections and activity logs', $s, 'header_slot');
    $this->text(
      'Every hive inspection generates rich data — weight histograms, photo attachments, temperature and humidity readings. Activity logs for both individual hives and whole apiaries give you the full picture.',
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'chart-bar',
      'Weight histograms',
      'Visual weight trends from HiveScale or manual entries, plotted over time for each hive.',
      $grid
    );
    $this->card(
      'image',
      'Photo attachments',
      'Attach photos to any inspection record — frame captures, swarm evidence, honey harvests.',
      $grid
    );
    $this->card(
      'clipboard-text',
      'Activity logs',
      'Hive-level and apiary-wide action logs for tracking interventions and observations.',
      $grid
    );

    // === Section 5: Inventory and Finances ===
    $s = $this->section('100');
    $this->heading('Inventory and finances', $s, 'header_slot');
    $this->text(
      'Track supplies from frames to extractor parts. Get low-stock alerts, depreciation tracking on equipment, and cost reports per apiary or across your entire operation — multi-year trends included.',
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'package',
      'Stock levels',
      'Inventory tracking with automatic low-stock alerts for critical supplies.',
      $grid
    );
    $this->card(
      'currency-dollar',
      'Cost reports',
      'Per-apiary and cross-apiary financial reports with multi-year trend analysis.',
      $grid
    );
    $this->card(
      'shopping-cart',
      'Purchase history',
      'Full purchase tracking for equipment, supplies, and consumables with depreciation.',
      $grid
    );

    // === Section 6: Harvest Tracking ===
    $s = $this->section('100', 'muted');
    $this->heading('Harvest tracking', $s, 'header_slot');
    $this->text(
      'Record yields linked to specific inspections and products — honey, wax, propolis. See which hives are your most productive and compare harvests season over season.',
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'bowl-food',
      'Yield tracking',
      'Record honey, wax and propolis yields linked to specific hives and inspections.',
      $grid
    );
    $this->card(
      'trend-up',
      'Season comparisons',
      'Compare harvest performance year over year across individual hives and whole apiaries.',
      $grid
    );
    $this->card(
      'chart-line',
      'Product breakdown',
      'Visualise your product mix: honey, beeswax, propolis and other apiary outputs.',
      $grid
    );

    // === Section 7: Sensor Integration ===
    $s = $this->section('100');
    $this->heading('Sensor integration', $s, 'header_slot');
    $this->text(
      'Connect HiveScale and Nanoprobe devices for real-time weight and climate monitoring. All sensor data feeds directly into inspection records and seasonal analytics.',
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'scales',
      'HiveScale devices',
      'Real-time hive weight monitoring with automatic data sync to inspection records.',
      $grid
    );
    $this->card(
      'thermometer',
      'Climate sensors',
      'Nanoprobe temperature and humidity readings from inside each hive, logged continuously.',
      $grid
    );
    $this->card(
      'wifi-high',
      'Offline-first sync',
      'Viculum iOS app captures sensor data in the field; everything syncs when back online.',
      $grid
    );

    // === Section 8: AI Insights ===
    $s = $this->section('100', 'muted');
    $this->heading('AI-powered insights', $s, 'header_slot');
    $this->text(
      'Nexus AI analyzes your apiary data to flag potential problems before they escalate — from varroa thresholds to swarm predictions. Configure your preferred AI provider for analysis tailored to your operation.',
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'cpu',
      'Anomaly detection',
      'Automated analysis flags unusual weight drops, climate shifts and health indicators.',
      $grid
    );
    $this->card(
      'brain',
      'Swarm predictions',
      'AI-driven risk scoring based on seasonal patterns, weather data and colony behaviour.',
      $grid
    );
    $this->card(
      'gear',
      'Configurable providers',
      'Connect your preferred AI provider via Nexus — flexible architecture for future upgrades.',
      $grid
    );

    // === Section 9: API & Extensibility ===
    $s = $this->section('100');
    $this->heading('API access and extensibility', $s, 'header_slot');
    $this->text(
      'Build integrations with HiveLog\'s open API. Create API clients for external data pipelines, custom dashboards, or third-party tools — the same API that powers Viculum sync.',
      $s
    );

    $grid = $this->section('33-33-33');
    $this->card(
      'code',
      'REST API',
      'Full API for external integrations, custom dashboards and data export pipelines.',
      $grid
    );
    $this->card(
      'key',
      'API clients',
      'Manage access tokens and client credentials for secure third-party connections.',
      $grid
    );
    $this->card(
      'book-open',
      'Open source code',
      'Modify HiveLog to suit your needs — GPL licensed, auditable, extensible under the hood.',
      $grid
    );

    // === CTA section ===
    $ctaSection = $this->section('100', 'muted');
    $this->heading('Ready to manage your apiary better?', $ctaSection, 'header_slot');
    $this->text(
      'Whether you\'re a backyard keeper or running hundreds of hives, HiveLog grows with you. Start free or deploy self-hosted.',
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

    $this->button('Start your demo', '/demo/start', 'primary-inverted', $cta);
    $this->button('Learn more about us', '/about', 'secondary-inverted', $cta);
    $this->button('Contact sales', '/contact', 'secondary-inverted', $cta);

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
    // Map icon names to ones that actually exist in the beeswax icon library.
    // Phosphor icons must match files in beeswax/icons/phosphor/.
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

}
