<?php
/**
 * Template for displaying project category archives
 *
 * @package Architect_Theme
 */

get_header();
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-title"><?php single_term_title(); ?></h1>
        <?php if ( term_description() ) : ?>
            <div class="archive-description">
                <?php echo term_description(); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<section class="projects-section section-spacing">
    <div class="container">
        
        <!-- Category Tabs -->
        <div class="category-tabs">
            <?php
            $current_term = get_queried_object();
            $categories   = get_terms( array(
                'taxonomy'   => 'project_category',
                'hide_empty' => true,
            ) );
            
            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
            ?>
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" 
                           class="nav-link" 
                           data-category="all"
                           role="tab"
                           aria-selected="false">
                            <?php esc_html_e( 'All', 'architect-theme' ); ?>
                        </a>
                    </li>
                    <?php foreach ( $categories as $category ) : ?>
                        <li class="nav-item" role="presentation">
                            <a href="<?php echo esc_url( get_term_link( $category ) ); ?>" 
                               class="nav-link <?php echo ( $current_term->term_id === $category->term_id ) ? 'active' : ''; ?>" 
                               data-category="<?php echo esc_attr( $category->slug ); ?>"
                               role="tab"
                               aria-selected="<?php echo ( $current_term->term_id === $category->term_id ) ? 'true' : 'false'; ?>">
                                <?php echo esc_html( $category->name ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        
        <!-- Loading Indicator -->
        <div class="projects-loading">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden"><?php esc_html_e( 'Loading...', 'architect-theme' ); ?></span>
            </div>
        </div>
        
        <!-- Projects Grid -->
        <div class="row" id="projects-grid">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content', 'project-card' );
                endwhile;
            else :
            ?>
                <div class="col-12">
                    <p class="text-center"><?php esc_html_e( 'No projects found in this category.', 'architect-theme' ); ?></p>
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
