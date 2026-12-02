</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-about">
                        <?php architect_the_logo( 'dark' ); ?>
                        <p><?php echo esc_html( architect_mod( 'footer_intro', __( 'NETREEMA is a Microsoft Dynamics 365 consulting practice focused on Finance & Operations, Project Operations, Supply Chain Management, Business Central, and the Power Platform around them.', 'architect-theme' ) ) ); ?></p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-2">
                    <div class="footer-links">
                        <h3><?php esc_html_e( 'Quick Links', 'architect-theme' ); ?></h3>
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'menu_class'     => '',
                            'container'      => false,
                            'fallback_cb'    => 'architect_footer_fallback_menu',
                            'depth'          => 1,
                        ) );
                        ?>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="footer-links">
                        <h3><?php esc_html_e( 'Solutions', 'architect-theme' ); ?></h3>
                        <ul>
                            <?php foreach ( architect_solutions_defaults() as $solution ) : ?>
                                <li>
                                    <a href="<?php echo esc_url( home_url( '/#solutions' ) ); ?>"><?php echo esc_html( $solution['title'] ); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="footer-contact">
                        <h3><?php esc_html_e( 'Contact', 'architect-theme' ); ?></h3>
                        <?php
                        $email    = get_theme_mod( 'contact_email' );
                        $phone    = architect_get_consultant_phone();
                        $location = get_theme_mod( 'contact_location' );
                        ?>

                        <?php if ( $email ) : ?>
                            <a class="footer-contact-item" href="mailto:<?php echo esc_attr( $email ); ?>">
                                <i class="fas fa-envelope" aria-hidden="true"></i>
                                <span><?php echo esc_html( $email ); ?></span>
                            </a>
                        <?php endif; ?>

                        <?php if ( $phone ) : ?>
                            <a class="footer-contact-item" href="tel:<?php echo esc_attr( architect_phone_href( $phone ) ); ?>">
                                <i class="fas fa-phone" aria-hidden="true"></i>
                                <span><?php echo esc_html( $phone ); ?></span>
                            </a>
                        <?php else : ?>
                            <p class="footer-contact-item footer-contact-placeholder">
                                <i class="fas fa-phone" aria-hidden="true"></i>
                                <span><?php esc_html_e( 'Add a phone number in Customize → Contact Information', 'architect-theme' ); ?></span>
                            </p>
                        <?php endif; ?>

                        <?php if ( $location ) : ?>
                            <p class="footer-contact-item">
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                <span><?php echo esc_html( $location ); ?></span>
                            </p>
                        <?php endif; ?>

                        <div class="social-links">
                            <?php
                            $linkedin  = get_theme_mod( 'social_linkedin' );
                            $twitter   = get_theme_mod( 'social_x' );
                            $instagram = get_theme_mod( 'social_instagram' );
                            $behance   = get_theme_mod( 'social_behance' );
                            ?>

                            <?php if ( $linkedin ) : ?>
                                <a href="<?php echo esc_url( $linkedin ); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'LinkedIn', 'architect-theme' ); ?>">
                                    <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>

                            <?php if ( $twitter ) : ?>
                                <a href="<?php echo esc_url( $twitter ); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'X', 'architect-theme' ); ?>">
                                    <i class="fab fa-x-twitter" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>

                            <?php if ( $instagram ) : ?>
                                <a href="<?php echo esc_url( $instagram ); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Instagram', 'architect-theme' ); ?>">
                                    <i class="fab fa-instagram" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>

                            <?php if ( $behance ) : ?>
                                <a href="<?php echo esc_url( $behance ); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Behance', 'architect-theme' ); ?>">
                                    <i class="fab fa-behance" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'NETREEMA' ); ?>. <?php esc_html_e( 'All rights reserved.', 'architect-theme' ); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
