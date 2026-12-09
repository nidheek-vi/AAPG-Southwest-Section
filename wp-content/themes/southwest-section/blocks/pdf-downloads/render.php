<?php
/**
 * Block: PDF Downloads — year-wise archive cards that open/download a file.
 */
if (!defined('ABSPATH')) {
    exit;
}

$title  = get_field('title');
$cols   = (string) get_field('cols');
$cols   = in_array($cols, ['2', '3', '4'], true) ? $cols : '3';
$groups = get_field('groups');

if (empty($groups) || !is_array($groups)) {
    return;
}

$col_classes = [
    '2' => 'grid-cols-1 sm:grid-cols-2',
    '3' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    '4' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
];
?>
<section class="section">
    <div class="container">
        <?php if ($title) : ?>
            <h2 class="sub-title pb-6"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php foreach ($groups as $group) :
            $files = $group['files'] ?? [];
            if (empty($files) || !is_array($files)) {
                continue;
            }
            ?>
            <div class="mb-10">
                <?php if (!empty($group['year'])) : ?>
                    <h3 class="ep-year-title mb-4"><?php echo esc_html($group['year']); ?></h3>
                <?php endif; ?>
                <ul class="list-none p-0 m-0 grid gap-3 <?php echo esc_attr($col_classes[$cols]); ?>">
                    <?php foreach ($files as $row) :
                        $file = $row['file'] ?? null;
                        if (empty($file['url'])) {
                            continue;
                        }
                        $ext = strtoupper(pathinfo($file['filename'] ?? $file['url'], PATHINFO_EXTENSION));
                        ?>
                        <li>
                            <a class="flex items-center gap-4 h-full p-4 bg-white rounded-md shadow-md hover:shadow-lg no-underline transition-all" href="<?php echo esc_url($file['url']); ?>" target="_blank" rel="noopener"
                                aria-label="<?php echo esc_attr(sprintf(__('Open %s'), $row['title'] ?? '')); ?>">
                                <span class="flex-none flex items-center justify-center w-10 h-10 rounded-md bg-yellow-50 text-yellow-700"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></span>
                                <span class="flex-1 min-w-0 flex flex-col">
                                    <div class="font-bold text-sm lg:text-base leading-tight text-blue-600 mb-1"><?php echo esc_html($row['title'] ?? ''); ?></div>
                                    <?php if (!empty($row['subtext'])) : ?>
                                        <span class="text-xs lg:text-sm text-gray-500"><?php echo esc_html($row['subtext']); ?></span>
                                    <?php endif; ?>
                                </span>
                                <?php if ($ext) : ?>
                                    <span class="flex-none text-xs font-bold text-yellow-700"><?php echo esc_html($ext); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>
