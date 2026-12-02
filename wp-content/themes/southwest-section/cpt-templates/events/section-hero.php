<!-- top section -->
<?php $event_date_range = vivansh_format_event_date_range($event_dates); ?>
<section class="section left-img-hero full-banner bg-overlay text-white flex items-center relative"
  <?php if (!empty($banner_image)): ?> style="background-image: url('<?php echo esc_url($banner_image); ?>');" <?php endif; ?>>
  <div class="container relative z-10 px-3">
    <div class="text-center flex flex-col items-center gap-3">

      <?php if (!empty($event_date_range)): ?>
        <div class="d-inline-flex items-center gap-2 bg-white px-3 py-2 rounded-full text-yellow-900 font-semibold mb-2">
          <i class="fa-solid fa-calendar-days text-secondary"></i>
          <span><?php echo esc_html($event_date_range); ?></span>
        </div>
      <?php endif; ?>

      <h1 class="xl:text-5xl lg:text-4xl text-3xl fw-bold text-shadow m-0">
        <?php echo esc_html($title); ?>
      </h1>

      <?php if (!empty($event_subtitle)): ?>
        <div class="lg:mt-5 mx-auto text-lg lg:text-xl">
          <?php echo wp_kses_post($event_subtitle); ?>
        </div>
      <?php endif; ?>
      <div class="d-flex flex-column align-items-center gap-2 mt-3">
        <?php if (!empty($event_location)):
          $location = $event_location[0]; ?>
          <div class="d-flex align-items-center text-start gap-2">
            <i class="fa-light fa-location-dot text-orange"></i>
            <span class="fw-medium">
              <?php echo esc_html(get_the_title($location->ID)); ?>
            </span>
          </div>
        <?php endif; ?>
      </div>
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
        <div class="mt-5 flex flex-wrap justify-center gap-4">
          <?php foreach ($hero_buttons as $hero_button): ?>
            <a href="<?php echo esc_url($hero_button['url']); ?>" target="<?php echo esc_attr($hero_button['target']); ?>"
              <?php echo $hero_button['target'] === '_blank' ? 'rel="noopener"' : ''; ?>
              class="btn btn-secondary">
              <?php echo esc_html($hero_button['text']); ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>