<?php

namespace Drupal\hvg_landing;

use Drupal\Component\Uuid\Php as Uuid;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\File\FileExists;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Url;
use Drupal\media\Entity\Media;
use Drupal\node\Entity\Node;

/**
 * Builds the "About HiveLog" Canvas page.
 */
final class AboutPage {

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
   * Creates the About page unless it already exists.
   *
   * @return string
   *   A status message.
   */
  public static function create(): string {
    // Check if /about-hivelog or /about-already-exists-or-canonical-page-uuid.
    $alias = \Drupal::entityTypeManager()
      ->getStorage('path_alias')
      ->loadByProperties(['alias' => '/about']);

    if ($alias) {
      return 'A page already exists at /about; left untouched.';
    }

    // Also check path alias table directly for safety.
    $result = \Drupal::entityTypeManager()
      ->getStorage('path_alias')
      ->loadByProperties(['alias' => '/about-hivelog']);
    if ($result) {
      return 'A page already exists at /about-hivelog; left untouched.';
    }

    $builder = new self();
    $page = \Drupal::entityTypeManager()
      ->getStorage('canvas_page')
      ->create([
        'title' => 'About HiveLog',
        'status' => TRUE,
        'path' => ['alias' => '/about'],
        'components' => $builder->build(),
      ]);
    $page->save();

    // Also create the /about-hivelog alias as an alias of the new page.
    $storage = \Drupal::entityTypeManager()->getStorage('path_alias');
    $storage->create([
      'pid' => NULL,
      'lid' => NULL,
      'source' => '/about-hivelog',
      'alias' => '/about',
      'langcode' => 'en',
    ])->save();

    return 'Created the About HiveLog page at /about.';
  }

  /**
   * Builds the component tree for the About page.
   *
   * @return array<int, array<string, mixed>>
   *   Canvas component tree items.
   */
  public function build(): array {
    $this->uuid = new Uuid();
    $this->tree = [];

    // === Section 1: Hero ===
    $hero = $this->add('cta', [
      'heading_text' => 'About HiveLog',
      'level' => 1,
      'text' => 'HiveLog is open beekeeping software built by and for beekeepers — because the people who know bees best are the ones who understand what a logbook needs.',
      'text_align' => 'center',
      'background_color' => 'primary',
      'overlay_opacity' => '0%',
    ]);

    // === Section 2: Our story ===
    $s = $this->section('100');
    $this->heading('Our story', $s, 'header_slot');
    $this->text(
      "HiveLog started as a personal tool. Its creator — Paddy de Burca — is an apiarist who was tired of juggling paper notebooks, spreadsheets and memory when it came to tracking his hives through the seasons. So he built HiveLog: open beekeeping logbook software that brings together everything an apiary needs into one connected system.",
      $s
    );
    $this->text(
      "The idea was simple — if a beekeeper is going to learn their own data, why shouldn't the tool be free and transparent? HiveLog's codebase reflects that belief: it is open source, and anyone can run it on their own server, host it with us, or build on top of its APIs.",
      $s
    );

    // === Section 3: Who it is for ===
    $s = $this->section('100', 'muted');
    $this->heading('Who HiveLog is for', $s, 'header_slot');
    $this->text('HiveLog serves three audiences, each with different needs:', $s);

    $cardsSection = $this->section('33-33-33');
    $this->card(
      'home',
      'Backyard beekeepers',
      'A few hives in a garden or farm. Keep records without paper, track inspections through the seasons and never forget what your queen is doing again.',
      $cardsSection
    );
    $this->card(
      'users',
      'Commercial apiarists',
      'Dozens of apiaries, hundreds of hives. Coordinate seasonal tasks across locations, manage inventory and track finances from a single dashboard.',
      $cardsSection
    );
    $this->card(
      'code',
      'Researchers & educators',
      'Study queen genetics, colony health patterns or seasonal behaviour. HiveLog\'s open data model and API make it easy to export your records for analysis.',
      $cardsSection
    );

    // === Section 4: Why open source ===
    $s = $this->section('100');
    $this->heading('Why open source?', $s, 'header_slot');
    $this->text(
      "Beekeeping is a communal practice — knowledge is shared freely between apiarists, and bees cross boundaries whether we like it or not. We believe software for the craft should work the same way.",
      $s
    );
    $this->text(
      "Running HiveLog on your own infrastructure means your data stays yours. No vendor lock-in, no surprise price changes, no black-box algorithms deciding what your hives need. The code is auditable, extensible and free to modify under the GPL.",
      $s
    );

    // === Section 5: Built for the apiary ===
    $s = $this->section('100', 'muted');
    $this->heading('Built for real-world beekeeping', $s, 'header_slot');
    $this->text(
      "HiveLog works offline on Viculum (the iOS companion app) so you can log inspections in the field without a signal. When you reconnect, everything syncs automatically. The web dashboard lets you see the full picture from your desk.",
      $s
    );

    // === Section 5: Features grid (real card-icon components) ===
    $featureSection = $this->section('33-33-33');
    $this->heading('What HiveLog brings together', $featureSection, 'header_slot');

    // Use actual sdc.beeswax.card-icon components instead of inline HTML.
    $this->card(  
      'map-pin',
      'Apiary mapping',
      'OpenStreetMap with custom markers for each apiary and real-time hive positions.',
      $featureSection
    );
    $this->card(
      'hexagon',
      'Hive management',
      'Track every hive, queen and inspection in a structured logbook.',
      $featureSection
    );
    $this->card(
      'calendar-check',
      'Seasonal calendar',
      'Automated varroa treatment schedules, feeding reminders and harvest windows.',
      $featureSection
    );
    $this->card(
      'package',
      'Inventory and finances',
      'Purchases, usage tracking, depreciation and income from honey, wax and propolis.',
      $featureSection
    );
    $this->card(
      'wifi-high',
      'Sensor integration',
      'Connect HiveScale and Nanoprobe devices for real-time weight and climate monitoring.',
      $featureSection
    );
    $this->card(
      'cpu',
      'AI-powered insights',
      'Nexus AI analyzes your data to flag potential problems before they escalate.',
      $featureSection
    );

    // === CTA section — muted bg so text is readable ===
    $ctaSection = $this->section('100', 'muted');
    $this->heading('Get started with HiveLog', $ctaSection, 'header_slot');
    $this->text('Create a free demo account in seconds or explore our self-hosted option. Either way you\'ll have working data from your first minute.', $ctaSection);

    // CTA button group.
    $cta = $this->add('cta', [
      'heading_text' => '',
      'level' => 2,
      'text' => '',
      'text_align' => 'center',
      'background_color' => 'accent',
      'overlay_opacity' => '0%',
    ], $ctaSection, 'main_slot');

    $this->button('Start your demo', '/demo/start', 'primary-inverted', $cta);
    $this->button('Log in', '/user/login', 'secondary-inverted', $cta);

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
      // Standalone button — add directly to parent section.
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

}
