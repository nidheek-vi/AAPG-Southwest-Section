<?php
/**
 * Front-end asset enqueuing.
 *
 * Loads the main style.css, then auto-enqueues every stylesheet under
 * /assets/css and every script under /assets/js. File modification times are
 * used as cache-busting versions so changes are picked up without manual
 * version bumps.
 */

function vivansh_scripts()
{
    // Main style.css
    wp_enqueue_style(
        'vivansh-style',
        get_stylesheet_uri(),
        array(),
        filemtime(get_stylesheet_directory() . '/style.css')
    );

    // FontAwesome (lives outside /assets/css, so enqueue it explicitly)
    $fa = get_template_directory() . '/assets/fontawesome/css/all.min.css';
    if (file_exists($fa)) {
        wp_enqueue_style(
            'vivansh-fontawesome',
            get_template_directory_uri() . '/assets/fontawesome/css/all.min.css',
            array(),
            filemtime($fa)
        );
    }

    // Slick carousel (lives in a subfolder, so enqueue it explicitly)
    $slick_css = get_template_directory() . '/assets/css/slick/slick.css';
    $slick_theme_css = get_template_directory() . '/assets/css/slick/slick-theme.css';
    if (file_exists($slick_css)) {
        wp_enqueue_style('vivansh-slick', get_template_directory_uri() . '/assets/css/slick/slick.css', array(), filemtime($slick_css));
    }
    if (file_exists($slick_theme_css)) {
        wp_enqueue_style('vivansh-slick-theme', get_template_directory_uri() . '/assets/css/slick/slick-theme.css', array('vivansh-slick'), filemtime($slick_theme_css));
    }

    // CSS
    $css_files = glob(get_template_directory() . '/assets/css/*.css');
    if ($css_files) {
        foreach ($css_files as $css_file) {
            $handle = 'vivansh-' . basename($css_file, '.css');
            $src = get_template_directory_uri() . '/assets/css/' . basename($css_file);
            wp_enqueue_style($handle, $src, array(), filemtime($css_file), 'all');
        }
    }

    // DataTables — search, sorting and paging for the Award Recipients block.
    //
    // Registered, not enqueued: the glob below puts every theme script on every
    // page, and an 85KB library has no business riding along on pages with no
    // table. The block pulls it in itself through its enqueue_assets callback,
    // so it loads only where it is used. That means it can land in the footer
    // after the theme's own scripts, which is why award-recipients.js waits for
    // DOM ready and checks the library is there before touching it.
    wp_register_script(
        'datatables',
        'https://cdn.jsdelivr.net/npm/datatables.net@2.3.6/js/dataTables.min.js',
        array('jquery'),
        '2.3.6',
        true
    );

    // JS
    $js_files = glob(get_template_directory() . '/assets/js/*.js');
    if ($js_files) {
        foreach ($js_files as $js_file) {
            $handle = 'vivansh-' . basename($js_file, '.js');
            $src = get_template_directory_uri() . '/assets/js/' . basename($js_file);
            wp_enqueue_script($handle, $src, array('jquery'), filemtime($js_file), true);
        }
    }
}
add_action('wp_enqueue_scripts', 'vivansh_scripts');

