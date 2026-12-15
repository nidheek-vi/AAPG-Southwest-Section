<?php
if (function_exists('acf_register_block_type')) {
    acf_register_block_type(array(
        'name'              => 'directory-listing',
        'title'             => __('Directory Listing'),
        'description'       => __('Searchable, filterable listing of all business directories.'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'building',
        'keywords'          => array('directory', 'business', 'listing'),
        'acf_block_version' => 3,
    ));
}
