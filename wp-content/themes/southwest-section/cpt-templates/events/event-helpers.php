<?php
/**
 * Event Action Helpers
 */

/**
 * Get a specific action layout from the actions array.
 */
if (!function_exists('vivansh_get_event_action')) {
    function vivansh_get_event_action($actions, $layout_name)
    {
        if (!$actions || !is_array($actions)) {
            return null;
        }
        foreach ($actions as $action) {
            if (isset($action['acf_fc_layout']) && $action['acf_fc_layout'] === $layout_name) {
                return $action;
            }
        }
        return null;
    }
}

/**
 * Parse an ACF date/datetime string with fallbacks. Returns DateTime or null.
 * Tolerates ACF date_time_picker return formats like d/m/Y g:i a (no leading zero on hour).
 */
if (!function_exists('aapg_parse_event_datetime')) {
    function aapg_parse_event_datetime($raw)
    {
        if (empty($raw)) {
            return null;
        }
        $formats = ['d/m/Y h:i a', 'd/m/Y g:i a', 'd/m/Y H:i', 'd/m/Y'];
        foreach ($formats as $fmt) {
            $dt = DateTime::createFromFormat($fmt, $raw, wp_timezone());
            if ($dt) {
                return $dt;
            }
        }
        return null;
    }
}

/**
 * Parse an ACF date/datetime string (used by the event blocks). Returns DateTime or null.
 */
if (!function_exists('vivansh_parse_event_date')) {
    function vivansh_parse_event_date($raw)
    {
        return aapg_parse_event_datetime($raw);
    }
}

/**
 * Human readable date range for an event, e.g. "March 3–5, 2027".
 */
if (!function_exists('vivansh_format_event_date_range')) {
    function vivansh_format_event_date_range($event_dates)
    {
        $start = vivansh_parse_event_date($event_dates['event_start_date'] ?? '');
        $end = vivansh_parse_event_date($event_dates['event_end_date'] ?? '');

        if (!$start) {
            return '';
        }
        if (!$end || $start->format('Y-m-d') === $end->format('Y-m-d')) {
            return $start->format('F j, Y');
        }
        if ($start->format('Y') !== $end->format('Y')) {
            return $start->format('F j, Y') . ' – ' . $end->format('F j, Y');
        }
        if ($start->format('n') !== $end->format('n')) {
            return $start->format('F j') . ' – ' . $end->format('F j, Y');
        }
        return $start->format('F') . ' ' . $start->format('j') . '–' . $end->format('j') . ', ' . $start->format('Y');
    }
}

/**
 * Process an action for visibility and countdown.
 */
if (!function_exists('vivansh_process_event_action')) {
    function vivansh_process_event_action($action, $event_dates = [])
    {
        if (!$action) {
            return null;
        }

        $today = new DateTime('today', wp_timezone());

        // Event end date check: Hide action if event has already ended
        $event_end_raw = $event_dates['event_end_date'] ?? '';
        if ($event_end_raw) {
            $event_end_date = aapg_parse_event_datetime($event_end_raw);
            if ($event_end_date) {
                $event_end_date->setTime(23, 59, 59); // Consider it active until end of day
                if ($today > $event_end_date) {
                    return null;
                }
            }
        }

        $publish_raw = $action['publish_date'] ?? '';
        $expire_raw = $action['expiry_date'] ?? '';

        // For registration, fallback to event end date if no specific expire date is set
        if (empty($expire_raw) && isset($action['acf_fc_layout']) && $action['acf_fc_layout'] === 'registration') {
            $expire_raw = $event_dates['event_end_date'] ?? '';
        }

        if ($publish_raw) {
            $publish_date = DateTime::createFromFormat('d/m/Y', $publish_raw);
            if ($publish_date) {
                $publish_date->setTime(0, 0);
                if ($today < $publish_date) {
                    return null;
                }
            }
        }

        if ($expire_raw) {
            $expiry_date = DateTime::createFromFormat('d/m/Y', $expire_raw);
            if ($expiry_date) {
                $expiry_date->setTime(0, 0);
                if ($today > $expiry_date) {
                    $action['is_expired'] = true;
                    if (($action['acf_fc_layout'] ?? '') !== 'registration') {
                        return null;
                    }
                }

                // Countdown calculation
                $interval = $today->diff($expiry_date);
                $action['days_left'] = (int) $interval->format('%a');
            }
        }

        return $action;
    }
}

/**
 * Check if an event has ended (moves to Past tab)
 */
if (!function_exists('vivansh_is_event_past')) {
    function vivansh_is_event_past($event_dates)
    {
        if (empty($event_dates) || !is_array($event_dates)) {
            return false;
        }
        $today = new DateTime('now', wp_timezone());
        $end_raw = $event_dates['event_end_date'] ?? '';
        $start_raw = $event_dates['event_start_date'] ?? '';

        $formats = ['d/m/Y h:i a', 'd/m/Y g:i a', 'd/m/Y H:i', 'd/m/Y'];

        if (!empty($end_raw)) {
            $end = false;
            foreach ($formats as $fmt) {
                $end = DateTime::createFromFormat($fmt, $end_raw, wp_timezone());
                if ($end) {
                    if (strpos($end_raw, ':') === false) {
                        $end->setTime(23, 59, 59);
                    }
                    break;
                }
            }
            if ($end) {
                return $today > $end;
            }
        }

        if (!empty($start_raw)) {
            $start = false;
            foreach ($formats as $fmt) {
                $start = DateTime::createFromFormat($fmt, $start_raw, wp_timezone());
                if ($start) {
                    if (strpos($start_raw, ':') === false) {
                        $start->setTime(23, 59, 59);
                    }
                    break;
                }
            }
            if ($start) {
                return $today > $start;
            }
        }

        return false;
    }
}

/**
 * Only allow HubSpot form scripts, so a bad/placeholder URL in the ACF field
 * can't leave the page waiting on an unreachable host.
 */
if (!function_exists('vivansh_is_hubspot_script_url')) {
    function vivansh_is_hubspot_script_url($url)
    {
        $host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));
        return $host !== '' && (bool) preg_match('/(^|\.)(hsforms\.net|hubspot\.com|hsforms\.com)$/', $host);
    }
}
