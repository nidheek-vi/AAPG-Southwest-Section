<?php
if( function_exists('acf_register_block_type') ) {
    acf_register_block_type(array(
        'name'              => 'feature-grid',
        'title'             => __('Feature Grid'),
        'description'       => __('Section with a content column and a feature cards grid'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'grid-view',
        'keywords'          => array('feature', 'grid', 'cards'),
        'acf_block_version' => 3,
    ));
}
