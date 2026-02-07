<?php
/**
 * Template Name: Contact Page
 * Template for displaying the Contact page
 *
 * @package Architect_Theme
 */

get_header();
?>

<div class="page-header">
    <div class="container">
        <h1 class="page-title"><?php the_title(); ?></h1>
    </div>
</div>

<section class="page-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php
                while ( have_posts() ) :
                    the_post();
                    the_content();
                endwhile;
                ?>
                
                <!-- Contact Information -->
                <div class="contact-info mt-5">
                    <h3><?php esc_html_e( 'Get in Touch', 'architect-theme' ); ?></h3>
                    
                    <?php
                    $email    = get_theme_mod( 'contact_email' );
                    $phone    = get_theme_mod( 'contact_phone' );
                    $location = get_theme_mod( 'contact_location' );
                    ?>
                    
                    <?php if ( $email ) : ?>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo esc_attr( $email ); ?>">
                                <?php echo esc_html( $email ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $phone ) : ?>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?php echo esc_attr( str_replace( ' ', '', $phone ) ); ?>">
                                <?php echo esc_html( $phone ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $location ) : ?>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php echo esc_html( $location ); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
