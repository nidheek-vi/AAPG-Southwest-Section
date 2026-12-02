<?php
$kicker          = get_field('kicker');
$title           = get_field('title');
$subtitle        = get_field('subtitle');
$tag             = get_field('tag') ?: 'eastern';
$count           = get_field('count') ?: 8;
$slides_to_show  = get_field('slides_to_show') ?: 4;
$autoplay        = get_field('autoplay');
$show_arrows     = get_field('show_arrows');
$show_indicators = get_field('show_indicators');
$button          = get_field('button');

$events    = aapg_recent_events_get_events($tag, $count);
$slider_id = 'recent-events-' . esc_attr($block['id']);

?>

<section class="section news-media-slider recent-news recent-events">
    <div class="container">
        <div class="text-center mx-auto max-w-3xl">
            <?php if ($kicker): ?>
                <div class="text-sm font-bold uppercase tracking-widest text-yellow-900 mb-3"><?php echo esc_html($kicker); ?></div>
            <?php endif; ?>
            <?php if ($title): ?>
                <h2 class="sub-title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            <?php if ($subtitle): ?>
                <p class="text-base md:text-lg text-gray-700 mb-10"><?php echo wp_kses_post($subtitle); ?></p>
            <?php endif; ?>
        </div>

        <?php if (empty($events)): ?>
            <div class="flex flex-col items-center text-center gap-4 py-12 px-6 bg-white rounded-xl border border-dashed border-gray-300 shadow-sm">
                <div class="flex items-center justify-center w-20 h-20 rounded-full bg-blue-50 text-blue-800 text-3xl">
                    <i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>
                </div>
                <h4 class="text-blue-800 text-xl lg:text-2xl m-0"><?php esc_html_e('No Events Found'); ?></h4>
                <p class="text-gray-500 max-w-md m-0"><?php esc_html_e('No upcoming events found in the Eastern Section. Please check back soon.'); ?></p>
            </div>
        <?php else: ?>

        <?php if ($show_arrows): ?>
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
            <?php foreach ($events as $event): ?>
                <?php
                $url  = $event['url'] ?? '';
                $name = $event['title'] ?? '';
                if (!$url || !$name) {
                    continue;
                }
                $image = $event['image'] ?? '';
                $type  = $event['type'] ?? '';
                $start = !empty($event['start']) ? strtotime($event['start']) : false;
                $end   = !empty($event['end']) ? strtotime($event['end']) : false;

                $range = '';
                if ($start) {
                    if ($end && $end !== $start) {
                        if (wp_date('Y-m', $start) === wp_date('Y-m', $end)) {
                            $range = wp_date('F j', $start) . '–' . wp_date('j, Y', $end);
                        } else {
                            $range = wp_date('M j, Y', $start) . ' – ' . wp_date('M j, Y', $end);
                        }
                    } else {
                        $range = wp_date('F j, Y', $start);
                    }
                }
                ?>
                <div class="h-full">
                <a class="news-media-slider__card rounded-xl border border-gray-200 shadow-md hover:shadow-xl transition-all duration-300 ease-in-out" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">
                    <div class="flex flex-col h-full">
                    <div class="news-media-slider__card-img shrink-0 bg-gray-50 transition-all">
                        <?php if ($image): ?>
                            <img class="w-full h-full object-cover" src="<?php echo esc_url($image); ?>" alt="" loading="lazy">
                        <?php else: ?>
                            <i class="fa-regular fa-calendar text-4xl text-gray-300" aria-hidden="true"></i>
                        <?php endif; ?>
                    </div>
                    <div class="news-media-slider__card-body flex flex-col flex-1 lg:p-5 p-3">
                        <div class="flex-1">
                        <?php if ($type): ?>
                            <div class="news-media-slider__kicker"><?php echo esc_html($type); ?></div>
                        <?php endif; ?>
                        <div class="text-blue-800 font-semibold lg:text-lg line-clamp-3 news-media-slider__card-title transition-all duration-300 ease-in-out"><?php echo esc_html($name); ?></div>
                        <?php if ($range): ?>
                            <time class="block text-gray-500 mt-3 text-sm" datetime="<?php echo esc_attr(wp_date('Y-m-d', $start)); ?>">
                                <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> <?php echo esc_html($range); ?>
                            </time>
                        <?php endif; ?>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-200">
                            <span class="inline-flex items-center gap-2 w-fit text-sm font-semibold text-blue-700 hover:text-yellow-900 transition-all">
                                <?php esc_html_e('View event'); ?>
                                <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                            </span>
                        </div>
                    </div>
                    </div>
                </a>
                </div>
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
