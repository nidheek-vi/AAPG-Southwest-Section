<?php
/**
 * Block: Accordion — collapsible headings with content.
 */
if (!defined('ABSPATH')) {
    exit;
}

$kicker   = get_field('kicker');
$title    = get_field('title');
$description    = get_field('description');
$items    = get_field('items');

if (empty($items) || !is_array($items)) {
    return;
}

$block_id = !empty($block['anchor']) ? $block['anchor'] : 'accordion-' . wp_unique_id();
?>

<section class="section bg-gradient-to-br from-yellow-50 bg-yellow-50" id="<?php echo esc_attr($block_id); ?>" data-accordion>
    <div class="container">
        <?php if ($kicker) : ?>
            <div class="kicker"><?php echo esc_html($kicker); ?></div>
        <?php endif; ?>
        <?php if ($title) : ?>
            <div class="sub-title"><?php echo esc_html($title); ?></div>
        <?php endif; ?>
        <?php if ($description) : ?>
            <div class="pb-10 sub-text"><?php echo wp_kses_post($description); ?></div>
        <?php endif; ?>

        <div class="flex flex-col gap-3">
            <?php foreach ($items as $i => $item) :
                $uid     = $block_id . '-' . $i;
                ?>
                <div class="bg-white rounded-xl shadow-sm overflow-hidden" data-accordion-item>
                    <button type="button" id="<?php echo esc_attr($uid); ?>-head" class="w-full flex items-center justify-between gap-3 p-4 text-left cursor-pointer font-bold"
                        data-accordion-head aria-expanded="false" aria-controls="<?php echo esc_attr($uid); ?>-body">
                        <span>
                            <?php if (!empty($item['kicker'])) : ?>
                                <span class="kicker flex items-center gap-2"><?php echo esc_html($item['kicker']); ?></span>
                            <?php endif; ?>
                            <span class="block"><?php echo esc_html($item['heading'] ?? ''); ?></span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs transition duration-200" aria-hidden="true" data-accordion-icon></i>
                    </button>
                    <div id="<?php echo esc_attr($uid); ?>-body" class="px-4 pb-4 text-sm lg:text-base text-gray-800 hidden"
                        data-accordion-body role="region" aria-labelledby="<?php echo esc_attr($uid); ?>-head">
                        <?php echo wp_kses_post($item['content'] ?? ''); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
