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
          $day_name = !empty($day['day']) ? $day['day'] : ($day_dt ? $day_dt->format('l') : '');
          ?>
          <h4 class="bg-blue-600 text-white text-xl font-semibold m-0 px-5 py-3">
            <?php echo esc_html($day_name); ?>
            <?php if ($day_dt): ?><span class="text-sm font-normal ml-3"><?php echo esc_html($day_dt->format('F j, Y')); ?></span><?php endif; ?>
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
