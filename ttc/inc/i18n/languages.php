<?php
/**
 * Built-in bilingual engine (English default, Persian under /fa/).
 *
 * How it works:
 * - The language is read from the first path segment of the request (/fa/...).
 * - Before WordPress parses the request the prefix is removed, so every normal
 *   rewrite rule keeps working; it is restored right after parsing.
 * - Every translatable post stores its language in `_ttc_lang` (empty = default)
 *   and its counterpart in `_ttc_translation`.
 * - Front-end queries only return content of the current language.
 * - Links of Persian content and every link generated on a Persian page carry the prefix.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/**
 * Supported languages. The first one is the default and has no URL prefix.
 *
 * @return array<string, array{name:string, native:string, locale:string, dir:string, hreflang:string}>
 */
function ttc_languages() {
	return array(
		'en' => array(
			'name'     => 'English',
			'native'   => 'EN',
			'locale'   => 'en_US',
			'dir'      => 'ltr',
			'hreflang' => 'en',
		),
		'fa' => array(
			'name'     => 'Persian',
			'native'   => 'FA',
			'locale'   => 'fa_IR',
			'dir'      => 'rtl',
			'hreflang' => 'fa',
		),
	);
}

/** Default language code. */
function ttc_default_lang() {
	return 'en';
}

/** Is a language code supported? */
function ttc_is_lang( $code ) {
	return is_string( $code ) && array_key_exists( $code, ttc_languages() );
}

/** Post types that carry a language. */
function ttc_translatable_post_types() {
	return apply_filters( 'ttc_translatable_post_types', array( 'post', 'page', 'ttc_course', 'ttc_teacher', 'product' ) );
}

/** Path of the site home (e.g. "/" or "/blog/"), with trailing slash. */
function ttc_home_path() {
	$path = wp_parse_url( get_option( 'home' ), PHP_URL_PATH );
	return trailingslashit( $path ? $path : '/' );
}

/**
 * Language of the current request, decided once from the URL.
 */
function ttc_current_lang() {
	static $lang = null;
	if ( null !== $lang ) {
		return $lang;
	}

	$lang = ttc_default_lang();

	if ( is_admin() && ! wp_doing_ajax() ) {
		return $lang;
	}

	if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		// Ajax/REST calls carry the language of the page that made them.
		$from = isset( $_REQUEST['ttc_lang'] ) ? sanitize_key( wp_unslash( $_REQUEST['ttc_lang'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( ttc_is_lang( $from ) ) {
			$lang = $from;
		}
		return $lang;
	}

	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$home = ttc_home_path();

	if ( 0 === strpos( $path, $home ) ) {
		$rest  = substr( $path, strlen( $home ) );
		$first = strtok( $rest, '/' );
		if ( false !== $first && $first !== ttc_default_lang() && ttc_is_lang( $first ) ) {
			$lang = $first;
		}
	}

	return $lang;
}

/** Is the current request in a right-to-left language? */
function ttc_is_rtl() {
	$langs = ttc_languages();
	return 'rtl' === $langs[ ttc_current_lang() ]['dir'];
}

/**
 * Convert any internal URL to the given language (adds, swaps or removes the prefix).
 *
 * @param string $url  URL on this site.
 * @param string $lang Target language.
 */
function ttc_convert_url( $url, $lang ) {
	if ( ! ttc_is_lang( $lang ) || ! is_string( $url ) || '' === $url ) {
		return $url;
	}

	$home      = untrailingslashit( get_option( 'home' ) );
	$home_bare = preg_replace( '#^https?:#', '', $home );
	$url_bare  = preg_replace( '#^https?:#', '', $url );

	if ( 0 !== strpos( $url_bare, $home_bare ) ) {
		return $url; // External URL.
	}

	$scheme = substr( $url, 0, strlen( $url ) - strlen( $url_bare ) );
	$rest   = substr( $url_bare, strlen( $home_bare ) ); // Starts with "/" or "" or "?".

	// Remove any existing language prefix.
	foreach ( array_keys( ttc_languages() ) as $code ) {
		if ( $code === ttc_default_lang() ) {
			continue;
		}
		if ( preg_match( '#^/' . preg_quote( $code, '#' ) . '(/|$|\?|\#)#', $rest ) ) {
			$rest = substr( $rest, strlen( $code ) + 1 );
			if ( '' === $rest || '?' === $rest[0] || '#' === $rest[0] ) {
				$rest = '/' . $rest;
			}
			break;
		}
	}

	if ( $lang !== ttc_default_lang() ) {
		if ( '' === $rest || '?' === $rest[0] || '#' === $rest[0] ) {
			$rest = '/' . $rest;
		}
		$rest = '/' . $lang . $rest;
	}

	return $scheme . $home_bare . $rest;
}

/** Language of a post (default when not set). */
function ttc_post_lang( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return ttc_default_lang();
	}
	$lang = get_post_meta( $post->ID, '_ttc_lang', true );
	return ttc_is_lang( $lang ) ? $lang : ttc_default_lang();
}

/** ID of the translation of a post in another language, or 0. */
function ttc_get_translation( $post_id, $lang ) {
	$post_id = (int) $post_id;
	if ( ttc_post_lang( $post_id ) === $lang ) {
		return $post_id;
	}
	$other = (int) get_post_meta( $post_id, '_ttc_translation', true );
	if ( $other && 'publish' === get_post_status( $other ) && ttc_post_lang( $other ) === $lang ) {
		return $other;
	}
	return 0;
}

/*
 * ---------------------------------------------------------------------------
 * Request handling
 * ---------------------------------------------------------------------------
 */

/**
 * Strip the language prefix before WordPress matches rewrite rules.
 */
add_filter(
	'do_parse_request',
	function ( $do ) {
		$lang = ttc_current_lang();
		if ( $lang === ttc_default_lang() || is_admin() ) {
			return $do;
		}
		$uri  = wp_unslash( $_SERVER['REQUEST_URI'] ); // phpcs:ignore
		$home = ttc_home_path();
		$GLOBALS['ttc_original_request_uri'] = $_SERVER['REQUEST_URI']; // phpcs:ignore

		$pattern = '#^' . preg_quote( $home . $lang, '#' ) . '(/|$|\?)#';
		$new     = preg_replace( $pattern, $home, $uri, 1 );
		$new     = str_replace( $home . '?', $home . '?', $new );

		$_SERVER['REQUEST_URI'] = $new;
		return $do;
	},
	1
);

/** Restore the original URI once the request has been parsed. */
add_action(
	'parse_request',
	function () {
		if ( isset( $GLOBALS['ttc_original_request_uri'] ) ) {
			$_SERVER['REQUEST_URI'] = $GLOBALS['ttc_original_request_uri'];
		}
	},
	PHP_INT_MAX
);

/** Persian requests: switch WordPress (and WooCommerce) to fa_IR when its language pack is installed. */
add_action(
	'after_setup_theme',
	function () {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		$langs  = ttc_languages();
		$locale = $langs[ ttc_current_lang() ]['locale'];
		if ( determine_locale() !== $locale ) {
			if ( 'en_US' === $locale || in_array( $locale, get_available_languages(), true ) ) {
				switch_to_locale( $locale );
			}
		}
	},
	1
);

/** Text direction follows the language even when no core language pack is installed. */
add_action(
	'init',
	function () {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		global $wp_locale;
		if ( $wp_locale ) {
			$wp_locale->text_direction = ttc_is_rtl() ? 'rtl' : 'ltr';
		}
	},
	0
);

add_filter(
	'language_attributes',
	function ( $output ) {
		if ( is_admin() ) {
			return $output;
		}
		$langs = ttc_languages();
		$l     = $langs[ ttc_current_lang() ];
		return sprintf( 'lang="%s" dir="%s"', esc_attr( str_replace( '_', '-', $l['locale'] ) ), esc_attr( $l['dir'] ) );
	}
);

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'lang-' . ttc_current_lang();
		return $classes;
	}
);

/*
 * ---------------------------------------------------------------------------
 * Links
 * ---------------------------------------------------------------------------
 */

/** Should home_url() be prefixed on this request for this path? */
function ttc_should_filter_home_url( $path, $scheme ) {
	if ( is_admin() || 'rest' === $scheme || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return false;
	}
	if ( ttc_current_lang() === ttc_default_lang() ) {
		return false;
	}
	if ( preg_match( '#^/?(wp-json|wp-admin|wp-content|wp-includes|wp-login\.php|xmlrpc\.php|feed|sitemap|[a-z0-9_-]*sitemap[a-z0-9_-]*\.xml)#i', ltrim( (string) $path ) ) ) {
		return false;
	}
	return true;
}

add_filter(
	'home_url',
	function ( $url, $path, $scheme ) {
		if ( ! did_action( 'parse_request' ) || ! ttc_should_filter_home_url( $path, $scheme ) ) {
			return $url;
		}
		return ttc_convert_url( $url, ttc_current_lang() );
	},
	10,
	3
);

$ttc_post_link_filter = function ( $url, $post ) {
	$post = get_post( $post );
	if ( ! $post || ! in_array( $post->post_type, ttc_translatable_post_types(), true ) ) {
		return $url;
	}
	return ttc_convert_url( $url, ttc_post_lang( $post ) );
};
add_filter( 'post_link', $ttc_post_link_filter, 20, 2 );
add_filter( 'page_link', $ttc_post_link_filter, 20, 2 );
add_filter( 'post_type_link', $ttc_post_link_filter, 20, 2 );
unset( $ttc_post_link_filter );

/** Make the static front page link point to the language home. */
add_filter(
	'page_link',
	function ( $url, $post_id ) {
		if ( (int) get_option( 'page_on_front' ) === (int) $post_id ) {
			return ttc_convert_url( trailingslashit( get_option( 'home' ) ), ttc_post_lang( $post_id ) );
		}
		return $url;
	},
	30,
	2
);

/*
 * ---------------------------------------------------------------------------
 * Queries
 * ---------------------------------------------------------------------------
 */

/** Meta query that selects content of a language. */
function ttc_lang_meta_query( $lang ) {
	if ( $lang === ttc_default_lang() ) {
		return array(
			'relation' => 'OR',
			array(
				'key'     => '_ttc_lang',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'   => '_ttc_lang',
				'value' => array( '', $lang ),
				'compare' => 'IN',
			),
		);
	}
	return array(
		array(
			'key'   => '_ttc_lang',
			'value' => $lang,
		),
	);
}

add_action(
	'pre_get_posts',
	function ( WP_Query $q ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		if ( false === $q->get( 'ttc_lang', null ) ) {
			return; // Explicit opt-out.
		}
		// Single item requests are resolved by slug/ID; language mismatch is redirected later.
		if ( $q->get( 'p' ) || $q->get( 'page_id' ) || $q->get( 'name' ) || $q->get( 'pagename' ) || $q->get( 'attachment' ) || $q->get( 'attachment_id' ) ) {
			return;
		}
		if ( $q->get( 'post__in' ) && ! $q->get( 'ttc_lang' ) ) {
			return; // Hand-picked items.
		}

		$types = $q->get( 'post_type' );
		if ( empty( $types ) ) {
			$types = ( $q->is_tax() || $q->is_category() || $q->is_tag() ) ? 'any' : 'post';
		}
		$types = (array) $types;
		if ( ! in_array( 'any', $types, true ) && ! array_intersect( $types, ttc_translatable_post_types() ) ) {
			return;
		}
		if ( array_intersect( $types, array( 'nav_menu_item', 'attachment', 'revision', 'wp_template', 'wp_template_part', 'wp_navigation', 'wp_global_styles', 'wp_block' ) ) ) {
			return;
		}

		$lang = $q->get( 'ttc_lang' );
		$lang = ttc_is_lang( $lang ) ? $lang : ttc_current_lang();

		$meta = $q->get( 'meta_query' );
		$meta = is_array( $meta ) ? $meta : array();
		$meta[] = ttc_lang_meta_query( $lang );
		if ( count( $meta ) > 1 && ! isset( $meta['relation'] ) ) {
			$meta['relation'] = 'AND';
		}
		$q->set( 'meta_query', $meta );
	}
);

/** Viewing content under the wrong language prefix: redirect to its real address. */
add_action(
	'template_redirect',
	function () {
		if ( ! is_singular( ttc_translatable_post_types() ) || is_front_page() || is_preview() ) {
			return;
		}
		$post = get_queried_object();
		if ( ! $post instanceof WP_Post ) {
			return;
		}
		// WooCommerce system pages (cart, checkout, account) are shared by both languages.
		if ( function_exists( 'wc_get_page_id' ) ) {
			foreach ( array( 'cart', 'checkout', 'myaccount', 'shop', 'terms' ) as $wc_page ) {
				if ( (int) wc_get_page_id( $wc_page ) === (int) $post->ID ) {
					return;
				}
			}
		}
		if ( ttc_post_lang( $post ) !== ttc_current_lang() ) {
			wp_safe_redirect( get_permalink( $post ), 301 );
			exit;
		}
	},
	1
);

/** WooCommerce shared pages keep the visitor's language in their links. */
add_filter(
	'page_link',
	function ( $url, $post_id ) {
		if ( function_exists( 'wc_get_page_id' ) && ! is_admin() ) {
			foreach ( array( 'cart', 'checkout', 'myaccount', 'shop', 'terms' ) as $wc_page ) {
				if ( (int) wc_get_page_id( $wc_page ) === (int) $post_id ) {
					return ttc_convert_url( $url, ttc_current_lang() );
				}
			}
		}
		return $url;
	},
	40,
	2
);

/*
 * ---------------------------------------------------------------------------
 * Switcher & SEO
 * ---------------------------------------------------------------------------
 */

/**
 * URL of the current page in another language.
 *
 * @param string $lang Target language.
 */
function ttc_switch_url( $lang ) {
	if ( is_front_page() || is_home() && ! get_option( 'page_for_posts' ) ) {
		return ttc_convert_url( trailingslashit( get_option( 'home' ) ), $lang );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && in_array( $post->post_type, ttc_translatable_post_types(), true ) ) {
			$other = ttc_get_translation( $post->ID, $lang );
			if ( $other ) {
				return get_permalink( $other );
			}
			return ttc_convert_url( trailingslashit( get_option( 'home' ) ), $lang );
		}
	}
	$scheme  = is_ssl() ? 'https://' : 'http://';
	$host    = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$uri     = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$current = remove_query_arg( 'paged', $scheme . $host . $uri );
	return ttc_convert_url( $current, $lang );
}

/** Does the current singular page have a version in that language? */
function ttc_has_version( $lang ) {
	if ( is_singular() && ! is_front_page() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && in_array( $post->post_type, ttc_translatable_post_types(), true ) ) {
			return (bool) ttc_get_translation( $post->ID, $lang );
		}
	}
	return true;
}

add_action(
	'wp_head',
	function () {
		if ( is_404() || is_search() ) {
			return;
		}
		foreach ( ttc_languages() as $code => $l ) {
			if ( ! ttc_has_version( $code ) ) {
				continue;
			}
			printf( '<link rel="alternate" hreflang="%s" href="%s" />' . "\n", esc_attr( $l['hreflang'] ), esc_url( ttc_switch_url( $code ) ) );
		}
		if ( ttc_has_version( ttc_default_lang() ) ) {
			printf( '<link rel="alternate" hreflang="x-default" href="%s" />' . "\n", esc_url( ttc_switch_url( ttc_default_lang() ) ) );
		}
	},
	2
);

/** Pass the language to front-end Ajax (e.g. WooCommerce fragments). */
add_filter(
	'woocommerce_ajax_get_endpoint',
	function ( $endpoint ) {
		return add_query_arg( 'ttc_lang', ttc_current_lang(), $endpoint );
	}
);
