<?php
/**
 * Directory single. Every field prints only when it has data, so sparse
 * listings (name + tagline + email) and full ones share one template.
 */
if (have_posts()):
  while (have_posts()):
    the_post();

    $d = [
      'title'    => get_the_title(),
      'logo'     => get_the_post_thumbnail_url(get_the_ID(), 'medium'),
      'tagline'  => get_field('dir_tagline'),
      'desc'     => get_field('dir_description'),
      'person'   => get_field('dir_contact_person'),
      'street'   => get_field('dir_street'),
      'city'     => get_field('dir_city'),
      'state'    => get_field('dir_state'),
      'zip'      => get_field('dir_zip'),
      'country'  => get_field('dir_country'),
      'phone'    => get_field('dir_phone'),
      'phone2'   => get_field('dir_phone_2'),
      'email'    => get_field('dir_email'),
      'website'  => get_field('dir_website'),
      'linkedin' => get_field('dir_linkedin'),
      'c_kicker' => get_field('dir_contact_kicker') ?: 'Contact',
      'c_title'  => get_field('dir_contact_title') ?: 'Get in touch',
    ];
    $terms = get_the_terms(get_the_ID(), AAPG_TAX_DIRECTORY_CATEGORY);
    $d['category'] = $d['subcategory'] = null;
    if ($terms && !is_wp_error($terms)) {
      foreach ($terms as $t) {
        if ($t->parent) { $d['subcategory'] = $t; } else { $d['category'] = $t; }
      }
    }

    include 'section-hero.php';
    include 'section-details.php';
  endwhile;
endif;
