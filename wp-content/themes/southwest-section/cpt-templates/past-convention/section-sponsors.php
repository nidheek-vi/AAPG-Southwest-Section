<?php if (!empty($pc['sponsors'])): ?>
  <section class="section sponsors-design event-sec bg-yellow-50" id="pc-sponsors">
    <div class="container">
      <div class="text-center">
        <div class="kicker">Thank You</div>
        <h3 class="sub-title mt-0 mb-0"><?php echo esc_html($pc['sponsor_title'] ?: 'Sponsors & Exhibitors'); ?></h3>
      </div>
      <div class="flex flex-wrap justify-center items-start gap-8 mt-12">
        <?php foreach ($pc['sponsors'] as $sp):
          $sid = is_object($sp) ? $sp->ID : (int) $sp;
          $name = get_the_title($sid);
          $logo = get_the_post_thumbnail_url($sid, 'large');
          $url = get_field('website_link', $sid);
          $tag = $url ? 'a' : 'div';
          ?>
          <div class="flex flex-col items-center gap-4" style="width:200px">
            <<?php echo $tag; ?> <?php echo $url ? 'href="' . esc_url($url) . '" target="_blank" rel="noopener"' : ''; ?>
              class="flex items-center justify-center bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-lg transition-all duration-300 h-56 w-full">
              <?php if ($logo): ?>
                <img class="max-h-52 max-w-full" src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
              <?php else: ?>
                <span class="font-bold text-xl text-yellow-600 text-center"><?php echo esc_html($name); ?></span>
              <?php endif; ?>
            </<?php echo $tag; ?>>
            <?php if ($logo): ?>
              <p class="text-sm font-bold uppercase tracking-wide text-gray-600 m-0 break-words text-center"><?php echo esc_html($name); ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
