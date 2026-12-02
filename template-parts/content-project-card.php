<?php
/**
 * Template part for displaying project cards
 *
 * @package Architect_Theme
 */

$categories = get_the_terms( get_the_ID(), 'project_category' );
?>

<div class="col-md-6 col-lg-4 project-card">
    <div class="card project-card-inner">
        <div class="project-card-image">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'project-card' ); ?>
            <?php else : ?>
                <div class="project-gallery-placeholder">
                    <i class="fas fa-laptop-code" aria-hidden="true"></i>
                </div>
            <?php endif; ?>
            <div class="project-card-overlay">
                <span><?php esc_html_e( 'View Project', 'architect-theme' ); ?></span>
            </div>
        </div>
        <div class="project-card-body">
            <?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
                <span class="project-category-badge">
                    <?php echo esc_html( $categories[0]->name ); ?>
                </span>
            <?php endif; ?>
            <h3 class="project-card-title">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>
            <div class="project-card-excerpt">
                <?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 15, '...' ) ); ?>
            </div>
        </div>
    </div>
</div>
