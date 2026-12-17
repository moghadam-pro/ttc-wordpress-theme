<?php
/**
 * Empty state.
 *
 * @package TTC
 */

?>
<div class="empty">
	<?php ttc_the_icon( 'search', 40 ); ?>
	<h2><?php esc_html_e( 'Nothing here yet', 'ttc' ); ?></h2>
	<p><?php esc_html_e( 'New content is on its way. Try searching, or explore our courses.', 'ttc' ); ?></p>
	<?php get_search_form(); ?>
</div>
