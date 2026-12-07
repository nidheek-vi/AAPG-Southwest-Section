<?php
if (!defined('ABSPATH')) {
  exit;
}

if (!defined('AAPG_CPT_PAST_CONVENTION')) {
  define('AAPG_CPT_PAST_CONVENTION', 'past_convention');
}

add_action('init', function () {
  register_post_type(AAPG_CPT_PAST_CONVENTION, [
    'labels' => [
      'name' => 'Past Conventions',
      'singular_name' => 'Past Convention',
      'add_new_item' => 'Add New Past Convention',
      'edit_item' => 'Edit Past Convention',
      'all_items' => 'All Past Conventions',
      'name_admin_bar' => 'Past Convention',
    ],
    'public' => true,
    'has_archive' => true,
    'menu_icon' => 'dashicons-backup',
    // Title = "2016 SWS AAPG Annual Convention", Featured image = hero banner.
    'supports' => ['title', 'thumbnail', 'page-attributes'],
    'show_in_rest' => false,
    'rewrite' => ['slug' => 'past-conventions'],
  ]);
});

// Newest year first on the archive (title starts with the year).
add_action('pre_get_posts', function ($q) {
  if (!is_admin() && $q->is_main_query() && $q->is_post_type_archive(AAPG_CPT_PAST_CONVENTION)) {
    $q->set('orderby', 'title');
    $q->set('order', 'DESC');
    $q->set('posts_per_page', -1);
  }
});

// Archive (/past-conventions/) uses the template in inc/custom.
add_filter('template_include', function ($template) {
  if (is_post_type_archive(AAPG_CPT_PAST_CONVENTION)) {
    $custom = get_template_directory() . '/inc/custom/past-convention.php';
    if (file_exists($custom)) {
      return $custom;
    }
  }
  return $template;
});
