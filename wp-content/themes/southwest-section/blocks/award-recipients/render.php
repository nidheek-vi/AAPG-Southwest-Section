<?php
/**
 * Award Recipients block — render.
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
$award_ids = (array) get_field('award_ids');
$max       = (int) get_field('max_recipients');

// Rows per page, where a row is one recipient. Not cast straight to int: a
// block saved before this field existed returns '', and (int) '' is 0 — which
// is the editor's deliberate "show everyone at once". Absent means the default.
$per_page = get_field('rows_per_page');
$per_page = ($per_page === '' || $per_page === null) ? 20 : max(0, (int) $per_page);

$award_ids = array_values(array_filter(array_map('strval', $award_ids), 'strlen'));

if ($award_ids === []) {
    if (!empty($is_preview)) {
        echo '<p class="aapg-award-recipients__hint">Award Recipients: choose one or more '
           . 'awards in the block settings.</p>';
    }
    return;
}

// One group per award, in the order the editor picked them.
$groups         = [];
$individual_ids = [];

foreach ($award_ids as $award_id) {
    $award = ms_job_get('awards', $award_id);
    if (!$award) {
        continue;
    }

    $recipients = ms_job_query('award_recipients', [
        'award_id' => $award_id,
        'orderby'  => 'award_date',
        'order'    => 'DESC',
        'number'   => $max > 0 ? $max : -1,
    ]);

    foreach ($recipients as $recipient) {
        $individual_ids[] = (string) $recipient->individual_membersuite_id;
    }

    $groups[] = ['award' => $award, 'recipients' => $recipients];
}

if ($groups === []) {
    return;
}

// One lookup for every group's photos, not one per row.
$individuals = ms_individuals_by_ids($individual_ids);

$block_id = !empty($block['anchor']) ? $block['anchor'] : 'aapg-award-recipients-' . wp_unique_id();
?>
<section class="aapg-award-recipients" id="<?php echo esc_attr($block_id); ?>">
    <div class="aapg-award-recipients__inner">

        <?php if ($heading !== '' || $intro !== '') : ?>
            <header class="aapg-award-recipients__header">
                <?php if ($heading !== '') : ?>
                    <h2 class="aapg-award-recipients__title"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if ($intro !== '') : ?>
                    <div class="aapg-award-recipients__intro">
                        <?php echo wp_kses_post(wpautop($intro)); ?>
                    </div>
                <?php endif; ?>
            </header>
        <?php endif; ?>

        <?php // Search, sorting, paging and the result count are DataTables'. It
              // builds them around each table; nothing is rendered for them here. ?>
        <?php foreach ($groups as $group) : ?>
            <?php
            $award      = $group['award'];
            $recipients = $group['recipients'];
            include __DIR__ . '/award-group.php';
            ?>
        <?php endforeach; ?>

    </div>
</section>
