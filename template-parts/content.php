<?php
/**
 * Template part for displaying posts
 *
 * @package Architect_Theme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-5' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="post-thumbnail mb-3">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded' ) ); ?>
            </a>
        </div>
    <?php endif; ?>

    <header class="entry-header mb-3">
        <?php
        if ( is_singular() ) :
            the_title( '<h1 class="entry-title">', '</h1>' );
        else :
            the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
        endif;
        ?>

        <div class="entry-meta text-muted">
            <span class="posted-on">
                <i class="far fa-calendar"></i>
                <a href="<?php echo esc_url( get_permalink() ); ?>">
                    <?php echo esc_html( get_the_date() ); ?>
                </a>
            </span>
            <span class="byline ms-3">
                <i class="far fa-user"></i>
                <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                    <?php echo esc_html( get_the_author() ); ?>
                </a>
            </span>
            <?php if ( has_category() ) : ?>
                <span class="cat-links ms-3">
                    <i class="far fa-folder"></i>
                    <?php the_category( ', ' ); ?>
                </span>
            <?php endif; ?>
        </div>
    </header>

    <div class="entry-content">
        <?php
        if ( is_singular() ) :
            the_content();

            wp_link_pages( array(
                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'architect-theme' ),
                'after'  => '</div>',
            ) );
        else :
            the_excerpt();
            ?>
            <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">
                <?php esc_html_e( 'Read More', 'architect-theme' ); ?>
            </a>
            <?php
        endif;
        ?>
    </div>
</article>
