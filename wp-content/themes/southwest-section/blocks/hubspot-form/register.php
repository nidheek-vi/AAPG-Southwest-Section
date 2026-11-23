<?php
if( function_exists('acf_register_block_type') ) {
    acf_register_block_type(array(
        'name'              => 'hubspot-form',
        'title'             => __('Hubspot Form'),
        'description'       => __('Hubspot Form'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'calendar-alt',
        'keywords'          => array('Form', 'AAPG'),
        'acf_block_version' => 3,
    ));
}
