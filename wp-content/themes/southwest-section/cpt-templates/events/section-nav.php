<?php
// Check if any nav item has content
$show_nav = !empty($abstracts) || !empty($posters) ||
  !empty($sponsorship_exhibit_active);
?>

<?php if ($show_nav): ?>
  <div id="side-nav-link"
    class="hidden side-nav-link bg-white border border-gray-200 shadow-lg flex flex-wrap gap-1 sticky mx-auto justify-center py-2 px-3 rounded-full w-fit top-28 z-10 -mt-7 mb-2">
    <?php if ($abstracts): ?>
      <a href="#abstract-poster-info" target="_self"
        class="text-blue-700 hover:bg-blue-700 hover:text-white transition-all flex items-center no-underline px-4 py-1 rounded-full transition-all">
        <i class="fa-solid fa-file-lines mr-2"></i>
        <span class="text-base font-medium">Abstract</span>
      </a>
    <?php endif; ?>

    <?php if ($posters): ?>
      <a href="#abstract-poster-info" target="_self"
        class="text-blue-700 hover:bg-blue-700 hover:text-white transition-all flex items-center no-underline px-4 py-1 rounded-full transition-all">
        <i class="fa-solid fa-image mr-2"></i>
        <span class="text-base font-medium">Posters</span>
      </a>
    <?php endif; ?>

    <?php if (!empty($sponsorship_exhibit_active)): ?>
      <a href="#sponsorhips-exhibit" target="_self"
        class="text-blue-700 hover:bg-blue-700 hover:text-white transition-all flex items-center no-underline px-4 py-1 rounded-full transition-all">
        <i class="fa-solid fa-handshake-angle mr-2"></i>
        <span class="text-base font-medium">Sponsorship</span>
      </a>
    <?php endif; ?>

    <?php if (!empty($event_location)): ?>
    <a href="#event-venue" target="_self" class="text-blue-700 hover:bg-blue-700 hover:text-white transition-all flex items-center no-underline px-4 py-1 rounded-full transition-all">
      <i class="fa-solid fa-location-dot mr-2"></i>
      <span class="text-base font-medium">Venue</span>
    </a>
  <?php endif; ?>

    <?php if ($lodging_rows): ?>
    <a href="#event-lodging" target="_self" class="text-blue-700 hover:bg-blue-700 hover:text-white transition-all flex items-center no-underline px-4 py-1 rounded-full transition-all">
      <i class="fa-solid fa-bed mr-2"></i>
      <span class="text-base font-medium">Lodging</span>
    </a>
  <?php endif; ?>
  </div>
<?php endif; ?>
