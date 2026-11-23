<?php
$form_title       = get_field('form_title');
$description = get_field('description');
$script_src      = get_field('script_src');
$form_id      = get_field('form_id');
$form = get_field('form');
$button = get_field('button');
$form_bg_color = get_field('form_bg_color');
$text_color = get_field('text_color');
$grid_view = get_field('grid_view');
$style = $form_bg_color ? 'background-color:' . esc_attr($form_bg_color) : 'background-color:' . esc_attr('transparent');
?>
<section class="section">
  <div class="container">
      <div class="rounded-3xl px-3 py-7 lg:p-12 cta-bg <?php echo $grid_view ? '' : 'max-w-6xl mx-auto'; ?>" style="<?php echo $style ?>">
        <div class="gap-10 items-center justify-center <?php echo $grid_view ? 'grid lg:flex text-center lg:text-left' : ''; ?>">
          <?php if (!empty($form_title) || !empty($description) || !empty($button)) : ?>
            <div class="flex-1 mb-7" style="color: <?php echo esc_attr($text_color ? $text_color : '#ffffff'); ?>">
              <?php if( $form_title ): ?>
                <h2 class="capitalize font-normal mb-4 sub-title"><?php echo esc_html( $form_title ); ?></h2>
              <?php endif; ?>
              <div class="flex flex-col gap-4">
                <?php if ($description): ?>
                  <?php foreach ($description as $description): ?>
                    <div class="lg:text-xl"><?php echo wp_kses_post($description['text']); ?></div>
                  <?php endforeach; ?>
                <?php endif; ?>
                <?php if (!empty($button)): ?>
                  <div class="d-flex gap-2 flex-wrap justify-content-center">
                    <?php foreach ($button as $btn):
                      $link = $btn['button'] ?? null;
                      if (!$link) continue;
                    ?>
                      <a class="btn btn-primary btn-sm w-fit"
                        href="<?php echo esc_url($link['url'] ?? '#'); ?>"
                        target="<?php echo esc_attr($link['target'] ?? '_self'); ?>">
                        <?php echo esc_html($link['title']); ?>
                      </a>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
            <?php if ((!empty($form['js_script']) && !empty($form['form_id'])) ): ?>
              <div class="flex-1 rounded-2xl p-4 cta-bg">
                  <?php if (!empty($form['js_script'])): ?>
                      <script charset="utf-8" type="text/javascript"
                          src="<?php echo esc_url($form['js_script']); ?>">
                      </script>
                  <?php endif; ?>
                  <?php if (!empty($form['form_load_type'])): ?>
                      <div class="hs-form-frame"
                          data-region="na1"
                          data-form-id="<?php echo esc_attr($form['form_id']); ?>"
                          data-portal-id="42500357">
                      </div>
                  <?php else: ?>
                      <div id="hubspot-form"></div>
                      <script>
                          document.addEventListener("DOMContentLoaded", function () {
                              if (typeof hbspt !== "undefined") {
                                  hbspt.forms.create({
                                      portalId: "42500357",
                                      formId: "<?php echo esc_js($form['form_id']); ?>",
                                      region: "na1",
                                      target: "#hubspot-form"
                                  });
                              } else {
                                  console.error("HubSpot script not loaded");
                              }
                          });
                      </script>
                  <?php endif; ?>
              </div>
            <?php endif; ?>
        </div>
      </div>
  </div>
</section>