<?php if (!empty($pc['program'])): ?>
  <section class="section event-sec" id="pc-program">
    <div class="container">
      <div class="text-center">
        <div class="kicker">Schedule</div>
        <h3 class="sub-title mt-0 mb-8">Convention Program</h3>
      </div>
      <?php foreach ($pc['program'] as $day): ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
          <?php
          $day_dt = vivansh_parse_event_date($day['date'] ?? '');
          $day_end = vivansh_parse_event_date($day['end_date'] ?? '');
          if ($day_end && $day_dt && $day_end->format('Y-m-d') === $day_dt->format('Y-m-d')) {
            $day_end = null;
          }
          $day_name = $day['day'] ?? '';
          if ($day_name === '' && $day_dt) {
            $day_name = $day_end ? $day_dt->format('l') . ' – ' . $day_end->format('l') : $day_dt->format('l');
          }
          $day_range = vivansh_format_event_date_range([
            'event_start_date' => $day['date'] ?? '',
            'event_end_date'   => $day['end_date'] ?? '',
          ]);
          ?>
          <h4 class="bg-blue-600 text-white text-xl font-semibold m-0 px-5 py-3">
            <?php echo esc_html($day_name); ?>
            <?php if ($day_range): ?><span class="text-sm font-normal ml-3"><?php echo esc_html($day_range); ?></span><?php endif; ?>
          </h4>
          <?php foreach (($day['items'] ?? []) as $item): ?>
            <div class="flex flex-col md:flex-row gap-2 md:gap-6 px-5 py-3 border-t border-gray-200<?php echo !empty($item['break']) ? ' bg-gray-100' : ''; ?>">
              <div class="md:w-1/4 font-bold text-blue-600"><?php echo esc_html($item['time'] ?? ''); ?></div>
              <div class="flex-1">
                <div class="lg:text-lg"><?php echo esc_html($item['title'] ?? ''); ?></div>
                <?php if (!empty($item['speakers'])): ?>
                  <div class="mt-1 text-gray-800">
                    <?php echo esc_html($item['speakers']); ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>
