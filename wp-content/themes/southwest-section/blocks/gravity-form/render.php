<?php
$title       = get_field('title');
$description = get_field('description');
$shortcode   = get_field('shortcode');
?>

<section class="section gravity-form-block">
    <div class="container">
        <div class="max-w-4xl mx-auto">
            <?php if ($title): ?>
                <h2 class="mb-5 sub-title text-center"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            <?php if ($description): ?>
                <div class="text-base md:text-lg text-gray-800 mb-8 text-center">
                    <?php echo wp_kses_post($description); ?>
                </div>
            <?php endif; ?>
            <?php if ($shortcode): ?>
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-4 md:p-8">
                    <?php echo do_shortcode(wp_kses_post($shortcode)); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
