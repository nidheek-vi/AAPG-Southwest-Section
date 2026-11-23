<?php
/**
 * One award and its recipients.
 *
 * Expects from render.php: $award, $recipients, $individuals, $per_page.
 *
 * status is not rendered — every synced row reads 'Winner'.
 *
 * One row per recipient, so a year repeats down the column as often as that
 * year has winners.
 */
if (!defined('ABSPATH')) {
    exit;
}

$count       = count($recipients);
$placeholder = get_template_directory_uri() . '/assets/img/placeholder.jpg';
?>
<?php // Every row is rendered here, not fetched: DataTables searches, sorts and
      // pages over rows already in the page, so the full list is there for
      // crawlers and with JS off. data-page-size is DataTables' pageLength.
      //
      // No wrapper div around the table — DataTables builds its own, and the
      // card border belongs on that so it encloses the controls too. ?>
<article class="aapg-award-recipients__group" data-page-size="<?php echo esc_attr($per_page); ?>">
    <h3 class="aapg-award-recipients__award">
        <?php echo esc_html($award->name); ?>
    </h3>

    <?php if ($count === 0) : ?>
        <p class="aapg-award-recipients__none">No recipients recorded for this award yet.</p>
    <?php else : ?>
        <table class="aapg-award-recipients__table">
            <thead>
                <tr>
                    <th scope="col" class="aapg-award-recipients__th-photo">Photo</th>
                    <th scope="col" class="aapg-award-recipients__th-year">Year</th>
                    <th scope="col" class="aapg-award-recipients__th-name">Recipient</th>
                </tr>
            </thead>
            <tbody>
                <?php $previous_year = null; ?>
                <?php foreach ($recipients as $recipient) : ?>
                    <?php
                    $name = (string) $recipient->recipient_name;
                    $year = $recipient->award_date ? mysql2date('Y', $recipient->award_date) : '';

                    $individual = $individuals[(string) $recipient->individual_membersuite_id] ?? null;
                    $photo      = $individual ? ms_member_image_url($individual->image_id) : '';
                    $initials   = $photo === '' ? ms_member_initials($name) : '';

                    // First row of a run of one year, so the year can lead its
                    // run and sit quiet on the rest. This is the JS-off state:
                    // award-recipients.js recomputes it on every DataTables
                    // draw, since sorting and paging both reorder the runs.
                    //
                    // data-year is read there. There is no data-name — the
                    // search reads the cell's own text.
                    $year_starts   = $year !== $previous_year;
                    $previous_year = $year;
                    ?>
                    <tr class="<?php echo $year_starts ? 'is-year-start' : ''; ?>"
                        data-year="<?php echo esc_attr($year); ?>">
                        <td class="aapg-award-recipients__photo">
                            <?php if ($photo !== '') : ?>
                                <img src="<?php echo esc_url($photo); ?>"
                                     alt="<?php echo esc_attr($name); ?>"
                                     loading="lazy" width="64" height="64">
                            <?php elseif ($initials !== '') : ?>
                                <?php // Initials beat a repeated silhouette: most rows have no
                                      // photo, so the generic one is 90% of the column. aria-hidden
                                      // because the name it abbreviates is in the next cell. ?>
                                <span class="aapg-award-recipients__initials"
                                      style="background-color: <?php echo esc_attr(ms_member_initials_color($name)); ?>"
                                      aria-hidden="true"><?php echo esc_html($initials); ?></span>
                            <?php else : ?>
                                <?php // Nameless row: nothing to abbreviate, so the silhouette stands. ?>
                                <img src="<?php echo esc_url($placeholder); ?>"
                                     alt="" loading="lazy" width="64" height="64">
                            <?php endif; ?>
                        </td>
                        <td class="aapg-award-recipients__year-cell"><?php echo esc_html($year); ?></td>
                        <td class="aapg-award-recipients__name"><?php echo esc_html($name); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</article>
