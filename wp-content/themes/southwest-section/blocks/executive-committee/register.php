<?php
/**
 * Block: Executive Committee.
 *
 * Current members of one MemberSuite committee as a card grid: photo, name,
 * affiliation. blocks/init.php picks this file up by name.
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
        'name'            => 'executive-committee',
        'title'           => 'Executive Committee',
        'description'     => 'Members of a committee as a grid of cards.',
        'render_template' => 'blocks/executive-committee/render.php',
        'category'        => 'widgets',
        'icon'            => 'groups',
        'keywords'        => ['committee', 'executive', 'members', 'board', 'membersuite'],
        'mode'            => 'preview',
        'supports'        => [
            'align'  => false,
            'jsx'    => false,
            'anchor' => true,
        ],
    ]);
});
