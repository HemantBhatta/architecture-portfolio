<?php
/**
 * Template Name: Contact Page
 *
 * @package Architect_Theme
 */

get_header();

$email    = get_theme_mod( 'contact_email' );
$phone    = architect_get_consultant_phone();
$location = get_theme_mod( 'contact_location' );
?>

<div class="page-header">
    <div class="container">
        <p class="section-eyebrow"><?php esc_html_e( 'Get in touch', 'architect-theme' ); ?></p>
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="page-header-subtitle"><?php esc_html_e( 'Talk with NETREEMA about Dynamics 365 Finance & Operations, Project Operations, Supply Chain Management, Business Central, Power Platform, and Copilot.', 'architect-theme' ); ?></p>
    </div>
</div>

<section class="page-content contact-page">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="contact-info">
                    <h2><?php esc_html_e( 'Contact details', 'architect-theme' ); ?></h2>
                    <p><?php esc_html_e( 'Add email, phone, and location from Appearance → Customize → Contact Information. These details stay in one place across the site.', 'architect-theme' ); ?></p>

                    <?php if ( $email ) : ?>
                        <div class="contact-item">
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                            <div>
                                <span class="contact-label"><?php esc_html_e( 'Email', 'architect-theme' ); ?></span>
                                <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $phone ) : ?>
                        <div class="contact-item">
                            <i class="fas fa-phone" aria-hidden="true"></i>
                            <div>
                                <span class="contact-label"><?php esc_html_e( 'Phone', 'architect-theme' ); ?></span>
                                <a href="tel:<?php echo esc_attr( architect_phone_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $location ) : ?>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <div>
                                <span class="contact-label"><?php esc_html_e( 'Location', 'architect-theme' ); ?></span>
                                <span><?php echo esc_html( $location ); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $phone ) : ?>
                        <a href="tel:<?php echo esc_attr( architect_phone_href( $phone ) ); ?>" class="btn-primary-custom mt-3">
                            <?php esc_html_e( 'Call Now', 'architect-theme' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form-panel">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        if ( get_the_content() ) {
                            the_content();
                        } else {
                            echo '<p>' . esc_html__( 'Add a contact form or message in this page’s content editor. The contact details on the left are managed from the Customizer.', 'architect-theme' ) . '</p>';
                        }
                    endwhile;
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
