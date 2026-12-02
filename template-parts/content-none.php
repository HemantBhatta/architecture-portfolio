<?php
/**
 * No content found
 *
 * @package Architect_Theme
 */
?>

<div class="col-12">
    <section class="empty-state">
        <h3><?php esc_html_e( 'Nothing found', 'architect-theme' ); ?></h3>
        <?php if ( is_search() ) : ?>
            <p><?php esc_html_e( 'No articles or projects matched those keywords. Try Business Central, Finance & Operations, Power BI, or Copilot.', 'architect-theme' ); ?></p>
            <?php get_search_form(); ?>
        <?php else : ?>
            <p><?php esc_html_e( 'There is no content here yet. Publish an article or search the knowledge hub.', 'architect-theme' ); ?></p>
            <?php get_search_form(); ?>
        <?php endif; ?>
    </section>
</div>
