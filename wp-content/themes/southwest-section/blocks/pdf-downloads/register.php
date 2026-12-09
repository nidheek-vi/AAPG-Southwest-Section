<?php
/**
 * Block: PDF Downloads — year-wise archive of downloadable files.
 * Fields live in acf-json/group_6e1a4c7b2d900.json.
 */
if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_register_block_type')) {
        return;
    }

    acf_register_block_type([
        'name'              => 'pdf-downloads',
        'title'             => __('PDF Downloads'),
        'description'       => __('Archive of downloadable files (PDF etc.) grouped by year, in 2, 3 or 4 columns.'),
        'render_template'   => 'blocks/pdf-downloads/render.php',
        'category'          => 'layout',
        'icon'              => 'media-document',
        'keywords'          => ['pdf', 'download', 'file', 'archive', 'document', 'notes'],
        'acf_block_version' => 3,
        'supports'          => ['anchor' => true],
    ]);
});
