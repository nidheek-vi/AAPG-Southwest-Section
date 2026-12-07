<section class="section left-img-hero full-banner bg-overlay<?php echo !empty($pc['banner']) ? ' has-bg-image' : ''; ?> text-white flex items-center relative"
  <?php if (!empty($pc['banner'])): ?> style="background-image: url('<?php echo esc_url($pc['banner']); ?>');" <?php endif; ?>>
  <div class="container relative z-10 px-3">
    <div class="text-center flex flex-col items-center gap-4">
      <?php if (!empty($pc['dates'])): ?>
        <div class="bg-blue-700 border border-blue-400 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 rounded-full px-6 py-3 mt-2">
          <span class="flex items-center gap-2 font-medium">
            <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
            <?php echo esc_html($pc['dates']); ?>
          </span>
        </div>
      <?php endif; ?>
      <h1 class="xl:text-6xl lg:text-5xl text-3xl font-semibold text-shadow m-0 leading-tight">
        <?php echo esc_html($pc['title']); ?>
      </h1>
      <?php if (!empty($pc['subtitle'])): ?>
        <div class="mx-auto text-lg lg:text-xl text-gray-100 max-w-6xl"><?php echo wp_kses_post($pc['subtitle']); ?></div>
      <?php endif; ?>
      <?php if (!empty($pc['location'])): ?>
        <div class="flex items-center gap-2 font-medium">
          <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
          <?php echo esc_html($pc['location']); ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($pc['hosted_by'])): ?>
        <div class="text-gray-100">Hosted by <?php echo esc_html($pc['hosted_by']); ?></div>
      <?php endif; ?>
      <?php if (!empty($pc['external']['url'])): ?>
        <div class="mt-4">
          <a href="<?php echo esc_url($pc['external']['url']); ?>" target="_blank" rel="noopener" class="btn btn-primary">
            <?php echo esc_html($pc['external']['title'] ?: 'Visit the official convention website'); ?>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
