<?php
if (function_exists('acf_register_block_type')) {
    acf_register_block_type(array(
        'name'              => 'event-schedule',
        'title'             => __('Event Schedule'),
        'description'       => __('Lists upcoming events from the Events post type with featured image, date, location and excerpt.'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'calendar-alt',
        'keywords'          => array('event', 'schedule', 'upcoming'),
        'acf_block_version' => 3,
    ));
}
