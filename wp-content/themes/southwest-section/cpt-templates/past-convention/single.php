<?php
/**
 * Past Convention single. Every section prints only when its field has data,
 * so short years (2012, 2015) and full years (2014, 2016) share one template.
 */
require_once get_template_directory() . '/cpt-templates/events/event-helpers.php';

/** Section heading block; ACF values override the defaults passed in. */
if (!function_exists('pc_section_heading')) {
  function pc_section_heading($pc, $sec, $align, $def_kicker, $def_title, $mb = 'mb-8') {
    $h = $pc['headings'][$sec] ?? [];
    $kicker = $h['kicker'] ?: $def_kicker;
    $title = $h['title'] ?: $def_title;
    $sub = $h['subtitle'] ?? '';
    ?>
    <div class="text-<?php echo esc_attr($align); ?>">
      <?php if ($kicker): ?><div class="kicker"><?php echo esc_html($kicker); ?></div><?php endif; ?>
      <h3 class="sub-title mt-0 <?php echo esc_attr($mb); ?>"><?php echo esc_html($title); ?></h3>
      <?php if ($sub): ?><div class="md:text-lg text-gray-800 mt-0 mb-8"><?php echo nl2br(wp_kses($sub)); ?></div><?php endif; ?>
    </div>
    <?php
  }
}

if (have_posts()):
  while (have_posts()):
    the_post();

    $pc = [
      'title'        => get_the_title(),
      'banner'       => get_the_post_thumbnail_url(get_the_ID(), 'full'),
      'subtitle'     => get_field('pc_subtitle'),
      'dates'        => vivansh_format_event_date_range([
        'event_start_date' => get_field('pc_start_date'),
        'event_end_date'   => get_field('pc_end_date'),
      ]),
      'location'     => get_field('pc_location'),
      'hosted_by'    => get_field('pc_hosted_by'),
      'external'     => get_field('pc_external_link'),
      'intro'        => get_field('pc_intro'),
      'contacts'     => get_field('pc_contacts'),
      'events'       => get_field('pc_events'),
      'program'      => get_field('pc_program'),
      'sessions'     => get_field('pc_sessions'),
      'downloads'    => get_field('pc_downloads'),
      'sponsors'     => get_field('pc_sponsors'),
      'photos'       => get_field('pc_photos'),
      'headings'     => [],
    ];

    foreach (['about', 'events', 'program', 'sessions', 'downloads', 'sponsors', 'photos', 'contacts'] as $sec) {
      $pc['headings'][$sec] = [
        'kicker'   => get_field("pc_{$sec}_kicker"),
        'title'    => get_field("pc_{$sec}_title"),
        'subtitle' => get_field("pc_{$sec}_subtitle"),
      ];
    }

    include 'section-hero.php';
    include 'section-nav.php';
    include 'section-intro.php';
    include 'section-events.php';
    include 'section-program.php';
    include 'section-sessions.php';
    include 'section-downloads.php';
    include 'section-sponsors.php';
    include 'section-photos.php';
    include 'section-contacts.php';
    include 'section-back.php';
  endwhile;
endif;
