<?php
/**
 * Admin block placeholder.
 *
 * Provides a reusable placeholder for ACF blocks rendered in the editor.
 * Block render templates can call vivansh_block_placeholder() while
 * $is_preview is true and the block has no content yet, so the editor shows
 * a labelled box instead of empty markup.
 */

if (!function_exists('vivansh_block_placeholder')) {
    /**
     * Render an editor placeholder for an empty block.
     *
     * @param string $title Human-readable block name.
     * @param string $note  Optional hint shown under the title.
     */
    function vivansh_block_placeholder($title, $note = '')
    {
        printf(
            '<div class="block-placeholder" style="padding:1.5rem;border:1px dashed #c3c4c7;background:#f6f7f7;color:#50575e;text-align:center;border-radius:4px;">'
                . '<strong>%s</strong>%s'
                . '</div>',
            esc_html($title),
            $note !== '' ? '<br><span style="font-size:.875em;">' . esc_html($note) . '</span>' : ''
        );
    }
}