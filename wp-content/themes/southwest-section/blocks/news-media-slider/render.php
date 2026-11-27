<?php
$title = get_field('title');
$subtitle = get_field('subtitle');
$slides = get_field('slides');
$button = get_field('button');
$autoplay = get_field('autoplay');
$slides_to_show = get_field('slides_to_show') ?: 4;
$show_arrows = get_field('show_arrows');
$show_indicators = get_field('show_indicators');

$has_slides = !empty($slides);
$slider_id = 'news-media-slider-' . esc_attr($block['id']);
?>

<section class="section news-media-slider">
    <div class="container">
        <div class="flex items-start justify-between gap-4">
            <div class="text-center mx-auto max-w-3xl">
                <?php if ($title): ?>
                    <h2 class="sub-title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if ($subtitle): ?>
                    <p class="text-base md:text-lg text-gray-700 mb-10"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($has_slides): ?>
            <?php if ($show_arrows && $has_slides): ?>
                <div class="news-media-slider__nav flex gap-3 shrink-0 justify-end">
                    <button type="button" class="news-media-slider__prev" data-target="<?php echo esc_attr($slider_id); ?>" aria-label="<?php esc_attr_e('Previous'); ?>">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="news-media-slider__next" data-target="<?php echo esc_attr($slider_id); ?>" aria-label="<?php esc_attr_e('Next'); ?>">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            <?php endif; ?>
            <div id="<?php echo esc_attr($slider_id); ?>" class="news-media-slider__track mt-7"
                data-autoplay="<?php echo esc_attr($autoplay ? 'true' : 'false'); ?>"
                data-slides-to-show="<?php echo esc_attr($slides_to_show); ?>"
                data-arrows="<?php echo esc_attr($show_arrows ? 'true' : 'false'); ?>"
                data-dots="<?php echo esc_attr($show_indicators ? 'true' : 'false'); ?>">
                <?php foreach ($slides as $slide): ?>
                    <?php
                    $image = $slide['image'] ?? null;
                    $category = $slide['category'] ?? '';
                    $slide_title = $slide['title'] ?? '';
                    $slide_description = $slide['description'] ?? '';
                    $link = !empty($slide['link']) && is_array($slide['link']) ? $slide['link'] : null;
                    $has_link = $link && !empty($link['url']);
                    $card_tag = $has_link ? 'a' : 'div';
                    ?>
                    <<?php echo $card_tag; ?> class="news-media-slider__card bg-white shadow-lg"
                        <?php if ($has_link): ?>
                            href="<?php echo esc_url($link['url']); ?>"
                            target="<?php echo esc_attr(!empty($link['target']) ? $link['target'] : '_self'); ?>"
                        <?php endif; ?>>
                        <?php if ($image): ?>
                            <div class="news-media-slider__card-img bg-gray-50 hover:bg-gray-100 transition-all duration-300 ease-in-out">
                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                            </div>
                        <?php endif; ?>
                        <?php if ($category || $slide_title): ?>
                            <div class="news-media-slider__card-body lg:p-5 p-3">
                                <?php if ($category): ?>
                                    <div class="news-media-slider__kicker"><?php echo esc_html($category); ?></div>
                                <?php endif; ?>
                                <?php if ($slide_title): ?>
                                    <div class="text-blue-700 font-semibold lg:text-lg news-media-slider__card-title transition-all duration-300 ease-in-out"><?php echo esc_html($slide_title); ?></div>
                                <?php endif; ?>
                                <?php if ($slide_description): ?>
                                    <div class="text-gray-700 mt-1 text-sm"><?php echo wp_kses_post($slide_description); ?></div>
                                <?php endif; ?>

                            </div>
                        <?php endif; ?>
                    </<?php echo $card_tag; ?>>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($button) && is_array($button) && !empty($button['url'])): ?>
            <div class="text-center mt-10">
                <a class="btn btn-secondary" href="<?php echo esc_url($button['url']); ?>"
                    target="<?php echo esc_attr(!empty($button['target']) ? $button['target'] : '_self'); ?>">
                    <?php echo esc_html($button['title'] ?? ''); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
