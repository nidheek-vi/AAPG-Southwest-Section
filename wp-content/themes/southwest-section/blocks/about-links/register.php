<?php
if( function_exists('acf_register_block_type') ) {
    acf_register_block_type(array(
        'name'              => 'Links',
        'title'             => __('Links'),
        'description'       => __('Links block with description and divisions list'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'admin-links',
        'keywords'          => array('links', 'aapg', 'groups'),
    ));
}
