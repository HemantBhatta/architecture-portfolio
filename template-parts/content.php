<?php
/**
 * Template part for displaying posts
 *
 * @package Architect_Theme
 */

$categories = get_the_category();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-5' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="post-thumbnail mb-3">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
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

        <div class="entry-meta">
            <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
            <?php if ( ! empty( $categories ) ) : ?>
                <a href="<?php echo esc_url( get_category_link( $categories[0] ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
            <?php endif; ?>
            <span><?php echo esc_html( architect_reading_time() ); ?></span>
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
            <a href="<?php the_permalink(); ?>" class="article-card-link">
                <?php esc_html_e( 'Read article', 'architect-theme' ); ?>
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
            <?php
        endif;
        ?>
    </div>
</article>
