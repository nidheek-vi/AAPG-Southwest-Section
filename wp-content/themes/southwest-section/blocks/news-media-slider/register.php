<?php
if( function_exists('acf_register_block_type') ) {
    acf_register_block_type(array(
        'name'              => 'news-media-slider',
        'title'             => __('News Media Slider'),
        'description'       => __('Card slider for news and media articles'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'slides',
        'keywords'          => array('news', 'media', 'slider', 'carousel'),
        'acf_block_version' => 3,
    ));
}
