<?php
$title = get_field('title');
$description = get_field('description');
$rows = get_field('rows');
?>
<section class="section">
  <div class="container">
    <?php if ($title): ?>
        <h2 class="sub-title mb-2"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>
    <?php if ($description): ?>
        <div class="text-base md:text-lg text-gray-800"><?php echo wp_kses_post($description); ?></div>
    <?php endif; ?>
    <?php if (!empty($rows)): ?>
        <div class="flex flex-col mt-10 lg:mt-14">
            <?php foreach ($rows as $row): ?>
                <?php
                $link = !empty($row['link']) && is_array($row['link']) && !empty($row['link']['url']) ? $row['link'] : null;
                ?>
                <div class="flex flex-col md:flex-row gap-4 md:gap-8 py-8 border-b border-gray-200">
                    <!-- Year / Label -->
                    <div class="w-full md:w-28 flex-shrink-0">
                        <?php if (!empty($row['year'])): ?>
                            <div class="text-3xl font-bold text-green-600"><?php echo esc_html($row['year']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($row['label'])): ?>
                            <div class="text-xs text-gray-500 mt-1"><?php echo esc_html($row['label']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Content -->
                    <div class="w-full md:flex-1">
                        <?php if (!empty($row['title'])): ?>
                            <h3 class="text-xl md:text-2xl font-bold mb-3"><?php echo esc_html($row['title']); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($row['description'])): ?>
                            <div class="text-sm md:text-base text-gray-500 mb-3"><?php echo wp_kses_post($row['description']); ?></div>
                        <?php endif; ?>
                        <?php if ($link): ?>
                            <a class="text-xs font-bold uppercase tracking-wide text-green-600"
                                href="<?php echo esc_url($link['url']); ?>"
                                target="<?php echo esc_attr(!empty($link['target']) ? $link['target'] : '_self'); ?>">
                                <?php echo esc_html($link['title'] ?: __('Read More')); ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Image -->
                    <?php if (!empty($row['image'])): ?>
                        <div class="w-full md:w-72 flex-shrink-0">
                            <?php echo wp_get_attachment_image($row['image'], 'medium_large', false, array('class' => 'w-full h-auto rounded-lg border border-gray-200')); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
  </div>
</section>
