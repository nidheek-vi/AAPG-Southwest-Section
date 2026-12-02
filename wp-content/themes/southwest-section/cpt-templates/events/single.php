<?php

if (have_posts()):
    while (have_posts()):
        the_post();

        /* =========================
         * ACF Fields
         * ========================= */
        $event_description = get_field("event_description");
        $event_form = get_field("form");
        $event_type = get_field("event_type");
        $event_subtitle = get_field('event_subtitle');
        $event_venue = get_field('event_venue');
        $event_location = $event_venue['venue_name'] ?? '';
        $actions = get_field('actions');
        $sponsors = get_field('sponsors');
        $support_sponsors = get_field('support_sponsors');
        $event_dates = get_field("event_dates");
        /* =========================
         * Core WP Data
         * ========================= */
        $title = get_the_title();
        $date = get_the_date();
        $author_name = get_the_author();
        $categories = get_the_category();
        $tags = get_the_tags();
        $has_banner = has_post_thumbnail();
        $banner_image = get_the_post_thumbnail_url();
        $banner_title = get_the_post_thumbnail_caption();

        include 'event-helpers.php';

        $is_event_past = vivansh_is_event_past($event_dates);

        // Prepare flags for global visibility requirements
        $abstracts = vivansh_process_event_action(vivansh_get_event_action($actions, 'call_for_abstracts'), $event_dates);
        $posters = vivansh_process_event_action(vivansh_get_event_action($actions, 'call_for_posters'), $event_dates);

        // Sponsorships Exhibit tab is the single source of truth for the hero CTA,
        $sponsorship_exhibit         = get_field('sponsorship_exhibit') ?: [];
        $sponsorship_exhibit_title   = $sponsorship_exhibit['sponsorship_title'] ?? '';
        $sponsorship_exhibit_cta     = $sponsorship_exhibit['cta_text'] ?? '';
        $sponsorship_exhibit_file    = $sponsorship_exhibit['file_upload'] ?? '';
        $sponsorship_exhibit_publish = $sponsorship_exhibit['publish_date'] ?? '';
        $sponsorship_exhibit_expire  = $sponsorship_exhibit['expire_date'] ?? '';
        $sponsorship_exhibit_info    = $sponsorship_exhibit['sponsorship_info'] ?? '';

        $sponsorship_exhibit_active = !empty($sponsorship_exhibit_cta) || !empty($sponsorship_exhibit_info) || !empty($sponsorship_exhibit_file);
        $sponsorship_exhibit_today = new DateTime('today', wp_timezone());
        if ($sponsorship_exhibit_active && !empty($sponsorship_exhibit_publish)) {
            $sponsorship_exhibit_publish_date = DateTime::createFromFormat('d/m/Y', $sponsorship_exhibit_publish, wp_timezone());
            if ($sponsorship_exhibit_publish_date) {
                $sponsorship_exhibit_publish_date->setTime(0, 0);
                if ($sponsorship_exhibit_today < $sponsorship_exhibit_publish_date) {
                    $sponsorship_exhibit_active = false;
                }
            }
        }
        if ($sponsorship_exhibit_active && !empty($sponsorship_exhibit_expire)) {
            $sponsorship_exhibit_expire_date = DateTime::createFromFormat('d/m/Y', $sponsorship_exhibit_expire, wp_timezone());
            if ($sponsorship_exhibit_expire_date) {
                $sponsorship_exhibit_expire_date->setTime(23, 59, 59);
                if ($sponsorship_exhibit_today > $sponsorship_exhibit_expire_date) {
                    $sponsorship_exhibit_active = false;
                }
            }
        }

        $registration = vivansh_process_event_action(vivansh_get_event_action($actions, 'registration'), $event_dates);
        $lodging_rows = get_field('lodging');


        include 'section-hero.php';
        include 'section-nav.php';
        include 'section-description.php';
        include 'section-sponsors.php';
        include 'section-abstract-poster.php';
        include 'section-venue.php';
        include 'section-lodging.php';
        include 'section-sponsorhips-exhibit.php';

        $js_script = $event_form['js_script'] ?? '';
        $form_id = $event_form['form_id'] ?? '';
        ?>

        <?php
    endwhile;
endif;
