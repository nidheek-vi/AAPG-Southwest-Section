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
      var collapsedHeight = 350;
      if ($description[0].scrollHeight <= collapsedHeight) {
         $button.hide();
         return;
      }
      $button.on("click", function () {
         $description.toggleClass("expanded");
         if ($description.hasClass("expanded")) {
         $button.text("Read Less");
         } else {
         $button.text("Read More");
         }
      });
   });

   // Member Societies tabs
   $('[data-member-societies]').each(function() {
      const $root = $(this);
      const $tabs = $root.find('[data-ms-tab]');
      const $panels = $root.find('[data-ms-panel]');

      function activate(i, updateHash) {
         $tabs.removeClass('is-active').attr('aria-selected', 'false');
         $tabs.filter('[data-ms-tab="' + i + '"]').addClass('is-active').attr('aria-selected', 'true');
         $panels.prop('hidden', true).filter('[data-ms-panel="' + i + '"]').prop('hidden', false);
         if (updateHash && history.replaceState) {
            history.replaceState(null, '', '#' + $root.attr('id') + '-' + i);
         }
      }

      $tabs.on('click', function() { activate($(this).data('ms-tab'), true); });
      $tabs.on('keydown', function(e) {
         const idx = $tabs.index(this);
         const next = e.key === 'ArrowDown' || e.key === 'ArrowRight' ? idx + 1 : e.key === 'ArrowUp' || e.key === 'ArrowLeft' ? idx - 1 : null;
         if (next === null) return;
         e.preventDefault();
         const $t = $tabs.eq((next + $tabs.length) % $tabs.length).trigger('focus');
         activate($t.data('ms-tab'), true);
      });

      const m = window.location.hash.match(new RegExp('^#' + $root.attr('id') + '-(\\d+)$'));
      if (m && $tabs.filter('[data-ms-tab="' + m[1] + '"]').length) activate(m[1], false);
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
