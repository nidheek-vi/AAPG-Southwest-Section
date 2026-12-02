<!-- lodging -->
<?php
$lodging_section_title = get_field('lodging_section_title');
if ($lodging_rows): ?>
  <section class="section mask-curve mask-curve-2 event-sec" id="event-lodging">
    <div class="container">
      <h3 class="text-center mt-2 mb-12">
        <?php echo esc_html($lodging_section_title ?: 'Lodging'); ?>
      </h3>
      <div class="flex flex-col gap-12">
        <?php foreach ($lodging_rows as $index => $row):
          $info = $row['info'] ?? '';
          $link = $row['link'] ?? '';
          $locations = $row['location'] ?? [];

          $link_url = $link['url'] ?? '';
          $link_title = $link['title'] ?? 'Booking Info';
          $link_target = $link['target'] ?? '_blank';
          ?>
          <div>
            <?php if ($info || $link_url): ?>
              <div class="lodging-info-box">
                <?php if ($info): ?>
                  <div class="mb-4">
                    <?php echo wp_kses_post($info); ?>
                  </div>
                <?php endif; ?>

                <?php if ($link_url): ?>
                  <div>
                    <a href="<?php echo esc_url($link_url); ?>" class="btn btn-primary rounded-full"
                      target="<?php echo esc_attr($link_target); ?>" rel="noopener">
                      <?php echo esc_html($link_title); ?>
                    </a>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <?php if (!empty($locations)): ?>
              <div class="my-6">
                <?php foreach ($locations as $location_post):
                  $location_id = $location_post->ID;
                  $location_title = get_the_title($location_id);
                  $address_group = get_field('address', $location_id);
                  $map_group = get_field('map_data', $location_id);
                  $phone = get_field('phone_number', $location_id);
                  $email = get_field('email', $location_id);
                  $website = get_field('website', $location_id);

                  // Use ACF image field instead of featured image
                  $image_url_full = get_the_post_thumbnail_url($location_id);

                  $address_parts = array_filter([
                    $address_group['address1'] ?? '',
                    $address_group['city'] ?? '',
                    $address_group['state'] ?? '',
                    $address_group['zip_code'] ?? '',
                    $address_group['country'] ?? ''
                  ]);
                  $full_address = implode(', ', $address_parts);
                  $map_url = $map_group['mapurl'] ?? '';
                  ?>

                  <div class="p-6 rounded-2xl shadow-sm border-0 mb-4">
                    <div class="grid grid-cols-1 <?= $image_url_full ? 'md:grid-cols-12' : ''; ?> items-start">
                      <?php if ($image_url_full): ?>
                        <div class="text-center md:col-span-5 lg:col-span-4 md:pr-6 pb-6 md:pb-0">
                          <img src="<?php echo esc_url($image_url_full); ?>" alt="<?php echo esc_attr($location_title); ?>"
                            class="rounded-2xl shadow-sm object-contain w-fit max-h-[300px] max-w-full">
                        </div>
                      <?php endif; ?>
                      <div class="<?= $image_url_full ? 'md:col-span-7 lg:col-span-8' : ''; ?>">
                        <div class="location-details grow">
                          <h2 class="text-2xl font-bold mb-4 mt-0">

                            <?php echo esc_html($location_title); ?>
                          </h2>
                          <?php if ($full_address): ?>
                            <div class="flex items-start mb-4">
                              <div class="shrink-0">
                                <i class="fa-light fa-location-dot text-xl text-orange-500 mt-1"></i>
                              </div>
                              <div class="ml-2">
                                <p class="text-base mb-0"><?php echo esc_html($full_address); ?></p>
                              </div>
                            </div>
                          <?php endif; ?>
                          <div class="flex flex-wrap gap-4 mb-2">
                            <?php if ($phone): ?>
                              <div class="flex items-center">
                                <i class="fa-light fa-phone text-lg text-orange-500 mr-2"></i>
                                <a href="tel:<?php echo esc_attr($phone); ?>" class="font-medium no-underline hover:text-orange-500">
                                  <?php echo esc_html($phone); ?>
                                </a>
                              </div>
                            <?php endif; ?>
                            <?php if ($email): ?>
                              <div class="flex items-center">
                                <i class="fa-light fa-envelope text-lg text-orange-500 mr-2"></i>
                                <a href="mailto:<?php echo esc_attr($email); ?>"
                                  class="font-medium no-underline hover:text-orange-500">
                                  <?php echo esc_html($email); ?>
                                </a>
                              </div>
                            <?php endif; ?>
                          </div>
                          <?php if ($website): ?>
                            <div class="flex items-baseline mb-4">
                              <i class="fa-light fa-globe text-lg text-orange-500 mr-2"></i>
                              <a href="<?php echo esc_url($website); ?>" target="_blank"
                                class="font-medium no-underline hover:text-orange-500 break-words">
                                <?php echo esc_html($website); ?>
                              </a>
                            </div>
                          <?php endif; ?>
                        </div>

                        <?php if ($map_url): ?>
                          <div class="mt-auto">
                            <a href="<?php echo esc_url($map_url); ?>" target="_blank" class="btn bg-orange-500 text-white hover:bg-orange-600 rounded-full">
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