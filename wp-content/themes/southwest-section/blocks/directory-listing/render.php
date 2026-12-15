<?php
$title       = get_field('title');
$description = get_field('description');

$query = new WP_Query([
    'post_type'      => AAPG_CPT_DIRECTORY,
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
]);
?>

<section class="section directory-listing">
    <div class="container">
        <?php if ($title || $description): ?>
            <div class="mb-10">
                <?php if ($title): ?><h2 class="sub-title"><?php echo esc_html($title); ?></h2><?php endif; ?>
                <?php if ($description): ?>
                    <div class="text-base md:text-lg text-gray-700"><?php echo wp_kses_post($description); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($query->have_posts()): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($query->have_posts()): $query->the_post();
                    $logo    = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                    $pid     = get_the_ID(); // explicit ID: inside an ACF block get_field() defaults to the block's data
                    $excerpt = get_field('dir_tagline', $pid) ?: wp_strip_all_tags((string) get_field('dir_description', $pid));
                    $contacts = get_field('dir_contacts', $pid);
                    $first    = (is_array($contacts) && !empty($contacts[0]) && is_array($contacts[0])) ? $contacts[0] : [];
                    $city     = $first['city'] ?? '';
                    $state    = $first['state'] ?? '';
                    ?>
                    <a class="bg-white rounded-xl border border-gray-200 shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col no-underline text-gray-800 max-w-lg mx-auto w-full" href="<?php the_permalink(); ?>">
                        <div class="h-40 bg-gray-50 flex items-center justify-center p-4">
                            <?php if ($logo): ?>
                                <img class="max-h-full max-w-full object-contain" src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                            <?php else: ?>
                                <i class="fa-regular fa-building text-5xl text-gray-300" aria-hidden="true"></i>
                            <?php endif; ?>
                        </div>
                        <div class="p-5 flex flex-col gap-2 flex-1">
                            <h4 class="text-xl font-semibold text-blue-900 m-0"><?php the_title(); ?></h4>
                            <?php if ($excerpt): ?><p class="m-0 text-gray-700 line-clamp-3"><?php echo esc_html($excerpt); ?></p><?php endif; ?>
                            <div class="mt-auto pt-3 border-t border-gray-200 flex items-center justify-between gap-3">
                                <span class="text-sm text-gray-600">
                                    <?php if ($city || $state): ?>
                                        <i class="fa-regular fa-location-dot text-yellow-600 mr-1" aria-hidden="true"></i><?php echo esc_html(trim($city . ($city && $state ? ' , ' : '') . $state)); ?>
                                    <?php endif; ?>
                                </span>
                                <span class="font-semibold text-yellow-600 space-nowrap flex items-center gap-1 text-sm"><?php esc_html_e('View listing'); ?> <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        <?php else: ?>
            <div class="flex flex-col items-center text-center gap-4 p-6 bg-white rounded-xl border border-dashed border-gray-300 shadow-sm">
                <div class="flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-blue-700 text-2xl"><i class="fa-regular fa-building" aria-hidden="true"></i></div>
                <h4 class="text-blue-800 text-xl lg:text-2xl m-0"><?php esc_html_e('No Directories Found'); ?></h4>
            </div>
        <?php endif; ?>
    </div>
</section>
