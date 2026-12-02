<?php
/**
 * Search results
 *
 * @package Architect_Theme
 */

get_header();
?>

<div class="page-header">
    <div class="container">
        <p class="section-eyebrow"><?php esc_html_e( 'Search', 'architect-theme' ); ?></p>
        <h1 class="page-title">
            <?php printf( esc_html__( 'Results for “%s”', 'architect-theme' ), esc_html( get_search_query() ) ); ?>
        </h1>
        <div class="articles-search articles-search--header">
            <?php get_search_form(); ?>
        </div>
    </div>
</div>

<section class="articles-archive section-spacing">
    <div class="container">
        <div class="row g-4">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    if ( 'project' === get_post_type() ) {
                        get_template_part( 'template-parts/content', 'project-card' );
                    } else {
                        get_template_part( 'template-parts/content', 'article-card' );
                    }
                endwhile;
            else :
                get_template_part( 'template-parts/content', 'none' );
            endif;
            ?>
        </div>

        <?php
        the_posts_pagination( array(
            'mid_size'  => 2,
            'prev_text' => __( 'Previous', 'architect-theme' ),
            'next_text' => __( 'Next', 'architect-theme' ),
        ) );
        ?>
    </div>
</section>

<?php
get_footer();
