<?php
/**
 * 404 template
 *
 * @package Architect_Theme
 */

get_header();
?>

<div class="page-header">
    <div class="container">
        <p class="section-eyebrow"><?php esc_html_e( '404', 'architect-theme' ); ?></p>
        <h1 class="page-title"><?php esc_html_e( 'This page could not be found', 'architect-theme' ); ?></h1>
        <p class="page-header-subtitle"><?php esc_html_e( 'The link may be outdated, or the page may have moved. Search articles or return to the homepage.', 'architect-theme' ); ?></p>
    </div>
</div>

<section class="page-content section-spacing">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 mx-auto text-center">
                <div class="articles-search articles-search--header mb-5">
                    <?php get_search_form(); ?>
                </div>
                <div class="hero-cta justify-content-center">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary-custom">
                        <?php esc_html_e( 'Go to Homepage', 'architect-theme' ); ?>
                    </a>
                    <a href="<?php echo esc_url( architect_get_articles_url() ); ?>" class="btn-outline-custom">
                        <?php esc_html_e( 'Explore Articles', 'architect-theme' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
