<?php
$disable_read_more = get_field('disable_read_more');
$form = get_field('form');
?>

<?php if (!empty($event_description)): ?>
  <section class="section event-sec" id="event-about">
    <div class="container">
      <h3 class="sub-title mt-0 mb-0">About Event</h3>
      <?php if ($disable_read_more): ?>

        <div class="event-description text-lg text-gray-800" id="eventDescription">
          <?php echo wp_kses_post($event_description); ?>
        </div>

      <?php else: ?>
        <div class="event-description-wrapper">
          <div class="event-description text-lg text-gray-800 max-h-60 overflow-hidden" id="eventDescription">
            <?php echo wp_kses_post($event_description); ?>
          </div>

          <button class="read-more-btn mt-4 font-semibold text-blue-700 hover:text-yellow-600 underline bg-transparent border-0 cursor-pointer" type="button">
            Read More
          </button>
        </div>
      <?php endif; ?>
    </div>
    <?php if ($form && vivansh_is_hubspot_script_url($form['js_script'] ?? '') && !empty($form['form_id'])) :?>
      <div class="container py-6">
        <script charset="utf-8" type="text/javascript" src="<?php echo esc_url($form['js_script']); ?>" defer></script>
        <div class="hs-form-frame" data-region="na1" data-form-id="<?php echo esc_js($form['form_id']); ?>" data-portal-id="42500357"></div>
      </div>
    <?php endif;?>
  </section>
<?php endif; ?>