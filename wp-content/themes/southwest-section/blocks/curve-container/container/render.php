<?php
/**
 * Curve Container Block Template.
 *
 * @param array $block The block settings and attributes.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'curve-container-' . $block['id'];
if (!empty($block['anchor'])) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'curve-container';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $className .= ' align' . $block['align'];
}

// Get fields
$section_id = get_field('section_id');
$bg_image = get_field('bg_image');
$background_color = get_field('background_color');
$mask_curve = get_field('mask_curve');
$bg_overlay = get_field('bg_overlay');
$show_breadcrumb = get_field('show_breadcrumb');
$title = get_field('title');
$description = get_field('description');
$bg_color = $background_color ? $background_color : '#FFFFFF';

$mask_classes = '';
if ($mask_curve && $mask_curve !== 'none') {
    $mask_classes = 'mask-curve ' . esc_attr($mask_curve);
}
$section_style = '';
if ($bg_color) {
    $section_style .= 'background-color:' . esc_attr($bg_color) . ';';
}
if ($bg_image && !empty($bg_image['url'])) {
    $section_style .= 'background-image:url(' . esc_url($bg_image['url']) . ');';
    $section_style .= 'background-size:cover;';
    $section_style .= 'background-position:center;';
    $section_style .= 'background-repeat:no-repeat;';
}
?>
<section class="section z-3 <?php echo esc_attr($bg_overlay ? 'bg-overlay' : ''); ?> <?php echo $mask_classes; ?> <?php echo esc_attr($className); ?>"
    style="<?php echo esc_attr($section_style); ?>" id="<?php echo esc_attr($section_id); ?>">
    <?php if ($show_breadcrumb): ?>
        <?php get_template_part('template-parts/breadcrumb'); ?>
    <?php endif; ?>
    <?php if ($title || $description): ?>
        <div class="section">
            <div class="container">
                <?php if ($title): ?>
                    <h2 class="section-title mt-0"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>

                <?php if ($description): ?>
                    <div class="section-description">
                        <?php echo wp_kses_post($description); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    <?php echo '<InnerBlocks />'; ?>
</section>