<?php
if( function_exists('acf_register_block_type') ) {
    acf_register_block_type(array(
        'name'              => 'technical-program',
        'title'             => __('Technical Program'),
        'description'       => __('Schedule of days with dated events and times'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'calendar-alt',
        'keywords'          => array('technical', 'program', 'schedule', 'agenda', 'events'),
    ));
}
