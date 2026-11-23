<?php
$data    = get_field('data', 'option');
?>
<footer id="site_footer" class="site-footer bg-blue-800 text-white py-5">
    <div class="container">
        <?php if($data):?>
            <div class="text-center pt-10 pb-20"><?php echo wp_kses_post($data); ?></div>
        <?php endif;?>
        <div class="flex justify-between lg:flex-row flex-col items-center gap-x-2 gap-y-7 text-sm lg:text-base border-t pt-5 border-gray-500">
            <div class="flex items-center text-center lg:text-left md:flex-row flex-col gap-x-5 gap-y-4">
                <?php if ( have_rows( 'page_links', 'option' ) ) : ?>
                    <div class="flex items-center flex-wrap gap-x-5 gap-y-2 md:pr-5 md:border-r border-gray-400">
                        <?php while ( have_rows( 'page_links', 'option' ) ) : the_row(); ?>
                            <?php $link = get_sub_field( 'link' ); ?>
                            <?php if ( $link ) : ?>
                                <a class="hover:text-yellow-900 transition-all text-white" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ?: '_self' ); ?>">
                                    <?php echo esc_html( $link['title'] ); ?>
                                </a>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
                <p class="">© <?php echo date('Y'); ?> ESAAPG. All Rights Reserved</p>
            </div>
            <div class="flex items-center justify-center lg:justify-end gap-2">
                <?php if ( have_rows( 'social_link', 'option' ) ) : ?>
                    <?php while ( have_rows( 'social_link', 'option' ) ) : the_row(); ?>
                        <?php $social = get_sub_field( 'social_link' ); ?>
                        <?php $social_icon = get_sub_field( 'social_icon' ); ?>
                        <?php if ( $social ) : ?>
                            <a class="w-8 h-8 border border-gray-400 rounded-full p-1.5 flex items-center justify-center hover:bg-yellow-900 transition-all hover:border-yellow-900" href="<?php echo esc_url( $social ); ?>" target="_blank" rel="noopener noreferrer">
                                <?php if ( $social_icon ) : ?>
                                    <img src="<?php echo esc_url( $social_icon['url'] ); ?>" alt="Social Icon" width="16" height="16">
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
