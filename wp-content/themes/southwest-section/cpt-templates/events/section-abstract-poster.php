<!-- abstracts posters info -->
<?php
if ($actions):
  // Calculate if not already passed from parent
  $abstracts = $abstracts ?? vivansh_process_event_action(vivansh_get_event_action($actions, 'call_for_abstracts'), $event_dates);
  $posters = $posters ?? vivansh_process_event_action(vivansh_get_event_action($actions, 'call_for_posters'), $event_dates);

  if ($abstracts || $posters):
    ?>
    <section class="section event-sec" id="abstract-poster-info">
      <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <?php if ($abstracts):
            $section_title = $abstracts['section_title'] ?? '';
            $title = $abstracts['cta_text'] ?? '';
            $link = $abstracts['link'] ?? null;
            $desc = $abstracts['additional_info'] ?? "";
            ?>
            <div class="w-full mx-auto">
              <div class="bg-white border-t-4 border-yellow-600 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 h-full p-6 md:p-10 flex flex-col">
                <h4 class="font-semibold text-2xl mb-4 mt-0 text-blue-700">
                  <?php echo esc_html($section_title ?: 'Submit an Abstract'); ?>
                </h4>
                <?php if (isset($abstracts['days_left'])): ?>
                  <div class="text-lg font-bold mb-4">
                    Call for Abstract ends in <span class="bg-yellow-600 text-white px-3 py-0.5 rounded-full">
                      <?php echo $abstracts['days_left']; ?></span>
                    <?php echo _n('day', 'days', $abstracts['days_left']); ?>
                  </div>
                <?php endif; ?>
                <!-- <p class="text-xl font-semibold mb-2 flex-1">
                  <?php echo esc_html($title); ?>
                </p> -->
                <?php if ($desc): ?>
                  <div class="text-base text-gray-700 flex-1">
                    <?php echo wp_kses_post($desc); ?>
                  </div>
                <?php endif; ?>
                <?php if ($link): ?>
                  <a href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"
                    class="btn btn-secondary w-fit mt-6" download>
                    <?php echo esc_html($link['title']); ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($posters):
            $section_title = $posters['section_title'] ?? '';
            $title = $posters['cta_text'] ?? '';
            $link = $posters['link'] ?? null;
            $desc = $posters['additional_info'] ?? "";
            ?>
            <div class="w-full mx-auto">
              <div class="bg-white border-t-4 border-yellow-600 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 h-full p-6 md:p-10 flex flex-col">
                <h4 class="font-semibold text-2xl mb-4 mt-0 text-blue-700">
                  <?php echo esc_html($section_title ?: 'Submit a Poster'); ?>
                </h4>
                <?php if (isset($posters['days_left'])): ?>
                  <div class="text-lg font-bold mb-4">
                    Call for Posters ends in <span class="bg-yellow-600 text-white px-3 py-0.5 rounded-full">
                      <?php echo $posters['days_left']; ?></span>
                    <?php echo _n('day', 'days', $posters['days_left']); ?>
                  </div>
                <?php endif; ?>
                <!-- <p class="text-xl font-semibold mb-2 flex-1">
                  <?php echo esc_html($title); ?>
                </p> -->
                <?php if ($desc): ?>
                  <div class="text-base text-gray-700 flex-1">
                    <?php echo wp_kses_post($desc); ?>
                  </div>
                <?php endif; ?>
                <?php if ($link): ?>
                  <a href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"
                    class="btn btn-secondary w-fit mt-6">
                    <?php echo esc_html($link['title']); ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
<?php endif; ?>