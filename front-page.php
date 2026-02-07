<?php
/**
 * Template Name: Front Page
 * Description: Home page template with hero and featured projects
 *
 * @package Architect_Theme
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-blueprint-bg"></div>
    <div class="hero-content">
        <h1 class="hero-title">
            <?php echo esc_html( get_theme_mod( 'hero_title', __( 'Architecture & Design Portfolio', 'architect-theme' ) ) ); ?>
        </h1>
        <p class="hero-subtitle">
            <?php echo esc_html( get_theme_mod( 'hero_subtitle', __( 'Crafting spaces that inspire and innovate', 'architect-theme' ) ) ); ?>
        </p>
        <div class="hero-cta">
            <?php
            $cta1_text = get_theme_mod( 'cta_button_1_text', __( 'View Portfolio', 'architect-theme' ) );
            $cta1_url  = get_theme_mod( 'cta_button_1_url', home_url( '/projects/' ) );
            $cta2_text = get_theme_mod( 'cta_button_2_text', __( 'Download CV', 'architect-theme' ) );
            $cta2_url  = get_theme_mod( 'cta_button_2_url' );
            ?>
            
            <a href="<?php echo esc_url( $cta1_url ); ?>" class="btn-primary-custom">
                <?php echo esc_html( $cta1_text ); ?>
            </a>
            
            <?php if ( $cta2_url ) : ?>
                <a href="<?php echo esc_url( $cta2_url ); ?>" class="btn-outline-custom" target="_blank">
                    <?php echo esc_html( $cta2_text ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="projects-section section-spacing">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Featured Projects', 'architect-theme' ); ?></h2>
        
        <!-- Category Tabs -->
        <div class="category-tabs">
            <?php
            $categories = get_terms( array(
                'taxonomy'   => 'project_category',
                'hide_empty' => true,
            ) );
            
            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
            ?>
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" 
                           class="nav-link active" 
                           data-category="all" 
                           role="tab"
                           aria-selected="true">
                            <?php esc_html_e( 'All', 'architect-theme' ); ?>
                        </a>
                    </li>
                    <?php foreach ( $categories as $category ) : ?>
                        <li class="nav-item" role="presentation">
                            <a href="<?php echo esc_url( get_term_link( $category ) ); ?>" 
                               class="nav-link" 
                               data-category="<?php echo esc_attr( $category->slug ); ?>"
                               role="tab"
                               aria-selected="false">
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
            $args = array(
                'post_type'      => 'project',
                'posts_per_page' => 6,
                'post_status'    => 'publish',
            );

            $projects_query = new WP_Query( $args );

            if ( $projects_query->have_posts() ) :
                while ( $projects_query->have_posts() ) :
                    $projects_query->the_post();
                    get_template_part( 'template-parts/content', 'project-card' );
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <div class="col-12">
                    <p class="text-center"><?php esc_html_e( 'No projects found. Start adding projects from the WordPress admin.', 'architect-theme' ); ?></p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ( $projects_query->found_posts > 6 ) : ?>
            <div class="text-center mt-5">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" class="btn-primary-custom">
                    <?php esc_html_e( 'View All Projects', 'architect-theme' ); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
// Display page content if any
while ( have_posts() ) :
    the_post();
    if ( get_the_content() ) :
    ?>
        <section class="page-content section-spacing">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </section>
    <?php
    endif;
endwhile;
?>

<?php
get_footer();
