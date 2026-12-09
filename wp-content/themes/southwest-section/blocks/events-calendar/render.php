<?php
require_once get_template_directory() . '/cpt-templates/events/event-helpers.php';

$kicker = get_field('kicker');
$title = get_field('title');
$description = get_field('description');
$only_calendar = get_field('only_calendar_events');
$only_calendar = ($only_calendar === null || $only_calendar === '') ? true : (bool) $only_calendar;
$list_view = (bool) get_field('list_view');
$empty_message = get_field('empty_message') ?: 'No events to display.';

$events_query = new WP_Query(array(
    'post_type'      => 'events',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'no_found_rows'  => true,
));

$today = new DateTime('today', wp_timezone());
$current_year = (int) $today->format('Y');
$years = array();
$undated = array();

foreach ($events_query->posts as $event_post) {
    $event_dates = get_field('event_dates', $event_post->ID);

    if ($only_calendar && empty($event_dates['display_in_calendar'])) {
        continue;
    }

    // Events that have already finished are not listed.
    if (vivansh_is_event_past($event_dates)) {
        continue;
    }

    $start = vivansh_parse_event_date($event_dates['event_start_date'] ?? '');

    $venue = get_field('event_venue', $event_post->ID);
    $location_name = $venue['venue_name'] ?? '';

    $event_end = vivansh_parse_event_date($event_dates['event_end_date'] ?? '');
    $event_type = get_field('event_type', $event_post->ID);
    $registration = vivansh_process_event_action(
        vivansh_get_event_action(get_field('actions', $event_post->ID), 'registration'),
        $event_dates
    );

    // Status chip: live now / starts soon / days away.
    $status = '';
    if ($start) {
        $days_to_start = (int) $today->diff((clone $start)->setTime(0, 0))->format('%r%a');
        if ($days_to_start <= 0) {
            $status = __('Happening now');
        } elseif ($days_to_start === 1) {
            $status = __('Starts tomorrow');
        } elseif ($days_to_start <= 60) {
            $status = sprintf(__('In %d days'), $days_to_start);
        }
    }

    $item = array(
        'post'      => $event_post,
        'start'     => $start,
        'end'       => $event_end,
        'range'     => vivansh_format_event_date_range($event_dates),
        'location'  => $location_name,
        'city'      => trim(($venue['city'] ?? '') . (!empty($venue['state']) ? ', ' . $venue['state'] : ''), ', '),
        'mode'      => $event_type['event'] ?? '',
        'subtitle'  => wp_strip_all_tags((string) get_field('event_subtitle', $event_post->ID)),
        'image'     => get_the_post_thumbnail_url($event_post, 'large'),
        'reg_open'  => !empty($registration) && empty($registration['is_expired']) && !empty($registration['cta_text']),
        'status'    => $status,
    );

    if (!$start) {
        $undated[] = $item;
        continue;
    }

    // An event still running that started in an earlier year sits under the current year.
    $year = max($current_year, (int) $start->format('Y'));
    $years[$year][(int) $start->format('n')][] = $item;
}

// Current year first, then each following year in ascending order (2026, 2027, 2028 …).
ksort($years);
foreach ($years as &$months) {
    ksort($months);
    foreach ($months as &$month_events) {
        usort($month_events, function ($a, $b) {
            return $a['start'] <=> $b['start'];
        });
    }
    unset($month_events);
}
unset($months);

$has_events = !empty($years) || !empty($undated);
$uid = 'ec-' . wp_unique_id();
$list_class = $list_view ? 'flex flex-col gap-6' : 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6';

/**
 * Render a single event row.
 */
$render_event = function ($event) use ($list_view) {
    $post = $event['post'];
    $start = $event['start'];
    $place = $event['city'] ?: $event['location'];
    if ($list_view) {
        ?>
    <a href="<?php echo esc_url(get_permalink($post)); ?>" target="_blank" class="flex flex-col sm:flex-row bg-white border border-gray-200 rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300">
        <div class="relative h-48 lg:h-54 sm:w-64 lg:w-72 bg-blue-700 shrink-0 flex justify-center items-center">
            <?php if ($event['image']): ?>
                <img class="max-w-full max-h-full object-contain sm:absolute sm:inset-0" src="<?php echo esc_url($event['image']); ?>" alt="" loading="lazy">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-blue-400 text-6xl sm:absolute sm:inset-0">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                </div>
            <?php endif; ?>
            <?php if ($start): ?>
                <div class="absolute top-3 left-3 flex flex-col items-center justify-center w-14 py-1 rounded-lg bg-white text-blue-700 leading-none shadow-md" aria-hidden="true">
                    <span class="text-2xl font-bold"><?php echo esc_html($start->format('j')); ?></span>
                    <span class="text-xs font-semibold uppercase text-yellow-600"><?php echo esc_html($start->format('M')); ?></span>
                </div>
            <?php endif; ?>
        </div>
        <div class="flex flex-col flex-1 p-5">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <?php if ($event['status']): ?>
                    <span class="px-3 py-1 rounded-full bg-yellow-600 text-white text-xs font-semibold"><?php echo esc_html($event['status']); ?></span>
                <?php endif; ?>
                <?php if ($event['mode']): ?>
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-semibold uppercase">
                        <i class="fa-solid <?php echo $event['mode'] === 'Virtual Event' ? 'fa-video' : 'fa-users'; ?> mr-1" aria-hidden="true"></i><?php echo esc_html($event['mode']); ?>
                    </span>
                <?php endif; ?>
                <?php if ($event['reg_open']): ?>
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold uppercase">
                        <i class="fa-solid fa-circle-check mr-1" aria-hidden="true"></i><?php esc_html_e('Registration open'); ?>
                    </span>
                <?php endif; ?>
            </div>
            <h4 class="text-blue-800 text-xl font-semibold mt-0 mb-2"><?php echo esc_html(get_the_title($post)); ?></h4>
            <?php if ($event['subtitle']): ?>
                <p class="text-gray-600 text-sm mt-0 mb-4 line-clamp-3"><?php echo esc_html($event['subtitle']); ?></p>
            <?php endif; ?>
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-700 mt-auto">
                <?php if ($event['range']): ?>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-calendar-days text-yellow-600" aria-hidden="true"></i><?php echo esc_html($event['range']); ?></span>
                <?php endif; ?>
                <?php if ($place): ?>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-location-dot text-yellow-600" aria-hidden="true"></i><?php echo esc_html($place); ?></span>
                <?php endif; ?>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-200">
                <span class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700">
                    <?php esc_html_e('View details'); ?>
                    <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                </span>
            </div>
        </div>
    </a>
        <?php
        return;
    }
    ?>
    <a href="<?php echo esc_url(get_permalink($post)); ?>" target="_blank" class="flex flex-col h-full bg-white border border-gray-200 rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300">
        <div class="relative h-48 lg:h-56 bg-blue-700 shrink-0 flex justify-center items-center">
            <?php if ($event['image']): ?>
                <img class="max-w-full max-h-full object-contain" src="<?php echo esc_url($event['image']); ?>" alt="" loading="lazy">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-blue-400 text-6xl">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                </div>
            <?php endif; ?>
            <?php if ($start): ?>
                <div class="absolute top-3 left-3 flex flex-col items-center justify-center w-14 py-1 rounded-lg bg-white text-blue-700 leading-none shadow-md" aria-hidden="true">
                    <span class="text-2xl font-bold"><?php echo esc_html($start->format('j')); ?></span>
                    <span class="text-xs font-semibold uppercase text-yellow-600"><?php echo esc_html($start->format('M')); ?></span>
                </div>
            <?php endif; ?>
            <?php if ($event['status']): ?>
                <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-yellow-600 text-white text-xs font-semibold"><?php echo esc_html($event['status']); ?></span>
            <?php endif; ?>
        </div>
        <div class="flex flex-col flex-1 p-5">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <?php if ($event['mode']): ?>
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-semibold uppercase">
                        <i class="fa-solid <?php echo $event['mode'] === 'Virtual Event' ? 'fa-video' : 'fa-users'; ?> mr-1" aria-hidden="true"></i><?php echo esc_html($event['mode']); ?>
                    </span>
                <?php endif; ?>
                <?php if ($event['reg_open']): ?>
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold uppercase">
                        <i class="fa-solid fa-circle-check mr-1" aria-hidden="true"></i><?php esc_html_e('Registration open'); ?>
                    </span>
                <?php endif; ?>
            </div>
            <h4 class="text-blue-800 text-xl font-semibold mt-0 mb-2"><?php echo esc_html(get_the_title($post)); ?></h4>
            <?php if ($event['subtitle']): ?>
                <p class="text-gray-600 text-sm mt-0 mb-4 line-clamp-3"><?php echo esc_html($event['subtitle']); ?></p>
            <?php endif; ?>
            <div class="flex flex-col gap-2 text-sm text-gray-700 mt-auto">
                <?php if ($event['range']): ?>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-calendar-days text-yellow-600" aria-hidden="true"></i><?php echo esc_html($event['range']); ?></span>
                <?php endif; ?>
                <?php if ($place): ?>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-location-dot text-yellow-600" aria-hidden="true"></i><?php echo esc_html($place); ?></span>
                <?php endif; ?>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-200">
                <span class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700">
                    <?php esc_html_e('View details'); ?>
                    <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                </span>
            </div>
        </div>
    </a>
    <?php
};
?>

<section class="section">
    <div class="container">
        <?php if ($kicker || $title || $description): ?>
            <div class="mb-8 lg:mb-12">
                <?php if ($kicker): ?>
                    <div class="kicker"><?php echo esc_html($kicker); ?></div>
                <?php endif; ?>
                <?php if ($title): ?>
                    <h2 class="sub-title mb-2"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if ($description): ?>
                    <div class="text-base md:text-lg text-gray-800"><?php echo wp_kses_post($description); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!$has_events): ?>
            <div class="flex flex-col items-center text-center gap-4 p-6 bg-white rounded-xl border border-dashed border-gray-300 shadow-sm">
                <div class="flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-blue-700 text-2xl">
                    <i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>
                </div>
                <h4 class="text-blue-800 text-xl lg:text-2xl font-semibold m-0"><?php esc_html_e('No Upcoming Events'); ?></h4>
                <p class="text-gray-500 max-w-md m-0"><?php echo esc_html($empty_message); ?></p>
            </div>
        <?php else: ?>
            <?php
            // One tab per year (plus "date to be announced"); the first tab is open.
            $tabs = array();
            foreach (array_keys($years) as $year) {
                $tabs[] = array('id' => "$uid-$year", 'label' => (string) $year);
            }
            if (!empty($undated)) {
                $tabs[] = array('id' => "$uid-tba", 'label' => __('To be announced'));
            }
            $tab_on = 'bg-blue-700 text-white border-blue-700';
            $tab_off = 'bg-white text-blue-800 border-gray-200 hover:bg-blue-100';
            ?>
            <div data-tabs>
                <?php if (count($tabs) > 1): ?>
                    <div class="flex flex-wrap gap-2 mb-8" role="tablist" aria-label="<?php esc_attr_e('Events by year'); ?>">
                        <?php foreach ($tabs as $i => $tab): ?>
                            <button type="button" role="tab" id="<?php echo esc_attr($tab['id']); ?>-tab" aria-controls="<?php echo esc_attr($tab['id']); ?>"
                                aria-selected="<?php echo $i ? 'false' : 'true'; ?>" data-tab="<?php echo esc_attr($tab['id']); ?>"
                                data-on="<?php echo esc_attr($tab_on); ?>" data-off="<?php echo esc_attr($tab_off); ?>"
                                class="px-6 py-2 rounded-full border font-semibold cursor-pointer transition-all <?php echo esc_attr($i ? $tab_off : $tab_on); ?>"><?php echo esc_html($tab['label']); ?></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php foreach ($years as $year => $months): ?>
                    <?php $year_events = array_merge(...array_values($months)); ?>
                    <div id="<?php echo esc_attr("$uid-$year"); ?>" role="tabpanel" data-tab-panel class="<?php echo array_key_first($years) === $year ? '' : 'hidden'; ?>">
                        <div class="<?php echo esc_attr($list_class); ?>">
                            <?php foreach ($year_events as $event) { $render_event($event); } ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (!empty($undated)): ?>
                    <div id="<?php echo esc_attr("$uid-tba"); ?>" role="tabpanel" data-tab-panel class="<?php echo empty($years) ? '' : 'hidden'; ?>">
                        <div class="<?php echo esc_attr($list_class); ?>">
                            <?php foreach ($undated as $event) { $render_event($event); } ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
