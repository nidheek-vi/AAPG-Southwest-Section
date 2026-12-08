<?php if (!empty($pc['intro'])): ?>
  <section class="section event-sec" id="pc-about">
    <div class="container">
      <?php pc_section_heading($pc, 'about', 'left', '', 'About the Convention', 'mb-0'); ?>
      <div class="md:text-lg text-gray-800"><?php echo wp_kses_post($pc['intro']); ?></div>
    </div>
  </section>
<?php endif; ?>
