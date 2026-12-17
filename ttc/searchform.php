<?php
/**
 * Search form.
 *
 * @package TTC
 */

$ttc_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $ttc_id ); ?>"><?php esc_html_e( 'Search for:', 'ttc' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $ttc_id ); ?>" class="search-form__input" placeholder="<?php esc_attr_e( 'Search courses, tips and products…', 'ttc' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="btn btn--primary search-form__btn"><?php ttc_the_icon( 'search', 20 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'ttc' ); ?></span></button>
</form>
