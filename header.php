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
        <div class="header-bar">
            <div class="header-brand">
                <?php architect_the_logo( 'light' ); ?>
            </div>

            <nav class="main-navigation" id="site-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'architect-theme' ); ?>">
                <?php wp_nav_menu( architect_nav_menu_args() ); ?>
            </nav>

            <div class="header-actions">
                <a href="<?php echo esc_url( architect_get_contact_url() ); ?>" class="btn-header-cta">
                    <?php echo esc_html( architect_mod( 'header_cv_text', __( 'Request a Consultation', 'architect-theme' ) ) ); ?>
                </a>
                <button class="mobile-menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'architect-theme' ); ?>">
                    <span class="menu-toggle-bar"></span>
                    <span class="menu-toggle-bar"></span>
                    <span class="menu-toggle-bar"></span>
                </button>
            </div>
        </div>
    </div>
</header>

<main id="primary" class="site-main">
