<?php
$pc_nav = [];
if (!empty($pc['intro']))     $pc_nav[] = ['#pc-about', 'fa-circle-info', 'About'];
if (!empty($pc['events']))    $pc_nav[] = ['#pc-events', 'fa-calendar-check', 'Events'];
if (!empty($pc['program']))   $pc_nav[] = ['#pc-program', 'fa-clock', 'Program'];
if (!empty($pc['sessions']))  $pc_nav[] = ['#pc-sessions', 'fa-microphone', 'Talks'];
if (!empty($pc['downloads'])) $pc_nav[] = ['#pc-downloads', 'fa-file-pdf', 'Downloads'];
if (!empty($pc['sponsors']))  $pc_nav[] = ['#pc-sponsors', 'fa-handshake-angle', 'Sponsors'];
if (!empty($pc['photos']))    $pc_nav[] = ['#pc-photos', 'fa-image', 'Photos'];
?>
<?php if (count($pc_nav) > 1): ?>
  <div data-scroll-nav class="bg-white border border-gray-200 shadow-lg hidden lg:flex flex-wrap gap-1 sticky mx-auto justify-center py-2 px-3 rounded-full w-fit top-24 z-10 -mt-7 mb-2">
    <?php foreach ($pc_nav as $item): ?>
      <a href="<?php echo esc_attr($item[0]); ?>" class="text-blue-700 hover:bg-blue-700 hover:text-white transition-all flex items-center no-underline px-4 py-1 rounded-full">
        <i class="fa-solid <?php echo esc_attr($item[1]); ?> mr-2"></i>
        <span class="text-base font-medium"><?php echo esc_html($item[2]); ?></span>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
