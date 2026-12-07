<?php if (!empty($pc['photos'])): ?>
  <section class="section event-sec" id="pc-photos">
    <div class="container">
      <div class="text-left">
        <div class="kicker">Gallery</div>
        <h3 class="sub-title mt-0 mb-8">Convention Photos</h3>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 py-5 mt-10 lg:mt-12">
        <?php foreach ($pc['photos'] as $img): ?>
          <a href="<?php echo esc_url($img['url']); ?>" target="_blank" rel="noopener" class="block overflow-hidden rounded-lg shadow bg-gray-50 hover:bg-gray-100 transition-all">
            <div class="max-w-full h-40 md:h-56 flex items-center justify-center p-3">
              <img class="max-h-full max-w-full object-contain" src="<?php echo esc_url($img['sizes']['medium_large'] ?? $img['url']); ?>" alt="<?php echo esc_attr($img['alt']); ?>" loading="lazy">
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
