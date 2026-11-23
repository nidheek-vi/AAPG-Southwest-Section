<?php
/**
 * Executive Committee block — render.
 *
 * Reads the replicated MemberSuite tables through ms_job_* only. Every value is
 * free text typed by staff and members: escape every echo.
 *
 * @var array $block
 * @var bool  $is_preview
 */
if (!defined('ABSPATH')) {
    exit;
}

$heading   = (string) get_field('heading');
$intro     = (string) get_field('intro');
$section   = (string) get_field('section');
$order_raw = (string) get_field('position_order');
$upcoming  = (bool) get_field('include_upcoming');
$table_view = (bool) get_field('table_view');

$sections = aapg_executive_committee_sections();
$rule     = $sections[$section] ?? null;

if ($rule === null || $rule['committee'] === '') {
    if (!empty($is_preview)) {
        echo '<p>Executive Committee: this section has no data rule yet.</p>';
    }
    return;
}

// Committee id by exact name; the name is the only thing stable across sites.
$committee_id = '';
foreach (ms_job_query('committees', ['number' => -1]) as $committee) {
    if ((string) $committee->name === $rule['committee']) {
        $committee_id = (string) $committee->membersuite_id;
        break;
    }
}

if ($committee_id === '') {
    return;
}

$memberships = ms_job_query('committee_memberships', [
    'committee_id' => $committee_id,
    'number'       => -1,
]);

// is_current is false for a term that has not started, so the window is decided
// by date. Dates are stored as UTC 'Y-m-d H:i:s', so string compare works.
$now  = current_time('mysql', true);
$past = $rule['mode'] === 'past';

$memberships = array_values(array_filter($memberships, function ($m) use ($past, $upcoming, $now) {
    $end = (string) $m->effective_end_date;
    if ($past) {
        return $end !== '' && $end < $now;
    }
    if ($end !== '' && $end < $now) {
        return false; // ended
    }
    return $upcoming || !empty($m->is_current);
}));

if ($memberships === []) {
    return;
}

$individuals = ms_individuals_by_ids(wp_list_pluck($memberships, 'member_membersuite_id'));

// One card per seat: someone holding two positions gets two cards.
$order = array_values(array_filter(array_map('trim', preg_split('/\R/', $order_raw))));
$order = array_map('strtolower', $order);

$cards = [];
foreach ($memberships as $membership) {
    $member_id  = (string) $membership->member_membersuite_id;
    $individual = $individuals[$member_id] ?? null;
    $name       = $individual ? trim((string) $individual->full_name) : '';

    if ($name === '') {
        continue;
    }

    $position = (string) $membership->position;
    $rank     = array_search(strtolower($position), $order, true);

    $cards[(string) $membership->membersuite_id] = [
        'name'        => $name,
        'position'    => $position,
        'affiliation' => trim((string) $individual->company),
        'term'        => $past ? mysql2date('Y', (string) $membership->effective_start_date) . '–' . mysql2date('Y', (string) $membership->effective_end_date) : '',
        'ended'       => (string) $membership->effective_end_date,
        'rank'        => $rank === false ? PHP_INT_MAX : $rank,
    ];
}

uasort($cards, function ($a, $b) use ($past) {
    if ($past) {
        return [$b['ended'], strtolower($a['name'])] <=> [$a['ended'], strtolower($b['name'])];
    }
    return [$a['rank'], strtolower($a['name'])] <=> [$b['rank'], strtolower($b['name'])];
});

if ($cards === []) {
    return;
}

$block_id = !empty($block['anchor']) ? $block['anchor'] : 'aapg-executive-committee-' . wp_unique_id();
?>
<section class="section aapg-exec-committee" id="<?php echo esc_attr($block_id); ?>">
    <div class="container">

        <?php if ($heading !== '' || $intro !== '') : ?>
            <div class="mb-10">
                <?php if ($heading !== '') : ?>
                    <h2 class="sub-title mb-2"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if ($intro !== '') : ?>
                    <div class="text-base md:text-lg text-gray-800">
                        <?php echo wp_kses_post(wpautop($intro)); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($table_view) : ?>
            <?php // Search and sorting are DataTables' (assets/js/executive-committee.js).
                  // Rows are still rendered here, so the list is in the page with JS off. ?>
            <?php wp_enqueue_script('datatables'); ?>
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-4 md:p-6">
                <table class="aapg-exec-committee__table w-full text-left border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold">Name</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Position</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Affiliation</th>
                            <?php if ($past) : ?>
                                <th scope="col" class="px-4 py-3 font-semibold">Term</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cards as $card) : ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold"><?php echo esc_html($card['name']); ?></td>
                                <td class="px-4 py-3"><?php echo esc_html($card['position']); ?></td>
                                <td class="px-4 py-3 text-gray-500"><?php echo esc_html($card['affiliation']); ?></td>
                                <?php if ($past) : ?>
                                    <td class="px-4 py-3 text-gray-500 space-nowrap"><?php echo esc_html($card['term']); ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <?php foreach ($cards as $card) : ?>
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden hover:bg-gray-50 transition-all">
                        <div class="p-4 md:p-6">
                            <?php if ($card['position'] !== '') : ?>
                                <div class="kicker"><?php echo esc_html($card['position']); ?></div>
                            <?php endif; ?>
                            <h3 class="font-semibold text-lg lg:text-xl mb-2"><?php echo esc_html($card['name']); ?></h3>
                            <?php if ($card['affiliation'] !== '') : ?>
                                <p class="text-base text-gray-500"><?php echo esc_html($card['affiliation']); ?></p>
                            <?php endif; ?>
                            <?php if ($card['term'] !== '') : ?>
                                <p class="text-sm text-gray-500 mt-1"><?php echo esc_html($card['term']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</section>
