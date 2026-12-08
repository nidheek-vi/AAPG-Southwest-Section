<?php require_once get_template_directory() . '/cpt-templates/events/event-helpers.php'; ?>
<section class="section left-img-hero bg-overlay text-white flex items-center relative">
  <div class="container relative z-10 px-3 text-center">
    <div class="kicker">Archive</div>
    <h1 class="xl:text-6xl lg:text-5xl text-3xl font-semibold text-shadow m-0 leading-tight">Past Conventions</h1>
    <p class="text-lg lg:text-xl text-gray-100 mt-3">SWS-AAPG annual conventions through the years.</p>
  </div>
</section>
<section class="section event-sec">
  <div class="container">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php if (have_posts()): while (have_posts()): the_post();
        $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
        $dates = vivansh_format_event_date_range([
          'event_start_date' => get_field('pc_start_date'),
          'event_end_date'   => get_field('pc_end_date'),
        ]);
        $loc = get_field('pc_location');
        $sub = get_field('pc_subtitle');
        ?>
        <a class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col no-underline text-gray-800 hover:shadow-lg transition-all duration-300" href="<?php the_permalink(); ?>">
          <?php if (!$img) $img = get_template_directory_uri() . '/assets/img/gallery-placeholder.jpg'; ?>
          <img class="w-full h-56 object-cover" src="<?php echo esc_url($img); ?>" alt="" loading="lazy">
          <div class="p-5 flex flex-col gap-3 flex-1">
            <h4 class="text-xl font-semibold text-blue-900 m-0"><?php the_title(); ?></h4>
            <?php if ($sub): ?><div><?php echo wp_kses_post($sub); ?></div><?php endif; ?>
            <div class="text-sm space-y-2">
              <?php if ($dates): ?><div><i class="fa-solid fa-calendar-days text-blue-700 mr-2"></i><?php echo esc_html($dates); ?></div><?php endif; ?>
              <?php if ($loc): ?><div><i class="fa-solid fa-location-dot text-blue-700 mr-2"></i><?php echo esc_html($loc); ?></div><?php endif; ?>
            </div>
            <span class="mt-auto font-semibold text-blue-700">View details <i class="fa-solid fa-arrow-right ml-1"></i></span>
          </div>
        </a>
      <?php endwhile; else: ?>
        <p>No conventions found.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
