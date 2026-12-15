<?php
$has_contact = !empty($d['contacts']);
$has_main = $d['tagline'] || $d['desc'] || $d['logo'];
?>
<section class="section directory-details">
  <div class="container">
    <?php if ($has_main): ?>
      <div class="<?php echo $has_contact ? 'mb-12' : ''; ?>">
        <?php if ($d['logo']): ?>
          <img class="max-h-32 w-auto object-contain mb-6" src="<?php echo esc_url($d['logo']); ?>" alt="<?php echo esc_attr($d['title']); ?>">
        <?php endif; ?>
        <?php if ($d['tagline']): ?>
          <h4 class="mt-0 mb-3 lg:text-lg"><?php echo esc_html($d['tagline']); ?></h4>
        <?php endif; ?>
        <?php if ($d['desc']): ?>
          <div class="md:text-lg text-gray-900 directory-description"><?php echo wp_kses_post($d['desc']); ?></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($has_contact): ?>
      <div class="<?php echo $has_main ? 'pt-10 border-t border-gray-200' : ''; ?>">
        <div class="mb-6">
          <div class="kicker"><?php echo esc_html($d['c_kicker']); ?></div>
          <h3 class="sub-title mt-0 mb-0"><?php echo esc_html($d['c_title']); ?></h3>
          <?php if ($d['c_desc']): ?>
            <div class="md:text-lg text-gray-800 mt-3"><?php echo wp_kses_post($d['c_desc']); ?></div>
          <?php endif; ?>
        </div>

        <?php if (!empty($d['contacts'])): ?>
          <?php
          // Literal class names (not built dynamically) so they stay in the compiled CSS.
          $col_classes = [
            1 => 'grid-cols-1',
            2 => 'grid-cols-1 sm:grid-cols-2',
            3 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
            4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
          ];
          $grid = $col_classes[$d['cols']] ?? $col_classes[2];
          ?>
          <div class="grid <?php echo esc_attr($grid); ?> gap-5">
            <?php foreach ($d['contacts'] as $c):
              $place = trim(($c['city'] ?? '') . (!empty($c['city']) && !empty($c['state']) ? ', ' : '') . ($c['state'] ?? '') . ' ' . ($c['zip'] ?? ''));
              $addr  = implode(', ', array_filter([$c['street'] ?? '', $place, $c['country'] ?? '']));
              $phones = array_filter([$c['phone'] ?? '', $c['phone_2'] ?? '']);
              $email = $c['email'] ?? '';
              $name  = $c['name'] ?? '';
              $site  = $c['website'] ?? '';
              $li    = $c['linkedin'] ?? '';
              if (!$name && !$addr && !$phones && !$email && !$site && !$li) continue;
              ?>
              <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col gap-3 hover:bg-gray-50 transition-all">
                <?php if ($name): ?>
                  <div class="flex items-center gap-3">
                    <span class="shrink-0 w-10 h-10 rounded-full bg-yellow-50 text-yellow-900 flex items-center justify-center"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                    <div class="font-semibold text-lg text-blue-900"><?php echo esc_html($name); ?></div>
                  </div>
                <?php endif; ?>
                <?php if ($addr): ?>
                  <div class="flex gap-3 text-sm text-gray-800"><i class="fa-solid fa-location-dot text-yellow-900 mt-1 w-4 text-center" aria-hidden="true"></i><span><?php echo esc_html($addr); ?></span></div>
                <?php endif; ?>
                <?php if ($phones): ?>
                  <div class="flex gap-3 text-sm"><i class="fa-solid fa-phone text-yellow-900 mt-1 w-4 text-center" aria-hidden="true"></i><span><?php
                    $links = [];
                    foreach ($phones as $ph) {
                      $links[] = '<a class="hover:text-black transition-all text-yellow-900 font-semibold" href="tel:' . esc_attr(preg_replace('/[^0-9+]/', '', $ph)) . '">' . esc_html($ph) . '</a>';
                    }
                    echo implode(' <span class="text-gray-400">/</span> ', $links);
                  ?></span></div>
                <?php endif; ?>
                <?php if ($email): ?>
                  <div class="flex gap-3 text-sm"><i class="fa-solid fa-envelope text-yellow-900 mt-1 w-4 text-center" aria-hidden="true"></i><a class="hover:text-black transition-all text-yellow-900 font-semibold break-all" href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></div>
                <?php endif; ?>
                <?php if ($site): ?>
                  <div class="flex gap-3 text-sm"><i class="fa-solid fa-globe text-yellow-900 mt-1 w-4 text-center" aria-hidden="true"></i><a class="hover:text-black transition-all text-yellow-900 font-semibold break-all" href="<?php echo esc_url($site); ?>" target="_blank" rel="noopener"><?php echo esc_html(preg_replace('#^https?://(www\.)?#', '', rtrim($site, '/'))); ?></a></div>
                <?php endif; ?>
                <?php if ($li): ?>
                  <div class="flex gap-3 text-sm"><i class="fa-brands fa-linkedin-in text-yellow-900 mt-1 w-4 text-center" aria-hidden="true"></i><a class="hover:text-black transition-all text-yellow-900 font-semibold" href="<?php echo esc_url($li); ?>" target="_blank" rel="noopener">LinkedIn profile</a></div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <div class="mt-5 flex justify-end">
          <a href="<?php echo esc_url(home_url('/directories/')); ?>" class="flex items-center gap-1.5 text-yellow-600 w-fit font-semibold">
            View all directories<i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
