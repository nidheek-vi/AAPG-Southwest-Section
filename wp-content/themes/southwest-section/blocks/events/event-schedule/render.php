<?php
require_once get_template_directory() . '/cpt-templates/events/event-helpers.php';

$kicker = get_field('kicker');
$title = get_field('title');
$empty_message = get_field('empty_message') ?: 'No upcoming events at this time.';
$initial_visible = 3;

$events_query = new WP_Query(array(
    'post_type'      => 'events',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'no_found_rows'  => true,
));

$upcoming_events = array();

foreach ($events_query->posts as $event_post) {
    $event_dates = get_field('event_dates', $event_post->ID);

    if (vivansh_is_event_past($event_dates)) {
        continue;
    }

    $upcoming_events[] = array(
        'post'  => $event_post,
        'dates' => $event_dates,
        'start' => vivansh_parse_event_date($event_dates['event_start_date'] ?? ''),
    );
}

usort($upcoming_events, function ($a, $b) {
    if (!$a['start'] || !$b['start']) {
        return 0;
    }
    return $a['start'] <=> $b['start'];
});
?>

<section class="section event-schedule">
    <div class="container">
        <?php if ($kicker || $title): ?>
            <div class="mb-8 lg:mb-12">
                <?php if ($kicker): ?>
                    <div class="kicker"><?php echo esc_html($kicker); ?></div>
                <?php endif; ?>
                <?php if ($title): ?>
                    <h3 class="sub-title"><?php echo esc_html($title); ?></h3>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($upcoming_events)): ?>
            <p class="text-center text-gray-500"><?php echo esc_html($empty_message); ?></p>
        <?php else: ?>
            <div class="flex flex-col gap-5">
                <?php foreach ($upcoming_events as $index => $event): ?>
                    <?php
                    $is_extra = $index >= $initial_visible;
                    $event_post = $event['post'];
                    $event_dates = $event['dates'];
                    $permalink = get_permalink($event_post);
                    $thumbnail = get_the_post_thumbnail_url($event_post, 'medium');
                    $date_range = vivansh_format_event_date_range($event_dates);

                    $location = get_field('event_location', $event_post->ID);
                    $location_name = '';
                    if (!empty($location) && is_array($location)) {
                        $first_location = reset($location);
                        if (is_object($first_location)) {
                            $location_name = get_the_title($first_location);
                        }
                    }

                    $subtext = get_field('event_description', $event_post->ID);
                    if (empty($subtext)) {
                        $subtext = get_field('event_subtitle', $event_post->ID);
                    }
                    $subtext = $subtext ? trim(wp_strip_all_tags($subtext)) : '';
                    ?>
                    <a href="<?php echo esc_url($permalink); ?>" class="event-schedule-card flex flex-col items-start sm:flex-row gap-5 bg-gray-100 rounded-2xl p-5 sm:p-6 transition-shadow hover:shadow-md <?php echo esc_attr($is_extra ? 'event-schedule-card--extra is-hidden' : ''); ?>">
                        <?php if ($thumbnail): ?>
                            <div class="event-card-img rounded-xl flex-shrink-0 max-h-44">
                                <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($event_post->post_title); ?>" class="w-full h-full object-cover rounded-xl">
                            </div>
                        <?php endif; ?>
                        <div class="flex flex-col min-w-0">
                            <h3 class="text-blue-800 mb-2 text-xl lg:text-2xl"><?php echo esc_html($event_post->post_title); ?></h3>
                            <div class="flex flex-wrap items-center gap-4 mb-2">
                                <?php if ($date_range): ?>
                                    <span class="flex items-center gap-2 text-yellow-900 font-semibold">
                                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                                        <?php echo esc_html($date_range); ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($location_name): ?>
                                    <span class="flex items-center gap-2 text-yellow-900">
                                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                        <?php echo esc_html($location_name); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($subtext): ?>
                                <div class="text-gray-800 line-clamp-3 m-0"><?php echo esc_html($subtext); ?></div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (count($upcoming_events) > $initial_visible): ?>
                <div class="text-center mt-8">
                    <button type="button" class="btn btn-primary-outline event-schedule-show-more" aria-expanded="false" data-more-label="Show More" data-less-label="Show Less">
                        Show More
                    </button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
