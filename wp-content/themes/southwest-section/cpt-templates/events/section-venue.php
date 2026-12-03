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
  <section class="section event-sec" id="event-venue">
    <div class="container">
      <div class="text-center mb-10"><div class="kicker">Location</div><h3 class="sub-title mt-0 mb-0">
        <?php echo esc_html($location_section_title ?: 'Event Venue'); ?>
      </h3></div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php
        $cards = [
          ['Venue', 'fa-building', $venue_name ? esc_html($venue_name) : ''],
          ['Address', 'fa-location-dot', $full_address ? esc_html($full_address) : ''],
          ['Phone', 'fa-phone', $phone ? '<a class="text-blue-400 hover:text-yellow-600" href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a>' : ''],
          ['Email', 'fa-envelope', $email ? '<a class="text-blue-400 hover:text-yellow-600" href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>' : ''],
          ['Website', 'fa-globe', $website ? '<a href="' . esc_url($website) . '" class="inline-block break-words text-blue-400 hover:text-yellow-600" target="_blank" rel="noopener">' . esc_html($website) . '</a>' : ''],
        ];
        foreach ($cards as [$label, $icon, $content]):
          if (!$content) continue; ?>
          <div class="mb-0">
            <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-5 flex items-start gap-4 h-full">
              <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 bg-blue-700 text-white">
                <i class="fa-solid <?php echo esc_attr($icon); ?>"></i>
              </div>
              <div>
                <h5 class="mt-0 mb-1 text-sm uppercase tracking-wide text-gray-500 font-semibold"><?php echo esc_html($label); ?></h5>
                <?php echo $content; // escaped above ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
