<?php
if (function_exists('acf_register_block_type')) {
    acf_register_block_type(array(
        'name'              => 'accordion',
        'title'             => __('Accordion'),
        'description'       => __('Collapsible list of headings with content.'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'list-view',
        'keywords'          => array('accordion', 'faq', 'collapse', 'toggle'),
        'acf_block_version' => 3,
    ));
}
