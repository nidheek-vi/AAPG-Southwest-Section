<!-- lodging -->
<?php
$lodging_section_title = get_field('lodging_section_title');
if ($lodging_rows): ?>
  <section class="section event-sec bg-gray-50" id="event-lodging">
    <div class="container">
      <div class="text-center mb-10">
        <div class="kicker">Stay</div>
        <h3 class="sub-title mt-0 mb-0">
          <?php echo esc_html($lodging_section_title ?: 'Lodging'); ?>
        </h3>
      </div>
      <div class="flex flex-col gap-8">
        <?php foreach ($lodging_rows as $index => $row):
          $info = $row['info'] ?? '';
          $link = $row['link'] ?? '';
          $lodging_location = $row['lodging_location'] ?? [];

          $link_url = $link['url'] ?? '';
          $link_title = $link['title'] ?? 'Booking Info';
          $link_target = $link['target'] ?? '_blank';
          ?>
          <div>
            <?php if ($info || $link_url): ?>
              <div class="bg-white border-l-4 border-yellow-600 rounded-xl shadow-md p-6">
                <?php if ($info): ?>
                  <div class="mb-4">
                    <?php echo wp_kses_post($info); ?>
                  </div>
                <?php endif; ?>

                <?php if ($link_url): ?>
                  <div>
                    <a href="<?php echo esc_url($link_url); ?>" class="btn btn-secondary w-fit"
                      target="<?php echo esc_attr($link_target); ?>" rel="noopener">
                      <?php echo esc_html($link_title); ?>
                    </a>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <?php if (!empty(array_filter($lodging_location))): ?>
              <div class="my-6">
                <?php foreach ([$lodging_location] as $unused):
                  $location_title = $lodging_location['venue_name'] ?? '';
                  $address_group = $lodging_location;
                  $phone = $lodging_location['phone_number'] ?? '';
                  $email = $lodging_location['email'] ?? '';
                  $website = $lodging_location['website'] ?? '';
                  $lodging_image = $lodging_location['image'] ?? '';
                  $image_url_full = is_array($lodging_image)
                    ? ($lodging_image['sizes']['large'] ?? $lodging_image['url'] ?? '')
                    : (is_numeric($lodging_image) ? wp_get_attachment_image_url((int) $lodging_image, 'large') : (string) $lodging_image);

                  $address_parts = array_filter([
                    $address_group['address1'] ?? '',
                    $address_group['city'] ?? '',
                    $address_group['state'] ?? '',
                    $address_group['zip_code'] ?? '',
                    $address_group['country'] ?? ''
                  ]);
                  $full_address = implode(', ', $address_parts);
                  $map_url = $lodging_location['directions_url'] ?? '';
                  ?>

                  <div class="border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 md:p-8 mb-4">
                    <div class="grid grid-cols-1 <?= $image_url_full ? 'md:grid-cols-12' : ''; ?> items-start">
                      <?php if ($image_url_full): ?>
                        <div class="text-center md:col-span-5 lg:col-span-4 md:pr-6 pb-6 md:pb-0">
                          <img src="<?php echo esc_url($image_url_full); ?>" alt="<?php echo esc_attr($location_title); ?>"
                            class="rounded-xl object-contain w-fit max-h-64 max-w-full">
                        </div>
                      <?php endif; ?>
                      <div class="<?= $image_url_full ? 'md:col-span-7 lg:col-span-8' : ''; ?>">
                        <div class="location-details flex-1">
                          <h2 class="text-2xl font-semibold text-blue-700 mb-4 mt-0">

                            <?php echo esc_html($location_title); ?>
                          </h2>
                          <?php if ($full_address): ?>
                            <div class="flex items-start mb-4">
                              <div class="shrink-0">
                                <i class="fa-light fa-location-dot text-xl text-yellow-600 mt-1"></i>
                              </div>
                              <div class="ml-2">
                                <p class="text-base mb-0"><?php echo esc_html($full_address); ?></p>
                              </div>
                            </div>
                          <?php endif; ?>
                          <div class="flex flex-wrap gap-4 mb-2">
                            <?php if ($phone): ?>
                              <div class="flex items-center">
                                <i class="fa-light fa-phone text-lg text-yellow-600 mr-2"></i>
                                <a href="tel:<?php echo esc_attr($phone); ?>" class="font-medium no-underline hover:text-yellow-600">
                                  <?php echo esc_html($phone); ?>
                                </a>
                              </div>
                            <?php endif; ?>
                            <?php if ($email): ?>
                              <div class="flex items-center">
                                <i class="fa-light fa-envelope text-lg text-yellow-600 mr-2"></i>
                                <a href="mailto:<?php echo esc_attr($email); ?>"
                                  class="font-medium no-underline hover:text-yellow-600">
                                  <?php echo esc_html($email); ?>
                                </a>
                              </div>
                            <?php endif; ?>
                          </div>
                          <?php if ($website): ?>
                            <div class="flex items-baseline mb-4">
                              <i class="fa-light fa-globe text-lg text-yellow-600 mr-2"></i>
                              <a href="<?php echo esc_url($website); ?>" target="_blank"
                                class="font-medium no-underline hover:text-yellow-600 break-words">
                                <?php echo esc_html($website); ?>
                              </a>
                            </div>
                          <?php endif; ?>
                        </div>

                        <?php if ($map_url): ?>
                          <div class="mt-auto">
                            <a href="<?php echo esc_url($map_url); ?>" target="_blank" class="btn btn-primary w-fit">
                              Get Directions <i class="fa-light fa-arrow-up-right-from-square ml-2"></i>
                            </a>
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                  <?php
                endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>