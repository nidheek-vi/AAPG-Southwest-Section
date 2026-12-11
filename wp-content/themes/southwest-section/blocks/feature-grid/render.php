<?php
$kicker = get_field('kicker');
$title = get_field('title');
$row_layout = get_field('row_layout');
$description = get_field('description');
$button = get_field('button');
$cards = get_field('cards');
$grid_columns = get_field('grid_columns');
$bg_color = get_field('bg_color');
$hide_card_shadow = get_field('hide_card_shadow');
$show_readmore = get_field('show_readmore');
$has_cards = !empty($cards);

$grid_col_classes = array(
    '1' => 'grid-cols-1',
    '2' => 'grid-cols-1 sm:grid-cols-2',
    '3' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    '4' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
    '5' => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5',
);
$grid_col_class = $grid_col_classes[$grid_columns] ?? $grid_col_classes['2'];

$section_style = !empty($bg_color) ? 'style="background-color: ' . esc_attr($bg_color) . '"' : '';
?>

<section class="section hero-feature-grid" <?php echo $section_style; ?>>
    <div class="container">
        <div class="flex flex-col gap-8 lg:gap-16 <?php echo esc_attr($row_layout ? '' : 'lg:flex-row'); ?>">
            <!-- Content Column -->
            <div class="w-full <?php echo esc_attr($row_layout ? '' : 'lg:w-1/2'); ?>">
                <?php if ($kicker): ?>
                    <div class="kicker"><?php echo esc_html($kicker); ?></div>
                <?php endif; ?>
                <?php if ($title): ?>
                    <h2 class="mb-5 sub-title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if ($description): ?>
                    <div class="text-base md:text-lg text-gray-800 mb-5">
                        <?php echo wp_kses_post($description); ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($button) && is_array($button)): ?>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($button as $btn): ?>
                            <?php
                            $link = is_array($btn) && !empty($btn['button']) && is_array($btn['button']) ? $btn['button'] : null;
                            if (!$link || empty($link['url'])) continue;
                            ?>
                            <a class="btn btn-secondary mr-1 mt-2" href="<?php echo esc_url($link['url']); ?>"
                                target="<?php echo esc_attr(!empty($link['target']) ? $link['target'] : '_self'); ?>">
                                <?php echo esc_html($link['title'] ?? ''); ?>
                                <?php if (!empty($btn['btn_icon'])): ?>
                                    <i class="fa-solid fa-arrow-right text-base ml-1" aria-hidden="true"></i>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cards Grid Column -->
            <?php if ($has_cards): ?>
                <div class="w-full <?php echo esc_attr($row_layout ? '' : 'lg:w-1/2'); ?>">
                    <div class="grid <?php echo esc_attr($grid_col_class); ?> gap-4 sm:gap-6">
                        <?php foreach ($cards as $card): ?>
                            <div class="<?php echo $hide_card_shadow ? "" : "bg-white border border-gray-200 rounded-2xl shadow-sm p-3 md:p-6 hover:bg-gray-50 transition-all flex flex-col"; ?>">
                                <?php if (!empty($card['image'])): ?>
                                    <div class="bg-gray-100 flex items-center justify-center h-64 mb-4 overflow-hidden rounded-lg w-full" style="aspect-ratio: 16 / 9;">
                                        <?php echo wp_get_attachment_image($card['image'], 'medium_large', false, array('class' => 'max-w-full max-h-full object-contain')); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($card['icon'])): ?>
                                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 text-xl mb-4">
                                        <i class="<?php echo esc_attr($card['icon']); ?>" aria-hidden="true"></i>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($card['kicker'])): ?>
                                    <div class="w-fit bg-yellow-50 text-yellow-600 text-xs px-2 py-0.5 rounded-full font-bold mb-1"><?php echo esc_html($card['kicker']); ?></div>
                                <?php endif; ?>
                                <?php if (!empty($card['title'])): ?>
                                    <div class="font-semibold text-lg lg:text-xl mb-4"><?php echo esc_html($card['title']); ?></div>
                                <?php endif; ?>
                                <?php if (!empty($card['description'])): ?>
                                    <div class="<?php echo $show_readmore ? 'readmore-wrap' : ''; ?>">
                                        <div class="text-base text-gray-500 <?php echo $show_readmore ? 'readmore-content' : ''; ?>"><?php echo wp_kses_post($card['description']); ?></div>
                                        <?php if ($show_readmore): ?>
                                            <button type="button" class="readmore-toggle text-sm" aria-expanded="false" hidden
                                                data-more="<?php esc_attr_e('Read more', 'southwest-section'); ?>"
                                                data-less="<?php esc_attr_e('Read less', 'southwest-section'); ?>">
                                                <?php esc_html_e('Read more', 'southwest-section'); ?>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($card['link']['url'])): ?>
                                    <div class="mt-auto">
                                        <a class="btn btn-secondary w-fit mt-4" href="<?php echo esc_url($card['link']['url']); ?>"
                                            target="<?php echo esc_attr(!empty($card['link']['target']) ? $card['link']['target'] : '_self'); ?>"
                                            <?php echo (($card['link']['target'] ?? '') === '_blank') ? 'rel="noopener noreferrer"' : ''; ?>>
                                            <?php echo esc_html($card['link']['title'] ?? ''); ?>
                                            <?php if (!empty($card['link_icon'])): ?>
                                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
