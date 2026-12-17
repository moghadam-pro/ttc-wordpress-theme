<?php
/**
 * Assets.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/** Asset version: file modification time in development, theme version otherwise. */
function ttc_asset_ver( $rel ) {
	$file = TTC_DIR . '/' . $rel;
	return ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $file ) ) ? (string) filemtime( $file ) : TTC_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'ttc-main', TTC_URI . '/assets/css/main.css', array(), ttc_asset_ver( 'assets/css/main.css' ) );
		if ( ttc_has_wc() ) {
			wp_enqueue_style( 'ttc-woocommerce', TTC_URI . '/assets/css/woocommerce.css', array( 'ttc-main' ), ttc_asset_ver( 'assets/css/woocommerce.css' ) );
		}
		wp_enqueue_script( 'ttc-main', TTC_URI . '/assets/js/main.js', array(), ttc_asset_ver( 'assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/** Preload the font of the current language. */
add_action(
	'wp_head',
	function () {
		$font = 'fa' === ttc_current_lang() ? 'estedad-fd-var.woff2' : 'figtree-latin-var.woff2';
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( TTC_URI . '/assets/fonts/' . $font ) );
	},
	1
);

add_action(
	'enqueue_block_editor_assets',
	function () {
		wp_enqueue_style( 'ttc-fonts-editor', TTC_URI . '/assets/css/fonts.css', array(), TTC_VERSION );
	}
);
