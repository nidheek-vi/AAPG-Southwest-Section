<?php
if( function_exists('acf_register_block_type') ) {
    acf_register_block_type(array(
        'name'              => 'row-box-layout',
        'title'             => __('Row Box Layout'),
        'description'       => __('List of rows with year/label, title, description, read more link and image'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'excerpt-view',
        'keywords'          => array('row', 'box', 'layout', 'news', 'list'),
    ));
}
