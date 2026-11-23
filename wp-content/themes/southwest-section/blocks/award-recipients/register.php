<?php
/**
 * Block: Award Recipients.
 *
 * Awards from the synced MemberSuite tables, each with its recipients.
 * blocks/init.php picks this file up by name — register.php is the only
 * filename it loads.
 */
if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/fields.php';

add_action('acf/init', function () {
    if (!function_exists('acf_register_block_type')) {
        return;
    }

    acf_register_block_type([
        'name'            => 'award-recipients',
        'title'           => 'Award Recipients',
        'description'     => 'Awards and the people who have received them.',
        // Theme-root-relative: how ACF resolves render_template.
        'render_template' => 'blocks/award-recipients/render.php',
        'category'        => 'widgets',
        'icon'            => 'awards',
        'keywords'        => ['award', 'recipients', 'winners', 'membersuite'],
        'mode'            => 'preview',
        // Runs when the block is on the page, so DataTables is not shipped to
        // pages without a recipients table. inc/assets.php registers the handle.
        'enqueue_assets'  => function () {
            wp_enqueue_script('datatables');
        },
        'supports'        => [
            'align'  => false,
            'jsx'    => false,
            'anchor' => true,
        ],
    ]);
});
