<?php
/**
 * Template part for displaying project grid
 * Reusable component for filtered project display
 *
 * @package Architect_Theme
 */

// Get projects query
$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

$args = array(
    'post_type'      => 'project',
    'posts_per_page' => isset( $args['posts_per_page'] ) ? $args['posts_per_page'] : 12,
    'post_status'    => 'publish',
    'paged'          => $paged,
);

// If specific category is set
if ( isset( $args['category'] ) && ! empty( $args['category'] ) && $args['category'] !== 'all' ) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'project_category',
            'field'    => 'slug',
            'terms'    => $args['category'],
        ),
    );
}

$projects_query = new WP_Query( $args );

if ( $projects_query->have_posts() ) :
    while ( $projects_query->have_posts() ) :
        $projects_query->the_post();
        
        // Get project categories
        $categories = get_the_terms( get_the_ID(), 'project_category' );
        $category_slug = '';
        if ( $categories && ! is_wp_error( $categories ) ) {
            $category_slug = $categories[0]->slug;
        }
?>
        <div class="col-sm-6 col-lg-4 project-gallery-item" data-category="<?php echo esc_attr( $category_slug ); ?>">
            <div class="project-gallery-card">
                <a href="<?php the_permalink(); ?>" class="project-gallery-link">
                    <div class="project-gallery-image">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'project-card', array(
                                'class'   => 'img-fluid',
                                'loading' => 'lazy',
                                'alt'     => get_the_title(),
                            ) ); ?>
                        <?php else : ?>
                            <div class="project-gallery-placeholder">
                                <i class="fas fa-image" aria-hidden="true"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Hover Overlay with Title -->
                        <div class="project-gallery-overlay">
                            <div class="project-gallery-overlay-content">
                                <h3 class="project-gallery-title"><?php the_title(); ?></h3>
                                <?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
                                    <span class="project-gallery-category"><?php echo esc_html( $categories[0]->name ); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
else :
?>
    <div class="col-12">
        <div class="no-projects-message text-center py-5">
            <i class="fas fa-folder-open fa-3x mb-3 text-muted" aria-hidden="true"></i>
            <p class="lead"><?php esc_html_e( 'No projects found in this category.', 'architect-theme' ); ?></p>
        </div>
    </div>
<?php
endif;
