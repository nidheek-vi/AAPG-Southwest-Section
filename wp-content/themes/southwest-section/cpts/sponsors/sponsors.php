<?php
if (!defined('ABSPATH')) {
  exit;
}

if (!defined('AAPG_CPT_SPONSORS')) {
  define('AAPG_CPT_SPONSORS', 'sponsor');
}

add_action('init', function () {

  register_post_type(AAPG_CPT_SPONSORS, [
    'labels' => [
      'name' => 'Sponsors',
      'singular_name' => 'Sponsor',
      'add_new_item' => 'Add New Sponsor',
      'edit_item' => 'Edit Sponsor',
      'all_items' => 'All Sponsors',
      'name_admin_bar' => 'Sponsor',
    ],
    'public' => true,
    'menu_icon' => 'dashicons-megaphone',
    'supports' => ['title', 'thumbnail', 'page-attributes'],
    'has_archive' => true,
    'show_in_rest' => false,
    'rewrite' => ['hierarchical' => true],
    'hierarchical' => true,
  ]);

});

add_filter('manage_' . AAPG_CPT_SPONSORS . '_posts_columns', function ($columns) {
  $new_columns = [];
  foreach ($columns as $key => $value) {
    if ($key === 'title') {
      $new_columns['sponsor_thumbnail'] = 'Featured Image';
    }
    $new_columns[$key] = $value;
  }
  return $new_columns;
});

add_action('manage_' . AAPG_CPT_SPONSORS . '_posts_custom_column', function ($column, $post_id) {
  if ($column !== 'sponsor_thumbnail') {
    return;
  }
  if (has_post_thumbnail($post_id)) {
    echo get_the_post_thumbnail($post_id, 'medium', [
      'class' => '',
      'style' => 'height:100px;width:auto;width:200px;object-fit:contain;',
    ]);
  } else {
    echo '<span style="color:#999;">No Image</span>';
  }
}, 10, 2);
?>
