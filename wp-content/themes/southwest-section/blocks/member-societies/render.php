<?php
/**
 * Block: Member Societies — left-hand tabs, one hero + about + officers per society.
 */
if (!defined('ABSPATH')) {
    exit;
}

$title  = get_field('title');
$tabs_title  = get_field('tabs_title');
$parent_link = get_field('parent_link');
$societies   = get_field('societies');

if (empty($societies) || !is_array($societies)) {
    return;
}

$initials = function ($name) {
    $name = trim((string) $name);
    $parts = preg_split('/\s+/', $name);
    $out   = mb_substr($parts[0], 0, 1);
    if (count($parts) > 1) {
        $out .= mb_substr(end($parts), 0, 1);
    }
    return mb_strtoupper($out);
};

$block_id = !empty($block['anchor']) ? $block['anchor'] : 'member-societies-' . wp_unique_id();
?>

<section class="section bg-gradient-to-br from-yellow-50 bg-yellow-50 member-societies"  id="<?php echo esc_attr($block_id); ?>" data-member-societies>
    <!-- Tabs + content -->
    <div class="container">
        <?php if($title):?>
            <div class="pb-6 lg:pb-8 sub-title"><?php echo esc_html($title);?> </div>
        <?php endif;?>
        <div class="flex flex-col lg:flex-row gap-6 items-start">

            <aside class="ms-aside w-full lg:w-64 bg-white rounded-xl shadow-sm p-3 lg:sticky" style="top:6rem">
                <div class="text-xs font-bold uppercase tracking-wide text-gray-700 px-2 py-2"><?php echo esc_html($tabs_title); ?></div>
                <ul class="list-unstyled flex lg:flex-col gap-1 overflow-x-auto" role="tablist" aria-orientation="vertical">
                    <?php foreach ($societies as $i => $s) :
                        $logo = $s['logo'] ?? null; ?>
                        <li class="shrink-0-fix">
                            <button type="button" role="tab" class="ms-tab hover:bg-yellow-50 w-full flex items-center gap-3 p-2 rounded-lg text-left <?php echo $i ? '' : 'is-active'; ?>"
                                data-ms-tab="<?php echo (int) $i; ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>">
                                <span class="ms-tab-icon w-8 h-8 rounded-full flex items-center justify-center overflow-hidden bg-gray-100 text-gray-800">
                                    <?php if (!empty($logo['url'])) : ?>
                                        <img class="w-full h-full object-cover" src="<?php echo esc_url($logo['sizes']['thumbnail'] ?? $logo['url']); ?>" alt="">
                                    <?php else : ?>
                                        <i class="fa-regular fa-image text-xs" aria-hidden="true"></i>
                                    <?php endif; ?>
                                </span>
                                <span class="leading-tight">
                                    <span class="block text-sm font-bold"><?php echo esc_html($s['tab_label'] ?: ($s['name'] ?? '')); ?></span>
                                    <span class="block text-xs ms-tab-sub"><?php echo esc_html($s['short_name'] ?? ''); ?></span>
                                </span>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <div class="flex-1 min-w-0 w-full ms-items">
                <?php foreach ($societies as $i => $s) :
                    $logo     = $s['logo'] ?? null;
                    $website  = $s['website'] ?? null;
                    $officers = $s['officers'] ?? [];
                    $label    = $s['tab_label'] ?: ($s['name'] ?? '');
                    ?>
                    <div class="ms-item mb-4 lg:mb-0 <?php echo $i ? '' : 'is-active is-open'; ?>" data-ms-item="<?php echo (int) $i; ?>">
                        <button type="button" class="ms-acc-head" data-ms-acc="<?php echo (int) $i; ?>" aria-expanded="<?php echo $i ? 'false' : 'true'; ?>">
                            <span class="ms-tab-icon w-8 h-8 rounded-full flex items-center justify-center overflow-hidden bg-gray-100 text-gray-800">
                                <?php if (!empty($logo['url'])) : ?>
                                    <img class="w-full h-full object-cover" src="<?php echo esc_url($logo['sizes']['thumbnail'] ?? $logo['url']); ?>" alt="">
                                <?php else : ?>
                                    <i class="fa-regular fa-image text-xs" aria-hidden="true"></i>
                                <?php endif; ?>
                            </span>
                            <span class="leading-tight flex-1 text-left">
                                <span class="block text-sm font-bold"><?php echo esc_html($label); ?></span>
                                <span class="block text-xs ms-tab-sub"><?php echo esc_html($s['short_name'] ?? ''); ?></span>
                            </span>
                            <i class="fa-solid fa-chevron-down ms-acc-chevron" aria-hidden="true"></i>
                        </button>
                        <div class="ms-acc-body">
                            <div class="section overflow-hidden left-img-hero bg-overlay rounded-t-xl">
                            <div class="relative z-10 w-full px-3 py-8 lg:p-6 xl:p-8 rounded-t-xl">
                                <div class="flex flex-col sm:flex-row items-center gap-6 lg:gap-8">
                                    <div class="ms-logo w-32 h-32 rounded-full flex items-center justify-center overflow-hidden flex-shrink-0">
                                        <?php if (!empty($logo['url'])) : ?>
                                            <img class="w-full h-full object-cover" src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt'] ?: ($s['name'] ?? '')); ?>">
                                        <?php else : ?>
                                            <span class="text-xs font-bold text-gray-700">[SOCIETY LOGO]</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="text-center sm:text-left">
                                        <?php if (!empty($s['kicker'])) : ?>
                                            <div class="kicker">
                                                <?php echo esc_html($s['kicker']); ?>
                                            </div>
                                        <?php endif; ?>
                                        <h2 class="sub-title"><?php echo esc_html($s['name'] ?? ''); ?></h2>
                                        <?php if (!empty($s['region'])) : ?>
                                            <p class="text-sm mb-4"><i class="fa-solid fa-location-dot mr-1 ms-hero-kicker" aria-hidden="true"></i> <?php echo esc_html($s['region']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($website['url'])) : ?>
                                            <a class="btn btn-primary w-fit mx-auto sm:m-0" href="<?php echo esc_url($website['url']); ?>" target="<?php echo esc_attr($website['target'] ?: '_blank'); ?>" rel="noopener">
                                                <?php echo esc_html($website['title'] ?: 'Visit our website'); ?>
                                                <i class="fa-solid fa-arrow-up-right text-base ml-1" aria-hidden="true"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            </div>
                    <div role="tabpanel" class="bg-white lg:bg-transparent lg:p-0 p-3 rounded-b-2xl pt-0">
                        <div class="bg-white rounded-b-xl shadow-sm p-3 lg:p-6 xl:p-8 mb-8">
                            <div class="text-lg xl:text-xl font-bold uppercase tracking-wide text-yellow-600 mb-3">About the Society</div>
                            <div class="text-sm lg:text-base text-gray-800 mb-5"><?php echo wp_kses_post($s['about'] ?? ''); ?></div>
                            <?php if (!empty($website['url'])) : ?>
                                <a class="text-sm font-bold text-yellow-600 underline" href="<?php echo esc_url($website['url']); ?>" target="<?php echo esc_attr($website['target'] ?: '_blank'); ?>" rel="noopener">
                                    Our Web Site <i class="fa-solid fa-arrow-up-right text-xs" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($officers)) : ?>
                            <?php if (!empty($s['officers_title'])) : ?>
                                <h3 class="text-2xl font-bold text-blue-700 mb-4"><?php echo esc_html($s['officers_title']); ?></h3>
                            <?php endif; ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php foreach ($officers as $o) :
                                    $name = trim((string) ($o['name'] ?? ''));
                                    $name = $name !== '' ? $name : 'Vacant';
                                    ?>
                                    <div class="ms-officer flex gap-3 bg-white rounded-lg shadow-sm p-4">
                                        <span class="ms-avatar w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold text-white"><?php echo esc_html($initials($name)); ?></span>
                                        <span class="leading-tight min-w-0">
                                            <div class="font-bold uppercase text-yellow-600"><?php echo esc_html($name); ?></div>
                                            <div class="text-sm font-bold"><?php echo esc_html($o['role'] ?? ''); ?></div>
                                            <div class="text-sm text-gray-700"><?php echo esc_html($o['company'] ?? ''); ?></div>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
