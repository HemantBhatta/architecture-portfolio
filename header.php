<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
    <?php esc_html_e( 'Skip to content', 'architect-theme' ); ?>
</a>

<header class="site-header">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left: Brand/Logo -->
            <div class="col-6 col-lg-3">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Center: Navigation Menu (Desktop) -->
            <div class="col-lg-6 d-none d-lg-block">
                <nav class="main-navigation text-center" aria-label="<?php esc_attr_e( 'Primary Navigation', 'architect-theme' ); ?>">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'nav-menu justify-content-center',
                        'container'      => false,
                        'fallback_cb'    => 'architect_fallback_menu',
                    ) );
                    ?>
                </nav>
            </div>
            
            <!-- Right: CTA Buttons + Social (Desktop) -->
            <div class="col-6 col-lg-3">
                <div class="header-cta-wrapper d-flex align-items-center justify-content-end gap-3">
                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-menu-toggle d-lg-none" aria-label="<?php esc_attr_e( 'Toggle menu', 'architect-theme' ); ?>" aria-expanded="false">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <!-- Desktop: CV Download Button -->
                    <?php
                    $cv_url = get_theme_mod( 'header_cv_url', get_theme_mod( 'cta_button_2_url' ) );
                    if ( $cv_url ) :
                    ?>
                        <a href="<?php echo esc_url( $cv_url ); ?>" 
                           class="btn btn-sm btn-outline-dark rounded-pill d-none d-lg-inline-flex align-items-center gap-2" 
                           target="_blank" 
                           rel="noopener noreferrer">
                            <i class="fas fa-download" aria-hidden="true"></i>
                            <span><?php echo esc_html( get_theme_mod( 'header_cv_text', __( 'CV', 'architect-theme' ) ) ); ?></span>
                        </a>
                    <?php endif; ?>
                    
                    <!-- Desktop: Social Icons -->
                    <?php
                    $linkedin  = get_theme_mod( 'social_linkedin' );
                    $instagram = get_theme_mod( 'social_instagram' );
                    $behance   = get_theme_mod( 'social_behance' );
                    
                    if ( $linkedin || $instagram || $behance ) :
                    ?>
                        <div class="header-social-icons d-none d-lg-flex align-items-center gap-2">
                            <?php if ( $linkedin ) : ?>
                                <a href="<?php echo esc_url( $linkedin ); ?>" 
                                   class="header-social-icon" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   aria-label="<?php esc_attr_e( 'LinkedIn', 'architect-theme' ); ?>">
                                    <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if ( $instagram ) : ?>
                                <a href="<?php echo esc_url( $instagram ); ?>" 
                                   class="header-social-icon" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   aria-label="<?php esc_attr_e( 'Instagram', 'architect-theme' ); ?>">
                                    <i class="fab fa-instagram" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if ( $behance ) : ?>
                                <a href="<?php echo esc_url( $behance ); ?>" 
                                   class="header-social-icon" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   aria-label="<?php esc_attr_e( 'Behance', 'architect-theme' ); ?>">
                                    <i class="fab fa-behance" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>

<main id="primary" class="site-main">
