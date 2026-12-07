<?php if (!empty($pc['intro'])): ?>
  <section class="section event-sec" id="pc-about">
    <div class="container">
      <h3 class="sub-title mt-0 mb-0">About the Convention</h3>
      <div class="md:text-lg text-gray-800"><?php echo wp_kses_post($pc['intro']); ?></div>
    </div>
  </section>
<?php endif; ?>
