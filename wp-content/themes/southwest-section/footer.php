<footer id="site_footer" class="site-footer bg-blue-700 text-white py-5">
    <div class="container">
        <?php if ( have_rows( 'footer_columns', 'option' ) ) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pt-10 pb-20">
                <?php while ( have_rows( 'footer_columns', 'option' ) ) : the_row(); ?>
                    <?php
                    $col_title = get_sub_field( 'title' );
                    $col_span  = get_sub_field( 'column_span' );
                    $data  = get_sub_field( 'data' );
                    ?>
                    <div class="<?php echo esc_attr( $col_span ); ?>">
                        <?php if ( $col_title ) : ?>
                            <h3 class="text-lg font-bold mb-4"><?php echo esc_html( $col_title ); ?></h3>
                        <?php endif; ?>
                        <?php if ( $data ) : ?>
                            <div class="mb-2"><?php echo wp_kses_post( $data ); ?></div>
                        <?php endif; ?>
                        <?php if ( have_rows( 'links' ) ) : ?>
                            <ul class="flex flex-col gap-2">
                                <?php while ( have_rows( 'links' ) ) : the_row(); ?>
                                    <?php $col_link = get_sub_field( 'link' ); ?>
                                    <?php if ( $col_link ) : ?>
                                        <li>
                                            <a class="hover:text-yellow-600 transition-all text-white" href="<?php echo esc_url( $col_link['url'] ); ?>" target="<?php echo esc_attr( $col_link['target'] ?: '_self' ); ?>">
                                                <?php echo esc_html( $col_link['title'] ); ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
        <div class="flex justify-between lg:flex-row flex-col items-center gap-x-2 gap-y-7 text-sm lg:text-base border-t pt-5 border-gray-500">
            <div class="flex items-center text-center lg:text-left md:flex-row flex-col gap-x-5 gap-y-4">
                <?php if ( have_rows( 'page_links', 'option' ) ) : ?>
                    <div class="flex items-center flex-wrap gap-x-5 gap-y-2 md:pr-5 md:border-r border-gray-400">
                        <?php while ( have_rows( 'page_links', 'option' ) ) : the_row(); ?>
                            <?php $link = get_sub_field( 'link' ); ?>
                            <?php if ( $link ) : ?>
                                <a class="hover:border-gray-100 border-b border-transparent transition-all text-white" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ?: '_self' ); ?>">
                                    <?php echo esc_html( $link['title'] ); ?>
                                </a>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
                <p class="">© <?php echo date('Y'); ?> Southwest Section AAPG</p>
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
