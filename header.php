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
            <div class="col-6 col-md-3">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="col-6 col-md-9 text-end">
                <button class="mobile-menu-toggle d-lg-none" aria-label="<?php esc_attr_e( 'Toggle menu', 'architect-theme' ); ?>" aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>
                
                <nav class="main-navigation d-none d-lg-block" aria-label="<?php esc_attr_e( 'Primary Navigation', 'architect-theme' ); ?>">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'nav-menu',
                        'container'      => false,
                        'fallback_cb'    => 'architect_fallback_menu',
                    ) );
                    ?>
                </nav>
            </div>
        </div>
    </div>
</header>

<main id="primary" class="site-main">
