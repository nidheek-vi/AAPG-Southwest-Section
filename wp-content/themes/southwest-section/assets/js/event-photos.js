// Event Photos block: clamped descriptions + gallery lightbox per album.
jQuery(document).ready(function($) {
   $('[data-event-photos]').each(function() {
      const $root = $(this);
      const $lb = $root.find('[data-ep-lightbox]');
      const $img = $lb.find('[data-ep-img]');
      const $cap = $lb.find('[data-ep-caption]');
      const $count = $lb.find('[data-ep-count]');
      let $items = $();
      let index = 0;
      let $opener = null;

      // Show "Read more" only where the description is actually cut off.
      function checkClamp() {
         $root.find('[data-ep-desc]').each(function() {
            const $d = $(this);
            const $btn = $d.next('[data-ep-more]');
            if (!$d.hasClass('is-clamped')) return;
            $btn.prop('hidden', this.scrollHeight <= this.clientHeight + 1);
         });
      }
      checkClamp();
      $(window).on('load resize', checkClamp);

      $root.on('click', '[data-ep-more]', function() {
         const $btn = $(this);
         const expand = $btn.attr('aria-expanded') !== 'true';
         $btn.prev('[data-ep-desc]').toggleClass('is-clamped', !expand);
         $btn.attr('aria-expanded', expand).text(expand ? $btn.data('less') : $btn.data('more'));
      });

      function show(i) {
         index = (i + $items.length) % $items.length;
         const $a = $items.eq(index);
         $img.attr({ src: $a.attr('href'), alt: $a.data('alt') || '' });
         $cap.text($a.data('caption') || '');
         $count.text((index + 1) + ' / ' + $items.length);
      }

      function open($btn) {
         const $list = $root.find('[data-ep-photos="' + $btn.data('ep-open') + '"]');
         $items = $list.find('a');
         if (!$items.length) return;
         $opener = $btn;
         $lb.find('[data-ep-lbtitle]').text($list.data('title') || '');
         show(0);
         $lb.removeClass('hidden');
         $('body').addClass('overflow-hidden');
         $lb.find('[data-ep-close]').trigger('focus');
      }

      function close() {
         $lb.addClass('hidden');
         $img.attr('src', '');
         $('body').removeClass('overflow-hidden');
         if ($opener) $opener.trigger('focus');
      }

      // Whole card opens the gallery (read-more button excepted).
      $root.on('click', '[data-ep-album]', function(e) {
         if ($(e.target).closest('[data-ep-more], [data-ep-photos]').length) return;
         open($(this).find('[data-ep-open]'));
      });

      $lb.on('click', '[data-ep-close]', close);
      $lb.on('click', '[data-ep-prev]', function() { show(index - 1); });
      $lb.on('click', '[data-ep-next]', function() { show(index + 1); });
      $lb.on('click', function(e) { if (e.target === this) close(); });

      $(document).on('keydown', function(e) {
         if ($lb.hasClass('hidden')) return;
         if (e.key === 'Escape') close();
         else if (e.key === 'ArrowLeft') show(index - 1);
         else if (e.key === 'ArrowRight') show(index + 1);
      });

      let startX = null;
      $lb.on('touchstart', function(e) { startX = e.originalEvent.touches[0].clientX; });
      $lb.on('touchend', function(e) {
         if (startX === null) return;
         const dx = e.originalEvent.changedTouches[0].clientX - startX;
         startX = null;
         if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
      });
   });
});
