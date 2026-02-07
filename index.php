<?php
/**
 * Index template
 *
 * @package Architect_Theme
 */

get_header();
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <?php
            if ( is_home() && ! is_front_page() ) :
                single_post_title();
            elseif ( is_archive() ) :
                the_archive_title();
            elseif ( is_search() ) :
                printf( esc_html__( 'Search Results for: %s', 'architect-theme' ), '<span>' . get_search_query() . '</span>' );
            else :
                esc_html_e( 'Blog', 'architect-theme' );
            endif;
            ?>
        </h1>
    </div>
</div>

<section class="page-content section-spacing">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'template-parts/content', get_post_type() );
                    endwhile;

                    the_posts_pagination( array(
                        'mid_size'  => 2,
                        'prev_text' => __( '&laquo; Previous', 'architect-theme' ),
                        'next_text' => __( 'Next &raquo;', 'architect-theme' ),
                    ) );
                else :
                    get_template_part( 'template-parts/content', 'none' );
                endif;
                ?>
            </div>

            <div class="col-lg-4">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
