</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="footer-about">
                        <h3><?php bloginfo( 'name' ); ?></h3>
                        <p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="footer-links">
                        <h3><?php esc_html_e( 'Quick Links', 'architect-theme' ); ?></h3>
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'menu_class'     => '',
                            'container'      => false,
                            'fallback_cb'    => 'architect_footer_fallback_menu',
                        ) );
                        ?>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="footer-social">
                        <h3><?php esc_html_e( 'Connect', 'architect-theme' ); ?></h3>
                        <div class="social-links">
                            <?php
                            $linkedin  = get_theme_mod( 'social_linkedin' );
                            $instagram = get_theme_mod( 'social_instagram' );
                            $behance   = get_theme_mod( 'social_behance' );

                            if ( $linkedin ) :
                            ?>
                                <a href="<?php echo esc_url( $linkedin ); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'LinkedIn', 'architect-theme' ); ?>">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            <?php endif; ?>

                            <?php if ( $instagram ) : ?>
                                <a href="<?php echo esc_url( $instagram ); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Instagram', 'architect-theme' ); ?>">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            <?php endif; ?>

                            <?php if ( $behance ) : ?>
                                <a href="<?php echo esc_url( $behance ); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Behance', 'architect-theme' ); ?>">
                                    <i class="fab fa-behance"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'architect-theme' ); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
