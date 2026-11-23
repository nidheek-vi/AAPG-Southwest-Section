<?php
/**
 * Auto-load ACF block registration.
 *
 * Each block lives in its own folder under /blocks and ships a register.php
 * (registration) and a render.php (markup). This recursively requires every
 * register.php found.
 *
 * Loaded synchronously (not on acf/init) so block files can themselves hook
 * add_action('acf/init', …).
 */

require_once get_template_directory() . '/inc/custom/admin-placeholder.php';

if (!function_exists('acf_register_block_type')) {
    return;
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(__DIR__, RecursiveDirectoryIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getFilename() !== 'register.php') {
        continue;
    }
    require_once $file->getPathname();
}
