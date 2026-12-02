<?php
/**
 * Articles / blog posts index
 *
 * @package Architect_Theme
 */

get_header();

$current_category = is_category() ? get_queried_object() : null;
$categories       = get_categories( array(
    'hide_empty' => false,
    'exclude'    => get_option( 'default_category' ),
) );
?>

<div class="page-header">
    <div class="container">
        <p class="section-eyebrow"><?php esc_html_e( 'Knowledge Hub', 'architect-theme' ); ?></p>
        <h1 class="page-title">
            <?php
            if ( is_category() ) {
                single_cat_title();
            } elseif ( is_tag() ) {
                single_tag_title();
            } elseif ( is_search() ) {
                printf( esc_html__( 'Search: %s', 'architect-theme' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
            } else {
                $posts_page = (int) get_option( 'page_for_posts' );
                echo $posts_page ? esc_html( get_the_title( $posts_page ) ) : esc_html__( 'Articles', 'architect-theme' );
            }
            ?>
        </h1>
        <?php if ( is_category() && category_description() ) : ?>
            <div class="archive-description"><?php echo wp_kses_post( category_description() ); ?></div>
        <?php else : ?>
            <p class="page-header-subtitle"><?php esc_html_e( 'Guides and notes on Dynamics 365 Finance & Operations, Project Operations, Supply Chain Management, Business Central, Power Apps, Power BI, Power Automate, and Copilot.', 'architect-theme' ); ?></p>
        <?php endif; ?>
    </div>
</div>

<section class="articles-archive section-spacing">
    <div class="container">
        <div class="articles-toolbar">
            <div class="article-filter-bar" aria-label="<?php esc_attr_e( 'Filter articles by category', 'architect-theme' ); ?>">
                <a href="<?php echo esc_url( architect_get_articles_url() ); ?>" class="filter-btn <?php echo $current_category ? '' : 'active'; ?>">
                    <span class="filter-btn-text"><?php esc_html_e( 'All', 'architect-theme' ); ?></span>
                </a>
                <?php foreach ( $categories as $category ) : ?>
                    <a href="<?php echo esc_url( get_category_link( $category ) ); ?>" class="filter-btn <?php echo ( $current_category && (int) $current_category->term_id === (int) $category->term_id ) ? 'active' : ''; ?>">
                        <span class="filter-btn-text"><?php echo esc_html( $category->name ); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="articles-search">
                <?php get_search_form(); ?>
            </div>
        </div>

        <div class="row g-5">
            <div class="col-lg-8">
                <div class="row g-4">
                    <?php
                    if ( have_posts() ) :
                        while ( have_posts() ) :
                            the_post();
                            get_template_part( 'template-parts/content', 'article-card' );
                        endwhile;
                    else :
                        get_template_part( 'template-parts/content', 'none' );
                    endif;
                    ?>
                </div>

                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( 'Previous', 'architect-theme' ),
                    'next_text' => __( 'Next', 'architect-theme' ),
                ) );
                ?>
            </div>

            <div class="col-lg-4">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
