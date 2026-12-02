<?php
/**
 * Template Name: About Page
 *
 * @package Architect_Theme
 */

get_header();

$profile_photo       = get_theme_mod( 'profile_photo' );
$profile_name        = get_theme_mod( 'profile_name', __( 'Narendra Prasad Joshi', 'architect-theme' ) );
$profile_designation = architect_mod( 'profile_designation', __( 'Dynamics 365 ERP Consultant', 'architect-theme' ) );
$profile_bio         = get_theme_mod( 'profile_bio' );
$profile_highlights  = get_theme_mod( 'profile_academics' );
$profile_phone       = architect_get_consultant_phone();
$email               = get_theme_mod( 'contact_email' );
?>

<div class="page-header">
    <div class="container">
        <p class="section-eyebrow"><?php esc_html_e( 'About NETREEMA', 'architect-theme' ); ?></p>
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="page-header-subtitle"><?php esc_html_e( 'Microsoft Dynamics 365 consulting for Finance & Operations, Project Operations, Supply Chain Management, Business Central, and the Power Platform.', 'architect-theme' ); ?></p>
    </div>
</div>

<section class="about-profile-section">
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
                            <div class="profile-photo-placeholder">
                                <i class="fas fa-user" aria-hidden="true"></i>
                                <span><?php esc_html_e( 'Add photograph', 'architect-theme' ); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-8">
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
                    <?php endif; ?>
                    <?php if ( $email ) : ?>
                        <a class="profile-phone" href="mailto:<?php echo esc_attr( $email ); ?>">
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                            <?php echo esc_html( $email ); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $profile_bio ) : ?>
                        <div class="profile-bio"><?php echo wpautop( wp_kses_post( $profile_bio ) ); ?></div>
                    <?php endif; ?>
                    <?php if ( $profile_highlights ) : ?>
                        <div class="profile-highlights">
                            <?php foreach ( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', wp_strip_all_tags( $profile_highlights ) ) ) ) as $line ) : ?>
                                <span class="profile-chip"><?php echo esc_html( $line ); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="profile-cta">
                        <?php if ( $profile_phone ) : ?>
                            <a href="tel:<?php echo esc_attr( architect_phone_href( $profile_phone ) ); ?>" class="btn-primary-custom"><?php esc_html_e( 'Call Now', 'architect-theme' ); ?></a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( architect_get_contact_url() ); ?>" class="btn-outline-custom"><?php esc_html_e( 'Contact', 'architect-theme' ); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="page-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php
                while ( have_posts() ) :
                    the_post();
                    if ( get_the_content() ) :
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'about-content' ); ?>>
                            <?php the_content(); ?>
                        </article>
                        <?php
                    endif;
                endwhile;
                ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
