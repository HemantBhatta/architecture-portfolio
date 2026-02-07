<?php
/**
 * Template Name: Front Page
 * Description: Home page template with hero and featured projects
 *
 * @package Architect_Theme
 */

get_header();
?>

<!-- Hero Section with Blueprint Aesthetic -->
<section class="hero-section hero-architecture">
    <?php
    $hero_bg_id = get_theme_mod( 'hero_background_image' );
    $hero_bg_url = $hero_bg_id ? wp_get_attachment_image_url( $hero_bg_id, 'full' ) : '';
    $hero_bg_position = get_theme_mod( 'hero_bg_position', 'center' );
    $hero_overlay_opacity = get_theme_mod( 'hero_overlay_opacity', '0.3' );
    
    $hero_style = '';
    if ( $hero_bg_url ) {
        $hero_style = sprintf(
            'background-image: url(%s); background-position: %s center;',
            esc_url( $hero_bg_url ),
            esc_attr( $hero_bg_position )
        );
    }
    ?>
    
    <div class="hero-background" style="<?php echo $hero_style; ?>"></div>
    
    <!-- Blueprint Grid Overlay -->
    <div class="hero-blueprint-overlay"></div>
    
    <!-- Sketch Overlay -->
    <div class="hero-sketch-overlay"></div>
    
    <!-- Dark Overlay -->
    <div class="hero-dark-overlay" style="opacity: <?php echo esc_attr( $hero_overlay_opacity ); ?>;"></div>
    
    <div class="hero-content-wrapper">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="hero-text-content">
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
                </div>
                
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-sketch-svg">
                        <svg viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" class="architecture-sketch">
                            <defs>
                                <filter id="sketch-filter">
                                    <feTurbulence type="turbulence" baseFrequency="0.05" numOctaves="2" result="turbulence"/>
                                    <feDisplacementMap in2="turbulence" in="SourceGraphic" scale="2" xChannelSelector="R" yChannelSelector="G"/>
                                </filter>
                            </defs>
                            
                            <!-- Building outline -->
                            <path d="M 80 350 L 80 100 L 150 80 L 150 350 Z" 
                                  fill="none" 
                                  stroke="currentColor" 
                                  stroke-width="2" 
                                  stroke-dasharray="5,3"
                                  filter="url(#sketch-filter)"/>
                            
                            <path d="M 150 350 L 150 120 L 220 100 L 220 350 Z" 
                                  fill="none" 
                                  stroke="currentColor" 
                                  stroke-width="2" 
                                  stroke-dasharray="5,3"
                                  filter="url(#sketch-filter)"/>
                            
                            <path d="M 220 350 L 220 150 L 320 130 L 320 350 Z" 
                                  fill="none" 
                                  stroke="currentColor" 
                                  stroke-width="2.5" 
                                  stroke-dasharray="5,3"
                                  filter="url(#sketch-filter)"/>
                            
                            <!-- Windows -->
                            <rect x="90" y="120" width="20" height="25" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
                            <rect x="120" y="120" width="20" height="25" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
                            <rect x="90" y="160" width="20" height="25" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
                            <rect x="120" y="160" width="20" height="25" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
                            
                            <rect x="160" y="140" width="20" height="25" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
                            <rect x="190" y="140" width="20" height="25" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
                            <rect x="160" y="180" width="20" height="25" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
                            <rect x="190" y="180" width="20" height="25" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
                            
                            <rect x="240" y="170" width="30" height="35" fill="none" stroke="currentColor" stroke-width="2" opacity="0.7"/>
                            <rect x="280" y="170" width="30" height="35" fill="none" stroke="currentColor" stroke-width="2" opacity="0.7"/>
                            <rect x="240" y="220" width="30" height="35" fill="none" stroke="currentColor" stroke-width="2" opacity="0.7"/>
                            <rect x="280" y="220" width="30" height="35" fill="none" stroke="currentColor" stroke-width="2" opacity="0.7"/>
                            
                            <!-- Detail lines -->
                            <line x1="80" y1="200" x2="150" y2="200" stroke="currentColor" stroke-width="1" opacity="0.4" stroke-dasharray="3,2"/>
                            <line x1="80" y1="250" x2="150" y2="250" stroke="currentColor" stroke-width="1" opacity="0.4" stroke-dasharray="3,2"/>
                            <line x1="150" y1="220" x2="220" y2="220" stroke="currentColor" stroke-width="1" opacity="0.4" stroke-dasharray="3,2"/>
                            <line x1="150" y1="280" x2="220" y2="280" stroke="currentColor" stroke-width="1" opacity="0.4" stroke-dasharray="3,2"/>
                            
                            <!-- Ground line -->
                            <line x1="50" y1="350" x2="350" y2="350" stroke="currentColor" stroke-width="2" opacity="0.8"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="projects-section section-spacing">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Featured Projects', 'architect-theme' ); ?></h2>
        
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
            $args = array(
                'post_type'      => 'project',
                'posts_per_page' => 6,
                'post_status'    => 'publish',
            );
            
            set_query_var( 'args', $args );
            get_template_part( 'template-parts/project', 'grid' );
            ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" class="btn-primary-custom">
                <?php esc_html_e( 'View All Projects', 'architect-theme' ); ?>
            </a>
        </div>
    </div>
</section>

<!-- Profile + Academics Section -->
<?php
$profile_photo     = get_theme_mod( 'profile_photo' );
$profile_name      = get_theme_mod( 'profile_name' );
$profile_bio       = get_theme_mod( 'profile_bio' );
$profile_academics = get_theme_mod( 'profile_academics' );

if ( $profile_photo || $profile_name || $profile_bio || $profile_academics ) :
?>
<section class="profile-section section-spacing bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left: Profile Photo -->
            <div class="col-lg-4">
                <div class="profile-photo-wrapper">
                    <?php if ( $profile_photo ) : ?>
                        <?php echo wp_get_attachment_image( $profile_photo, 'medium_large', false, array(
                            'class' => 'profile-photo img-fluid rounded',
                            'alt'   => esc_attr( $profile_name ? $profile_name : get_bloginfo( 'name' ) ),
                        ) ); ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Right: Profile Info + Academics -->
            <div class="col-lg-8">
                <div class="profile-content">
                    <?php if ( $profile_name ) : ?>
                        <h2 class="profile-name mb-3"><?php echo esc_html( $profile_name ); ?></h2>
                    <?php endif; ?>
                    
                    <?php if ( $profile_bio ) : ?>
                        <div class="profile-bio lead mb-4">
                            <?php echo wpautop( wp_kses_post( $profile_bio ) ); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $profile_academics ) : ?>
                        <div class="profile-academics mb-4">
                            <h3 class="h5 text-uppercase letter-spacing-wide mb-3"><?php esc_html_e( 'Academic Highlights', 'architect-theme' ); ?></h3>
                            <div class="academics-content">
                                <?php echo wpautop( wp_kses_post( $profile_academics ) ); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- CTA Buttons -->
                    <div class="profile-cta d-flex flex-wrap gap-3">
                        <?php
                        $about_page = get_page_by_path( 'about' );
                        if ( $about_page ) :
                        ?>
                            <a href="<?php echo esc_url( get_permalink( $about_page ) ); ?>" class="btn-primary-custom">
                                <?php esc_html_e( 'About Me', 'architect-theme' ); ?>
                            </a>
                        <?php endif; ?>
                        
                        <?php
                        $contact_page = get_page_by_path( 'contact' );
                        if ( $contact_page ) :
                        ?>
                            <a href="<?php echo esc_url( get_permalink( $contact_page ) ); ?>" class="btn-outline-custom">
                                <?php esc_html_e( 'Contact', 'architect-theme' ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Visual Gallery Section -->
<section class="home-gallery-section section-spacing">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Design Explorations', 'architect-theme' ); ?></h2>
        
        <?php
        // Get gallery categories
        $gallery_categories = get_terms( array(
            'taxonomy'   => 'gallery_category',
            'hide_empty' => true,
        ) );
        
        if ( ! empty( $gallery_categories ) && ! is_wp_error( $gallery_categories ) ) :
        ?>
            <!-- Underline-Style Tabs -->
            <div class="gallery-tabs-wrapper mb-5">
                <ul class="gallery-tabs" role="tablist">
                    <li role="presentation">
                        <button type="button" 
                                class="gallery-tab active" 
                                data-category="all"
                                role="tab"
                                aria-selected="true">
                            <?php esc_html_e( 'All', 'architect-theme' ); ?>
                        </button>
                    </li>
                    <?php foreach ( $gallery_categories as $category ) : ?>
                        <li role="presentation">
                            <button type="button" 
                                    class="gallery-tab" 
                                    data-category="<?php echo esc_attr( $category->slug ); ?>"
                                    role="tab"
                                    aria-selected="false">
                                <?php echo esc_html( $category->name ); ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <!-- Gallery Grid -->
        <div class="row g-3" id="home-gallery-grid">
            <?php
            $gallery_args = array(
                'post_type'      => 'gallery_item',
                'posts_per_page' => 12,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
            );
            
            $gallery_query = new WP_Query( $gallery_args );
            
            if ( $gallery_query->have_posts() ) :
                while ( $gallery_query->have_posts() ) :
                    $gallery_query->the_post();
                    
                    // Get categories for data attribute
                    $item_categories = get_the_terms( get_the_ID(), 'gallery_category' );
                    $cat_slugs = array();
                    if ( $item_categories && ! is_wp_error( $item_categories ) ) {
                        foreach ( $item_categories as $cat ) {
                            $cat_slugs[] = $cat->slug;
                        }
                    }
                    $cat_data = ! empty( $cat_slugs ) ? implode( ' ', $cat_slugs ) : 'all';
            ?>
                    <div class="col-6 col-md-4 col-lg-3 gallery-item" data-categories="<?php echo esc_attr( $cat_data ); ?>">
                        <div class="gallery-item-inner">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>" 
                                   class="gallery-item-link"
                                   data-lightbox="home-gallery"
                                   data-title="<?php echo esc_attr( get_the_title() ); ?>">
                                    <?php the_post_thumbnail( 'medium', array(
                                        'class'   => 'gallery-item-image',
                                        'loading' => 'lazy',
                                        'alt'     => get_the_title(),
                                    ) ); ?>
                                    <?php if ( get_the_title() ) : ?>
                                        <div class="gallery-item-overlay">
                                            <span class="gallery-item-title"><?php the_title(); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <div class="col-12">
                    <p class="text-center text-muted"><?php esc_html_e( 'No gallery items yet.', 'architect-theme' ); ?></p>
                </div>
            <?php endif; ?>
        </div>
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
