<?php
if( function_exists('acf_register_block_type') ) {
    acf_register_block_type(array(
        'name'              => 'gravity-form',
        'title'             => __('Gravity Form'),
        'description'       => __('Section with a title, description and a Gravity Form shortcode'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'feedback',
        'keywords'          => array('form', 'gravity', 'contact'),
        'acf_block_version' => 3,
    ));
}
