<?php
if (function_exists('acf_register_block_type')) {
    acf_register_block_type(array(
        'name'              => 'events-calendar',
        'title'             => __('Events Calendar'),
        'description'       => __('Lists upcoming events from the Events post type, grouped year wise and month wise.'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'calendar',
        'keywords'          => array('event', 'calendar', 'year', 'archive'),
        'acf_block_version' => 3,
    ));
}
