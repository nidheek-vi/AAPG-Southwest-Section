<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
<?php
$logo      = get_field('logo', 'option');
$top_header_text    = get_field('top_header_text', 'option');
$top_head_buttons    = get_field('top_head_buttons', 'option');
$nav_groups    = get_field('nav_groups', 'option');
$buttons       = get_field('buttons', 'option');
$current_path  = untrailingslashit(parse_url(strtok($_SERVER['REQUEST_URI'], '?'), PHP_URL_PATH));
?>

<?php if ($top_header_text || $top_head_buttons): ?>
    <div class="top-header bg-blue-700 text-white text-sm">
        <div class="container">
            <div class="flex flex-col md:flex-row items-center justify-between gap-2 py-2">
                <?php if ($top_header_text): ?>
                    <div class="top-header-text"><?php echo wp_kses_post(nl2br($top_header_text)); ?></div>
                <?php endif; ?>
                <?php if ($top_head_buttons): ?>
                    <div class="flex items-center gap-3 ml-auto">
                        <?php foreach ($top_head_buttons as $row):
                            $link = $row['link_text'];
                            if (!$link) continue;
                        ?>
                            <a href="<?php echo esc_url($link['url']); ?>"
                               target="<?php echo esc_attr($link['target']); ?>"
                               class="font-semibold underline text-white">
                                <?php echo esc_html($link['title']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
<header class="shadow-md sticky top-0 z-40 left-0 bg-white">
    <div class="container">
        <div class="header-box justify-between">
            <!-- Left : Logo -->
            <div class="flex-shrink-0">
                <?php if ($logo): ?>
                    <a href="/">
                        <img src="<?php echo esc_url($logo['url']); ?>" alt="Logo" class="main-logo">
                    </a>
                <?php endif; ?>
            </div>

            <!-- Right : Navigation -->
            <div class="flex items-center gap-4">
                <nav class="navbar">
                    <div class="logo-list shadow">
                            <?php if ($logo): ?>
                            <a href="/">
                                <img src="<?php echo esc_url($logo['url']); ?>" alt="Logo" class="main-logo">
                            </a>
                        <?php endif; ?>
                        <div class="menu-close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>
                    <div class="nav-list flex lg:flex-row flex-col list-none lg:items-center list-none gap-y-2 xl:space-x-2 p-3 lg:p-0">
                        <?php if ($nav_groups): ?>
                            <?php foreach ($nav_groups as $group):

                                $group_title = $group['group_title'];
                                $group_link  = $group['group_link'];
                                $menu_items  = $group['menu_items'];
                            ?>
                                <?php if ($menu_items):
                                    $dropdown_is_current = false;
                                    foreach ($menu_items as $item) {
                                        if ($current_path === untrailingslashit(parse_url($item['link']['url'], PHP_URL_PATH))) {
                                            $dropdown_is_current = true;
                                            break;
                                        }
                                    }
                                ?>
                                    <!-- Dropdown Menu -->
                                    <div class="dropdown<?php echo $dropdown_is_current ? ' is-current' : ''; ?>">
                                        <div class="dropdown-label cursor-pointer justify-between text-sm lg:text-base text-black">
                                            <?php echo esc_html($group_title); ?>
                                            <i class="fa-solid fa-chevron-down text-xs"></i>
                                        </div>

                                        <div class="dropdown-menu shadow-lg">
                                            <ul class="border-t-4 border-yellow-600">
                                                <?php foreach ($menu_items as $item):
                                                    $link  = $item['link'];
                                                    $item_is_current = $current_path === untrailingslashit(parse_url($link['url'], PHP_URL_PATH));
                                                ?>
                                                    <li class="border-b border-gray-100">
                                                        <a href="<?php echo esc_url($link['url']); ?>"
                                                        target="<?php echo esc_attr($link['target']); ?>"
                                                        class="p-3 font-medium w-full transition-all hover:bg-yellow-50 hover:text-yellow-600 flex items-center gap-2 dropdown-item text-sm text-black <?php echo $item_is_current ? ' is-current' : ''; ?>">
                                                            <?php echo esc_html($link['title']); ?>
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>

                                    <?php elseif ($group_link):
                                        $link_is_current = $current_path === untrailingslashit(parse_url($group_link['url'], PHP_URL_PATH));
                                    ?>
                                        <!-- Direct Link (No Dropdown) -->
                                        <a href="<?php echo esc_url($group_link['url']); ?>"
                                        target="<?php echo esc_attr($group_link['target']); ?>"
                                        class="cursor-pointer text-sm lg:text-base font-medium hover:text-yellow-600 py-2 px-3 space-nowrap text-black <?php echo $link_is_current ? ' is-current' : ''; ?>">
                                            <?php echo esc_html($group_link['title']); ?>
                                        </a>
                                    <?php endif; ?>

                                <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </nav>
                <div class="sidebar-backdrop block lg:hidden"></div>
                <!-- Buttons -->
                <?php if ($buttons): ?>
                    <div class="flex items-center gap-4">
                        <div class="hidden xl:flex items-center gap-2">
                            <?php foreach ($buttons as $button):
                                $btn       = $button['btn'];
                                $btn_class = $button['btn_class'];
                                $show_icon = $button['show_icon'];
                                if (!$btn) continue;
                            ?>
                                <a href="<?php echo esc_url($btn['url']); ?>"
                                target="<?php echo esc_attr($btn['target']); ?>"
                                class="btn <?php echo esc_attr($btn_class ?: 'btn-primary'); ?>">
                                <?php echo esc_html($btn['title']); ?>
                                <?php if ($show_icon): ?>
                                    <i class="fa-regular fa-arrow-up-right-from-square text-sm"></i>
                                <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="dropdown btn-dropdown xl:hidden">
                            <div class="bg-gray-200 w-10 h-10 rounded-full flex justify-center items-center cursor-pointer">
                                <i class="fa-solid fa-ellipsis-vertical text-xl"></i>
                            </div>
                            <div class="dropdown-menu p-2 shadow-lg right-0 left-auto space-y-2">
                                <?php foreach ($buttons as $button):
                                    $btn       = $button['btn'];
                                    $btn_class = $button['btn_class'];
                                    $show_icon = $button['show_icon'];
                                    if (!$btn) continue;
                                ?>
                                    <a href="<?php echo esc_url($btn['url']); ?>"
                                    target="<?php echo esc_attr($btn['target']); ?>"
                                    class="btn <?php echo esc_attr($btn_class ?: 'btn-primary'); ?>">
                                    <?php echo esc_html($btn['title']); ?>
                                    <?php if ($show_icon): ?>
                                        <i class="fa-regular fa-arrow-up-right-from-square text-sm"></i>
                                    <?php endif; ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="toggle-btn inline-block lg:hidden">
                    <i class="fa-solid fa-bars-staggered text-xl"></i>
                </div>
            </div>
        </div>
    </div>
</header>
