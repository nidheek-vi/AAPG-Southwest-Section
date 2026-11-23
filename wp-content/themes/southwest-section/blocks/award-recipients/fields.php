<?php
/**
 * Fields for the Award Recipients block.
 *
 * Registered in PHP so they travel with the block folder. The acf-json/ groups
 * are UI-authored options-page groups — a different thing.
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Award choices for the select: membersuite_id => name.
 *
 * @return array<string, string>
 */
function aapg_award_recipients_choices()
{
    if (!function_exists('ms_job_query')) {
        return [];
    }

    // number -1 means no LIMIT. 'name' must stay in the awards job's orderby
    // whitelist — an unlisted value is silently swapped, not rejected.
    $awards = ms_job_query('awards', [
        'is_active' => 1,
        'number'    => -1,
        'orderby'   => 'name',
        'order'     => 'ASC',
    ]);

    $choices = [];
    foreach ($awards as $award) {
        $id = (string) $award->membersuite_id;
        if ($id === '') {
            continue;
        }
        $choices[$id] = (string) $award->name;
    }

    return $choices;
}

/**
 * Fill the award select at render time, not at registration time — the tables
 * may not exist when this file loads.
 *
 * @param array $field
 * @return array
 */
function aapg_award_recipients_load_awards($field)
{
    $field['choices'] = aapg_award_recipients_choices();

    return $field;
}
add_filter(
    'acf/load_field/key=field_aapg_award_recipients_award_ids',
    'aapg_award_recipients_load_awards'
);

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key'      => 'group_aapg_award_recipients',
        'title'    => 'Award Recipients block',
        'location' => [
            [
                [
                    'param'    => 'block',
                    'operator' => '==',
                    'value'    => 'acf/award-recipients',
                ],
            ],
        ],
        'fields' => [
            [
                'key'          => 'field_aapg_award_recipients_heading',
                'label'        => 'Heading',
                'name'         => 'heading',
                'type'         => 'text',
                'instructions' => 'Optional title above the whole block.',
            ],
            [
                'key'          => 'field_aapg_award_recipients_intro',
                'label'        => 'Intro text',
                'name'         => 'intro',
                'type'         => 'textarea',
                'rows'         => 3,
                // Raw: render.php runs wpautop, so formatting happens once.
                'new_lines'    => '',
                'instructions' => 'Optional paragraph below the heading.',
            ],
            [
                'key'           => 'field_aapg_award_recipients_award_ids',
                'label'         => 'Awards',
                'name'          => 'award_ids',
                'type'          => 'select',
                'instructions'  => 'Each award becomes its own section.',
                'required'      => 1,
                'choices'       => [],
                'multiple'      => 1,
                'ui'            => 1,
                'return_format' => 'value',
            ],
            [
                'key'           => 'field_aapg_award_recipients_per_page',
                'label'         => 'Recipients per page',
                'name'          => 'rows_per_page',
                'type'          => 'number',
                'instructions'  => '0 puts every recipient on one page. Paging is '
                                 . 'client-side, so the full list is still there for '
                                 . 'search engines and with JavaScript off.',
                'default_value' => 20,
                'min'           => 0,
                'step'          => 1,
            ],
            [
                'key'           => 'field_aapg_award_recipients_max',
                'label'         => 'Max recipients per award',
                'name'          => 'max_recipients',
                'type'          => 'number',
                'instructions'  => '0 shows every recipient. A cap keeps the most '
                                 . 'recent — the year filter then only covers those rows.',
                'default_value' => 0,
                'min'           => 0,
                'step'          => 1,
            ],
        ],
    ]);
});
