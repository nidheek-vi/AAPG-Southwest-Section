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
      'contacts' => array_filter((array) get_field('dir_contacts'), 'is_array'),
      'c_kicker' => get_field('dir_contact_kicker') ?: 'Contact',
      'cols'     => (int) (get_field('column_count') ?: 2),
      'c_desc'   => get_field('dir_contact_description'),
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
