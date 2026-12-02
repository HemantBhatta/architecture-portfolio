<?php
/**
 * Template for displaying project archives
 *
 * @package Architect_Theme
 */

get_header();
?>

<div class="page-header">
    <div class="container">
        <p class="section-eyebrow"><?php esc_html_e( 'Selected Work', 'architect-theme' ); ?></p>
        <h1 class="page-title"><?php esc_html_e( 'Projects', 'architect-theme' ); ?></h1>
        <?php if ( get_the_archive_description() ) : ?>
            <div class="archive-description">
                <?php the_archive_description(); ?>
            </div>
        <?php else : ?>
            <p class="page-header-subtitle"><?php esc_html_e( 'Dynamics 365 implementations across Finance & Operations, Project Operations, Supply Chain Management, and Business Central.', 'architect-theme' ); ?></p>
        <?php endif; ?>
    </div>
</div>

<section class="projects-section section-spacing">
    <div class="container">
        
        <!-- Modern Button-Style Filter -->
        <div class="project-filter-buttons mb-5">
            <?php
            $categories = get_terms( array(
                'taxonomy'   => 'project_category',
                'hide_empty' => true,
            ) );
            ?>
            
            <div class="d-flex flex-wrap justify-content-center gap-2 gap-md-3" role="group" aria-label="<?php esc_attr_e( 'Filter projects by category', 'architect-theme' ); ?>">
                <!-- All Button -->
                <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" 
                   class="filter-btn active" 
                   data-category="all"
                   role="button"
                   aria-pressed="true">
                    <span class="filter-btn-text"><?php esc_html_e( 'All', 'architect-theme' ); ?></span>
                </a>
                
                <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
                    <?php foreach ( $categories as $category ) : ?>
                        <a href="<?php echo esc_url( get_term_link( $category ) ); ?>" 
                           class="filter-btn" 
                           data-category="<?php echo esc_attr( $category->slug ); ?>"
                           role="button"
                           aria-pressed="false">
                            <span class="filter-btn-text"><?php echo esc_html( $category->name ); ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Loading Indicator -->
        <div class="projects-loading text-center py-4" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden"><?php esc_html_e( 'Loading...', 'architect-theme' ); ?></span>
            </div>
        </div>
        
        <!-- Projects Gallery Grid -->
        <div class="row g-4" id="projects-gallery-grid">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    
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
            else :
            ?>
                <div class="col-12">
                    <div class="no-projects-message text-center py-5">
                        <i class="fas fa-folder-open fa-3x mb-3 text-muted" aria-hidden="true"></i>
                        <p class="lead"><?php esc_html_e( 'No projects found.', 'architect-theme' ); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <?php
        // Pagination
        the_posts_pagination( array(
            'mid_size'  => 2,
            'prev_text' => __( '&laquo; Previous', 'architect-theme' ),
            'next_text' => __( 'Next &raquo;', 'architect-theme' ),
        ) );
        ?>
    </div>
</section>

<?php
get_footer();
