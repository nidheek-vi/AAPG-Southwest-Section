<?php
/**
 * Block: Event Photos — year wise album cards; clicking a card opens its gallery.
 */
if (!defined('ABSPATH')) {
    exit;
}

$kicker      = get_field('kicker');
$title       = get_field('title');
$description = get_field('description');
$albums      = get_field('albums');

if (empty($albums) || !is_array($albums)) {
    return;
}

// Group albums by year, newest year first. Each year row holds several album rows (album_data);
$years = array();
foreach ($albums as $year_row) {
    $year = trim((string) ($year_row['year'] ?? ''));
    $year = $year !== '' ? $year : __('Other');
    $rows = $year_row['album_data'] ?? array();
    if (empty($rows) || !is_array($rows)) {
        continue;
    }
    foreach ($rows as $album) {
        if (empty($album['images']) || !is_array($album['images'])) {
            continue;
        }
        $years[$year][] = $album;
    }
}
if (empty($years)) {
    return;
}
krsort($years, SORT_NATURAL);

$uid     = !empty($block['anchor']) ? $block['anchor'] : 'ep-' . wp_unique_id();
$tab_on  = 'bg-blue-700 text-white border-blue-700';
$tab_off = 'bg-white text-blue-800 border-gray-200 hover:bg-blue-100';
$first   = array_key_first($years);
?>

<section class="section bg-gradient-to-br from-yellow-50 bg-yellow-50" id="<?php echo esc_attr($uid); ?>" data-event-photos>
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

        <div data-tabs>
        <?php if (count($years) > 1) : ?>
            <div class="flex flex-wrap gap-2 mb-8" role="tablist" aria-label="<?php esc_attr_e('Photos by year'); ?>">
                <?php foreach (array_keys($years) as $year) :
                    $is_first = (string) $year === (string) $first;
                    $tab_id   = $uid . '-' . sanitize_title($year);
                    ?>
                    <button type="button" role="tab" id="<?php echo esc_attr($tab_id); ?>-tab" aria-controls="<?php echo esc_attr($tab_id); ?>"
                        aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr($tab_id); ?>"
                        data-on="<?php echo esc_attr($tab_on); ?>" data-off="<?php echo esc_attr($tab_off); ?>"
                        class="px-6 py-2 rounded-full border font-semibold cursor-pointer transition-all <?php echo esc_attr($is_first ? $tab_on : $tab_off); ?>"><?php echo esc_html($year); ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php foreach ($years as $year => $year_albums) : ?>
            <div class="ep-year <?php echo (string) $year === (string) $first ? '' : 'hidden'; ?>" id="<?php echo esc_attr($uid . '-' . sanitize_title($year)); ?>" role="tabpanel" data-tab-panel>
                <h2 class="ep-year-title"><?php echo esc_html($year); ?></h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($year_albums as $a => $album) :
                        $images = $album['images'];
                        $count  = count($images);
                        $cover  = reset($images);
                        $cover_url = $cover['sizes']['large'] ?? $cover['url'];
                        $album_title = $album['title'] ?? '';
                        $group = $uid . '-' . sanitize_title($year) . '-' . $a;
                        ?>
                        <article class="ep-card" data-ep-album>
                            <div class="ep-cover">
                                <img src="<?php echo esc_url($cover_url); ?>" alt="" loading="lazy">
                                <span class="ep-count"><i class="fa-solid fa-camera" aria-hidden="true"></i><?php echo esc_html($count); ?></span>
                            </div>
                            <div class="ep-body">
                                <h3 class="ep-title">
                                    <button type="button" class="ep-open" data-ep-open="<?php echo esc_attr($group); ?>"
                                        aria-label="<?php echo esc_attr(sprintf(__('View %1$d photos: %2$s'), $count, $album_title)); ?>"><?php echo esc_html($album_title); ?></button>
                                </h3>
                                <?php if (!empty($album['description'])) : ?>
                                    <div class="ep-desc" data-ep-desc><?php echo wp_kses_post($album['description']); ?></div>
                                    <button type="button" class="ep-more" data-ep-more hidden aria-expanded="false"
                                        data-more="<?php esc_attr_e('Read more'); ?>" data-less="<?php esc_attr_e('Show less'); ?>"><?php esc_html_e('Read more'); ?></button>
                                <?php endif; ?>
                                <span class="ep-link"><?php esc_html_e('View photos'); ?> <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></span>
                            </div>

                            <?php /* Photo list for the gallery — plain links, nothing loads until opened. */ ?>
                            <div hidden data-ep-photos="<?php echo esc_attr($group); ?>" data-title="<?php echo esc_attr($album_title); ?>">
                                <?php foreach ($images as $img) : ?>
                                    <a href="<?php echo esc_url($img['url']); ?>" data-alt="<?php echo esc_attr($img['alt'] ?: $album_title); ?>"
                                        data-caption="<?php echo esc_attr($img['caption'] ?? ''); ?>"><?php echo esc_html($img['title'] ?? ''); ?></a>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>

        <div class="ep-lightbox hidden" data-ep-lightbox role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Photo gallery'); ?>">
            <div class="ep-lb-title" data-ep-lbtitle></div>
            <button type="button" class="ep-lb-btn ep-lb-close" data-ep-close aria-label="<?php esc_attr_e('Close'); ?>"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
            <button type="button" class="ep-lb-btn ep-lb-prev" data-ep-prev aria-label="<?php esc_attr_e('Previous photo'); ?>"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
            <figure class="ep-lb-figure">
                <img src="" alt="" data-ep-img>
                <figcaption data-ep-caption></figcaption>
            </figure>
            <button type="button" class="ep-lb-btn ep-lb-next" data-ep-next aria-label="<?php esc_attr_e('Next photo'); ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
            <div class="ep-lb-count" data-ep-count></div>
        </div>
    </div>
</section>
