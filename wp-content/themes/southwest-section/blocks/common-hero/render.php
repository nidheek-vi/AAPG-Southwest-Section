<?php
$title = get_field('title');
$kicker = get_field('kicker');
$description = get_field('description');
$bg_image = get_field('bg_image');
$bg_video = get_field('bg_video');
$bg_color = get_field('bg_color');
$bg_overlay = get_field('bg_overlay');
$full_banner = get_field('full_banner');
$image_size = get_field('image_size');
$image = get_field('image');
$center_text = get_field('center_text');
$image_position = get_field('image_position');
$button = get_field('button');
$text_color = get_field('text_color');
// Layout logic
$image_position = $image_position ?: 'Right';
$image_order = ($image_position === 'Right') ? 'lg:order-2' : 'lg:order-1';
$content_order = ($image_position === 'Right') ? 'lg:order-1' : 'lg:order-2';
$has_image = !empty($image);
$col_class = $has_image ? 'lg:w-1/2' : 'w-full';
$bg_style = '';
$styles = [];
if (!empty($bg_image)) {
    $styles[] = 'background-image: url(' . esc_url($bg_image['url']) . ')';
}
if (!empty($bg_color)) {
    $styles[] = 'background-color: ' . esc_attr($bg_color);
}
if (!empty($styles)) {
    $bg_style = 'style="' . implode('; ', $styles) . '"';
}
?>

<section
    class="section overflow-hidden left-img-hero <?php echo esc_attr($bg_overlay ? 'bg-overlay' : ''); ?> <?php echo esc_attr($full_banner ? 'full-banner' : ''); ?> <?php echo esc_attr(!empty($bg_image) ? 'has-bg-image' : ''); ?>"
    <?php echo $bg_style; ?>>
    <?php if ($bg_video): ?>
        <div class="absolute top-0 left-0 w-full h-full">
            <video class="w-full h-full object-cover" controlsList="nodownload" autoplay loop muted
                src="<?php echo esc_url($bg_video['url']); ?>" title="<?php echo esc_attr($bg_video['title']); ?>">
            </video>
        </div>
    <?php endif; ?>
    <div class="container relative z-30">
        <div class="flex items-center flex-col lg:flex-row gap-5">
            <!-- Image Column (Only if image exists) -->
            <?php if ($has_image): ?>
                <div class="w-full lg:w-1/2 text-center <?php echo esc_attr($image_order); ?>">
                    <img alt="<?php echo esc_attr($image['alt']); ?>" class="mx-auto rounded-lg max-w-full h-auto object-contain <?php echo esc_attr($image_size ? 'aspect-1' : 'max-h-60vh'); ?>"
                        src="<?php echo esc_url($image['url']); ?>" title="<?php echo esc_attr($image['title']); ?>">
                </div>
            <?php endif; ?>

            <!-- Content Column -->
            <div
                class="w-full <?php echo esc_attr($col_class); ?> <?php echo esc_attr($col_class . ' ' . $content_order); ?> <?php echo esc_attr($center_text ? 'text-center' : 'text-left'); ?> <?php echo esc_attr($text_color ? 'text-white' : ''); ?>">
                <div>
                    <?php if ($kicker): ?>
                        <div class="kicker"><?php echo esc_html($kicker); ?></div>
                    <?php endif; ?>
                    <?php if ($title): ?>
                        <?php if ($full_banner): ?>
                            <h1 class="text-shadow mb-5 lg:mb-10 main-title"><?php echo esc_html($title); ?></h1>
                        <?php else: ?>
                            <h2 class="mb-5 lg:mb-10 event-title"><?php echo esc_html($title); ?></h2>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if ($description): ?>
                        <?php if ($full_banner): ?>
                            <div class="text-lg md:text-xl font-medium max-w-6xl mb-5 <?php echo esc_attr($center_text ? 'text-center mx-auto' : 'text-left'); ?>">
                                <?php echo wp_kses_post($description); ?>
                            </div>
                        <?php else: ?>
                            <div class="text-base md:text-lg max-w-6xl mb-5 <?php echo esc_attr($center_text ? 'text-center mx-auto' : 'text-left'); ?>">
                                <?php echo wp_kses_post($description); ?>
                            </div>
                        <?php endif; ?>

                    <?php endif; ?>
                    <?php if (!empty($button) && is_array($button)): ?>
                        <div class="flex flex-wrap gap-2 mr-1 mt-7 <?php echo esc_attr($center_text ? 'justify-center' : ''); ?>">
                        <?php foreach ($button as $btn): ?>
                            <?php
                            $link = is_array($btn) && !empty($btn['button']) && is_array($btn['button']) ? $btn['button'] : null;
                            if (!$link || empty($link['url'])) continue;
                            ?>
                            <a class="btn btn-primary" href="<?php echo esc_url($link['url']); ?>"
                                target="<?php echo esc_attr(!empty($link['target']) ? $link['target'] : '_self'); ?>">
                                <?php echo esc_html($link['title'] ?? ''); ?>
                                <?php if (!empty($btn['btn_icon'])): ?>
                                    <i class="fa-solid fa-arrow-up-right text-base ml-1" aria-hidden="true"></i>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
