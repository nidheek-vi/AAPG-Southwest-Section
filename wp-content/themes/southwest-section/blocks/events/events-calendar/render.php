<?php
require_once get_template_directory() . '/cpt-templates/events/event-helpers.php';

$kicker = get_field('kicker');
$title = get_field('title');
$description = get_field('description');
$only_calendar = get_field('only_calendar_events');
$only_calendar = ($only_calendar === null || $only_calendar === '') ? true : (bool) $only_calendar;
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

    $location_name = '';
    $location = get_field('event_location', $event_post->ID);
    if (!empty($location) && is_array($location)) {
        $first_location = reset($location);
        if (is_object($first_location)) {
            $location_name = get_the_title($first_location);
        }
    }

    $item = array(
        'post'     => $event_post,
        'start'    => $start,
        'range'    => vivansh_format_event_date_range($event_dates),
        'location' => $location_name,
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

/**
 * Render a single event row.
 */
$render_event = function ($event) {
    $post = $event['post'];
    $start = $event['start'];
    ?>
    <a href="<?php echo esc_url(get_permalink($post)); ?>" class="flex items-center gap-4 bg-gray-100 rounded-xl p-4 transition-shadow hover:shadow-md">
        <div class="flex flex-col items-center justify-center flex-shrink-0 w-16 h-16 rounded-lg bg-blue-700 text-white leading-none" aria-hidden="true">
            <?php if ($start): ?>
                <span class="text-2xl font-bold"><?php echo esc_html($start->format('j')); ?></span>
                <span class="text-xs uppercase mt-1"><?php echo esc_html($start->format('M')); ?></span>
            <?php else: ?>
                <span class="text-xs uppercase mt-1">TBA</span>
            <?php endif; ?>
        </div>
        <div class="flex-1 min-w-0">
            <h4 class="text-blue-800 text-lg mb-1"><?php echo esc_html(get_the_title($post)); ?></h4>
            <div class="flex flex-wrap gap-x-4 gap-y-1 text-yellow-900">
                <?php if ($event['range']): ?>
                    <span><i class="fa-solid fa-calendar-days" aria-hidden="true"></i> <?php echo esc_html($event['range']); ?></span>
                <?php endif; ?>
                <?php if ($event['location']): ?>
                    <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo esc_html($event['location']); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <span class="text-blue-600 hidden sm:block" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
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
            <p class="text-center text-gray-500"><?php echo esc_html($empty_message); ?></p>
        <?php else: ?>
            <?php if (count($years) > 1): ?>
                <nav class="flex flex-wrap gap-2 mb-8" aria-label="<?php esc_attr_e('Jump to year'); ?>">
                    <?php foreach (array_keys($years) as $year): ?>
                        <a href="#<?php echo esc_attr("$uid-$year"); ?>" class="px-5 py-2 rounded-full font-semibold <?php echo $year === $current_year ? 'bg-blue-700 text-white' : 'bg-blue-100 text-blue-800'; ?>"><?php echo esc_html($year); ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

            <?php foreach ($years as $year => $months): ?>
                <div class="mb-12" id="<?php echo esc_attr("$uid-$year"); ?>">
                    <h3 class="text-blue-800 text-3xl pb-2 mb-6 border-b-2 border-blue-300"><?php echo esc_html($year); ?></h3>
                    <?php foreach ($months as $month => $month_events): ?>
                        <div class="mb-6">
                            <h4 class="text-blue-600 text-sm font-bold uppercase tracking-wider mb-3"><?php echo esc_html(wp_date('F', mktime(0, 0, 0, $month, 1, $year))); ?></h4>
                            <div class="flex flex-col gap-3">
                                <?php foreach ($month_events as $event) { $render_event($event); } ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <?php if (!empty($undated)): ?>
                <div class="mb-12">
                    <h3 class="text-blue-800 text-3xl pb-2 mb-6 border-b-2 border-blue-300"><?php esc_html_e('Date to be announced'); ?></h3>
                    <div class="flex flex-col gap-3">
                        <?php foreach ($undated as $event) { $render_event($event); } ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
