<?php
/**
 * Demo content importer (Appearance → TTC Setup → Create demo content).
 *
 * Reads assets/demo/demo.json, imports the demo images into the Media Library and
 * creates teachers, courses, articles, infographics and (when WooCommerce is active)
 * products in English and Persian, linked as translations. Everything is marked with
 * `_ttc_demo` so it can be removed in one click.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/** Demo data. */
function ttc_demo_data() {
	$file = TTC_DIR . '/assets/demo/demo.json';
	if ( ! file_exists( $file ) ) {
		return array();
	}
	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return is_array( $data ) ? $data : array();
}

/**
 * Import one demo image into the Media Library (once).
 *
 * @param string $name File name in assets/demo/images.
 * @param string $alt  Alt text.
 * @return int Attachment ID.
 */
function ttc_demo_image( $name, $alt = '' ) {
	static $cache = array();
	if ( ! $name ) {
		return 0;
	}
	if ( isset( $cache[ $name ] ) ) {
		return $cache[ $name ];
	}
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_ttc_demo_file', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $name, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		$cache[ $name ] = (int) $found[0];
		return $cache[ $name ];
	}
	$src = TTC_DIR . '/assets/demo/images/' . $name;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $name );
	copy( $src, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => 'ttc-demo-' . $name,
			'tmp_name' => $tmp,
		),
		0,
		$alt
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_ttc_demo', 1 );
	update_post_meta( $id, '_ttc_demo_file', $name );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	$cache[ $name ] = (int) $id;
	return $cache[ $name ];
}

/** Find a demo item already imported, by key and language. */
function ttc_demo_find( $post_type, $key, $lang ) {
	$found = get_posts(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'ttc_lang'       => false,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_ttc_demo',
					'value' => $key,
				),
				array(
					'key'   => '_ttc_lang',
					'value' => $lang,
				),
			),
		)
	);
	return $found ? (int) $found[0] : 0;
}

/**
 * Create a demo post in both languages.
 *
 * @param string $post_type Post type.
 * @param array  $item      Demo item.
 * @param array  $extra     Callback( $id, $lang, $item ) for meta.
 * @return array<string,int> lang => ID
 */
function ttc_demo_insert_pair( $post_type, $item, $extra = null ) {
	$ids = array();
	foreach ( array_keys( ttc_languages() ) as $lang ) {
		if ( empty( $item[ $lang ] ) ) {
			continue;
		}
		$id = ttc_demo_find( $post_type, $item['key'], $lang );
		if ( ! $id ) {
			$content = (string) ( $item[ $lang ]['content'] ?? '' );
			$id      = wp_insert_post(
				array(
					'post_type'    => $post_type,
					'post_status'  => 'publish',
					'post_title'   => $item[ $lang ]['title'],
					'post_excerpt' => (string) ( $item[ $lang ]['excerpt'] ?? '' ),
					'post_content' => wpautop( $content ),
					'menu_order'   => (int) ( $item['order'] ?? 0 ),
					'post_name'    => sanitize_title( $item['key'] . ( 'fa' === $lang ? '-fa' : '' ) ),
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				continue;
			}
			update_post_meta( $id, '_ttc_demo', $item['key'] );
			update_post_meta( $id, '_ttc_lang', $lang );
		}
		$img = ( 'fa' === $lang && ! empty( $item['image_fa'] ) ) ? $item['image_fa'] : ( $item['image'] ?? '' );
		if ( $img && ! has_post_thumbnail( $id ) ) {
			$att = ttc_demo_image( $img, $item[ $lang ]['title'] );
			if ( $att ) {
				set_post_thumbnail( $id, $att );
			}
		}
		if ( ! empty( $item['featured'] ) ) {
			update_post_meta( $id, '_ttc_featured', '1' );
		}
		if ( is_callable( $extra ) ) {
			call_user_func( $extra, $id, $lang, $item );
		}
		$ids[ $lang ] = (int) $id;
	}
	if ( isset( $ids['en'], $ids['fa'] ) ) {
		update_post_meta( $ids['en'], '_ttc_translation', $ids['fa'] );
		update_post_meta( $ids['fa'], '_ttc_translation', $ids['en'] );
	}
	return $ids;
}

/** Run the importer. Returns a log. */
function ttc_import_demo() {
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore
	}
	$data = ttc_demo_data();
	if ( ! $data ) {
		return array( __( 'Demo data file not found.', 'ttc' ) );
	}
	$log = ttc_run_setup();

	// Teachers.
	$teacher_ids = array();
	foreach ( $data['teachers'] as $t ) {
		$teacher_ids[ $t['key'] ] = ttc_demo_insert_pair(
			'ttc_teacher',
			$t,
			function ( $id, $lang, $item ) {
				update_post_meta( $id, '_ttc_role', $item[ $lang ]['role'] );
				update_post_meta( $id, '_ttc_specialties', $item[ $lang ]['specialties'] );
				update_post_meta( $id, '_ttc_certificates', $item[ $lang ]['certificates'] );
			}
		);
	}
	/* translators: %d: number */
	$log[] = sprintf( __( 'Teachers: %d', 'ttc' ), count( $teacher_ids ) * 2 );

	// Courses.
	foreach ( $data['courses'] as $c ) {
		ttc_demo_insert_pair(
			'ttc_course',
			$c,
			function ( $id, $lang, $item ) use ( $teacher_ids ) {
				update_post_meta( $id, '_ttc_duration', $item['duration'][ $lang ] );
				update_post_meta( $id, '_ttc_sessions', $item['sessions'] );
				update_post_meta( $id, '_ttc_format', $item['format'][ $lang ] );
				update_post_meta( $id, '_ttc_status', $item['status'] );
				update_post_meta( $id, '_ttc_price_text', $item['price'][ $lang ] );
				update_post_meta( $id, '_ttc_curriculum', $item[ $lang ]['curriculum'] );
				if ( isset( $teacher_ids[ $item['teacher'] ][ $lang ] ) ) {
					update_post_meta( $id, '_ttc_teacher_id', $teacher_ids[ $item['teacher'] ][ $lang ] );
				}
				$term = get_term_by( 'slug', $item['level'], 'ttc_level' );
				if ( $term ) {
					wp_set_object_terms( $id, array( (int) $term->term_id ), 'ttc_level' );
				}
			}
		);
	}
	/* translators: %d: number */
	$log[] = sprintf( __( 'Courses: %d', 'ttc' ), count( $data['courses'] ) * 2 );

	// Articles & infographics.
	foreach ( $data['posts'] as $p ) {
		ttc_demo_insert_pair(
			'post',
			$p,
			function ( $id, $lang, $item ) {
				wp_set_object_terms( $id, array( $item['type'] ), 'ttc_tip_type' );
				if ( 'infographic' === $item['type'] ) {
					set_post_format( $id, 'image' );
				}
			}
		);
	}
	/* translators: %d: number */
	$log[] = sprintf( __( 'Articles & infographics: %d', 'ttc' ), count( $data['posts'] ) * 2 );

	// Products.
	if ( ttc_has_wc() ) {
		foreach ( $data['product_cats'] as $slug => $names ) {
			$term = term_exists( $slug, 'product_cat' );
			if ( ! $term ) {
				$term = wp_insert_term( $names['en'], 'product_cat', array( 'slug' => $slug ) );
			}
			if ( ! is_wp_error( $term ) ) {
				update_term_meta( (int) $term['term_id'], 'ttc_name_fa', $names['fa'] );
			}
		}
		foreach ( $data['products'] as $p ) {
			ttc_demo_insert_pair(
				'product',
				$p,
				function ( $id, $lang, $item ) {
					$product = wc_get_product( $id );
					if ( ! $product ) {
						return;
					}
					$product->set_regular_price( $item['price'] );
					$product->set_virtual( ! empty( $item['virtual'] ) );
					$product->set_featured( ! empty( $item['featured'] ) );
					$product->set_short_description( $item[ $lang ]['excerpt'] );
					$product->set_catalog_visibility( 'visible' );
					$product->set_stock_status( 'instock' );
					$product->save();
					wp_set_object_terms( $id, array( $item['cat'] ), 'product_cat' );
				}
			);
		}
		/* translators: %d: number */
		$log[] = sprintf( __( 'Products: %d', 'ttc' ), count( $data['products'] ) * 2 );
	} else {
		$log[] = __( 'WooCommerce is not active: demo products skipped.', 'ttc' );
	}

	// Settings (only fills empty values).
	foreach ( $data['settings'] as $key => $value ) {
		if ( '' !== (string) get_theme_mod( $key, '' ) ) {
			continue;
		}
		if ( in_array( $key, array( 'hero_image', 'join_image' ), true ) ) {
			$value = ttc_demo_image( $value, get_bloginfo( 'name' ) );
		}
		set_theme_mod( $key, $value );
	}
	set_theme_mod( 'ttc_demo_settings', array_keys( $data['settings'] ) );

	// Contact forms in Form LOOQ.
	$forms = ttc_formlook_create_demo_forms();
	$log[] = $forms ? __( 'Form LOOQ contact forms created (EN & FA).', 'ttc' ) : __( 'Form LOOQ is not active: contact form skipped.', 'ttc' );

	// Comments off on demo pages, rewrite rules refreshed.
	flush_rewrite_rules();
	$log[] = __( 'Demo content is ready.', 'ttc' );
	return $log;
}

/** Remove everything the importer created. */
function ttc_remove_demo() {
	$ids = get_posts(
		array(
			'post_type'      => array_merge( ttc_translatable_post_types(), array( 'attachment' ) ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'ttc_lang'       => false,
			'meta_key'       => '_ttc_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $ids as $id ) {
		if ( 'attachment' === get_post_type( $id ) ) {
			wp_delete_attachment( $id, true );
		} else {
			wp_delete_post( $id, true );
		}
	}
	foreach ( (array) get_theme_mod( 'ttc_demo_settings', array() ) as $key ) {
		remove_theme_mod( $key );
	}
	remove_theme_mod( 'ttc_demo_settings' );
	/* translators: %d: number of removed items */
	return array( sprintf( __( 'Removed %d demo items.', 'ttc' ), count( $ids ) ) );
}
