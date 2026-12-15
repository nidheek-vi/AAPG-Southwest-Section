<?php
$place = trim($d['city'] . ($d['city'] && $d['state'] ? ', ' : '') . $d['state'] . ' ' . $d['zip']);
$has_contact = $d['person'] || $d['street'] || $place || $d['country'] || $d['phone'] || $d['phone2'] || $d['email'] || $d['website'];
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
            <h4 class="mt-0 mb-3 text-lg lg:text-xl xl:text-2xl"><?php echo esc_html($d['tagline']); ?></h4>
          <?php endif; ?>
          <?php if ($d['desc']): ?>
            <div class="md:text-lg text-gray-900 directory-description"><?php echo wp_kses_post($d['desc']); ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($has_contact): ?>
        <aside class="<?php echo $has_main ? '' : 'lg:col-span-3 max-w-xl'; ?>">
          <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 space-y-4">
            <h4 class="text-xl font-semibold text-blue-900 mb-4">Contact</h4>
            <?php if ($d['person']): ?>
              <div><i class="fa-solid fa-user text-blue-700 mr-3" aria-hidden="true"></i><?php echo esc_html($d['person']); ?></div>
            <?php endif; ?>
            <?php if ($d['street'] || $place || $d['country']): ?>
              <div class="flex gap-3">
                <i class="fa-solid fa-location-dot text-blue-700 mt-1" aria-hidden="true"></i>
                <address class="not-italic">
                  <?php if ($d['street']): ?><?php echo esc_html($d['street']); ?><br><?php endif; ?>
                  <?php if ($place): ?><?php echo esc_html($place); ?><br><?php endif; ?>
                  <?php echo esc_html($d['country']); ?>
                </address>
              </div>
            <?php endif; ?>
            <?php foreach ([$d['phone'], $d['phone2']] as $ph): if (!$ph) continue; ?>
              <div><i class="fa-solid fa-phone text-blue-700 mr-3" aria-hidden="true"></i><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $ph)); ?>"><?php echo esc_html($ph); ?></a></div>
            <?php endforeach; ?>
            <?php if ($d['email']): ?>
              <div><i class="fa-solid fa-envelope text-blue-700 mr-3" aria-hidden="true"></i><a href="mailto:<?php echo esc_attr($d['email']); ?>"><?php echo esc_html($d['email']); ?></a></div>
            <?php endif; ?>
            <?php if ($d['website']): ?>
              <div><i class="fa-solid fa-globe text-blue-700 mr-3" aria-hidden="true"></i><a href="<?php echo esc_url($d['website']); ?>" target="_blank" rel="noopener"><?php echo esc_html(preg_replace('#^https?://#', '', rtrim($d['website'], '/'))); ?></a></div>
            <?php endif; ?>
          </div>
        </aside>
      <?php endif; ?>
    </div>
  </div>
</section>
