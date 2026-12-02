<?php
// Theme setup
function aapg_es_setup()
{
    add_theme_support('title-tag');          // Dynamic title
    add_theme_support('post-thumbnails');    // Featured images
    add_theme_support('custom-logo');        // Optional logo
    add_theme_support('html5', array('search-form', 'comment-form', 'gallery', 'caption'));
}

add_action('after_setup_theme', 'aapg_es_setup');

require get_template_directory() . '/inc/assets.php';

require get_template_directory() . '/blocks/init.php';

require get_template_directory() . '/cpts/init.php';
