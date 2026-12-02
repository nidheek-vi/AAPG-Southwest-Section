<!-- venue -->
<?php
$location_section_title = get_field('location_section_title');
$event_locations = get_field('event_location');
$location_map = get_field('location_map');
if ($event_locations): ?>
  <section class="section mask-curve mask-curve-2" id="event-venue">
    <div class="container">
      <h3 class="font-bold text-center mt-2 mb-6">
        <?php echo esc_html($location_section_title ?: 'Event Venue'); ?>
      </h3>

      <?php
      foreach ($event_locations as $location_post):
        $location_id = $location_post->ID;
        $location_title = get_the_title($location_id);
        $address_group = get_field('address', $location_id);
        $map_group = get_field('map_data', $location_id);
        $phone = get_field('phone_number', $location_id);
        $email = get_field('email', $location_id);
        $website = get_field('website', $location_id);

        $address_parts = array_filter([
          $address_group['address1'] ?? '',
          $address_group['city'] ?? '',
          $address_group['state'] ?? '',
          $address_group['zip_code'] ?? '',
          $address_group['country'] ?? ''
        ]);
        $full_address = implode(', ', $address_parts);
        $map_url = (!empty($location_map['address'])) ? "https://maps.google.com/maps?q=" . urlencode($location_map['address']) . "&output=embed" : '';

        ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="mb-0">
            <div class="venue-card rounded-2xl p-4 bg-white flex items-baseline shadow-sm gap-2">
              <div
                class="bg-orange-500 text-orange-500 size-10 rounded-lg flex justify-center items-center shrink-0">
                <i class="fa-solid text-blue-700 fa-building"></i>
              </div>
              <div>
                <h5 class="mt-0 mb-2 text-blue-700">Venue</h5>
                <p><?php echo esc_html($location_title); ?></p>
              </div>
            </div>
          </div>
          <?php if ($full_address): ?>
            <div class="mb-0">
              <div class="venue-card rounded-2xl p-4 bg-white flex items-baseline shadow-sm gap-2">
                <div
                  class="bg-orange-500 text-orange-500 size-10 rounded-lg flex justify-center items-center shrink-0">
                  <i class="fa-solid text-blue-700 fa-location-dot"></i>
                </div>
                <div>
                  <h5 class="mt-0 mb-2 text-blue-700">Address</h5>
                  <p><?php echo esc_html($full_address); ?></p>
                </div>
              </div>
            </div>
          <?php endif; ?>
          <?php if ($phone): ?>
            <div class="mb-0">
              <div class="venue-card rounded-2xl p-4 bg-white flex items-baseline shadow-sm gap-2">
                <div
                  class="bg-orange-500 text-orange-500 size-10 rounded-lg flex justify-center items-center shrink-0">
                  <i class="fa-solid text-blue-700 fa-phone"></i>
                </div>
                <div>
                  <h5 class="mt-0 mb-2 text-blue-700">Phone</h5>
                  <?php if ($phone): ?>
                    <a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endif; ?>
          <?php if ($email): ?>
            <div class="mb-0">
              <div class="venue-card rounded-2xl p-4 bg-white flex items-baseline shadow-sm gap-2">
                <div
                  class="bg-orange-500 text-orange-500 size-10 rounded-lg flex justify-center items-center shrink-0">
                  <i class="fa-solid text-blue-700 fa-envelope"></i>
                </div>
                <div>
                  <h5 class="mt-0 mb-2 text-blue-700">Email</h5>
                  <?php if ($email): ?>
                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endif; ?>
          <?php if ($website): ?>
            <div class="mb-0">
              <div class="venue-card rounded-2xl p-4 bg-white flex items-baseline shadow-sm gap-2">
                <div
                  class="bg-orange-500 text-orange-500 size-10 rounded-lg flex justify-center items-center shrink-0">
                  <i class="fa-solid text-blue-700 fa-globe"></i>
                </div>
                <div>
                  <h5 class="mt-0 mb-2 text-blue-700">Website</h5>
                  <a href="<?php echo esc_url($website); ?>" class="inline-block break-words"
                    target="_blank"><?php echo esc_url($website); ?></a>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
        <?php if ($map_url):
          ?>
          <div class="venue-map-container">
            <iframe src="<?php echo esc_url($map_url); ?>" allowfullscreen="" loading="lazy"></iframe>
          </div>
        <?php endif; ?>

        <?php
      endforeach; ?>
    </div>
  </section>
<?php endif; ?>