<?php
/**
 * Fallback index template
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
                printf( esc_html__( 'Search Results for: %s', 'architect-theme' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
            else :
                esc_html_e( 'Articles', 'architect-theme' );
            endif;
            ?>
        </h1>
        <?php if ( is_archive() && get_the_archive_description() ) : ?>
            <div class="archive-description"><?php the_archive_description(); ?></div>
        <?php endif; ?>
    </div>
</div>

<section class="articles-archive section-spacing">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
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
            <div class="col-lg-4">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
