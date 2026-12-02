<?php
// Visibility (publish/expire window + has content) is computed once in single.php
// as $sponsorship_exhibit_active so the hero CTA, nav link and this section stay in sync.
$se_group    = isset($sponsorship_exhibit) ? $sponsorship_exhibit : (get_field('sponsorship_exhibit') ?: []);
$se_title    = $sponsorship_exhibit_title ?? ($se_group['sponsorship_title'] ?? '');
$se_cta_text = $sponsorship_exhibit_cta ?? ($se_group['cta_text'] ?? '');
$se_file     = $sponsorship_exhibit_file ?? ($se_group['file_upload'] ?? '');
$se_info     = $sponsorship_exhibit_info ?? ($se_group['sponsorship_info'] ?? '');

if (!empty($sponsorship_exhibit_active)):
    $se_file_url    = $se_file['url'] ?? '';
    $se_file_title  = $se_file['title'] ?? 'Download';
    $se_file_target = $se_file['target'] ?? '_blank';
    ?>
    <section class="section mask-curve mask-curve-4 event-sec" id="sponsorhips-exhibit">
      <div class="container">
        <div class="mb-6">
          <h3 class="font-bold mb-2">
            <?php echo esc_html($se_title); ?>
          </h3>
        </div>

        <?php if (!empty($se_info)): ?>
          <div class="text-base text-left mb-6">
            <?php echo wp_kses_post($se_info); ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($se_file_url)): ?>
          <a href="<?php echo esc_url($se_file_url); ?>" target="<?php echo esc_attr($se_file_target ?: '_blank'); ?>"
            rel="noopener" class="btn bg-orange-500 text-white hover:bg-orange-600 text-left">
            <?php echo esc_html($se_file_title ?: 'Download'); ?>
            <i class="fa-solid fa-download ml-2"></i>
          </a>
        <?php endif; ?>
      </div>
    </section>
<?php endif; ?>
