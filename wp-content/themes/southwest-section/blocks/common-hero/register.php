<?php
if( function_exists('acf_register_block_type') ) {
    acf_register_block_type(array(
        'name'              => 'common-hero',
        'title'             => __('Common Hero'),
        'description'       => __('Hero Section'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'welcome-widgets-menus',
        'keywords'          => array('hero', 'banner', 'homepage'),
        'acf_block_version' => 3,
    ));
}

