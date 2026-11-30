<?php
if (function_exists('acf_register_block_type')) {
    acf_register_block_type(array(
        'name'              => 'member-societies',
        'title'             => __('Member Societies'),
        'description'       => __('Society tabs (left) with hero, about and officers per society.'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'groups',
        'keywords'          => array('society', 'member', 'tabs', 'officers'),
        'acf_block_version' => 3,
    ));
}
