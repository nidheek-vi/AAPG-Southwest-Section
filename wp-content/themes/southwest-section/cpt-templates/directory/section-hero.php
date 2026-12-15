<section class="section left-img-hero bg-overlay text-white flex items-center relative">
  <div class="container relative z-10 px-3 text-center">
    <div class="kicker">Business Directory</div>
    <h1 class="xl:text-6xl lg:text-5xl text-3xl font-semibold text-shadow m-0 leading-tight"><?php echo esc_html($d['title']); ?></h1>
    <?php if (!empty($d['category']) || !empty($d['subcategory'])): ?>
      <div class="flex flex-wrap justify-center gap-2 mt-4">
        <?php foreach (['category', 'subcategory'] as $k): if (empty($d[$k])) continue; ?>
          <span class="bg-blue-700 border border-blue-400 rounded-full px-4 py-1 text-sm font-medium text-white no-underline"><?php echo esc_html($d[$k]->name); ?></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
