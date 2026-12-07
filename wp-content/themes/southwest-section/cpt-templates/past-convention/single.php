<?php
/**
 * Past Convention single. Every section prints only when its field has data,
 * so short years (2012, 2015) and full years (2014, 2016) share one template.
 */
require_once get_template_directory() . '/cpt-templates/events/event-helpers.php';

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
      'sponsor_title' => get_field('pc_sponsor_title'),
      'photos'       => get_field('pc_photos'),
    ];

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
