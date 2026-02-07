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
