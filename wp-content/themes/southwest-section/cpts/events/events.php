<?php
if (!defined('ABSPATH')) {
  exit;
}

if (!defined('AAPG_CPT_EVENTS')) {
  define('AAPG_CPT_EVENTS', 'events');
}

add_action('init', function () {
  register_post_type(AAPG_CPT_EVENTS, [
    'labels' => [
      'name' => 'Events',
      'singular_name' => 'Event',
      'add_new_item' => 'Add New Event',
      'edit_item' => 'Edit Event',
      'all_items' => 'All Events',
      'name_admin_bar' => 'Event',
    ],
    'public' => true,
    'has_archive' => true,
    'menu_icon' => 'dashicons-calendar',
    'supports' => ['title', 'author', 'thumbnail'],
    'taxonomies' => ['aapg_tag'],
    'show_in_rest' => false,
    'rewrite' => ['slug' => 'event-details'],
  ]);


});
?>
