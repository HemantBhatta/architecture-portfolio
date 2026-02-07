<?php
/**
 * Default page template
 *
 * @package Architect_Theme
 */

get_header();
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-title"><?php the_title(); ?></h1>
    </div>
</div>

<section class="page-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <?php
                while ( have_posts() ) :
                    the_post();
                ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'architect-theme' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </article>

                    <?php
                    // If comments are open or we have at least one comment, load up the comment template.
                    if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;
                    ?>

                <?php
                endwhile;
                ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
