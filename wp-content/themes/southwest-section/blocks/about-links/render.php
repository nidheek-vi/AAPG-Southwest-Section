<?php
$title = get_field('title');
$links = get_field('links');
$cols_count = get_field('cols_count');
?>
<section class="section">
  <div class="container">
    <?php if ($title): ?>
        <h3 class="sub-title"><?php echo esc_html($title); ?></h3>
    <?php endif; ?>
    <ul class="list-unstyled grid mt-10 lg:mt-16 <?php echo esc_attr($cols_count ? 'grid-cols-2 sm:grid-cols-3 md:gird-cols-4 lg:grid-cols-5' : 'grid-cols-1 md:grid-cols-2 xl:grid-cols-3'); ?>">
        <?php foreach ($links as $row) : ?>
            <li class="mb-2 col">
                <?php if (!empty($row['link'])) : ?>
                    <a href="<?php echo esc_url($row['link']['url']); ?>"
                        target="<?php echo esc_attr($row['link']['target'] ?: '_self'); ?>"
                        class="text-decoration-none">
                        <?php echo esc_html($row['link']['title']); ?>
                        <i class="fa-solid fa-arrow-up-right-from-square text-sm ms-1" aria-hidden="true"></i>
                    </a>
                <?php else : ?>
                    <span><?php echo esc_html($row['text']); ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
  </div>
</section>
