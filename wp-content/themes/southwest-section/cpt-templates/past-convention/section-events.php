<?php if (!empty($pc['events'])): ?>
  <section class="section event-sec bg-yellow-50" id="pc-events" data-accordion>
    <div class="container">
      <div class="text-center">
        <div class="kicker">Convention Events</div>
        <h3 class="sub-title mt-0 mb-8">Field Trips, Short Courses &amp; Social Events</h3>
      </div>
      <div class="flex flex-col gap-3 mt-10 lg:mt-16">
        <?php foreach ($pc['events'] as $i => $ev):
          $uid = 'pc-event-' . $i;
          $ev_d = vivansh_parse_event_date($ev['date'] ?? '');
          $ev_date = $ev_d ? $ev_d->format('F j, Y') : '';
          ?>
          <div class="bg-white rounded-xl shadow-sm overflow-hidden" data-accordion-item>
            <button type="button" id="<?php echo esc_attr($uid); ?>-head" class="w-full flex items-center justify-between gap-3 p-4 text-left cursor-pointer font-bold"
              data-accordion-head aria-expanded="false" aria-controls="<?php echo esc_attr($uid); ?>-body">
              <span>
                <?php if (!empty($ev['type'])): ?>
                  <span class="kicker flex items-center gap-2"><?php echo esc_html($ev['type']); ?></span>
                <?php endif; ?>
                <span class="block text-blue-900 lg:text-lg"><?php echo esc_html($ev['title'] ?? ''); ?></span>
                <?php if ($ev_date): ?>
                  <span class="block text-sm font-normal text-gray-600"><?php echo esc_html($ev_date); ?></span>
                <?php endif; ?>
              </span>
              <i class="fa-solid fa-chevron-down text-xs transition duration-200" aria-hidden="true" data-accordion-icon></i>
            </button>
            <div id="<?php echo esc_attr($uid); ?>-body" class="px-4 pb-4 text-sm lg:text-base text-gray-800 hidden"
              data-accordion-body role="region" aria-labelledby="<?php echo esc_attr($uid); ?>-head">
              <div class="flex flex-col md:flex-row gap-5">
                <?php if (!empty($ev['image']['url'])): ?>
                  <img class="w-full md:w-1/5 h-auto rounded-lg object-cover self-start" src="<?php echo esc_url($ev['image']['url']); ?>" alt="<?php echo esc_attr($ev['image']['alt'] ?: ($ev['title'] ?? '')); ?>" loading="lazy">
                <?php endif; ?>
                <div class="flex-1 flex flex-col gap-3">
                  <div class="space-y-2 text-blue-600">
                    <?php if (!empty($ev['location'])): ?><div><i class="fa-solid fa-location-dot text-blue-600 mr-2"></i><?php echo esc_html($ev['location']); ?></div><?php endif; ?>
                    <?php if (!empty($ev['fee'])): ?><div><i class="fa-solid fa-tag text-blue-600 mr-2"></i><?php echo esc_html($ev['fee']); ?></div><?php endif; ?>
                  </div>
                  <?php if (!empty($ev['description'])): ?>
                    <div><?php echo wp_kses_post($ev['description']); ?></div>
                  <?php endif; ?>
                  <?php if (!empty($ev['links'])): ?>
                    <div class="flex flex-wrap gap-3">
                      <?php foreach ($ev['links'] as $row):
                        $lk = $row['link'] ?? null;
                        if (empty($lk['url'])) continue;
                        $lk_target = !empty($lk['target']) ? $lk['target'] : '_self';
                        ?>
                        <a href="<?php echo esc_url($lk['url']); ?>" target="<?php echo esc_attr($lk_target); ?>"<?php echo $lk_target === '_blank' ? ' rel="noopener"' : ''; ?> class="btn btn-primary w-fit">
                          <?php echo esc_html($lk['title'] ?: 'View details'); ?>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
