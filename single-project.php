<?php
/**
 * Template for displaying single project
 *
 * @package Architect_Theme
 */

get_header();

while ( have_posts() ) :
    the_post();
    
    // Get project meta
    $year     = get_post_meta( get_the_ID(), '_project_year', true );
    $location = get_post_meta( get_the_ID(), '_project_location', true );
    $typology = get_post_meta( get_the_ID(), '_project_typology', true );
    $role     = get_post_meta( get_the_ID(), '_project_role', true );
    $tools    = get_post_meta( get_the_ID(), '_project_tools', true );
    $status   = get_post_meta( get_the_ID(), '_project_status', true );
    $pdf_url  = get_post_meta( get_the_ID(), '_project_pdf_url', true );
    
    // Get categories
    $categories = get_the_terms( get_the_ID(), 'project_category' );
?>

<!-- Hero Section -->
<section class="single-project-hero">
    <?php if ( has_post_thumbnail() ) : ?>
        <?php the_post_thumbnail( 'project-hero', array( 'class' => 'single-project-hero-image' ) ); ?>
    <?php endif; ?>
    <div class="single-project-hero-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-10">
                    <h1 class="single-project-title"><?php the_title(); ?></h1>
                    <?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
                        <div class="project-categories mt-3">
                            <?php foreach ( $categories as $category ) : ?>
                                <span class="project-category-badge">
                                    <?php echo esc_html( $category->name ); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Content -->
<section class="project-content-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <article class="project-content">
                    <?php the_content(); ?>
                </article>
                
                <?php
                // Post navigation
                the_post_navigation( array(
                    'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'architect-theme' ) . '</span> <span class="nav-title">%title</span>',
                    'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'architect-theme' ) . '</span> <span class="nav-title">%title</span>',
                ) );
                ?>
            </div>
            
            <div class="col-lg-4">
                <aside class="project-meta-sidebar sticky-top" style="top: 100px;">
                    <h3><?php esc_html_e( 'Project Details', 'architect-theme' ); ?></h3>
                    
                    <?php if ( $year ) : ?>
                        <div class="project-meta-item">
                            <div class="project-meta-label"><?php esc_html_e( 'Year', 'architect-theme' ); ?></div>
                            <div class="project-meta-value"><?php echo esc_html( $year ); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $location ) : ?>
                        <div class="project-meta-item">
                            <div class="project-meta-label"><?php esc_html_e( 'Client / Region', 'architect-theme' ); ?></div>
                            <div class="project-meta-value"><?php echo esc_html( $location ); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $typology ) : ?>
                        <div class="project-meta-item">
                            <div class="project-meta-label"><?php esc_html_e( 'Solution Type', 'architect-theme' ); ?></div>
                            <div class="project-meta-value"><?php echo esc_html( $typology ); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $role ) : ?>
                        <div class="project-meta-item">
                            <div class="project-meta-label"><?php esc_html_e( 'Role', 'architect-theme' ); ?></div>
                            <div class="project-meta-value"><?php echo esc_html( $role ); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $tools ) : ?>
                        <div class="project-meta-item">
                            <div class="project-meta-label"><?php esc_html_e( 'Platforms / Tools', 'architect-theme' ); ?></div>
                            <div class="project-meta-value"><?php echo esc_html( $tools ); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $status ) : ?>
                        <div class="project-meta-item">
                            <div class="project-meta-label"><?php esc_html_e( 'Status', 'architect-theme' ); ?></div>
                            <div class="project-meta-value"><?php echo esc_html( $status ); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $pdf_url ) : ?>
                        <div class="project-meta-item mt-4">
                            <a href="<?php echo esc_url( $pdf_url ); ?>" class="btn-primary-custom d-block text-center" target="_blank" rel="noopener noreferrer">
                                <i class="fas fa-download me-2"></i>
                                <?php esc_html_e( 'Download case study', 'architect-theme' ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php
endwhile;

get_footer();
