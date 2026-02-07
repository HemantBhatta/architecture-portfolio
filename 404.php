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
        <h1 class="page-title"><?php esc_html_e( '404 - Page Not Found', 'architect-theme' ); ?></h1>
    </div>
</div>

<section class="page-content section-spacing">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <p class="lead mb-4">
                    <?php esc_html_e( 'It looks like nothing was found at this location. Maybe try searching for what you need?', 'architect-theme' ); ?>
                </p>
                
                <?php get_search_form(); ?>
                
                <div class="mt-5">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary-custom me-2">
                        <?php esc_html_e( 'Go to Homepage', 'architect-theme' ); ?>
                    </a>
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" class="btn-outline-custom">
                        <?php esc_html_e( 'View Projects', 'architect-theme' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
