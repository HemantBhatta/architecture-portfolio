<?php
/**
 * Single post template
 *
 * @package Architect_Theme
 */

get_header();
?>

<section class="page-content section-spacing">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content', get_post_type() );

                    the_post_navigation( array(
                        'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'architect-theme' ) . '</span> <span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'architect-theme' ) . '</span> <span class="nav-title">%title</span>',
                    ) );

                    if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;

                endwhile;
                ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
