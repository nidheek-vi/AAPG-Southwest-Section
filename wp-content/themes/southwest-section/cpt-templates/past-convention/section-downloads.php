<?php if (!empty($pc['downloads'])): ?>
  <section class="section event-sec" id="pc-downloads">
    <div class="container">
      <div class="text-left">
        <div class="kicker">Resources</div>
        <h3 class="sub-title mt-0 mb-8">Downloads</h3>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-10 lg:mt-12">
        <?php foreach ($pc['downloads'] as $d):
          $lk = $d['link'] ?? null;
          if (empty($lk['url'])) continue;
          $lk_target = !empty($lk['target']) ? $lk['target'] : '_self';
          ?>
          <a href="<?php echo esc_url($lk['url']); ?>" target="<?php echo esc_attr($lk_target); ?>"<?php echo $lk_target === '_blank' ? ' rel="noopener"' : ''; ?>
            class="flex items-start gap-3 bg-white border border-gray-200 rounded-lg px-5 py-4 font-semibold text-blue-900 no-underline hover:bg-blue-700 hover:text-white hover:shadow-lg transition-all duration-300">
            <i class="fa-solid fa-download text-2xl text-yellow-600"></i>
            <span class="flex flex-col gap-1">
              <span><?php echo esc_html($lk['title'] ?: 'Download'); ?></span>
              <?php if (!empty($d['description'])): ?>
                <div class="text-sm font-normal"><?php echo wp_kses_post($d['description']); ?></div>
              <?php endif; ?>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
