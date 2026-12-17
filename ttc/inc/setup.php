<?php
/**
 * Theme setup.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'ttc', TTC_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 64,
				'width'       => 240,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'post-formats', array( 'image' ) );
		add_editor_style( 'assets/css/editor.css' );

		$menus = array();
		foreach ( ttc_languages() as $code => $l ) {
			/* translators: %s: language name */
			$menus[ 'primary_' . $code ] = sprintf( __( 'Main menu (%s)', 'ttc' ), $l['name'] );
			/* translators: %s: language name */
			$menus[ 'footer_' . $code ] = sprintf( __( 'Footer menu (%s)', 'ttc' ), $l['name'] );
		}
		register_nav_menus( $menus );

		add_image_size( 'ttc-card', 640, 400, true );
		add_image_size( 'ttc-portrait', 480, 600, true );
		add_image_size( 'ttc-hero', 1200, 900, false );
	}
);

/** Content width for embeds. */
add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 760;
	},
	0
);

add_action(
	'widgets_init',
	function () {
		register_sidebar(
			array(
				'name'          => __( 'Article sidebar', 'ttc' ),
				'id'            => 'sidebar-blog',
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget__title">',
				'after_title'   => '</h2>',
			)
		);
	}
);

/** Excerpt tuning. */
add_filter(
	'excerpt_length',
	function () {
		return 22;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/** Pattern category. */
add_action(
	'init',
	function () {
		register_block_pattern_category( 'ttc', array( 'label' => 'TTC' ) );
	}
);
