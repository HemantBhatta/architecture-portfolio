<?php
/**
 * NETREEMA Theme Functions
 *
 * @package Architect_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ARCHITECT_THEME_VERSION', '2.1.0' );

require_once get_template_directory() . '/inc/content-defaults.php';

/**
 * Theme Setup
 */
function architect_theme_setup() {
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    set_post_thumbnail_size( 1200, 750, true );
    add_image_size( 'project-card', 800, 600, true );
    add_image_size( 'project-hero', 1920, 1080, true );
    add_image_size( 'project-gallery', 1200, 900, true );
    add_image_size( 'article-card', 800, 500, true );
    add_image_size( 'article-hero', 1400, 788, true );

    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'architect-theme' ),
        'footer'  => esc_html__( 'Footer Menu', 'architect-theme' ),
    ) );

    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 360,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    add_theme_support( 'editor-color-palette', array(
        array(
            'name'  => __( 'Primary Blue', 'architect-theme' ),
            'slug'  => 'primary-blue',
            'color' => '#009CF0',
        ),
        array(
            'name'  => __( 'Cyan Accent', 'architect-theme' ),
            'slug'  => 'cyan-accent',
            'color' => '#00D9F5',
        ),
        array(
            'name'  => __( 'Royal Blue', 'architect-theme' ),
            'slug'  => 'royal-blue',
            'color' => '#0647D9',
        ),
        array(
            'name'  => __( 'Deep Navy', 'architect-theme' ),
            'slug'  => 'deep-navy',
            'color' => '#071B50',
        ),
    ) );
}
add_action( 'after_setup_theme', 'architect_theme_setup' );

/**
 * Register widget areas
 */
function architect_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Articles Sidebar', 'architect-theme' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Appears on article archives and article pages.', 'architect-theme' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'architect_widgets_init' );

/**
 * Register Custom Post Type: Projects
 */
function architect_register_project_post_type() {
    $labels = array(
        'name'                  => _x( 'Projects', 'Post Type General Name', 'architect-theme' ),
        'singular_name'         => _x( 'Project', 'Post Type Singular Name', 'architect-theme' ),
        'menu_name'             => __( 'Projects', 'architect-theme' ),
        'name_admin_bar'        => __( 'Project', 'architect-theme' ),
        'archives'              => __( 'Project Archives', 'architect-theme' ),
        'attributes'            => __( 'Project Attributes', 'architect-theme' ),
        'parent_item_colon'     => __( 'Parent Project:', 'architect-theme' ),
        'all_items'             => __( 'All Projects', 'architect-theme' ),
        'add_new_item'          => __( 'Add New Project', 'architect-theme' ),
        'add_new'               => __( 'Add New', 'architect-theme' ),
        'new_item'              => __( 'New Project', 'architect-theme' ),
        'edit_item'             => __( 'Edit Project', 'architect-theme' ),
        'update_item'           => __( 'Update Project', 'architect-theme' ),
        'view_item'             => __( 'View Project', 'architect-theme' ),
        'view_items'            => __( 'View Projects', 'architect-theme' ),
        'search_items'          => __( 'Search Project', 'architect-theme' ),
        'not_found'             => __( 'Not found', 'architect-theme' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'architect-theme' ),
        'featured_image'        => __( 'Featured Image', 'architect-theme' ),
        'set_featured_image'    => __( 'Set featured image', 'architect-theme' ),
        'remove_featured_image' => __( 'Remove featured image', 'architect-theme' ),
        'use_featured_image'    => __( 'Use as featured image', 'architect-theme' ),
        'insert_into_item'      => __( 'Insert into project', 'architect-theme' ),
        'uploaded_to_this_item' => __( 'Uploaded to this project', 'architect-theme' ),
        'items_list'            => __( 'Projects list', 'architect-theme' ),
        'items_list_navigation' => __( 'Projects list navigation', 'architect-theme' ),
        'filter_items_list'     => __( 'Filter projects list', 'architect-theme' ),
    );

    $args = array(
        'label'                 => __( 'Project', 'architect-theme' ),
        'description'           => __( 'Dynamics 365 implementations, ERP projects, and business application case studies.', 'architect-theme' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'taxonomies'            => array( 'project_category' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-portfolio',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'rewrite'               => array( 'slug' => 'projects' ),
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );

    register_post_type( 'project', $args );
}
add_action( 'init', 'architect_register_project_post_type', 0 );

/**
 * Register Custom Post Type: Gallery Items
 */
function architect_register_gallery_item_post_type() {
    $labels = array(
        'name'                  => _x( 'Gallery Items', 'Post Type General Name', 'architect-theme' ),
        'singular_name'         => _x( 'Gallery Item', 'Post Type Singular Name', 'architect-theme' ),
        'menu_name'             => __( 'Gallery', 'architect-theme' ),
        'name_admin_bar'        => __( 'Gallery Item', 'architect-theme' ),
        'archives'              => __( 'Gallery Archives', 'architect-theme' ),
        'all_items'             => __( 'All Gallery Items', 'architect-theme' ),
        'add_new_item'          => __( 'Add New Gallery Item', 'architect-theme' ),
        'add_new'               => __( 'Add New', 'architect-theme' ),
        'new_item'              => __( 'New Gallery Item', 'architect-theme' ),
        'edit_item'             => __( 'Edit Gallery Item', 'architect-theme' ),
        'update_item'           => __( 'Update Gallery Item', 'architect-theme' ),
        'view_item'             => __( 'View Gallery Item', 'architect-theme' ),
        'search_items'          => __( 'Search Gallery', 'architect-theme' ),
        'not_found'             => __( 'Not found', 'architect-theme' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'architect-theme' ),
        'featured_image'        => __( 'Gallery Image', 'architect-theme' ),
        'set_featured_image'    => __( 'Set gallery image', 'architect-theme' ),
        'remove_featured_image' => __( 'Remove gallery image', 'architect-theme' ),
        'use_featured_image'    => __( 'Use as gallery image', 'architect-theme' ),
    );

    $args = array(
        'label'                 => __( 'Gallery Item', 'architect-theme' ),
        'description'           => __( 'Optional image gallery items.', 'architect-theme' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'thumbnail' ),
        'taxonomies'            => array( 'gallery_category' ),
        'hierarchical'          => false,
        'public'                => false,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 20,
        'menu_icon'             => 'dashicons-format-gallery',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => false,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'post',
        'show_in_rest'          => false,
    );

    register_post_type( 'gallery_item', $args );
}
add_action( 'init', 'architect_register_gallery_item_post_type', 0 );

/**
 * Register Custom Taxonomy: Gallery Category
 */
function architect_register_gallery_category_taxonomy() {
    $labels = array(
        'name'                       => _x( 'Gallery Categories', 'Taxonomy General Name', 'architect-theme' ),
        'singular_name'              => _x( 'Gallery Category', 'Taxonomy Singular Name', 'architect-theme' ),
        'menu_name'                  => __( 'Categories', 'architect-theme' ),
        'all_items'                  => __( 'All Categories', 'architect-theme' ),
        'new_item_name'              => __( 'New Category Name', 'architect-theme' ),
        'add_new_item'               => __( 'Add New Category', 'architect-theme' ),
        'edit_item'                  => __( 'Edit Category', 'architect-theme' ),
        'update_item'                => __( 'Update Category', 'architect-theme' ),
        'separate_items_with_commas' => __( 'Separate categories with commas', 'architect-theme' ),
        'search_items'               => __( 'Search Categories', 'architect-theme' ),
        'add_or_remove_items'        => __( 'Add or remove categories', 'architect-theme' ),
        'choose_from_most_used'      => __( 'Choose from most used', 'architect-theme' ),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => false,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => false,
        'show_tagcloud'              => false,
        'rewrite'                    => false,
        'show_in_rest'               => false,
    );

    register_taxonomy( 'gallery_category', array( 'gallery_item' ), $args );
}
add_action( 'init', 'architect_register_gallery_category_taxonomy', 0 );

/**
 * Register Custom Taxonomy: Project Category
 */
function architect_register_project_category_taxonomy() {
    $labels = array(
        'name'                       => _x( 'Project Categories', 'Taxonomy General Name', 'architect-theme' ),
        'singular_name'              => _x( 'Project Category', 'Taxonomy Singular Name', 'architect-theme' ),
        'menu_name'                  => __( 'Categories', 'architect-theme' ),
        'all_items'                  => __( 'All Categories', 'architect-theme' ),
        'parent_item'                => __( 'Parent Category', 'architect-theme' ),
        'parent_item_colon'          => __( 'Parent Category:', 'architect-theme' ),
        'new_item_name'              => __( 'New Category Name', 'architect-theme' ),
        'add_new_item'               => __( 'Add New Category', 'architect-theme' ),
        'edit_item'                  => __( 'Edit Category', 'architect-theme' ),
        'update_item'                => __( 'Update Category', 'architect-theme' ),
        'view_item'                  => __( 'View Category', 'architect-theme' ),
        'separate_items_with_commas' => __( 'Separate categories with commas', 'architect-theme' ),
        'add_or_remove_items'        => __( 'Add or remove categories', 'architect-theme' ),
        'choose_from_most_used'      => __( 'Choose from the most used', 'architect-theme' ),
        'popular_items'              => __( 'Popular Categories', 'architect-theme' ),
        'search_items'               => __( 'Search Categories', 'architect-theme' ),
        'not_found'                  => __( 'Not Found', 'architect-theme' ),
        'no_terms'                   => __( 'No categories', 'architect-theme' ),
        'items_list'                 => __( 'Categories list', 'architect-theme' ),
        'items_list_navigation'      => __( 'Categories list navigation', 'architect-theme' ),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'rewrite'                    => array( 'slug' => 'project-category' ),
        'show_in_rest'               => true,
    );

    register_taxonomy( 'project_category', array( 'project' ), $args );
}
add_action( 'init', 'architect_register_project_category_taxonomy', 0 );

/**
 * Add Custom Meta Box for Project Details
 */
function architect_add_project_meta_boxes() {
    add_meta_box(
        'project_details',
        __( 'Project Details', 'architect-theme' ),
        'architect_project_details_callback',
        'project',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'architect_add_project_meta_boxes' );

/**
 * Meta Box Callback
 */
function architect_project_details_callback( $post ) {
    wp_nonce_field( 'architect_save_project_details', 'architect_project_details_nonce' );

    $year     = get_post_meta( $post->ID, '_project_year', true );
    $location = get_post_meta( $post->ID, '_project_location', true );
    $typology = get_post_meta( $post->ID, '_project_typology', true );
    $role     = get_post_meta( $post->ID, '_project_role', true );
    $tools    = get_post_meta( $post->ID, '_project_tools', true );
    $status   = get_post_meta( $post->ID, '_project_status', true );
    $pdf_url  = get_post_meta( $post->ID, '_project_pdf_url', true );
    ?>
    <style>
        .project-meta-field { margin-bottom: 20px; }
        .project-meta-field label { display: block; font-weight: 600; margin-bottom: 5px; }
        .project-meta-field input,
        .project-meta-field select,
        .project-meta-field textarea { width: 100%; padding: 8px; }
        .project-meta-field small { display: block; margin-top: 5px; color: #666; }
    </style>

    <div class="project-meta-field">
        <label for="project_year"><?php esc_html_e( 'Year', 'architect-theme' ); ?></label>
        <input type="text" id="project_year" name="project_year" value="<?php echo esc_attr( $year ); ?>" placeholder="<?php esc_attr_e( 'e.g., 2026', 'architect-theme' ); ?>">
        <small><?php esc_html_e( 'The year the engagement was completed or started.', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_location"><?php esc_html_e( 'Client / Region', 'architect-theme' ); ?></label>
        <input type="text" id="project_location" name="project_location" value="<?php echo esc_attr( $location ); ?>" placeholder="<?php esc_attr_e( 'e.g., Kathmandu, Nepal', 'architect-theme' ); ?>">
        <small><?php esc_html_e( 'Client name, industry, or region. Leave blank if confidential.', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_typology"><?php esc_html_e( 'Solution Type', 'architect-theme' ); ?></label>
        <input type="text" id="project_typology" name="project_typology" value="<?php echo esc_attr( $typology ); ?>" placeholder="<?php esc_attr_e( 'e.g., Finance & Operations, Business Central, Project Operations', 'architect-theme' ); ?>">
        <small><?php esc_html_e( 'Type of solution delivered.', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_role"><?php esc_html_e( 'Role', 'architect-theme' ); ?></label>
        <input type="text" id="project_role" name="project_role" value="<?php echo esc_attr( $role ); ?>" placeholder="<?php esc_attr_e( 'e.g., Lead Consultant', 'architect-theme' ); ?>">
        <small><?php esc_html_e( 'Your role on the project.', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_tools"><?php esc_html_e( 'Platforms / Tools', 'architect-theme' ); ?></label>
        <textarea id="project_tools" name="project_tools" rows="3" placeholder="<?php esc_attr_e( 'e.g., Dynamics 365 F&O, Business Central, Power BI, Power Automate', 'architect-theme' ); ?>"><?php echo esc_textarea( $tools ); ?></textarea>
        <small><?php esc_html_e( 'Dynamics 365 apps and Power Platform tools used.', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_status"><?php esc_html_e( 'Status', 'architect-theme' ); ?></label>
        <select id="project_status" name="project_status">
            <option value=""><?php esc_html_e( 'Select Status', 'architect-theme' ); ?></option>
            <option value="Completed" <?php selected( $status, 'Completed' ); ?>><?php esc_html_e( 'Completed', 'architect-theme' ); ?></option>
            <option value="In Progress" <?php selected( $status, 'In Progress' ); ?>><?php esc_html_e( 'In Progress', 'architect-theme' ); ?></option>
            <option value="Concept" <?php selected( $status, 'Concept' ); ?>><?php esc_html_e( 'Concept', 'architect-theme' ); ?></option>
            <option value="Proposal" <?php selected( $status, 'Proposal' ); ?>><?php esc_html_e( 'Proposal', 'architect-theme' ); ?></option>
            <option value="Academic" <?php selected( $status, 'Academic' ); ?>><?php esc_html_e( 'Internal / Training', 'architect-theme' ); ?></option>
        </select>
    </div>

    <div class="project-meta-field">
        <label for="project_pdf_url"><?php esc_html_e( 'Case Study PDF URL (Optional)', 'architect-theme' ); ?></label>
        <input type="url" id="project_pdf_url" name="project_pdf_url" value="<?php echo esc_url( $pdf_url ); ?>" placeholder="https://example.com/case-study.pdf">
        <small><?php esc_html_e( 'Optional downloadable case study or presentation.', 'architect-theme' ); ?></small>
    </div>
    <?php
}

/**
 * Save Meta Box Data
 */
function architect_save_project_details( $post_id ) {
    if ( ! isset( $_POST['architect_project_details_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( $_POST['architect_project_details_nonce'], 'architect_save_project_details' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array( 'year', 'location', 'typology', 'role', 'tools', 'status', 'pdf_url' );

    foreach ( $fields as $field ) {
        if ( isset( $_POST[ 'project_' . $field ] ) ) {
            $value = ( 'tools' === $field )
                ? sanitize_textarea_field( $_POST[ 'project_' . $field ] )
                : sanitize_text_field( $_POST[ 'project_' . $field ] );
            update_post_meta( $post_id, '_project_' . $field, $value );
        }
    }
}
add_action( 'save_post', 'architect_save_project_details' );

/**
 * Enqueue Scripts and Styles
 */
function architect_enqueue_scripts() {
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
        array(),
        '5.3.2'
    );

    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );

    wp_enqueue_style(
        'architect-theme-style',
        get_stylesheet_uri(),
        array( 'bootstrap' ),
        ARCHITECT_THEME_VERSION
    );

    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.2',
        true
    );

    wp_enqueue_script(
        'architect-theme-script',
        get_template_directory_uri() . '/js/theme.js',
        array( 'jquery' ),
        ARCHITECT_THEME_VERSION,
        true
    );

    wp_localize_script( 'architect-theme-script', 'architectTheme', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'architect_filter_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'architect_enqueue_scripts' );

/**
 * Customizer helper
 */
function architect_customizer_text( $wp_customize, $id, $label, $section, $default = '', $type = 'text', $description = '' ) {
    $sanitize = ( 'textarea' === $type ) ? 'wp_kses_post' : 'sanitize_text_field';
    if ( 'url' === $type ) {
        $sanitize = 'esc_url_raw';
    } elseif ( 'email' === $type ) {
        $sanitize = 'sanitize_email';
    }

    $wp_customize->add_setting( $id, array(
        'default'           => $default,
        'sanitize_callback' => $sanitize,
    ) );

    $wp_customize->add_control( $id, array(
        'label'       => $label,
        'description' => $description,
        'section'     => $section,
        'type'        => $type,
    ) );
}

/**
 * Customizer Settings
 */
function architect_customize_register( $wp_customize ) {

    $wp_customize->add_section( 'architect_hero_section', array(
        'title'       => __( 'Hero Section', 'architect-theme' ),
        'description' => __( 'Homepage hero headline, supporting copy, and buttons.', 'architect-theme' ),
        'priority'    => 30,
    ) );

    architect_customizer_text( $wp_customize, 'hero_eyebrow', __( 'Hero Eyebrow', 'architect-theme' ), 'architect_hero_section', __( 'Microsoft Dynamics 365 Consulting', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'hero_title', __( 'Hero Title', 'architect-theme' ), 'architect_hero_section', __( 'Dynamics 365 ERP that finance, projects, and operations can actually run.', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'hero_subtitle', __( 'Hero Subtitle', 'architect-theme' ), 'architect_hero_section', __( 'NETREEMA implements, configures, and supports Microsoft Dynamics 365 — Finance & Operations, Project Operations, Supply Chain Management, Business Central — and the Power Platform around them.', 'architect-theme' ), 'textarea' );
    architect_customizer_text( $wp_customize, 'cta_button_1_text', __( 'Primary Button Text', 'architect-theme' ), 'architect_hero_section', __( 'Request a Consultation', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'cta_button_1_url', __( 'Primary Button URL', 'architect-theme' ), 'architect_hero_section', '', 'url', __( 'Leave empty to use the Contact page.', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'cta_button_2_text', __( 'Secondary Button Text', 'architect-theme' ), 'architect_hero_section', __( 'View Solutions', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'cta_button_2_url', __( 'Secondary Button URL', 'architect-theme' ), 'architect_hero_section', '', 'url', __( 'Leave empty to jump to the Solutions section.', 'architect-theme' ) );

    $wp_customize->add_section( 'architect_hero_background_section', array(
        'title'    => __( 'Hero Background', 'architect-theme' ),
        'priority' => 31,
    ) );

    $wp_customize->add_setting( 'hero_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'hero_background_image', array(
        'label'       => __( 'Hero Background Image', 'architect-theme' ),
        'description' => __( 'Optional. The default layout is a clean light hero without a photo.', 'architect-theme' ),
        'section'     => 'architect_hero_background_section',
        'mime_type'   => 'image',
    ) ) );

    $wp_customize->add_setting( 'hero_bg_position', array(
        'default'           => 'center',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'hero_bg_position', array(
        'label'   => __( 'Background Position', 'architect-theme' ),
        'section' => 'architect_hero_background_section',
        'type'    => 'select',
        'choices' => array(
            'left'   => __( 'Left', 'architect-theme' ),
            'center' => __( 'Center', 'architect-theme' ),
            'right'  => __( 'Right', 'architect-theme' ),
        ),
    ) );

    $wp_customize->add_setting( 'hero_overlay_opacity', array(
        'default'           => '0.15',
        'sanitize_callback' => 'architect_sanitize_opacity',
    ) );

    $wp_customize->add_control( 'hero_overlay_opacity', array(
        'label'       => __( 'Overlay Opacity', 'architect-theme' ),
        'description' => __( 'Only used when a background image is set.', 'architect-theme' ),
        'section'     => 'architect_hero_background_section',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => '0',
            'max'  => '1',
            'step' => '0.1',
        ),
    ) );

    $wp_customize->add_section( 'architect_focus_section', array(
        'title'       => __( 'Why NETREEMA', 'architect-theme' ),
        'description' => __( 'Four homepage cards under the hero. Leave a title empty to hide that card.', 'architect-theme' ),
        'priority'    => 32,
    ) );

    architect_customizer_text( $wp_customize, 'why_section_eyebrow', __( 'Eyebrow', 'architect-theme' ), 'architect_focus_section', __( 'Why NETREEMA', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'why_section_title', __( 'Section Title', 'architect-theme' ), 'architect_focus_section', __( 'A Dynamics 365 practice built around finance, projects, and operations', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'why_section_subtitle', __( 'Section Subtitle', 'architect-theme' ), 'architect_focus_section', __( 'Implementation, configuration, and support for Microsoft Dynamics 365 — not custom software development, and not generic cloud projects.', 'architect-theme' ), 'textarea' );

    $focus_defaults = architect_focus_defaults();

    for ( $i = 1; $i <= 4; $i++ ) {
        architect_customizer_text( $wp_customize, "focus_{$i}_title", sprintf( __( 'Card %d Title', 'architect-theme' ), $i ), 'architect_focus_section', $focus_defaults[ $i ][0] );
        architect_customizer_text( $wp_customize, "focus_{$i}_text", sprintf( __( 'Card %d Description', 'architect-theme' ), $i ), 'architect_focus_section', $focus_defaults[ $i ][1], 'textarea' );
    }

    $wp_customize->add_section( 'architect_solutions_section', array(
        'title'       => __( 'Solutions', 'architect-theme' ),
        'description' => __( 'Eight Dynamics 365 and Power Platform cards. Leave a title empty to hide that card. Put one bullet per line.', 'architect-theme' ),
        'priority'    => 32,
    ) );

    architect_customizer_text( $wp_customize, 'solutions_section_eyebrow', __( 'Eyebrow', 'architect-theme' ), 'architect_solutions_section', __( 'Solutions', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'solutions_section_title', __( 'Section Title', 'architect-theme' ), 'architect_solutions_section', __( 'Dynamics 365 services: implementation, configuration, and support', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'solutions_section_subtitle', __( 'Section Subtitle', 'architect-theme' ), 'architect_solutions_section', __( 'Choose the right Dynamics 365 platform, set it up correctly the first time, and keep it running as the business changes.', 'architect-theme' ), 'textarea' );

    $solutions_defaults = architect_solutions_defaults();
    for ( $i = 1; $i <= 8; $i++ ) {
        architect_customizer_text( $wp_customize, "solution_{$i}_title", sprintf( __( 'Solution %d Title', 'architect-theme' ), $i ), 'architect_solutions_section', $solutions_defaults[ $i ]['title'] );
        architect_customizer_text( $wp_customize, "solution_{$i}_text", sprintf( __( 'Solution %d Description', 'architect-theme' ), $i ), 'architect_solutions_section', $solutions_defaults[ $i ]['text'], 'textarea' );
        architect_customizer_text( $wp_customize, "solution_{$i}_bullets", sprintf( __( 'Solution %d Bullets', 'architect-theme' ), $i ), 'architect_solutions_section', $solutions_defaults[ $i ]['bullets'], 'textarea' );
    }

    $wp_customize->add_section( 'architect_process_section', array(
        'title'       => __( 'Implementation Process', 'architect-theme' ),
        'description' => __( 'Six-step process on the homepage. Leave a title empty to hide that step.', 'architect-theme' ),
        'priority'    => 33,
    ) );

    architect_customizer_text( $wp_customize, 'process_section_eyebrow', __( 'Eyebrow', 'architect-theme' ), 'architect_process_section', __( 'How we work', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'process_section_title', __( 'Section Title', 'architect-theme' ), 'architect_process_section', __( 'A proven Dynamics 365 implementation process', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'process_section_subtitle', __( 'Section Subtitle', 'architect-theme' ), 'architect_process_section', __( 'How an engagement moves from planning to a system the finance, project, and operations teams actually use.', 'architect-theme' ), 'textarea' );

    $process_defaults = architect_process_defaults();
    for ( $i = 1; $i <= 6; $i++ ) {
        architect_customizer_text( $wp_customize, "process_{$i}_title", sprintf( __( 'Step %d Title', 'architect-theme' ), $i ), 'architect_process_section', $process_defaults[ $i ][0] );
        architect_customizer_text( $wp_customize, "process_{$i}_text", sprintf( __( 'Step %d Description', 'architect-theme' ), $i ), 'architect_process_section', $process_defaults[ $i ][1], 'textarea' );
    }

    $wp_customize->add_section( 'architect_faq_section', array(
        'title'       => __( 'Homepage FAQ', 'architect-theme' ),
        'description' => __( 'Leave a question empty to hide that item.', 'architect-theme' ),
        'priority'    => 34,
    ) );

    architect_customizer_text( $wp_customize, 'faq_section_eyebrow', __( 'Eyebrow', 'architect-theme' ), 'architect_faq_section', __( 'Implementation insights', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'faq_section_title', __( 'Section Title', 'architect-theme' ), 'architect_faq_section', __( 'Frequently asked questions', 'architect-theme' ) );

    $faq_defaults = architect_faq_defaults();
    for ( $i = 1; $i <= 6; $i++ ) {
        architect_customizer_text( $wp_customize, "faq_{$i}_question", sprintf( __( 'Question %d', 'architect-theme' ), $i ), 'architect_faq_section', $faq_defaults[ $i ][0] );
        architect_customizer_text( $wp_customize, "faq_{$i}_answer", sprintf( __( 'Answer %d', 'architect-theme' ), $i ), 'architect_faq_section', $faq_defaults[ $i ][1], 'textarea' );
    }

    $wp_customize->add_section( 'architect_articles_section', array(
        'title'    => __( 'Articles Section', 'architect-theme' ),
        'priority' => 35,
    ) );

    architect_customizer_text( $wp_customize, 'articles_section_eyebrow', __( 'Eyebrow', 'architect-theme' ), 'architect_articles_section', __( 'Insights', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'articles_section_title', __( 'Section Title', 'architect-theme' ), 'architect_articles_section', __( 'Guides for Dynamics 365, Power Platform, and Copilot', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'articles_section_subtitle', __( 'Section Subtitle', 'architect-theme' ), 'architect_articles_section', __( 'Practical articles on Finance & Operations, Project Operations, Supply Chain Management, Business Central, Power Apps, Power BI, Power Automate, and Copilot.', 'architect-theme' ), 'textarea' );

    $wp_customize->add_section( 'architect_projects_copy_section', array(
        'title'    => __( 'Projects Section', 'architect-theme' ),
        'priority' => 36,
    ) );

    architect_customizer_text( $wp_customize, 'projects_section_eyebrow', __( 'Eyebrow', 'architect-theme' ), 'architect_projects_copy_section', __( 'Selected work', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'projects_section_title', __( 'Section Title', 'architect-theme' ), 'architect_projects_copy_section', __( 'Dynamics 365 implementations and ERP projects', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'projects_section_subtitle', __( 'Section Subtitle', 'architect-theme' ), 'architect_projects_copy_section', __( 'Case studies from Finance & Operations, Business Central, Project Operations, and supply chain engagements. Add real projects in WordPress — do not invent client results.', 'architect-theme' ), 'textarea' );

    $wp_customize->add_section( 'architect_header_cta_section', array(
        'title'    => __( 'Header CTA', 'architect-theme' ),
        'priority' => 37,
    ) );

    architect_customizer_text( $wp_customize, 'header_cv_text', __( 'Header Button Text', 'architect-theme' ), 'architect_header_cta_section', __( 'Request a Consultation', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'header_cv_url', __( 'Header Button URL', 'architect-theme' ), 'architect_header_cta_section', '', 'url', __( 'Leave empty to use the Contact page.', 'architect-theme' ) );

    $wp_customize->add_section( 'architect_contact_section', array(
        'title'    => __( 'Contact Information', 'architect-theme' ),
        'priority' => 40,
    ) );

    architect_customizer_text( $wp_customize, 'contact_email', __( 'Email Address', 'architect-theme' ), 'architect_contact_section', '', 'email' );
    architect_customizer_text( $wp_customize, 'contact_phone', __( 'Phone Number', 'architect-theme' ), 'architect_contact_section', '', 'text', __( 'Shown in the consultant profile, header, footer, and contact page.', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'contact_location', __( 'Location', 'architect-theme' ), 'architect_contact_section' );

    $wp_customize->add_section( 'architect_profile_section', array(
        'title'       => __( 'Consultant Profile', 'architect-theme' ),
        'description' => __( 'Photograph, name, designation, phone, and introduction. These appear on the homepage and About page.', 'architect-theme' ),
        'priority'    => 45,
    ) );

    $wp_customize->add_setting( 'profile_photo', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'profile_photo', array(
        'label'       => __( 'Consultant Photograph', 'architect-theme' ),
        'description' => __( 'Upload a professional photo. Recommended: 800x1000px or square.', 'architect-theme' ),
        'section'     => 'architect_profile_section',
        'mime_type'   => 'image',
    ) ) );

    architect_customizer_text( $wp_customize, 'profile_name', __( 'Full Name', 'architect-theme' ), 'architect_profile_section', __( 'Consultant Name', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'profile_designation', __( 'Designation', 'architect-theme' ), 'architect_profile_section', __( 'Dynamics 365 ERP Consultant', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'profile_phone', __( 'Profile Phone Number', 'architect-theme' ), 'architect_profile_section', '', 'text', __( 'Leave empty to reuse the Contact Information phone number.', 'architect-theme' ) );
    architect_customizer_text( $wp_customize, 'profile_bio', __( 'Short Introduction', 'architect-theme' ), 'architect_profile_section', __( 'Add a short introduction about the consultant and Dynamics 365 experience. Edit this from Appearance → Customize → Consultant Profile. Do not invent certifications or client results.', 'architect-theme' ), 'textarea' );
    architect_customizer_text( $wp_customize, 'profile_academics', __( 'Expertise Highlights', 'architect-theme' ), 'architect_profile_section', "Dynamics 365 Finance & Operations\nProject Operations\nSupply Chain Management\nBusiness Central\nPower Apps\nPower BI\nPower Automate\nCopilot", 'textarea', __( 'One highlight per line.', 'architect-theme' ) );

    $wp_customize->add_section( 'architect_footer_section', array(
        'title'    => __( 'Footer', 'architect-theme' ),
        'priority' => 48,
    ) );

    architect_customizer_text( $wp_customize, 'footer_intro', __( 'Company Introduction', 'architect-theme' ), 'architect_footer_section', __( 'NETREEMA is a Microsoft Dynamics 365 consulting practice focused on Finance & Operations, Project Operations, Supply Chain Management, Business Central, and the Power Platform around them.', 'architect-theme' ), 'textarea' );

    $wp_customize->add_section( 'architect_social_section', array(
        'title'    => __( 'Social Links', 'architect-theme' ),
        'priority' => 50,
    ) );

    architect_customizer_text( $wp_customize, 'social_linkedin', __( 'LinkedIn URL', 'architect-theme' ), 'architect_social_section', '', 'url' );
    architect_customizer_text( $wp_customize, 'social_x', __( 'X (Twitter) URL', 'architect-theme' ), 'architect_social_section', '', 'url' );
    architect_customizer_text( $wp_customize, 'social_instagram', __( 'Instagram URL', 'architect-theme' ), 'architect_social_section', '', 'url' );
    architect_customizer_text( $wp_customize, 'social_behance', __( 'Behance URL', 'architect-theme' ), 'architect_social_section', '', 'url' );
}
add_action( 'customize_register', 'architect_customize_register' );

/**
 * AJAX Handler for Project Filtering
 */
function architect_filter_projects() {
    check_ajax_referer( 'architect_filter_nonce', 'nonce' );

    $category = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '';

    $args = array(
        'post_type'      => 'project',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    );

    if ( ! empty( $category ) && 'all' !== $category ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'project_category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    $query = new WP_Query( $args );

    ob_start();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-parts/content', 'project-card' );
        }
        wp_reset_postdata();
    } else {
        echo '<div class="col-12"><p class="text-center">' . esc_html__( 'No projects found.', 'architect-theme' ) . '</p></div>';
    }

    wp_send_json_success( ob_get_clean() );
}
add_action( 'wp_ajax_filter_projects', 'architect_filter_projects' );
add_action( 'wp_ajax_nopriv_filter_projects', 'architect_filter_projects' );

/**
 * AJAX Handler for Gallery-Style Project Filtering
 */
function architect_filter_projects_gallery() {
    check_ajax_referer( 'architect_filter_nonce', 'nonce' );

    $category = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : 'all';

    $query_args = array(
        'post_type'      => 'project',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'category'       => $category,
    );

    ob_start();
    set_query_var( 'args', $query_args );
    get_template_part( 'template-parts/project', 'grid' );
    wp_send_json_success( array( 'html' => ob_get_clean() ) );
}
add_action( 'wp_ajax_filter_projects_gallery', 'architect_filter_projects_gallery' );
add_action( 'wp_ajax_nopriv_filter_projects_gallery', 'architect_filter_projects_gallery' );

/**
 * Custom Excerpt Length
 */
function architect_excerpt_length( $length ) {
    return is_singular() ? $length : 24;
}
add_filter( 'excerpt_length', 'architect_excerpt_length', 999 );

/**
 * Custom Excerpt More
 */
function architect_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'architect_excerpt_more' );

/**
 * Add body classes for template identification
 */
function architect_body_classes( $classes ) {
    if ( is_singular( 'project' ) ) {
        $classes[] = 'single-project';
    }
    if ( is_post_type_archive( 'project' ) ) {
        $classes[] = 'archive-project';
    }
    if ( is_home() || is_category() || is_tag() || is_search() ) {
        $classes[] = 'articles-listing';
    }
    return $classes;
}
add_filter( 'body_class', 'architect_body_classes' );

/**
 * Flush rewrite rules on theme activation
 */
function architect_theme_activation() {
    architect_register_project_post_type();
    architect_register_project_category_taxonomy();
    architect_seed_default_content();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'architect_theme_activation' );

/**
 * Seed default NETREEMA pages and categories if they are missing.
 */
function architect_maybe_seed_content() {
    if ( get_option( 'natreema_content_seeded' ) ) {
        return;
    }

    architect_seed_default_content();
    update_option( 'natreema_content_seeded', 1 );
}
add_action( 'init', 'architect_maybe_seed_content', 30 );

/**
 * Add Dynamics 365 article categories on existing installs.
 */
function architect_maybe_seed_d365_categories() {
    if ( get_option( 'natreema_d365_categories_seeded' ) ) {
        return;
    }

    foreach ( architect_article_category_names() as $category ) {
        if ( ! term_exists( $category, 'category' ) ) {
            wp_insert_term( $category, 'category' );
        }
    }

    update_option( 'natreema_d365_categories_seeded', 1 );
}
add_action( 'init', 'architect_maybe_seed_d365_categories', 31 );

/**
 * Seed default pages, menu, and article categories once.
 */
function architect_seed_default_content() {
    $categories = architect_article_category_names();

    foreach ( $categories as $category ) {
        if ( ! term_exists( $category, 'category' ) ) {
            wp_insert_term( $category, 'category' );
        }
    }

    $about_id   = architect_get_or_create_page( 'about', __( 'About', 'architect-theme' ), 'page-about.php' );
    $contact_id = architect_get_or_create_page( 'contact', __( 'Contact', 'architect-theme' ), 'page-contact.php' );
    $articles_id = architect_get_or_create_page( 'articles', __( 'Articles', 'architect-theme' ) );

    if ( $articles_id && ! get_option( 'page_for_posts' ) ) {
        update_option( 'page_for_posts', $articles_id );
    }

    if ( ! get_option( 'page_on_front' ) ) {
        $front_id = architect_get_or_create_page( 'home', __( 'Home', 'architect-theme' ), 'front-page.php' );
        if ( $front_id ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $front_id );
        }
    }

    if ( ! wp_get_nav_menu_object( 'Primary' ) ) {
        $menu_id = wp_create_nav_menu( 'Primary' );
        $items   = array(
            array( 'title' => __( 'Home', 'architect-theme' ), 'url' => home_url( '/' ) ),
            array( 'title' => __( 'Articles', 'architect-theme' ), 'url' => $articles_id ? get_permalink( $articles_id ) : home_url( '/articles/' ) ),
            array( 'title' => __( 'Projects', 'architect-theme' ), 'url' => get_post_type_archive_link( 'project' ) ),
            array( 'title' => __( 'About', 'architect-theme' ), 'url' => $about_id ? get_permalink( $about_id ) : home_url( '/about/' ) ),
            array( 'title' => __( 'Contact', 'architect-theme' ), 'url' => $contact_id ? get_permalink( $contact_id ) : home_url( '/contact/' ) ),
        );

        foreach ( $items as $item ) {
            wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'  => $item['title'],
                'menu-item-url'    => $item['url'],
                'menu-item-status' => 'publish',
                'menu-item-type'   => 'custom',
            ) );
        }

        $locations            = get_theme_mod( 'nav_menu_locations', array() );
        $locations['primary'] = $menu_id;
        $locations['footer']  = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locations );
    }
}

/**
 * Create a page if it does not already exist.
 */
function architect_get_or_create_page( $slug, $title, $template = '' ) {
    $existing = get_page_by_path( $slug );
    if ( $existing ) {
        if ( $template ) {
            update_post_meta( $existing->ID, '_wp_page_template', $template );
        }
        return $existing->ID;
    }

    $page_id = wp_insert_post( array(
        'post_title'   => $title,
        'post_name'    => $slug,
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'post_content' => '',
    ) );

    if ( $page_id && ! is_wp_error( $page_id ) && $template ) {
        update_post_meta( $page_id, '_wp_page_template', $template );
        return $page_id;
    }

    return is_wp_error( $page_id ) ? 0 : $page_id;
}

/**
 * Bundled NETREEMA logo URL.
 */
function architect_get_logo_url( $variant = 'light' ) {
    $file = ( 'dark' === $variant ) ? 'logo-dark.png' : 'logo-light.png';
    return get_template_directory_uri() . '/images/' . $file;
}

/**
 * Output the site logo.
 */
function architect_the_logo( $variant = 'light' ) {
    if ( 'light' === $variant && has_custom_logo() ) {
        the_custom_logo();
        return;
    }

    $class = ( 'dark' === $variant ) ? 'site-logo-img site-logo-img--dark' : 'site-logo-img';
    printf(
        '<a href="%1$s" class="custom-logo-link" rel="home"><img src="%2$s" class="%3$s" alt="%4$s" width="236" height="56" /></a>',
        esc_url( home_url( '/' ) ),
        esc_url( architect_get_logo_url( $variant ) ),
        esc_attr( $class ),
        esc_attr( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'NETREEMA' )
    );
}

/**
 * Articles archive URL.
 */
function architect_get_articles_url() {
    $posts_page = (int) get_option( 'page_for_posts' );
    if ( $posts_page ) {
        return get_permalink( $posts_page );
    }

    $page = get_page_by_path( 'articles' );
    if ( $page ) {
        return get_permalink( $page );
    }

    return get_post_type_archive_link( 'post' ) ? get_post_type_archive_link( 'post' ) : home_url( '/' );
}

/**
 * Contact page URL.
 */
function architect_get_contact_url() {
    $custom = get_theme_mod( 'header_cv_url' );
    if ( $custom ) {
        return $custom;
    }

    $page = get_page_by_path( 'contact' );
    return $page ? get_permalink( $page ) : home_url( '/contact/' );
}

/**
 * About page URL.
 */
function architect_get_about_url() {
    $page = get_page_by_path( 'about' );
    return $page ? get_permalink( $page ) : home_url( '/about/' );
}

/**
 * Consultant phone, preferring the profile field.
 */
function architect_get_consultant_phone() {
    $phone = get_theme_mod( 'profile_phone' );
    if ( ! $phone ) {
        $phone = get_theme_mod( 'contact_phone' );
    }
    return $phone;
}

/**
 * tel: href from a display phone number.
 */
function architect_phone_href( $phone ) {
    return preg_replace( '/[^0-9+]/', '', $phone );
}

/**
 * Estimated reading time.
 */
function architect_reading_time( $post_id = null ) {
    $post_id = $post_id ? $post_id : get_the_ID();
    $words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
    $minutes = max( 1, (int) ceil( $words / 200 ) );

    return sprintf(
        /* translators: %d: minutes */
        _n( '%d min read', '%d min read', $minutes, 'architect-theme' ),
        $minutes
    );
}

/**
 * Primary navigation args.
 */
function architect_nav_menu_args( $extra = array() ) {
    return array_merge( array(
        'theme_location' => 'primary',
        'menu_class'     => 'nav-menu',
        'container'      => false,
        'fallback_cb'    => 'architect_fallback_menu',
    ), $extra );
}

/**
 * Fallback menu for primary navigation
 */
function architect_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'architect-theme' ) . '</a></li>';
    echo '<li><a href="' . esc_url( architect_get_articles_url() ) . '">' . esc_html__( 'Articles', 'architect-theme' ) . '</a></li>';
    echo '<li><a href="' . esc_url( get_post_type_archive_link( 'project' ) ) . '">' . esc_html__( 'Projects', 'architect-theme' ) . '</a></li>';
    echo '<li><a href="' . esc_url( architect_get_about_url() ) . '">' . esc_html__( 'About', 'architect-theme' ) . '</a></li>';
    echo '<li><a href="' . esc_url( architect_get_contact_url() ) . '">' . esc_html__( 'Contact', 'architect-theme' ) . '</a></li>';
    echo '</ul>';
}

/**
 * Fallback menu for footer navigation
 */
function architect_footer_fallback_menu() {
    architect_fallback_menu();
}

/**
 * Sanitize opacity value
 */
function architect_sanitize_opacity( $value ) {
    $value = floatval( $value );
    return ( $value >= 0 && $value <= 1 ) ? $value : 0.15;
}

/**
 * Change "Blog" archive labels toward Articles.
 */
function architect_document_title_parts( $title ) {
    if ( is_home() && ! is_front_page() ) {
        $title['title'] = get_the_title( get_option( 'page_for_posts' ) ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Articles', 'architect-theme' );
    }
    return $title;
}
add_filter( 'document_title_parts', 'architect_document_title_parts' );

/**
 * Prefetch fonts for performance.
 */
function architect_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
        );
        $urls[] = array(
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'architect_resource_hints', 10, 2 );
