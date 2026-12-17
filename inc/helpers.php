<?php
/**
 * Small helpers.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/** Is WooCommerce active? */
function ttc_has_wc() {
	return class_exists( 'WooCommerce' );
}

/** Is Rank Math active? */
function ttc_has_rank_math() {
	return defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath' );
}

/**
 * Find a published page by its page template, in the current language.
 *
 * @param string $template Template file, e.g. page-templates/contact.php.
 * @param string $lang     Language, defaults to current.
 */
function ttc_page_by_template( $template, $lang = null ) {
	$lang  = $lang ? $lang : ttc_current_lang();
	$cache = wp_cache_get( 'tpl_' . $template . '_' . $lang, 'ttc' );
	if ( false !== $cache ) {
		return (int) $cache;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => '_wp_page_template',
					'value' => $template,
				),
				ttc_lang_meta_query( $lang ),
			),
			'ttc_lang'       => false,
		)
	);
	$id = $ids ? (int) $ids[0] : 0;
	wp_cache_set( 'tpl_' . $template . '_' . $lang, $id, 'ttc' );
	return $id;
}

/**
 * URL of a theme section, in the current language.
 *
 * @param string $key courses|teachers|shop|hub|about|contact|home.
 */
function ttc_url( $key ) {
	switch ( $key ) {
		case 'home':
			return home_url( '/' );
		case 'courses':
			$url = get_post_type_archive_link( 'ttc_course' );
			return $url ? ttc_convert_url( $url, ttc_current_lang() ) : home_url( '/courses/' );
		case 'teachers':
			$url = get_post_type_archive_link( 'ttc_teacher' );
			return $url ? ttc_convert_url( $url, ttc_current_lang() ) : home_url( '/teachers/' );
		case 'shop':
			$id = ttc_page_by_template( 'page-templates/shop-landing.php' );
			if ( $id ) {
				return get_permalink( $id );
			}
			if ( ttc_has_wc() && wc_get_page_id( 'shop' ) > 0 ) {
				return get_permalink( wc_get_page_id( 'shop' ) );
			}
			return home_url( '/shop/' );
	}
	$map = array(
		'hub'     => 'page-templates/learning-hub.php',
		'about'   => 'page-templates/about.php',
		'contact' => 'page-templates/contact.php',
	);
	if ( isset( $map[ $key ] ) ) {
		$id = ttc_page_by_template( $map[ $key ] );
		if ( $id ) {
			return get_permalink( $id );
		}
		return home_url( '/' . ( 'hub' === $key ? 'learning-hub' : $key ) . '/' );
	}
	return home_url( '/' );
}

/** Build a wa.me link from a phone number. */
function ttc_whatsapp_url( $number, $text = '' ) {
	$digits = preg_replace( '/\D+/', '', (string) $number );
	if ( '' === $digits ) {
		return '';
	}
	if ( 0 === strpos( $digits, '00' ) ) {
		$digits = substr( $digits, 2 );
	} elseif ( 0 === strpos( $digits, '09' ) ) {
		$digits = '98' . substr( $digits, 1 ); // Iranian mobile.
	}
	$url = 'https://wa.me/' . $digits;
	return $text ? add_query_arg( 'text', rawurlencode( $text ), $url ) : $url;
}

/** Estimated reading time in minutes. */
function ttc_reading_time( $post = null ) {
	$post  = get_post( $post );
	$text  = wp_strip_all_tags( (string) $post->post_content );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/** Convert western digits to Persian on Persian pages. */
function ttc_num( $value ) {
	$value = (string) $value;
	if ( 'fa' !== ttc_current_lang() ) {
		return $value;
	}
	return strtr( $value, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
}

/** Directional arrow (→ in LTR, ← in RTL). */
function ttc_arrow() {
	return ttc_is_rtl() ? '←' : '→';
}
