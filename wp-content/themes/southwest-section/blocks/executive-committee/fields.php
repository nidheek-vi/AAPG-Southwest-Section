<?php
/**
 * Sections for the Executive Committee block.
 *
 * The field group is acf-json/group_aapg_executive_committee.json (editable in
 * the ACF admin). What each Section choice shows from the synced MemberSuite
 * tables is defined here, in one place.
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Section slug => label and data rule.
 *
 * committee: exact MemberSuite committee name, or '' when no rule is set yet.
 * mode:      'current' = current terms, 'past' = ended terms, newest first.
 *
 * @return array<string, array{label: string, committee: string, mode: string}>
 */
function aapg_executive_committee_sections()
{
    return [
        'executive' => ['label' => 'AAPG Executive Committee', 'committee' => 'AAPG Executive Committee', 'mode' => 'current'],
        'councilors' => ['label' => 'Councilors', 'committee' => 'AAPG Advisory Council', 'mode' => 'current'],
        // No rule yet: the data has no single committee for these.
        'chairs'    => ['label' => 'Committee Chairs', 'committee' => '', 'mode' => 'current'],
        'liaisons'  => ['label' => 'Liaisons and Coordinators', 'committee' => '', 'mode' => 'current'],
        'past'      => ['label' => 'Past Executive Committees', 'committee' => 'AAPG Executive Committee', 'mode' => 'past'],
    ];
}
