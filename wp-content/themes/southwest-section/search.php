<?php get_header(); ?>

<div id="primary" class="content-area">
    <main id="site_main" class="site-main">
        <h1><?php printf( esc_html__( 'Search Results for: %s', 'southwest-section' ), get_search_query() ); ?></h1>

        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                the_title('<h2>', '</h2>');
                the_excerpt();
            endwhile;
        else :
            echo '<p>' . esc_html__( 'No results found.', 'southwest-section' ) . '</p>';
        endif;
        ?>
    </main>
</div>

<?php get_footer(); ?>
