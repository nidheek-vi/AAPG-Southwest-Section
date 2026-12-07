// Theme scripts go here.
jQuery(document).ready(function($) {
   // sidebar
   function sidebarToggle() {
        if ($(window).width() < 1024) {
            $('.toggle-btn, .sidebar-backdrop, .menu-close, .reg-btn').off('click').on('click', function() {
                $('header').toggleClass('active');
                if ($('header').hasClass('active')) {
                    const scrollBarWidth = window.innerWidth - document.documentElement.clientWidth;
                    $('body').css({
                        overflow: 'hidden',
                        paddingRight: scrollBarWidth + 'px'
                    });
                } else {
                    $('body').css({
                        overflow: '',
                        paddingRight: ''
                    });
                }
            });
        } else {
            $('header').removeClass('active');
            $('body').css('overflow', '');
            $('.toggle-btn, .sidebar-backdrop, .menu-close, .reg-btn').off('click');
        }
    }
    sidebarToggle();
    $(window).on('resize', function() {
        sidebarToggle();
    });

   $('.dropdown').on('click', function(e) {
      e.stopPropagation();
      $('.dropdown').not(this).removeClass('is-active');
      $(this).toggleClass('is-active');
   })
   $('.dropdown-menu').on('click', function(e) {
      e.stopPropagation();
   });
   $(document).on('click', function() {
      $('.dropdown').removeClass('is-active');
   });

   $('.event-schedule-show-more').on('click', function() {
      const $btn = $(this);
      const isExpanded = $btn.attr('aria-expanded') === 'true';
      $btn.closest('.event-schedule').find('.event-schedule-card--extra').toggleClass('is-hidden', isExpanded);
      $btn.attr('aria-expanded', String(!isExpanded));
      $btn.text(isExpanded ? $btn.data('more-label') : $btn.data('less-label'));
   });

   $('.news-media-slider__track').each(function() {
      const $track = $(this);
      const slidesToShow = parseInt($track.data('slides-to-show'), 10) || 4;
      const showArrows = $track.data('arrows') === 'true' || $track.data('arrows') === true;
      const showDots = $track.data('dots') === 'true' || $track.data('dots') === true;
      const autoplay = $track.data('autoplay') === 'true' || $track.data('autoplay') === true;

      const $nav = $('.news-media-slider__nav').has('[data-target="' + $track.attr('id') + '"]');
      $track.on('init reInit setPosition', function(e, slick) {
         $nav.toggle(slick.slideCount > slick.options.slidesToShow);
      });

      $track.slick({
         slidesToShow: slidesToShow,
         slidesToScroll: 1,
         autoplay: autoplay,
         arrows: false,
         dots: showDots,
         infinite: true,
         responsive: [
            { breakpoint: 1024, settings: { slidesToShow: Math.min(slidesToShow, 3) } },
            { breakpoint: 768, settings: { slidesToShow: Math.min(slidesToShow, 2) } },
            { breakpoint: 576, settings: { slidesToShow: 1 } }
         ]
      });

      if (showArrows) {
         const targetId = $track.attr('id');
         $('.news-media-slider__prev[data-target="' + targetId + '"]').on('click', function() {
            $track.slick('slickPrev');
         });
         $('.news-media-slider__next[data-target="' + targetId + '"]').on('click', function() {
            $track.slick('slickNext');
         });
      }
   });

   $(".event-description-wrapper").each(function () {
      var $wrapper = $(this);
      var $description = $wrapper.find(".event-description");
      var $button = $wrapper.find(".read-more-btn");
      var collapsedClasses = "max-h-80 overflow-hidden";
      if ($description[0].scrollHeight <= $description[0].clientHeight + 1) {
         $description.removeClass(collapsedClasses);
         $button.hide();
         return;
      }
      $button.on("click", function () {
         $description.toggleClass(collapsedClasses);
         $button.text($description.hasClass("overflow-hidden") ? "Read More" : "Read Less");
      });
   });

   // Smooth scroll for in-page section navs: <div data-scroll-nav><a href="#id">
   $('[data-scroll-nav] a[href^="#"]').on('click', function(e) {
      const $target = $(this.getAttribute('href'));
      if (!$target.length) return;
      e.preventDefault();
      const offset = ($('header.sticky').outerHeight() || 0) + ($(this).closest('[data-scroll-nav]').outerHeight() || 0) + 16;
      $('html, body').animate({ scrollTop: $target.offset().top - offset }, 600);
      history.replaceState(null, '', this.getAttribute('href'));
   });

   // Accordion block
   $('[data-accordion]').each(function() {
      const $root = $(this);

      function setState($item, open) {
         $item.find('[data-accordion-head]').attr('aria-expanded', open ? 'true' : 'false');
         $item.find('[data-accordion-body]').toggleClass('hidden', !open);
         $item.find('[data-accordion-icon]').toggleClass('rotate-180', open);
      }

      $root.find('[data-accordion-head]').on('click', function() {
         const $item = $(this).closest('[data-accordion-item]');
         const open = $(this).attr('aria-expanded') !== 'true';
         if (open) {
            $root.find('[data-accordion-item]').not($item).each(function() { setState($(this), false); });
         }
         setState($item, open);
      });
   });

   // Generic tabs: [data-tabs] > button[data-tab=ID] controls [data-tab-panel]#ID.
   $('[data-tabs]').each(function() {
      const $root = $(this);
      const $tabs = $root.find('[data-tab]');
      const $panels = $root.find('[data-tab-panel]');

      function open($tab) {
         $tabs.each(function() {
            const $t = $(this);
            $t.removeClass($t.data('on')).addClass($t.data('off')).attr('aria-selected', 'false');
         });
         $tab.removeClass($tab.data('off')).addClass($tab.data('on')).attr('aria-selected', 'true');
         $panels.addClass('hidden').filter('#' + $tab.data('tab')).removeClass('hidden');
      }

      $tabs.on('click', function() { open($(this)); });
      $tabs.on('keydown', function(e) {
         const next = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
         if (!next) return;
         e.preventDefault();
         const $t = $tabs.eq(($tabs.index(this) + next + $tabs.length) % $tabs.length).trigger('focus');
         open($t);
      });
   });

   // Member Societies: tabs on desktop, accordion on mobile
   $('[data-member-societies]').each(function() {
      const $root = $(this);
      const $tabs = $root.find('[data-ms-tab]');
      const $items = $root.find('[data-ms-item]');
      const $heads = $root.find('[data-ms-acc]');

      function setHash(i) {
         if (history.replaceState) history.replaceState(null, '', '#' + $root.attr('id') + '-' + i);
      }

      function open(i, updateHash) {
         $tabs.removeClass('is-active').attr('aria-selected', 'false');
         $tabs.filter('[data-ms-tab="' + i + '"]').addClass('is-active').attr('aria-selected', 'true');
         $items.removeClass('is-active is-open').filter('[data-ms-item="' + i + '"]').addClass('is-active is-open');
         $heads.attr('aria-expanded', 'false').filter('[data-ms-acc="' + i + '"]').attr('aria-expanded', 'true');
         if (updateHash) setHash(i);
      }

      $tabs.on('click', function() { open($(this).data('ms-tab'), true); });
      $tabs.on('keydown', function(e) {
         const idx = $tabs.index(this);
         const next = e.key === 'ArrowDown' || e.key === 'ArrowRight' ? idx + 1 : e.key === 'ArrowUp' || e.key === 'ArrowLeft' ? idx - 1 : null;
         if (next === null) return;
         e.preventDefault();
         const $t = $tabs.eq((next + $tabs.length) % $tabs.length).trigger('focus');
         open($t.data('ms-tab'), true);
      });

      // Accordion: toggle the clicked item, closing the others
      $heads.on('click', function() {
         const i = $(this).data('ms-acc');
         const $item = $items.filter('[data-ms-item="' + i + '"]');
         if ($item.hasClass('is-open')) {
            $item.removeClass('is-open');
            $(this).attr('aria-expanded', 'false');
         } else {
            open(i, true);
         }
      });

      const m = window.location.hash.match(new RegExp('^#' + $root.attr('id') + '-(\\d+)$'));
      if (m && $tabs.filter('[data-ms-tab="' + m[1] + '"]').length) open(m[1], false);
   });
  })
// Read more / less
jQuery(document).ready(function($) {
   const maxHeight = 200;

   function initReadMore() {
      $('.readmore-wrap').each(function() {
         const $wrap = $(this);
         const $content = $wrap.find('.readmore-content');
         const $btn = $wrap.find('.readmore-toggle');
         const expanded = $btn.attr('aria-expanded') === 'true';

         if (!expanded) $content.removeClass('is-collapsed');
         const needsToggle = $content[0].scrollHeight > maxHeight;
         $btn.prop('hidden', !needsToggle);
         if (needsToggle && !expanded) $content.addClass('is-collapsed');
      });
   }

   $(document).on('click', '.readmore-toggle', function() {
      const $btn = $(this);
      const $content = $btn.closest('.readmore-wrap').find('.readmore-content');
      const expand = $btn.attr('aria-expanded') !== 'true';
      $content.toggleClass('is-collapsed', !expand);
      $btn.attr('aria-expanded', expand).text(expand ? $btn.data('less') : $btn.data('more'));
   });

   initReadMore();
   $(window).on('load resize', initReadMore);
});
