<?php
/**
 * Rank Math compatibility and language-aware site identity.
 *
 * Rank Math owns titles, meta descriptions, Open Graph, schema, sitemaps and
 * breadcrumbs when it is active; the theme only adds what Rank Math does not
 * know about: the language of each page (hreflang, og:locale).
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'rank-math-breadcrumbs' );
	}
);

/** Open Graph locale follows the page language. */
add_filter(
	'rank_math/opengraph/facebook/og_locale',
	function ( $locale ) {
		$langs = ttc_languages();
		return $langs[ ttc_current_lang() ]['locale'];
	}
);

/** Breadcrumb "Home" points to the home of the current language. */
add_filter(
	'rank_math/frontend/breadcrumb/items',
	function ( $crumbs ) {
		if ( is_array( $crumbs ) && isset( $crumbs[0][1] ) ) {
			$crumbs[0][0] = __( 'Home', 'ttc' );
			$crumbs[0][1] = home_url( '/' );
		}
		return $crumbs;
	}
);

/*
 * Site title & tagline: read from Settings → General (standard WordPress).
 * On Persian pages an optional Persian title/tagline from TTC Settings is used.
 */
foreach ( array( 'blogname', 'blogdescription' ) as $ttc_opt_name ) {
	add_filter(
		'option_' . $ttc_opt_name,
		function ( $value ) use ( $ttc_opt_name ) {
			if ( is_admin() || 'fa' !== ttc_current_lang() ) {
				return $value;
			}
			$fa = get_theme_mod( $ttc_opt_name . '_fa', '' );
			return '' !== trim( (string) $fa ) ? $fa : $value;
		}
	);
}
unset( $ttc_opt_name );
