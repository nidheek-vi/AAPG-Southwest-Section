<?php if (!empty($pc['sessions'])): ?>
  <section class="section event-sec bg-yellow-50" id="pc-sessions">
    <div class="container">
      <div class="text-left">
        <div class="kicker">Technical Sessions</div>
        <h3 class="sub-title mt-0 mb-8">List of Talks</h3>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10 lg:mt-12">
        <?php foreach ($pc['sessions'] as $s):
          $talks = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($s['talks'] ?? ''))));
          ?>
          <div class="bg-white rounded-lg shadow-md p-5">
            <h4 class="text-xl font-semibold text-blue-900 mt-0 mb-3"><?php echo esc_html($s['title'] ?? ''); ?></h4>
            <ol class="list-decimal pl-5 space-y-2 text-gray-800 m-0">
              <?php foreach ($talks as $t): ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?>
            </ol>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
