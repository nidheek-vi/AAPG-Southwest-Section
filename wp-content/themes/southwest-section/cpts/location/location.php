<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!defined('AAPG_CPT_LOCATIONS')) {
    define('AAPG_CPT_LOCATIONS', 'locations');
}

add_action('init', function () {

    register_post_type(AAPG_CPT_LOCATIONS, [
        'labels' => [
            'name' => 'Locations',
            'singular_name' => 'Location',
            'add_new_item' => 'Add New Location',
            'edit_item' => 'Edit Location',
            'all_items' => 'All Locations',
            'name_admin_bar' => 'Location',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-location',
        'supports' => ['title', 'author', 'editor', 'thumbnail'],
        'has_archive' => true,
        'show_in_rest' => false,
        'rewrite' => ['slug' => 'locations'],
    ]);
});

add_filter('manage_' . AAPG_CPT_LOCATIONS . '_posts_columns', function ($columns) {
    $columns['phone_number'] = __('Phone Number', 'text-domain');
    return $columns;
});

add_action('manage_' . AAPG_CPT_LOCATIONS . '_posts_custom_column', function ($column, $post_id) {
    if ($column === 'phone_number') {
        $phone = get_field('phone_number', $post_id);

        if ($phone) {
            echo '<a href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a>';
        } else {
            echo '<span style="color: #999;">—</span>';
        }
    }
}, 10, 2);

add_filter('manage_edit-' . AAPG_CPT_LOCATIONS . '_sortable_columns', function ($columns) {
    $columns['phone_number'] = 'phone_number';
    return $columns;
});
