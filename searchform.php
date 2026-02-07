<?php
/**
 * Search form template
 *
 * @package Architect_Theme
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label>
        <span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'architect-theme' ); ?></span>
        <input type="search" class="search-field form-control" placeholder="<?php esc_attr_e( 'Search...', 'architect-theme' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
    </label>
    <button type="submit" class="search-submit btn btn-primary">
        <i class="fas fa-search"></i>
        <span class="screen-reader-text"><?php esc_html_e( 'Search', 'architect-theme' ); ?></span>
    </button>
</form>
