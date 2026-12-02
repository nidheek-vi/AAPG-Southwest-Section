<?php
if (!defined('ABSPATH')) {
    exit;
}

function aapg_recent_events_feed_url()
{
    $url = defined('AAPG_EVENTS_FEED_URL')
        ? AAPG_EVENTS_FEED_URL
        : 'https://www.aapg.org/wp-json/aapg/v1/events-feed';

    return apply_filters('aapg_events_feed_url', $url);
}

function aapg_recent_events_get_events($tag, $count)
{
    $tag   = sanitize_title($tag ?: 'eastern');
    $count = max(1, min(12, (int) $count));
    $key   = 'aapg_recent_events_' . md5($tag . '|' . $count . '|' . aapg_recent_events_feed_url());

    $fresh = get_transient($key);
    if (is_array($fresh)) {
        return $fresh;
    }

    $response = wp_remote_get(
        add_query_arg(['tag' => $tag, 'per_page' => $count], aapg_recent_events_feed_url()),
        ['timeout' => 5, 'headers' => ['Accept' => 'application/json']]
    );

    $items = null;
    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
        $decoded = json_decode(wp_remote_retrieve_body($response), true);
        if (is_array($decoded)) {
            $items = $decoded;
        }
    }

    if ($items !== null) {
        set_transient($key, $items, HOUR_IN_SECONDS);
        update_option($key . '_stale', $items, false);
        return $items;
    }

    // Feed failed: serve the last good copy, and retry in 5 minutes.
    $stale = get_option($key . '_stale', []);
    $stale = is_array($stale) ? $stale : [];
    set_transient($key, $stale, 5 * MINUTE_IN_SECONDS);

    return $stale;
}

add_action('acf/init', function () {
    if (!function_exists('acf_register_block_type')) {
        return;
    }

    acf_register_block_type([
        'name'              => 'recent-events',
        'title'             => 'Recent Events',
        'description'       => 'Upcoming AAPG.org events tagged for this section.',
        'render_template'   => 'blocks/recent-events/render.php',
        'category'          => 'layout',
        'icon'              => 'calendar-alt',
        'keywords'          => ['events', 'upcoming', 'aapg'],
        'acf_block_version' => 3,
    ]);
});
