<?php if (!empty($pc['program'])):
  $tab_on = 'bg-blue-900 text-white';
  $tab_off = 'bg-white text-gray-900 hover:bg-blue-50';
  $uid = 'pc-program-day';
  $days = [];
  foreach ($pc['program'] as $i => $day) {
    $day_dt = vivansh_parse_event_date($day['date'] ?? '');
    $day_end = vivansh_parse_event_date($day['end_date'] ?? '');
    if ($day_end && $day_dt && $day_end->format('Y-m-d') === $day_dt->format('Y-m-d')) {
      $day_end = null;
    }
    $date_label = '';
    if ($day_dt) {
      $date_label = $day_dt->format('j F, Y');
      if ($day_end) {
        $date_label = vivansh_format_event_date_range([
          'event_start_date' => $day['date'],
          'event_end_date'   => $day['end_date'],
        ]);
      }
    }
    $days[$i] = [
      'id'    => $uid . '-' . $i,
      'date'  => $date_label,
      'label' => ($day['day'] ?? '') !== '' ? $day['day'] : 'Day ' . ($i + 1),
      'items' => $day['items'] ?? [],
    ];
  }
  ?>
  <section class="section event-sec" id="pc-program">
    <div class="container">
      <?php pc_section_heading($pc, 'program', 'center', 'Schedule', 'Convention Program'); ?>
      <div data-tabs class="mt-10 lg:mt-12">
        <?php if (count($days) > 1): ?>
          <div class="flex flex-wrap justify-center gap-4 mb-8" role="tablist" aria-label="Program by day">
            <?php foreach ($days as $i => $d): ?>
              <button type="button" role="tab" id="<?php echo esc_attr($d['id']); ?>-tab" aria-controls="<?php echo esc_attr($d['id']); ?>"
                aria-selected="<?php echo $i ? 'false' : 'true'; ?>" data-tab="<?php echo esc_attr($d['id']); ?>"
                data-on="<?php echo esc_attr($tab_on); ?>" data-off="<?php echo esc_attr($tab_off); ?>"
                class="flex flex-col items-center gap-1 px-6 py-4 rounded-lg shadow-md cursor-pointer transition-all <?php echo esc_attr($i ? $tab_off : $tab_on); ?>">
                <?php if ($d['date']): ?>
                  <span class="flex items-center gap-2 font-bold text-lg">
                    <?php echo esc_html($d['date']); ?>
                  </span>
                <?php endif; ?>
                <span class="text-sm opacity-80"><?php echo esc_html($d['label']); ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php foreach ($days as $i => $d): ?>
          <div id="<?php echo esc_attr($d['id']); ?>" role="tabpanel" data-tab-panel class="bg-white rounded-lg shadow pt-4 overflow-hidden<?php echo $i ? ' hidden' : ''; ?>">
            <?php foreach ($d['items'] as $k => $item): ?>
              <div class="<?php echo !empty($item['poster_sessions']) ? 'border-l-4 border-blue-500 rounded-md bg-blue-50' : ''; ?>">
                <div class="flex flex-col md:flex-row gap-2 md:gap-6 px-5 py-3<?php echo $k ? ' border-t border-gray-200' : ''; ?><?php echo !empty($item['break']) ? ' bg-gray-100' : ''; ?>">
                  <?php if (!empty($item['time'])): ?>
                    <div class="md:w-1/4 font-bold text-blue-600"><?php echo esc_html($item['time']); ?></div>
                  <?php endif; ?>
                  <div class="flex-1">
                    <?php if (!empty($item['poster_sessions'])): ?>
                      <div class="mb-4 text-xl font-semibold text-blue-500"><i class="fa-solid fa-image mr-2" aria-hidden="true"></i>Poster Session:</div>
                    <?php endif; ?>
                    <div class="lg:text-lg"><?php echo esc_html($item['title'] ?? ''); ?></div>
                    <?php if (!empty($item['speakers'])): ?>
                      <div class="mt-1 text-gray-800">
                        <?php echo esc_html($item['speakers']); ?>
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($item['other_notes'])): ?>
                      <div class="mt-2"><?php echo wp_kses_post($item['other_notes']); ?></div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
