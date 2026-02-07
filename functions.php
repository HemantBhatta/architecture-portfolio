<?php
/**
 * Architect Theme Functions
 *
 * @package Architect_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Theme version
define( 'ARCHITECT_THEME_VERSION', '1.0.0' );

/**
 * Theme Setup
 */
function architect_theme_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );

    // Set post thumbnail size
    set_post_thumbnail_size( 800, 600, true );

    // Add custom image sizes
    add_image_size( 'project-card', 600, 450, true );
    add_image_size( 'project-hero', 1920, 1080, true );
    add_image_size( 'project-gallery', 1200, 900, true );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'architect-theme' ),
        'footer'  => esc_html__( 'Footer Menu', 'architect-theme' ),
    ) );

    // Switch default core markup to output valid HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Add theme support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Add support for editor styles
    add_theme_support( 'editor-styles' );

    // Add support for responsive embeds
    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'architect_theme_setup' );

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
        'description'           => __( 'Architecture Projects', 'architect-theme' ),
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
        'description'           => __( 'Image Gallery Items for Homepage', 'architect-theme' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'thumbnail' ),
        'taxonomies'            => array( 'gallery_category' ),
        'hierarchical'          => false,
        'public'                => false,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 6,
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
    // Add nonce for security
    wp_nonce_field( 'architect_save_project_details', 'architect_project_details_nonce' );

    // Get existing values
    $year     = get_post_meta( $post->ID, '_project_year', true );
    $location = get_post_meta( $post->ID, '_project_location', true );
    $typology = get_post_meta( $post->ID, '_project_typology', true );
    $role     = get_post_meta( $post->ID, '_project_role', true );
    $tools    = get_post_meta( $post->ID, '_project_tools', true );
    $status   = get_post_meta( $post->ID, '_project_status', true );
    $pdf_url  = get_post_meta( $post->ID, '_project_pdf_url', true );

    ?>
    <style>
        .project-meta-field {
            margin-bottom: 20px;
        }
        .project-meta-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .project-meta-field input,
        .project-meta-field select,
        .project-meta-field textarea {
            width: 100%;
            padding: 8px;
        }
        .project-meta-field small {
            display: block;
            margin-top: 5px;
            color: #666;
        }
    </style>

    <div class="project-meta-field">
        <label for="project_year"><?php esc_html_e( 'Year', 'architect-theme' ); ?></label>
        <input type="text" id="project_year" name="project_year" value="<?php echo esc_attr( $year ); ?>" placeholder="e.g., 2023">
        <small><?php esc_html_e( 'The year the project was completed or started', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_location"><?php esc_html_e( 'Location', 'architect-theme' ); ?></label>
        <input type="text" id="project_location" name="project_location" value="<?php echo esc_attr( $location ); ?>" placeholder="e.g., New York, USA">
        <small><?php esc_html_e( 'Project location (city, country)', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_typology"><?php esc_html_e( 'Typology', 'architect-theme' ); ?></label>
        <input type="text" id="project_typology" name="project_typology" value="<?php echo esc_attr( $typology ); ?>" placeholder="e.g., Residential, Commercial">
        <small><?php esc_html_e( 'Type of architecture (residential, commercial, etc.)', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_role"><?php esc_html_e( 'Role', 'architect-theme' ); ?></label>
        <input type="text" id="project_role" name="project_role" value="<?php echo esc_attr( $role ); ?>" placeholder="e.g., Lead Designer, Architect">
        <small><?php esc_html_e( 'Your role in the project', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_tools"><?php esc_html_e( 'Tools / Software', 'architect-theme' ); ?></label>
        <textarea id="project_tools" name="project_tools" rows="3" placeholder="e.g., Revit, AutoCAD, SketchUp, Photoshop"><?php echo esc_textarea( $tools ); ?></textarea>
        <small><?php esc_html_e( 'Software and tools used in the project', 'architect-theme' ); ?></small>
    </div>

    <div class="project-meta-field">
        <label for="project_status"><?php esc_html_e( 'Status', 'architect-theme' ); ?></label>
        <select id="project_status" name="project_status">
            <option value=""><?php esc_html_e( 'Select Status', 'architect-theme' ); ?></option>
            <option value="Completed" <?php selected( $status, 'Completed' ); ?>><?php esc_html_e( 'Completed', 'architect-theme' ); ?></option>
            <option value="In Progress" <?php selected( $status, 'In Progress' ); ?>><?php esc_html_e( 'In Progress', 'architect-theme' ); ?></option>
            <option value="Concept" <?php selected( $status, 'Concept' ); ?>><?php esc_html_e( 'Concept', 'architect-theme' ); ?></option>
            <option value="Academic" <?php selected( $status, 'Academic' ); ?>><?php esc_html_e( 'Academic', 'architect-theme' ); ?></option>
        </select>
    </div>

    <div class="project-meta-field">
        <label for="project_pdf_url"><?php esc_html_e( 'PDF Attachment URL (Optional)', 'architect-theme' ); ?></label>
        <input type="url" id="project_pdf_url" name="project_pdf_url" value="<?php echo esc_url( $pdf_url ); ?>" placeholder="https://example.com/project.pdf">
        <small><?php esc_html_e( 'Link to downloadable PDF portfolio or presentation', 'architect-theme' ); ?></small>
    </div>
    <?php
}

/**
 * Save Meta Box Data
 */
function architect_save_project_details( $post_id ) {
    // Check if nonce is set
    if ( ! isset( $_POST['architect_project_details_nonce'] ) ) {
        return;
    }

    // Verify nonce
    if ( ! wp_verify_nonce( $_POST['architect_project_details_nonce'], 'architect_save_project_details' ) ) {
        return;
    }

    // Check if autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Check user permissions
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Save meta data
    $fields = array( 'year', 'location', 'typology', 'role', 'tools', 'status', 'pdf_url' );

    foreach ( $fields as $field ) {
        if ( isset( $_POST[ 'project_' . $field ] ) ) {
            $value = sanitize_text_field( $_POST[ 'project_' . $field ] );
            update_post_meta( $post_id, '_project_' . $field, $value );
        }
    }
}
add_action( 'save_post', 'architect_save_project_details' );

/**
 * Enqueue Scripts and Styles
 */
function architect_enqueue_scripts() {
    // Enqueue Bootstrap CSS
    wp_enqueue_style( 
        'bootstrap', 
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css', 
        array(), 
        '5.3.2' 
    );

    // Enqueue Google Fonts
    wp_enqueue_style( 
        'google-fonts', 
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', 
        array(), 
        null 
    );

    // Enqueue Font Awesome for icons
    wp_enqueue_style( 
        'font-awesome', 
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', 
        array(), 
        '6.4.0' 
    );

    // Enqueue theme stylesheet
    wp_enqueue_style( 
        'architect-theme-style', 
        get_stylesheet_uri(), 
        array( 'bootstrap' ), 
        ARCHITECT_THEME_VERSION 
    );

    // Enqueue Bootstrap JS
    wp_enqueue_script( 
        'bootstrap', 
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', 
        array(), 
        '5.3.2', 
        true 
    );

    // Enqueue theme JavaScript
    wp_enqueue_script( 
        'architect-theme-script', 
        get_template_directory_uri() . '/js/theme.js', 
        array( 'jquery' ), 
        ARCHITECT_THEME_VERSION, 
        true 
    );

    // Enqueue home gallery script (front page only)
    if ( is_front_page() ) {
        wp_enqueue_script( 
            'architect-home-gallery', 
            get_template_directory_uri() . '/js/home-gallery.js', 
            array(), 
            ARCHITECT_THEME_VERSION, 
            true 
        );
    }

    // Localize script for AJAX
    wp_localize_script( 'architect-theme-script', 'architectTheme', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'architect_filter_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'architect_enqueue_scripts' );

/**
 * Customizer Settings
 */
function architect_customize_register( $wp_customize ) {
    
    // Hero Section
    $wp_customize->add_section( 'architect_hero_section', array(
        'title'    => __( 'Hero Section', 'architect-theme' ),
        'priority' => 30,
    ) );

    // Hero Title
    $wp_customize->add_setting( 'hero_title', array(
        'default'           => __( 'Architecture & Design Portfolio', 'architect-theme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'hero_title', array(
        'label'   => __( 'Hero Title', 'architect-theme' ),
        'section' => 'architect_hero_section',
        'type'    => 'text',
    ) );

    // Hero Subtitle
    $wp_customize->add_setting( 'hero_subtitle', array(
        'default'           => __( 'Crafting spaces that inspire and innovate', 'architect-theme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'hero_subtitle', array(
        'label'   => __( 'Hero Subtitle', 'architect-theme' ),
        'section' => 'architect_hero_section',
        'type'    => 'textarea',
    ) );

    // CTA Button 1 Text
    $wp_customize->add_setting( 'cta_button_1_text', array(
        'default'           => __( 'View Portfolio', 'architect-theme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'cta_button_1_text', array(
        'label'   => __( 'CTA Button 1 Text', 'architect-theme' ),
        'section' => 'architect_hero_section',
        'type'    => 'text',
    ) );

    // CTA Button 1 URL
    $wp_customize->add_setting( 'cta_button_1_url', array(
        'default'           => '/projects/',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'cta_button_1_url', array(
        'label'   => __( 'CTA Button 1 URL', 'architect-theme' ),
        'section' => 'architect_hero_section',
        'type'    => 'url',
    ) );

    // CTA Button 2 Text
    $wp_customize->add_setting( 'cta_button_2_text', array(
        'default'           => __( 'Download CV', 'architect-theme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'cta_button_2_text', array(
        'label'   => __( 'CTA Button 2 Text', 'architect-theme' ),
        'section' => 'architect_hero_section',
        'type'    => 'text',
    ) );

    // CTA Button 2 URL (CV)
    $wp_customize->add_setting( 'cta_button_2_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'cta_button_2_url', array(
        'label'       => __( 'CTA Button 2 URL (CV PDF)', 'architect-theme' ),
        'description' => __( 'Upload CV to Media Library and paste URL here', 'architect-theme' ),
        'section'     => 'architect_hero_section',
        'type'        => 'url',
    ) );

    // Contact Information Section
    $wp_customize->add_section( 'architect_contact_section', array(
        'title'    => __( 'Contact Information', 'architect-theme' ),
        'priority' => 40,
    ) );

    // Email
    $wp_customize->add_setting( 'contact_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ) );

    $wp_customize->add_control( 'contact_email', array(
        'label'   => __( 'Email Address', 'architect-theme' ),
        'section' => 'architect_contact_section',
        'type'    => 'email',
    ) );

    // Phone
    $wp_customize->add_setting( 'contact_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'contact_phone', array(
        'label'   => __( 'Phone Number', 'architect-theme' ),
        'section' => 'architect_contact_section',
        'type'    => 'text',
    ) );

    // Location
    $wp_customize->add_setting( 'contact_location', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'contact_location', array(
        'label'   => __( 'Location', 'architect-theme' ),
        'section' => 'architect_contact_section',
        'type'    => 'text',
    ) );

    // Social Links Section
    $wp_customize->add_section( 'architect_social_section', array(
        'title'    => __( 'Social Links', 'architect-theme' ),
        'priority' => 50,
    ) );

    // LinkedIn
    $wp_customize->add_setting( 'social_linkedin', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'social_linkedin', array(
        'label'   => __( 'LinkedIn URL', 'architect-theme' ),
        'section' => 'architect_social_section',
        'type'    => 'url',
    ) );

    // Instagram
    $wp_customize->add_setting( 'social_instagram', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'social_instagram', array(
        'label'   => __( 'Instagram URL', 'architect-theme' ),
        'section' => 'architect_social_section',
        'type'    => 'url',
    ) );

    // Behance
    $wp_customize->add_setting( 'social_behance', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'social_behance', array(
        'label'   => __( 'Behance URL', 'architect-theme' ),
        'section' => 'architect_social_section',
        'type'    => 'url',
    ) );

    // Hero Background Section
    $wp_customize->add_section( 'architect_hero_background_section', array(
        'title'    => __( 'Hero Background', 'architect-theme' ),
        'priority' => 31,
    ) );

    // Hero Background Image
    $wp_customize->add_setting( 'hero_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'hero_background_image', array(
        'label'       => __( 'Hero Background Image', 'architect-theme' ),
        'description' => __( 'Upload a background image for the hero section', 'architect-theme' ),
        'section'     => 'architect_hero_background_section',
        'mime_type'   => 'image',
    ) ) );

    // Background Position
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

    // Overlay Opacity
    $wp_customize->add_setting( 'hero_overlay_opacity', array(
        'default'           => '0.3',
        'sanitize_callback' => 'architect_sanitize_opacity',
    ) );

    $wp_customize->add_control( 'hero_overlay_opacity', array(
        'label'       => __( 'Overlay Opacity', 'architect-theme' ),
        'description' => __( '0 = transparent, 1 = solid', 'architect-theme' ),
        'section'     => 'architect_hero_background_section',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => '0',
            'max'  => '1',
            'step' => '0.1',
        ),
    ) );

    // Header CTA Section
    $wp_customize->add_section( 'architect_header_cta_section', array(
        'title'    => __( 'Header CTA', 'architect-theme' ),
        'priority' => 35,
    ) );

    // Header CV Button Text
    $wp_customize->add_setting( 'header_cv_text', array(
        'default'           => __( 'CV', 'architect-theme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'header_cv_text', array(
        'label'   => __( 'CV Button Text', 'architect-theme' ),
        'section' => 'architect_header_cta_section',
        'type'    => 'text',
    ) );

    // Header CV URL
    $wp_customize->add_setting( 'header_cv_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'header_cv_url', array(
        'label'       => __( 'CV URL', 'architect-theme' ),
        'description' => __( 'Upload CV to Media Library and paste URL here. Leave empty to hide button.', 'architect-theme' ),
        'section'     => 'architect_header_cta_section',
        'type'        => 'url',
    ) );

    // Profile Section
    $wp_customize->add_section( 'architect_profile_section', array(
        'title'    => __( 'Profile Section', 'architect-theme' ),
        'priority' => 45,
    ) );

    // Profile Photo
    $wp_customize->add_setting( 'profile_photo', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'profile_photo', array(
        'label'       => __( 'Profile Photo', 'architect-theme' ),
        'description' => __( 'Upload a professional photo (recommended: 600x600px)', 'architect-theme' ),
        'section'     => 'architect_profile_section',
        'mime_type'   => 'image',
    ) ) );

    // Profile Name
    $wp_customize->add_setting( 'profile_name', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'profile_name', array(
        'label'   => __( 'Name', 'architect-theme' ),
        'section' => 'architect_profile_section',
        'type'    => 'text',
    ) );

    // Profile Bio
    $wp_customize->add_setting( 'profile_bio', array(
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'profile_bio', array(
        'label'   => __( 'Short Bio', 'architect-theme' ),
        'section' => 'architect_profile_section',
        'type'    => 'textarea',
    ) );

    // Academic Highlights
    $wp_customize->add_setting( 'profile_academics', array(
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'profile_academics', array(
        'label'       => __( 'Academic Highlights', 'architect-theme' ),
        'description' => __( 'Education, awards, thesis. Separate items with line breaks.', 'architect-theme' ),
        'section'     => 'architect_profile_section',
        'type'        => 'textarea',
    ) );
}
add_action( 'customize_register', 'architect_customize_register' );

/**
 * AJAX Handler for Project Filtering
 */
function architect_filter_projects() {
    check_ajax_referer( 'architect_filter_nonce', 'nonce' );

    $category = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : '';

    $args = array(
        'post_type'      => 'project',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    );

    if ( ! empty( $category ) && $category !== 'all' ) {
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

    $output = ob_get_clean();

    wp_send_json_success( $output );
}
add_action( 'wp_ajax_filter_projects', 'architect_filter_projects' );
add_action( 'wp_ajax_nopriv_filter_projects', 'architect_filter_projects' );

/**
 * AJAX Handler for Gallery-Style Project Filtering
 */
function architect_filter_projects_gallery() {
    check_ajax_referer( 'architect_filter_nonce', 'nonce' );

    $category = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : 'all';

    // Set up query args
    $query_args = array(
        'post_type'      => 'project',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'category'       => $category,
    );

    ob_start();
    
    // Use template part with args
    set_query_var( 'args', $query_args );
    get_template_part( 'template-parts/project', 'grid' );
    
    $output = ob_get_clean();

    wp_send_json_success( array( 'html' => $output ) );
}
add_action( 'wp_ajax_filter_projects_gallery', 'architect_filter_projects_gallery' );
add_action( 'wp_ajax_nopriv_filter_projects_gallery', 'architect_filter_projects_gallery' );

/**
 * Custom Excerpt Length
 */
function architect_excerpt_length( $length ) {
    return 20;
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
    return $classes;
}
add_filter( 'body_class', 'architect_body_classes' );

/**
 * Flush rewrite rules on theme activation
 */
function architect_theme_activation() {
    architect_register_project_post_type();
    architect_register_project_category_taxonomy();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'architect_theme_activation' );

/**
 * Fallback menu for primary navigation
 */
function architect_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'architect-theme' ) . '</a></li>';
    echo '<li><a href="' . esc_url( get_post_type_archive_link( 'project' ) ) . '">' . esc_html__( 'Projects', 'architect-theme' ) . '</a></li>';
    wp_list_pages( array(
        'title_li' => '',
        'depth'    => 1,
    ) );
    echo '</ul>';
}

/**
 * Fallback menu for footer navigation
 */
function architect_footer_fallback_menu() {
    echo '<ul>';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'architect-theme' ) . '</a></li>';
    echo '<li><a href="' . esc_url( get_post_type_archive_link( 'project' ) ) . '">' . esc_html__( 'Projects', 'architect-theme' ) . '</a></li>';
    wp_list_pages( array(
        'title_li' => '',
        'depth'    => 1,
    ) );
    echo '</ul>';
}

/**
 * Sanitize opacity value
 */
function architect_sanitize_opacity( $value ) {
    $value = floatval( $value );
    return ( $value >= 0 && $value <= 1 ) ? $value : 0.3;
}
