<?php
/**
 * WooCommerce support. Loaded always, does nothing unless WooCommerce is active.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 480,
				'single_image_width'    => 720,
				'product_grid'          => array(
					'default_rows'    => 3,
					'default_columns' => 3,
					'min_columns'     => 1,
					'max_columns'     => 4,
				),
			)
		);
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
);

add_action(
	'wp',
	function () {
		if ( ! ttc_has_wc() ) {
			return;
		}
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	}
);

add_action(
	'woocommerce_before_main_content',
	function () {
		echo '<main id="main" class="site-main shop-main"><div class="container section">';
		ttc_breadcrumbs();
	},
	10
);
add_action(
	'woocommerce_after_main_content',
	function () {
		echo '</div></main>';
	},
	10
);

/** Mini cart count fragment for the header icon. */
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['span.cart-count'] = ttc_cart_count_html();
		return $fragments;
	}
);

/** Cart count badge. */
function ttc_cart_count_html() {
	$count = ( ttc_has_wc() && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="cart-count' . ( $count ? '' : ' is-empty' ) . '">' . esc_html( ttc_num( $count ) ) . '</span>';
}

/** Header cart link. */
function ttc_header_cart() {
	if ( ! ttc_has_wc() ) {
		return;
	}
	printf(
		'<a class="header-cart" href="%s" aria-label="%s">%s%s</a>',
		esc_url( wc_get_cart_url() ),
		esc_attr__( 'Cart', 'ttc' ),
		ttc_icon( 'cart', 22 ), // phpcs:ignore
		ttc_cart_count_html() // phpcs:ignore
	);
}

/** Products in the current language for home and shop sections. */
function ttc_get_products( $args = array() ) {
	if ( ! ttc_has_wc() ) {
		return array();
	}
	$args = wp_parse_args(
		$args,
		array(
			'status'  => 'publish',
			'limit'   => 4,
			'orderby' => 'date',
			'order'   => 'DESC',
		)
	);
	return wc_get_products( $args );
}
