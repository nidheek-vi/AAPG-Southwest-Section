<?php
$place = trim($d['city'] . ($d['city'] && $d['state'] ? ', ' : '') . $d['state'] . ' ' . $d['zip']);
$has_contact = $d['person'] || $d['street'] || $place || $d['country'] || $d['phone'] || $d['phone2'] || $d['email'] || $d['website'] || $d['linkedin'];
$has_main = $d['tagline'] || $d['desc'] || $d['logo'];
?>
<section class="section directory-details">
  <div class="container">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <?php if ($has_main): ?>
        <div class="<?php echo $has_contact ? 'lg:col-span-2' : 'lg:col-span-3'; ?>">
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
        <aside class="self-start lg:sticky <?php echo $has_main ? '' : 'lg:col-span-3 max-w-xl'; ?>" style="top:7rem;">
          <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100">
            <div class="bg-blue-600 text-white px-6 py-5">
              <div class="kicker mb-1"><?php echo esc_html($d['c_kicker']); ?></div>
              <h4 class="text-xl lg:text-2xl font-semibold text-white m-0"><?php echo esc_html($d['c_title']); ?></h4>
            </div>
            <?php
            $rows = [];
            if ($d['person']) {
              $rows[] = ['fa-user', 'Contact Person', esc_html($d['person'])];
            }
            if ($d['street'] || $place || $d['country']) {
              $addr = [];
              foreach ([$d['street'], $place, $d['country']] as $line) {
                if ($line) { $addr[] = esc_html($line); }
              }
              $rows[] = ['fa-location-dot', 'Address', implode(', ', $addr)];
            }
            $phones = [];
            foreach ([$d['phone'], $d['phone2']] as $ph) {
              if ($ph) {
                $phones[] = '<a class="hover:text-black transition-all text-yellow-900" href="tel:' . esc_attr(preg_replace('/[^0-9+]/', '', $ph)) . '">' . esc_html($ph) . '</a>';
              }
            }
            if ($phones) {
              $rows[] = ['fa-phone', 'Phone', implode(' / ', $phones)];
            }
            if ($d['email']) {
              $rows[] = ['fa-envelope', 'Email', '<a class="hover:text-black transition-all text-yellow-900 break-all" href="mailto:' . esc_attr($d['email']) . '">' . esc_html($d['email']) . '</a>'];
            }
            if ($d['website']) {
              $rows[] = ['fa-globe', 'Website', '<a class="hover:text-black transition-all text-yellow-900 break-all" href="' . esc_url($d['website']) . '" target="_blank" rel="noopener">' . esc_html(preg_replace('#^https?://#', '', rtrim($d['website'], '/'))) . '</a>'];
            }
            if ($d['linkedin']) {
              $rows[] = ['fa-brands fa-linkedin-in', 'LinkedIn', '<a class="hover:text-black transition-all text-yellow-900" href="' . esc_url($d['linkedin']) . '" target="_blank" rel="noopener">LinkedIn profile</a>'];
            }
            ?>
            <div class="p-6 space-y-5">
              <?php foreach ($rows as $r): ?>
                <div class="flex gap-4 items-start">
                  <span class="shrink-0 w-10 h-10 rounded-lg bg-yellow-50 text-yellow-900 flex items-center justify-center">
                    <i class="<?php echo esc_attr(strpos($r[0], 'fa-brands') === 0 ? $r[0] : 'fa-solid ' . $r[0]); ?>" aria-hidden="true"></i>
                  </span>
                  <div>
                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-600"><?php echo esc_html($r[1]); ?></div>
                    <div class=""><?php echo wp_kses_post($r[2]); ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="mt-5 flex justify-end">
            <a href="<?php echo esc_url(home_url('/directories/')); ?>" class="flex items-center gap-1.5 text-yellow-600 w-fit font-semibold">
              View all directories<i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </aside>
      <?php endif; ?>
    </div>
  </div>
</section>
