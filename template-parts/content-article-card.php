<?php
/**
 * Editorial article card
 *
 * @package Architect_Theme
 */

$categories = get_the_category();
?>

<div class="col-md-6 col-xl-4">
    <article <?php post_class( 'article-card' ); ?>>
        <a href="<?php the_permalink(); ?>" class="article-card-media">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'article-card', array( 'class' => 'article-card-image', 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
            <?php else : ?>
                <div class="article-card-placeholder">
                    <i class="fas fa-book-open" aria-hidden="true"></i>
                </div>
            <?php endif; ?>
        </a>

        <div class="article-card-body">
            <div class="article-card-meta">
                <?php if ( ! empty( $categories ) ) : ?>
                    <a class="article-chip" href="<?php echo esc_url( get_category_link( $categories[0] ) ); ?>">
                        <?php echo esc_html( $categories[0]->name ); ?>
                    </a>
                <?php endif; ?>
                <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                <span><?php echo esc_html( architect_reading_time() ); ?></span>
            </div>

            <h3 class="article-card-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>

            <p class="article-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?></p>

            <a class="article-card-link" href="<?php the_permalink(); ?>">
                <?php esc_html_e( 'Read article', 'architect-theme' ); ?>
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </article>
</div>
