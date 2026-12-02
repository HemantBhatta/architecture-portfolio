<?php
/**
 * Single article template
 *
 * @package Architect_Theme
 */

get_header();
?>

<?php
while ( have_posts() ) :
    the_post();
    $categories = get_the_category();
    ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class( 'article-single' ); ?>>
        <header class="article-hero">
            <div class="container">
                <nav class="article-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'architect-theme' ); ?>">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'architect-theme' ); ?></a>
                    <span aria-hidden="true">/</span>
                    <a href="<?php echo esc_url( architect_get_articles_url() ); ?>"><?php esc_html_e( 'Articles', 'architect-theme' ); ?></a>
                    <?php if ( ! empty( $categories ) ) : ?>
                        <span aria-hidden="true">/</span>
                        <a href="<?php echo esc_url( get_category_link( $categories[0] ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
                    <?php endif; ?>
                </nav>

                <?php if ( ! empty( $categories ) ) : ?>
                    <div class="article-hero-tags">
                        <?php foreach ( $categories as $category ) : ?>
                            <a class="article-chip" href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php the_title( '<h1 class="article-hero-title">', '</h1>' ); ?>

                <div class="article-hero-meta">
                    <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                    <span><?php echo esc_html( architect_reading_time() ); ?></span>
                    <span><?php echo esc_html( get_the_author() ); ?></span>
                </div>
            </div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="article-featured">
                <div class="container">
                    <?php the_post_thumbnail( 'article-hero', array( 'class' => 'article-featured-image', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="article-layout">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-8">
                        <div class="article-body entry-content">
                            <?php
                            the_content();
                            wp_link_pages( array(
                                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'architect-theme' ),
                                'after'  => '</div>',
                            ) );
                            ?>
                        </div>

                        <?php if ( has_tag() ) : ?>
                            <div class="article-tags">
                                <span><?php esc_html_e( 'Tags', 'architect-theme' ); ?></span>
                                <?php the_tags( '', '' ); ?>
                            </div>
                        <?php endif; ?>

                        <?php
                        the_post_navigation( array(
                            'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous article', 'architect-theme' ) . '</span> <span class="nav-title">%title</span>',
                            'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next article', 'architect-theme' ) . '</span> <span class="nav-title">%title</span>',
                        ) );

                        if ( comments_open() || get_comments_number() ) :
                            comments_template();
                        endif;
                        ?>
                    </div>

                    <div class="col-lg-4">
                        <?php get_sidebar(); ?>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <?php
    $related_args = array(
        'post_type'           => 'post',
        'posts_per_page'      => 3,
        'post__not_in'        => array( get_the_ID() ),
        'ignore_sticky_posts' => true,
    );

    if ( ! empty( $categories ) ) {
        $related_args['category__in'] = wp_list_pluck( $categories, 'term_id' );
    }

    $related = new WP_Query( $related_args );
    if ( $related->have_posts() ) :
        ?>
        <section class="related-articles section-spacing">
            <div class="container">
                <div class="section-heading">
                    <p class="section-eyebrow"><?php esc_html_e( 'Keep reading', 'architect-theme' ); ?></p>
                    <h2 class="section-title"><?php esc_html_e( 'Related articles', 'architect-theme' ); ?></h2>
                </div>
                <div class="row g-4">
                    <?php
                    while ( $related->have_posts() ) :
                        $related->the_post();
                        get_template_part( 'template-parts/content', 'article-card' );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php endwhile; ?>

<?php
get_footer();
