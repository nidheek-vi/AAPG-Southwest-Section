<?php
if (function_exists('acf_register_block_type')) {
    acf_register_block_type(array(
        'name'              => 'event-photos',
        'title'             => __('Event Photos'),
        'description'       => __('Photo albums grouped year wise on a single page, with a lightbox viewer.'),
        'render_template'   => __DIR__ . '/render.php',
        'category'          => 'layout',
        'icon'              => 'format-gallery',
        'keywords'          => array('photos', 'gallery', 'album', 'event', 'year'),
        'acf_block_version' => 3,
    ));
}
