<!-- venue -->
<?php
$location_section_title = get_field('location_section_title');
$venue = get_field('event_venue');
$venue_name = $venue['venue_name'] ?? '';
$phone = $venue['phone_number'] ?? '';
$email = $venue['email'] ?? '';
$website = $venue['website'] ?? '';
$full_address = implode(', ', array_filter([
  $venue['address1'] ?? '',
  $venue['city'] ?? '',
  $venue['state'] ?? '',
  $venue['zip_code'] ?? '',
  $venue['country'] ?? ''
]));
if ($venue_name || $full_address || $phone || $email || $website): ?>
  <section class="section mask-curve mask-curve-2" id="event-venue">
    <div class="container">
      <h3 class="font-bold text-center mt-2 mb-6">
        <?php echo esc_html($location_section_title ?: 'Event Venue'); ?>
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php
        $cards = [
          ['Venue', 'fa-building', $venue_name ? esc_html($venue_name) : ''],
          ['Address', 'fa-location-dot', $full_address ? esc_html($full_address) : ''],
          ['Phone', 'fa-phone', $phone ? '<a href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a>' : ''],
          ['Email', 'fa-envelope', $email ? '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>' : ''],
          ['Website', 'fa-globe', $website ? '<a href="' . esc_url($website) . '" class="inline-block break-words" target="_blank" rel="noopener">' . esc_html($website) . '</a>' : ''],
        ];
        foreach ($cards as [$label, $icon, $content]):
          if (!$content) continue; ?>
          <div class="mb-0">
            <div class="venue-card rounded-2xl p-4 bg-white flex items-baseline shadow-sm gap-2">
              <div class="bg-orange-500 text-orange-500 size-10 rounded-lg flex justify-center items-center shrink-0">
                <i class="fa-solid text-blue-700 <?php echo esc_attr($icon); ?>"></i>
              </div>
              <div>
                <h5 class="mt-0 mb-2 text-blue-700"><?php echo esc_html($label); ?></h5>
                <?php echo $content; // escaped above ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
