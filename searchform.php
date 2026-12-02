<?php
/**
 * Search form template
 *
 * @package Architect_Theme
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="search-form-label">
        <span class="screen-reader-text"><?php esc_html_e( 'Search articles', 'architect-theme' ); ?></span>
        <input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Search Business Central, Finance & Operations, Power BI…', 'architect-theme' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
    </label>
    <button type="submit" class="search-submit">
        <i class="fas fa-search" aria-hidden="true"></i>
        <span class="screen-reader-text"><?php esc_html_e( 'Search', 'architect-theme' ); ?></span>
    </button>
</form>
