<?php
/**
 * Generic Single Router
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="site_main" class="site-main">

        <?php
        $post_type = get_post_type();

        switch ($post_type) {

            case 'events':
                require get_template_directory() . '/cpt-templates/events/single.php';
                break;

            case 'directory':
                require get_template_directory() . '/cpt-templates/directory/single.php';
                break;

            case 'past_convention':
                require get_template_directory() . '/cpt-templates/past-convention/single.php';
                break;

            case 'post':
            case 'page':
            default:
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        the_content();
                    endwhile;
                else :
                    echo '<p>No content found</p>';
                endif;
                break;
        }
        ?>
    </main>
</div>

<?php get_footer(); ?>
