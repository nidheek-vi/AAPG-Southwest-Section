<?php
$title = get_field('title');
$description = get_field('description');
$schedule = get_field('schedule');
$uid = 'tp-' . wp_unique_id();
?>
<?php if (!empty($schedule)): ?>
<section class="section technical-program" data-technical-program>
  <div class="container">
    <?php if ($title): ?>
        <h2 class="sub-title mb-2"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>
    <?php if ($description): ?>
        <div class="text-base md:text-lg text-gray-800"><?php echo wp_kses_post($description); ?></div>
    <?php endif; ?>
    <div class="tp-days">
      <?php foreach ($schedule as $i => $day): ?>
        <div class="tp-day">
          <button type="button" class="tp-tab<?php echo $i === 0 ? ' is-active' : ''; ?>"
            id="<?php echo esc_attr("$uid-tab-$i"); ?>"
            aria-controls="<?php echo esc_attr("$uid-panel-$i"); ?>"
            aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>">
          <div class="text-lg font-semibold"><?php echo esc_html($day['day'] ?? ''); ?></div>
          <div class="mt-2 text-sm"><?php echo esc_html($day['date'] ?? ''); ?></div>
          </button>
          <div class="tp-panel" role="region"
            id="<?php echo esc_attr("$uid-panel-$i"); ?>"
            aria-labelledby="<?php echo esc_attr("$uid-tab-$i"); ?>"
            <?php echo $i === 0 ? '' : 'hidden'; ?>>
            <?php foreach (($day['events'] ?? []) as $event): ?>
              <div class="tp-item">
            <div class="tp-card <?php echo !empty($event['break']) ? 'bg-gray-100' : ''; ?>">
                  <?php if (!empty($event['time'])): ?>
                <div class="text-blue-600 font-bold"><?php echo esc_html($event['time']); ?></div>
                  <?php endif; ?>
                  <?php if (!empty($event['event'])): ?>
                <div class="lg:text-lg mt-3"><?php echo esc_html($event['event']); ?></div>
                  <?php endif; ?>
                  <?php if (!empty($event['speakers'])): ?>
                <div class="mt-1 text-gray-800"><span>Speakers:</span> <?php echo esc_html($event['speakers']); ?></div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
