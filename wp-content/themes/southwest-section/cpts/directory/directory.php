<?php
if (!defined('ABSPATH')) {
  exit;
}

if (!defined('AAPG_CPT_DIRECTORY')) {
  define('AAPG_CPT_DIRECTORY', 'directory');
}
if (!defined('AAPG_TAX_DIRECTORY_CATEGORY')) {
  define('AAPG_TAX_DIRECTORY_CATEGORY', 'directory_category');
}

add_action('init', function () {

  register_post_type(AAPG_CPT_DIRECTORY, [
    'labels' => [
      'name' => 'Directories',
      'singular_name' => 'Directory',
      'add_new_item' => 'Add New Directory',
      'edit_item' => 'Edit Directory',
      'all_items' => 'All Directories',
      'name_admin_bar' => 'Directory',
    ],
    'public' => true,
    'menu_icon' => 'dashicons-building',
    // Title = business name, Featured image = logo.
    'supports' => ['title', 'thumbnail'],
    // The listing is a normal page using the "Directory Listing" block,
    // so the CPT has no archive of its own.
    'has_archive' => false,
    'show_in_rest' => false,
    'rewrite' => ['slug' => 'directories', 'with_front' => false],
  ]);

  // Top-level terms = Category (e.g. oilfield services), child terms = Subcategory (e.g. drilling).
  register_taxonomy(AAPG_TAX_DIRECTORY_CATEGORY, AAPG_CPT_DIRECTORY, [
    'labels' => [
      'name' => 'Directory Categories',
      'singular_name' => 'Directory Category',
      'add_new_item' => 'Add New Category',
      'edit_item' => 'Edit Category',
      'all_items' => 'All Categories',
    ],
    'public' => true,
    'hierarchical' => true,
    'show_admin_column' => true,
    'show_in_rest' => false,
    'rewrite' => ['slug' => 'directory-category', 'with_front' => false],
  ]);
});

add_filter('manage_' . AAPG_CPT_DIRECTORY . '_posts_columns', function ($columns) {
  $new = [];
  foreach ($columns as $key => $value) {
    if ($key === 'title') {
      $new['directory_logo'] = 'Logo';
    }
    $new[$key] = $value;
  }
  return $new;
});

add_action('manage_' . AAPG_CPT_DIRECTORY . '_posts_custom_column', function ($column, $post_id) {
  if ($column !== 'directory_logo') {
    return;
  }
  if (has_post_thumbnail($post_id)) {
    echo get_the_post_thumbnail($post_id, 'medium', ['style' => 'height:60px;width:120px;object-fit:contain;']);
  } else {
    echo '<span style="color:#999;">No Logo</span>';
  }
}, 10, 2);
