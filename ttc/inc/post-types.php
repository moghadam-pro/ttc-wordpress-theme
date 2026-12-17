<?php
/**
 * Content types: courses, teachers and their taxonomies.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/** Register courses, teachers and taxonomies. */
function ttc_register_content_types() {
		register_post_type(
			'ttc_course',
			array(
				'labels'       => array(
					'name'          => __( 'Courses', 'ttc' ),
					'singular_name' => __( 'Course', 'ttc' ),
					'add_new_item'  => __( 'Add new course', 'ttc' ),
					'edit_item'     => __( 'Edit course', 'ttc' ),
					'all_items'     => __( 'All courses', 'ttc' ),
				),
				'public'       => true,
				'has_archive'  => 'courses',
				'rewrite'      => array( 'slug' => 'course', 'with_front' => false ),
				'menu_icon'    => 'dashicons-welcome-learn-more',
				'menu_position' => 5,
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields' ),
			)
		);

		register_post_type(
			'ttc_teacher',
			array(
				'labels'       => array(
					'name'          => __( 'Teachers', 'ttc' ),
					'singular_name' => __( 'Teacher', 'ttc' ),
					'add_new_item'  => __( 'Add new teacher', 'ttc' ),
					'edit_item'     => __( 'Edit teacher', 'ttc' ),
					'all_items'     => __( 'All teachers', 'ttc' ),
				),
				'public'       => true,
				'has_archive'  => 'teachers',
				'rewrite'      => array( 'slug' => 'teacher', 'with_front' => false ),
				'menu_icon'    => 'dashicons-groups',
				'menu_position' => 6,
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields' ),
			)
		);

		register_taxonomy(
			'ttc_level',
			array( 'ttc_course' ),
			array(
				'labels'            => array(
					'name'          => __( 'Levels', 'ttc' ),
					'singular_name' => __( 'Level', 'ttc' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'level', 'hierarchical' => false, 'with_front' => false ),
			)
		);

		register_taxonomy(
			'ttc_tip_type',
			array( 'post' ),
			array(
				'labels'            => array(
					'name'          => __( 'Tip types', 'ttc' ),
					'singular_name' => __( 'Tip type', 'ttc' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'tips', 'with_front' => false ),
			)
		);

		foreach ( array( 'ttc_level', 'ttc_tip_type', 'category', 'post_tag', 'product_cat' ) as $tax ) {
			register_term_meta( $tax, 'ttc_name_fa', array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field' ) );
		}
		register_term_meta( 'ttc_level', 'ttc_sections', array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field' ) );
}
add_action( 'init', 'ttc_register_content_types' );

/**
 * Default levels and tip types (from the approved content).
 */
function ttc_seed_terms() {
	$groups = array(
		'general-english' => array(
			'name'   => 'General English',
			'fa'     => 'زبان عمومی',
			'levels' => array(
				'a1' => array( 'A1', 'A1' ),
				'a2' => array( 'A2', 'A2' ),
				'b1' => array( 'B1', 'B1' ),
				'b2' => array( 'B2', 'B2' ),
			),
			'sections' => 'Speaking, Writing',
		),
		'school-english'  => array(
			'name'   => 'School English',
			'fa'     => 'زبان مدرسه',
			'levels' => array(
				'grade-7'  => array( 'Grade 7', 'پایه هفتم' ),
				'grade-8'  => array( 'Grade 8', 'پایه هشتم' ),
				'grade-9'  => array( 'Grade 9', 'پایه نهم' ),
				'grade-10' => array( 'Grade 10', 'پایه دهم' ),
				'grade-11' => array( 'Grade 11', 'پایه یازدهم' ),
				'grade-12' => array( 'Grade 12', 'پایه دوازدهم' ),
			),
			'sections' => 'Foundation, Booster, Exam',
		),
	);

	$order = 0;
	foreach ( $groups as $slug => $g ) {
		$parent = term_exists( $slug, 'ttc_level' );
		if ( ! $parent ) {
			$parent = wp_insert_term( $g['name'], 'ttc_level', array( 'slug' => $slug ) );
		}
		if ( is_wp_error( $parent ) ) {
			continue;
		}
		$parent_id = (int) $parent['term_id'];
		update_term_meta( $parent_id, 'ttc_name_fa', $g['fa'] );
		update_term_meta( $parent_id, 'ttc_order', $order++ );
		$i = 0;
		foreach ( $g['levels'] as $lslug => $names ) {
			$t = term_exists( $lslug, 'ttc_level' );
			if ( ! $t ) {
				$t = wp_insert_term( $names[0], 'ttc_level', array( 'slug' => $lslug, 'parent' => $parent_id ) );
			}
			if ( is_wp_error( $t ) ) {
				continue;
			}
			if ( ! get_term_meta( $t['term_id'], 'ttc_name_fa', true ) ) {
				update_term_meta( $t['term_id'], 'ttc_name_fa', $names[1] );
			}
			if ( ! get_term_meta( $t['term_id'], 'ttc_sections', true ) ) {
				update_term_meta( $t['term_id'], 'ttc_sections', $g['sections'] );
			}
			update_term_meta( $t['term_id'], 'ttc_order', $i++ );
		}
	}

	$tips = array(
		'short-article' => array( 'Short Article', 'مقاله کوتاه' ),
		'infographic'   => array( 'Infographic', 'اینفوگرافیک' ),
	);
	foreach ( $tips as $slug => $names ) {
		$t = term_exists( $slug, 'ttc_tip_type' );
		if ( ! $t ) {
			$t = wp_insert_term( $names[0], 'ttc_tip_type', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $t ) ) {
			update_term_meta( $t['term_id'], 'ttc_name_fa', $names[1] );
		}
	}
}

add_action(
	'after_switch_theme',
	function () {
		// Post types must be registered before flushing.
		if ( ! post_type_exists( 'ttc_course' ) ) {
			ttc_register_content_types();
		}
		ttc_seed_terms();
		flush_rewrite_rules();
	}
);

/**
 * Levels of a group, ordered.
 *
 * @param int $parent_id Group term ID.
 * @return WP_Term[]
 */
function ttc_get_levels( $parent_id = 0 ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'ttc_level',
			'parent'     => (int) $parent_id,
			'hide_empty' => false,
			'meta_key'   => 'ttc_order', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'    => 'meta_value_num',
			'order'      => 'ASC',
		)
	);
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'ttc_level',
				'parent'     => (int) $parent_id,
				'hide_empty' => false,
			)
		);
	}
	return is_wp_error( $terms ) ? array() : $terms;
}
