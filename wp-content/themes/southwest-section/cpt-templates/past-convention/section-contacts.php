<?php if (!empty($pc['contacts'])): ?>
  <section class="section event-sec bg-yellow-50" id="pc-contacts">
    <div class="container">
      <div class="text-left">
        <div class="kicker">Get in Touch</div>
        <h3 class="sub-title mt-0 mb-8">Convention Contacts</h3>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10 lg:mt-12">
        <?php foreach ($pc['contacts'] as $c): ?>
          <div class="bg-white rounded-lg shadow-md p-5">
            <?php if (!empty($c['role'])): ?><div class="kicker"><?php echo esc_html($c['role']); ?></div><?php endif; ?>
            <h4 class="text-xl font-semibold text-blue-900 mt-0 mb-3"><?php echo esc_html($c['name'] ?? ''); ?></h4>
            <div class="text-gray-800 text-sm space-y-2">
              <?php if (!empty($c['email'])): ?><div><i class="fa-solid fa-envelope text-blue-700 mr-2"></i><a href="mailto:<?php echo esc_attr($c['email']); ?>" class="text-blue-700"><?php echo esc_html($c['email']); ?></a></div><?php endif; ?>
              <?php if (!empty($c['phone'])): ?><div><i class="fa-solid fa-phone text-blue-700 mr-2"></i><?php echo esc_html($c['phone']); ?></div><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
