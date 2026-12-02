<?php
/**
 * Articles sidebar
 *
 * @package Architect_Theme
 */
?>

<aside id="secondary" class="widget-area">
    <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
        <?php dynamic_sidebar( 'sidebar-1' ); ?>
    <?php else : ?>
        <section class="widget widget_search">
            <h2 class="widget-title"><?php esc_html_e( 'Search articles', 'architect-theme' ); ?></h2>
            <?php get_search_form(); ?>
        </section>

        <section class="widget widget_categories">
            <h2 class="widget-title"><?php esc_html_e( 'Categories', 'architect-theme' ); ?></h2>
            <ul>
                <?php
                wp_list_categories( array(
                    'title_li'   => '',
                    'show_count' => true,
                    'hide_empty' => false,
                    'exclude'    => get_option( 'default_category' ),
                    'orderby'    => 'name',
                ) );
                ?>
            </ul>
        </section>

        <section class="widget widget_recent_entries">
            <h2 class="widget-title"><?php esc_html_e( 'Recent articles', 'architect-theme' ); ?></h2>
            <ul>
                <?php
                $recent = wp_get_recent_posts( array(
                    'numberposts' => 5,
                    'post_status' => 'publish',
                ) );
                foreach ( $recent as $post_item ) :
                    ?>
                    <li>
                        <a href="<?php echo esc_url( get_permalink( $post_item['ID'] ) ); ?>">
                            <?php echo esc_html( $post_item['post_title'] ); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>
