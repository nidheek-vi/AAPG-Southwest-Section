<!-- top section -->
<?php $event_date_range = vivansh_format_event_date_range($event_dates); ?>
<section class="section left-img-hero full-banner bg-overlay<?php echo !empty($banner_image) ? ' has-bg-image' : ''; ?> text-white flex items-center relative"
  <?php if (!empty($banner_image)): ?> style="background-image: url('<?php echo esc_url($banner_image); ?>');" <?php endif; ?>>
  <div class="container relative z-10 px-3">
    <div class="text-center flex flex-col items-center gap-4 max-w-4xl mx-auto">
      <?php if (!empty($event_date_range)): ?>
        <div class="bg-blue-700 border border-blue-400 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 rounded-full px-6 py-3 mt-2">
          <?php if (!empty($event_date_range)): ?>
            <span class="flex items-center gap-2 font-medium">
              <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
              <?php echo esc_html($event_date_range); ?>
            </span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <h1 class="xl:text-6xl lg:text-5xl text-3xl font-semibold text-shadow m-0 leading-tight">
        <?php echo esc_html($title); ?>
      </h1>

      <?php if (!empty($event_subtitle)): ?>
        <div class="mx-auto text-lg lg:text-xl text-gray-100 max-w-3xl">
          <?php echo wp_kses_post($event_subtitle); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($event_location)): ?>
          <?php if (!empty($event_location)): ?>
            <div class="flex items-center gap-2 font-medium">
              <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
              <?php echo esc_html($event_location); ?>
            </div>
          <?php endif; ?>
      <?php endif; ?>
      <?php
      // Hero CTA from the event's Actions tab.
      $hero_today = new DateTime('today', wp_timezone());
      $hero_event_end = aapg_parse_event_datetime($event_dates['event_end_date'] ?? '');
      if ($hero_event_end) {
        $hero_event_end->setTime(23, 59, 59);
      }
      $hero_buttons = [];

      // Only one button is shown: the first active action in this priority order.
      $hero_priority = ['registration', 'workshop_brochure', 'call_for_abstracts', 'call_for_posters'];
      $hero_actions = [];
      if (is_array($actions)) {
        foreach ($hero_priority as $priority_layout) {
          foreach ($actions as $candidate) {
            if (($candidate['acf_fc_layout'] ?? '') === $priority_layout) {
              $hero_actions[] = $candidate;
            }
          }
        }
      }

      if (!empty($hero_actions) && !($hero_event_end && $hero_today > $hero_event_end)) {
        foreach ($hero_actions as $action) {
          $layout = $action['acf_fc_layout'] ?? '';
          $cta_text = trim($action['cta_text'] ?? '');
          if ($cta_text === '') {
            continue;
          }

          // Publish / expiry window (registration expires with the event).
          $publish_date = DateTime::createFromFormat('d/m/Y', $action['publish_date'] ?? '', wp_timezone());
          if ($publish_date && $hero_today < $publish_date->setTime(0, 0)) {
            continue;
          }
          $expiry_date = DateTime::createFromFormat('d/m/Y', $action['expiry_date'] ?? '', wp_timezone());
          if ($expiry_date && $hero_today > $expiry_date->setTime(23, 59, 59)) {
            continue;
          }

          $link_url = '';
          $target = '_self';
          switch ($layout) {
            case 'registration':
              $link = $action['link'] ?? '';
              $link_url = is_array($link) ? ($link['url'] ?? '') : $link;
              $target = is_array($link) && !empty($link['target']) ? $link['target'] : '_blank';
              break;
            case 'workshop_brochure':
              $brochure = $action['brochure'] ?? '';
              $link_url = is_array($brochure) ? ($brochure['url'] ?? '') : $brochure;
              $target = '_blank';
              break;
            case 'call_for_abstracts':
            case 'call_for_posters':
              $link_url = '#abstract-poster-info';
              break;
          }

          if ($link_url !== '') {
            $hero_buttons[] = ['url' => $link_url, 'target' => $target, 'text' => $cta_text];
            break; // highest-priority active action wins
          }
        }
      }
      ?>
      <?php if (!empty($hero_buttons)): ?>
        <div class="mt-4 flex flex-wrap justify-center gap-4">
          <?php foreach ($hero_buttons as $hero_button): ?>
            <a href="<?php echo esc_url($hero_button['url']); ?>" target="<?php echo esc_attr($hero_button['target']); ?>"
              <?php echo $hero_button['target'] === '_blank' ? 'rel="noopener"' : ''; ?>
              class="btn btn-primary">
              <?php echo esc_html($hero_button['text']); ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>