<?php
/**
 * Template Name: Front Page
 * Description: NETREEMA Dynamics 365 consulting homepage
 *
 * @package Architect_Theme
 */

get_header();

$hero_bg_id           = get_theme_mod( 'hero_background_image' );
$hero_bg_url          = $hero_bg_id ? wp_get_attachment_image_url( $hero_bg_id, 'full' ) : '';
$hero_bg_position     = get_theme_mod( 'hero_bg_position', 'center' );
$hero_overlay_opacity = get_theme_mod( 'hero_overlay_opacity', '0.15' );
$cta1_text            = architect_mod( 'cta_button_1_text', __( 'Request a Consultation', 'architect-theme' ) );
$cta1_url             = get_theme_mod( 'cta_button_1_url' );
$cta2_text            = architect_mod( 'cta_button_2_text', __( 'View Solutions', 'architect-theme' ) );
$cta2_url             = get_theme_mod( 'cta_button_2_url' );

if ( ! $cta1_url ) {
    $cta1_url = architect_get_contact_url();
}
if ( ! $cta2_url ) {
    $cta2_url = home_url( '/#solutions' );
}

$hero_classes = 'hero-section hero-consulting';
if ( $hero_bg_url ) {
    $hero_classes .= ' has-hero-image';
}
?>

<section class="<?php echo esc_attr( $hero_classes ); ?>">
    <?php if ( $hero_bg_url ) : ?>
        <div class="hero-background" style="<?php echo esc_attr( sprintf( 'background-image: url(%s); background-position: %s center;', esc_url( $hero_bg_url ), esc_attr( $hero_bg_position ) ) ); ?>"></div>
        <div class="hero-dark-overlay" style="opacity: <?php echo esc_attr( $hero_overlay_opacity ); ?>;"></div>
    <?php endif; ?>

    <div class="hero-content-wrapper">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-text-content">
                        <p class="section-eyebrow"><?php echo esc_html( architect_mod( 'hero_eyebrow', __( 'Microsoft Dynamics 365 Consulting', 'architect-theme' ) ) ); ?></p>
                        <h1 class="hero-title">
                            <?php echo esc_html( architect_mod( 'hero_title', __( 'Dynamics 365 ERP that finance, projects, and operations can actually run.', 'architect-theme' ) ) ); ?>
                        </h1>
                        <p class="hero-subtitle">
                            <?php echo esc_html( architect_mod( 'hero_subtitle', __( 'NETREEMA implements, configures, and supports Microsoft Dynamics 365 — Finance & Operations, Project Operations, Supply Chain Management, Business Central — and the Power Platform around them.', 'architect-theme' ) ) ); ?>
                        </p>
                        <div class="hero-cta">
                            <a href="<?php echo esc_url( $cta1_url ); ?>" class="btn-primary-custom">
                                <?php echo esc_html( $cta1_text ); ?>
                            </a>
                            <a href="<?php echo esc_url( $cta2_url ); ?>" class="btn-outline-custom">
                                <?php echo esc_html( $cta2_text ); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-panel">
                        <div class="hero-panel-card">
                            <span class="hero-panel-label"><?php esc_html_e( 'Practice', 'architect-theme' ); ?></span>
                            <strong><?php esc_html_e( 'Microsoft Dynamics 365', 'architect-theme' ); ?></strong>
                            <p><?php esc_html_e( 'ERP consulting for finance, project delivery, and supply chain — with Power Apps, Power BI, Power Automate, and Copilot where they belong.', 'architect-theme' ); ?></p>
                        </div>
                        <div class="hero-panel-grid">
                            <div class="hero-chip"><?php esc_html_e( 'Finance & Operations', 'architect-theme' ); ?></div>
                            <div class="hero-chip"><?php esc_html_e( 'Project Operations', 'architect-theme' ); ?></div>
                            <div class="hero-chip"><?php esc_html_e( 'Supply Chain', 'architect-theme' ); ?></div>
                            <div class="hero-chip"><?php esc_html_e( 'Business Central', 'architect-theme' ); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$why_defaults = architect_focus_defaults();
$why_cards    = array();
for ( $i = 1; $i <= 4; $i++ ) {
    $title = architect_mod( "focus_{$i}_title", $why_defaults[ $i ][0] );
    $text  = architect_mod( "focus_{$i}_text", $why_defaults[ $i ][1] );
    if ( $title ) {
        $why_cards[] = array(
            'title' => $title,
            'text'  => $text,
        );
    }
}

if ( $why_cards ) :
    $icons = array( 'fa-cubes', 'fa-sitemap', 'fa-layer-group', 'fa-headset' );
    ?>
    <section class="why-section section-spacing" id="why">
        <div class="container">
            <div class="section-heading">
                <p class="section-eyebrow"><?php echo esc_html( architect_mod( 'why_section_eyebrow', __( 'Why NETREEMA', 'architect-theme' ) ) ); ?></p>
                <h2 class="section-title"><?php echo esc_html( architect_mod( 'why_section_title', __( 'A Dynamics 365 practice built around finance, projects, and operations', 'architect-theme' ) ) ); ?></h2>
                <p class="section-subtitle"><?php echo esc_html( architect_mod( 'why_section_subtitle', __( 'Implementation, configuration, and support for Microsoft Dynamics 365 — not custom software development, and not generic cloud projects.', 'architect-theme' ) ) ); ?></p>
            </div>
            <div class="row g-4">
                <?php foreach ( $why_cards as $index => $card ) : ?>
                    <div class="col-md-6 col-xl-3">
                        <article class="focus-card">
                            <div class="focus-icon">
                                <i class="fas <?php echo esc_attr( $icons[ $index ] ?? 'fa-circle' ); ?>" aria-hidden="true"></i>
                            </div>
                            <h3><?php echo esc_html( $card['title'] ); ?></h3>
                            <p><?php echo esc_html( $card['text'] ); ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php
$solutions_defaults = architect_solutions_defaults();
$solutions          = array();
foreach ( $solutions_defaults as $i => $default ) {
    $title = architect_mod( "solution_{$i}_title", $default['title'] );
    if ( ! $title ) {
        continue;
    }
    $solutions[] = array(
        'title'   => $title,
        'text'    => architect_mod( "solution_{$i}_text", $default['text'] ),
        'bullets' => architect_lines( architect_mod( "solution_{$i}_bullets", $default['bullets'] ) ),
        'icon'    => $default['icon'],
    );
}

if ( $solutions ) :
    ?>
    <section class="solutions-section section-spacing" id="solutions">
        <div class="container">
            <div class="section-heading">
                <p class="section-eyebrow"><?php echo esc_html( architect_mod( 'solutions_section_eyebrow', __( 'Solutions', 'architect-theme' ) ) ); ?></p>
                <h2 class="section-title"><?php echo esc_html( architect_mod( 'solutions_section_title', __( 'Dynamics 365 services: implementation, configuration, and support', 'architect-theme' ) ) ); ?></h2>
                <p class="section-subtitle"><?php echo esc_html( architect_mod( 'solutions_section_subtitle', __( 'Choose the right Dynamics 365 platform, set it up correctly the first time, and keep it running as the business changes.', 'architect-theme' ) ) ); ?></p>
            </div>
            <div class="row g-4">
                <?php foreach ( $solutions as $solution ) : ?>
                    <div class="col-md-6 col-xl-3">
                        <article class="solution-card">
                            <div class="focus-icon">
                                <i class="fas <?php echo esc_attr( $solution['icon'] ); ?>" aria-hidden="true"></i>
                            </div>
                            <h3><?php echo esc_html( $solution['title'] ); ?></h3>
                            <p><?php echo esc_html( $solution['text'] ); ?></p>
                            <?php if ( $solution['bullets'] ) : ?>
                                <ul>
                                    <?php foreach ( $solution['bullets'] as $bullet ) : ?>
                                        <li><?php echo esc_html( $bullet ); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php
$process_defaults = architect_process_defaults();
$process_steps    = array();
for ( $i = 1; $i <= 6; $i++ ) {
    $title = architect_mod( "process_{$i}_title", $process_defaults[ $i ][0] );
    if ( $title ) {
        $process_steps[] = array(
            'number' => sprintf( '%02d', $i ),
            'title'  => $title,
            'text'   => architect_mod( "process_{$i}_text", $process_defaults[ $i ][1] ),
        );
    }
}

if ( $process_steps ) :
    ?>
    <section class="process-section section-spacing" id="process">
        <div class="container">
            <div class="section-heading">
                <p class="section-eyebrow"><?php echo esc_html( architect_mod( 'process_section_eyebrow', __( 'How we work', 'architect-theme' ) ) ); ?></p>
                <h2 class="section-title"><?php echo esc_html( architect_mod( 'process_section_title', __( 'A proven Dynamics 365 implementation process', 'architect-theme' ) ) ); ?></h2>
                <p class="section-subtitle"><?php echo esc_html( architect_mod( 'process_section_subtitle', __( 'How an engagement moves from planning to a system the finance, project, and operations teams actually use.', 'architect-theme' ) ) ); ?></p>
            </div>
            <div class="row g-4">
                <?php foreach ( $process_steps as $step ) : ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="process-card">
                            <span class="process-number"><?php echo esc_html( $step['number'] ); ?></span>
                            <h3><?php echo esc_html( $step['title'] ); ?></h3>
                            <p><?php echo esc_html( $step['text'] ); ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="articles-section section-spacing" id="insights">
    <div class="container">
        <div class="section-heading">
            <p class="section-eyebrow"><?php echo esc_html( architect_mod( 'articles_section_eyebrow', __( 'Insights', 'architect-theme' ) ) ); ?></p>
            <h2 class="section-title"><?php echo esc_html( architect_mod( 'articles_section_title', __( 'Guides for Dynamics 365, Power Platform, and Copilot', 'architect-theme' ) ) ); ?></h2>
            <p class="section-subtitle"><?php echo esc_html( architect_mod( 'articles_section_subtitle', __( 'Practical articles on Finance & Operations, Project Operations, Supply Chain Management, Business Central, Power Apps, Power BI, Power Automate, and Copilot.', 'architect-theme' ) ) ); ?></p>
        </div>

        <?php
        $article_categories = get_categories( array(
            'hide_empty' => true,
            'number'     => 10,
        ) );
        if ( ! empty( $article_categories ) ) :
            ?>
            <div class="article-filter-bar" aria-label="<?php esc_attr_e( 'Browse articles by category', 'architect-theme' ); ?>">
                <a href="<?php echo esc_url( architect_get_articles_url() ); ?>" class="filter-btn active">
                    <span class="filter-btn-text"><?php esc_html_e( 'All', 'architect-theme' ); ?></span>
                </a>
                <?php foreach ( $article_categories as $category ) : ?>
                    <a href="<?php echo esc_url( get_category_link( $category ) ); ?>" class="filter-btn">
                        <span class="filter-btn-text"><?php echo esc_html( $category->name ); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php
            $articles = new WP_Query( array(
                'post_type'           => 'post',
                'posts_per_page'      => 6,
                'post_status'         => 'publish',
                'ignore_sticky_posts' => true,
            ) );

            if ( $articles->have_posts() ) :
                while ( $articles->have_posts() ) :
                    $articles->the_post();
                    get_template_part( 'template-parts/content', 'article-card' );
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <div class="col-12">
                    <div class="empty-state">
                        <h3><?php esc_html_e( 'Articles will appear here', 'architect-theme' ); ?></h3>
                        <p><?php esc_html_e( 'Publish WordPress posts and assign categories such as Finance & Operations, Business Central, Power BI, or Copilot. This homepage section updates automatically.', 'architect-theme' ); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?php echo esc_url( architect_get_articles_url() ); ?>" class="btn-outline-custom">
                <?php esc_html_e( 'Browse all articles', 'architect-theme' ); ?>
            </a>
        </div>
    </div>
</section>

<section class="projects-section section-spacing" id="work">
    <div class="container">
        <div class="section-heading">
            <p class="section-eyebrow"><?php echo esc_html( architect_mod( 'projects_section_eyebrow', __( 'Selected work', 'architect-theme' ) ) ); ?></p>
            <h2 class="section-title"><?php echo esc_html( architect_mod( 'projects_section_title', __( 'Dynamics 365 implementations and ERP projects', 'architect-theme' ) ) ); ?></h2>
            <p class="section-subtitle"><?php echo esc_html( architect_mod( 'projects_section_subtitle', __( 'Case studies from Finance & Operations, Business Central, Project Operations, and supply chain engagements. Add real projects in WordPress — do not invent client results.', 'architect-theme' ) ) ); ?></p>
        </div>

        <div class="project-filter-buttons mb-5">
            <?php
            $categories = get_terms( array(
                'taxonomy'   => 'project_category',
                'hide_empty' => true,
            ) );
            ?>
            <div class="d-flex flex-wrap justify-content-center gap-2 gap-md-3" role="group" aria-label="<?php esc_attr_e( 'Filter projects by category', 'architect-theme' ); ?>">
                <button type="button" class="filter-btn active" data-category="all" aria-pressed="true">
                    <span class="filter-btn-text"><?php esc_html_e( 'All', 'architect-theme' ); ?></span>
                </button>
                <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
                    <?php foreach ( $categories as $category ) : ?>
                        <button type="button" class="filter-btn" data-category="<?php echo esc_attr( $category->slug ); ?>" aria-pressed="false">
                            <span class="filter-btn-text"><?php echo esc_html( $category->name ); ?></span>
                        </button>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="projects-loading text-center py-4" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden"><?php esc_html_e( 'Loading...', 'architect-theme' ); ?></span>
            </div>
        </div>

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
                <?php esc_html_e( 'View all projects', 'architect-theme' ); ?>
            </a>
        </div>
    </div>
</section>

<?php
$profile_photo       = get_theme_mod( 'profile_photo' );
$profile_name        = architect_mod( 'profile_name', __( 'Narendra Prasad Joshi', 'architect-theme' ) );
$profile_designation = architect_mod( 'profile_designation', __( 'Dynamics 365 ERP Consultant', 'architect-theme' ) );
$profile_bio         = architect_mod( 'profile_bio', __( 'Add a short introduction about the consultant and Dynamics 365 experience. Edit this from Appearance → Customize → Consultant Profile. Do not invent certifications or client results.', 'architect-theme' ) );
$profile_highlights  = architect_mod( 'profile_academics', "Dynamics 365 Finance & Operations\nProject Operations\nSupply Chain Management\nBusiness Central\nPower Apps\nPower BI\nPower Automate\nCopilot" );
$profile_phone       = architect_get_consultant_phone();
?>
<section class="profile-section section-spacing" id="consultant">
    <div class="container">
        <div class="profile-panel">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-4">
                    <div class="profile-photo-wrapper">
                        <?php if ( $profile_photo ) : ?>
                            <?php
                            echo wp_get_attachment_image( $profile_photo, 'medium_large', false, array(
                                'class' => 'profile-photo img-fluid',
                                'alt'   => esc_attr( $profile_name ),
                            ) );
                            ?>
                        <?php else : ?>
                            <div class="profile-photo-placeholder" role="img" aria-label="<?php esc_attr_e( 'Upload a consultant photograph in Customize → Consultant Profile', 'architect-theme' ); ?>">
                                <i class="fas fa-user" aria-hidden="true"></i>
                                <span><?php esc_html_e( 'Add photograph', 'architect-theme' ); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="profile-content">
                        <p class="section-eyebrow"><?php esc_html_e( 'Consultant', 'architect-theme' ); ?></p>
                        <h2 class="profile-name"><?php echo esc_html( $profile_name ); ?></h2>
                        <?php if ( $profile_designation ) : ?>
                            <p class="profile-designation"><?php echo esc_html( $profile_designation ); ?></p>
                        <?php endif; ?>

                        <?php if ( $profile_phone ) : ?>
                            <a class="profile-phone" href="tel:<?php echo esc_attr( architect_phone_href( $profile_phone ) ); ?>">
                                <i class="fas fa-phone" aria-hidden="true"></i>
                                <?php echo esc_html( $profile_phone ); ?>
                            </a>
                        <?php else : ?>
                            <p class="profile-phone profile-phone-placeholder">
                                <i class="fas fa-phone" aria-hidden="true"></i>
                                <?php esc_html_e( 'Add phone number in Customize → Consultant Profile', 'architect-theme' ); ?>
                            </p>
                        <?php endif; ?>

                        <?php if ( $profile_bio ) : ?>
                            <div class="profile-bio">
                                <?php echo wpautop( wp_kses_post( $profile_bio ) ); ?>
                            </div>
                        <?php endif; ?>

                        <?php
                        $highlight_lines = architect_lines( $profile_highlights );
                        if ( $highlight_lines ) :
                            ?>
                            <div class="profile-highlights">
                                <?php foreach ( $highlight_lines as $line ) : ?>
                                    <span class="profile-chip"><?php echo esc_html( $line ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="profile-cta">
                            <?php if ( $profile_phone ) : ?>
                                <a href="tel:<?php echo esc_attr( architect_phone_href( $profile_phone ) ); ?>" class="btn-primary-custom">
                                    <?php esc_html_e( 'Call Now', 'architect-theme' ); ?>
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( architect_get_contact_url() ); ?>" class="btn-outline-custom">
                                <?php esc_html_e( 'Request a Consultation', 'architect-theme' ); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$faq_defaults = architect_faq_defaults();
$faqs         = array();
for ( $i = 1; $i <= 6; $i++ ) {
    $question = architect_mod( "faq_{$i}_question", $faq_defaults[ $i ][0] );
    if ( $question ) {
        $faqs[] = array(
            'question' => $question,
            'answer'   => architect_mod( "faq_{$i}_answer", $faq_defaults[ $i ][1] ),
        );
    }
}

if ( $faqs ) :
    ?>
    <section class="faq-section section-spacing" id="faq">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <p class="section-eyebrow"><?php echo esc_html( architect_mod( 'faq_section_eyebrow', __( 'Implementation insights', 'architect-theme' ) ) ); ?></p>
                    <h2 class="section-title text-start"><?php echo esc_html( architect_mod( 'faq_section_title', __( 'Frequently asked questions', 'architect-theme' ) ) ); ?></h2>
                </div>
                <div class="col-lg-8">
                    <div class="faq-list">
                        <?php foreach ( $faqs as $index => $faq ) : ?>
                            <details class="faq-item" <?php echo 0 === $index ? 'open' : ''; ?>>
                                <summary><?php echo esc_html( $faq['question'] ); ?></summary>
                                <p><?php echo esc_html( $faq['answer'] ); ?></p>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="cta-band">
    <div class="container">
        <div class="cta-band-inner">
            <div>
                <p class="section-eyebrow"><?php esc_html_e( 'Next step', 'architect-theme' ); ?></p>
                <h2><?php esc_html_e( 'Want to explore the right Dynamics 365 solution?', 'architect-theme' ); ?></h2>
                <p><?php esc_html_e( 'Share how finance, projects, or operations currently run. NETREEMA will help you map that to Finance & Operations, Project Operations, Supply Chain Management, or Business Central.', 'architect-theme' ); ?></p>
            </div>
            <div class="hero-cta">
                <a href="<?php echo esc_url( architect_get_contact_url() ); ?>" class="btn-primary-custom"><?php esc_html_e( 'Request a Consultation', 'architect-theme' ); ?></a>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" class="btn-outline-custom"><?php esc_html_e( 'View Projects', 'architect-theme' ); ?></a>
            </div>
        </div>
    </div>
</section>

<?php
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

get_footer();
