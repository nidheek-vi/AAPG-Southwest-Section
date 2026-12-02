<?php
$sponsor_section_title = get_field('sponsor_section_title');
$support_sponsor_section_title = get_field('support_sponsor_section_title');
if (!empty($sponsors) || !empty($support_sponsors)):
  ?>
  <section class="section mask-curve mask-curve-4 sponsors-design event-sec" id="event-sponsors">
    <div class="container">
      <div class="sponsors-section">
        <?php if($sponsor_section_title):?>
        <h3 class="font-medium text-center mt-2 mb-6">
          <?php echo esc_html($sponsor_section_title); ?>
        </h3>
        <?php endif;?>
        <?php if (!empty($sponsors)):
          // Group sponsors by logo_width so same-size logos share one row
          $grouped_by_width = [];
          foreach ($sponsors as $row) {
            $level = $row['sponsor_level'];
            // $logo_width = intval($row['logo_width'] ?: 200);
            $custom_width = intval($row['custom_width']);
            $default_width = intval($row['logo_width'] ?: 200);
            $logo_width = $custom_width ? $custom_width : $default_width;
            $sponsor_posts = $row['sponsor'];
            if (!$sponsor_posts)
              continue;

            foreach ($sponsor_posts as $sponsor_post) {
              $grouped_by_width[$logo_width][] = [
                'post' => $sponsor_post,
                'level' => $level,
                'width' => $logo_width,
              ];
            }
          }
          // Sort descending so largest logos appear first (400 → 300 → 200 → 150)
          krsort($grouped_by_width);
          ?>

          <?php foreach ($grouped_by_width as $logo_width => $items): ?>
            <div class="sponsor-grid mt-12">
              <?php foreach ($items as $item):
                $sponsor_id = $item['post']->ID;
                $title = get_the_title($sponsor_id);
                $logo = get_the_post_thumbnail_url($sponsor_id, 'large');
                $sponsor_url = get_field('website_link', $sponsor_id);
                $level = $item['level'];
                $w = $item['width'];
                ?>
                <div class="flex flex-col items-center gap-4 max-w-full">
                  <?php if ($sponsor_url): ?>
                    <a href="<?php echo esc_url($sponsor_url); ?>" target="_blank" class="sponsor-card max-w-full max-h-[200px]"
                      style="width:<?php echo esc_attr($w); ?>px">
                    <?php else: ?>
                      <div class="sponsor-card max-w-full max-h-[200px]" style="width:<?php echo esc_attr($w); ?>px">
                      <?php endif; ?>

                      <?php if ($logo): ?>
                        <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
                      <?php else: ?>
                        <div class="sponsor-initials text-blue-900 font-bold text-xl font-medium my-0 text-orange-500">
                          <?php
                          $initials = '';
                          $words = preg_split('/\s+/', $title);
                          foreach ($words as $word) {
                            $initials .= strtoupper(substr($word, 0, 1));
                          }
                          echo esc_html(substr($initials, 0, 2));
                          ?>
                        </div>
                      <?php endif; ?>

                      <?php if ($sponsor_url): ?>
                    </a>
                  <?php else: ?>
                  </div>
                <?php endif; ?>
                <p class="m-0 break-words text-center" style="width:<?php echo esc_attr($w); ?>px">
                  <?php echo esc_html($level); ?>
                </p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
      <?php if (!empty($support_sponsors)): ?>
        <div class="mt-12">
          <h2 class="font-medium mt-2 text-center mb-12 pt-12">
            <?php echo esc_html($support_sponsor_section_title ?: 'With Support From'); ?>
          </h2>
          <div class="sponsor-grid">
            <?php foreach ($support_sponsors as $support_sponsor):
              $support_sponsor_subtitle = $support_sponsor['subtitle'];
              $support_sponsor_id = $support_sponsor['sponsor']->ID;
              $title = get_the_title($support_sponsor_id);
              $logo = get_the_post_thumbnail_url($support_sponsor_id, 'large');
              $sponsor_url = get_field('website_link', $support_sponsor_id);
              ?>
              <div class="flex flex-col items-center gap-4">
                <?php if ($sponsor_url): ?>
                  <a href="<?php echo esc_url($sponsor_url); ?>" target="_blank" class="sponsor-card max" style="width: 200px;">
                  <?php else: ?>
                    <div class="sponsor-card" style="width: 200px;">
                    <?php endif; ?>
                    <?php if ($logo): ?>
                      <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
                    <?php else: ?>
                      <div class="sponsor-initials text-blue-900 font-bold text-xl font-medium my-0 text-orange-500">
                        <?php
                        $initials = '';
                        $words = preg_split('/\s+/', $title);
                        foreach ($words as $word) {
                          $initials .= strtoupper(substr($word, 0, 1));
                        }
                        echo esc_html(substr($initials, 0, 2));
                        ?>
                      </div>
                    <?php endif; ?>
                    <?php if ($sponsor_url): ?>
                  </a>
                <?php else: ?>
                </div>
              <?php endif; ?>
              <?php if ($support_sponsor_subtitle): ?>
                <p class="m-0 break-words text-center" style="width: 200px;">
                  <?php echo esc_html($support_sponsor_subtitle); ?>
                </p>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
    </div>
    </div>
  </section>
<?php endif; ?>