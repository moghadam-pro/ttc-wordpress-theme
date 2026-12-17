<?php
/**
 * Fields for courses and teachers (no plugin needed).
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions per post type.
 *
 * @return array<string, array<string, array{label:string, type:string, help?:string, options?:array}>>
 */
function ttc_meta_fields() {
	return array(
		'ttc_course'  => array(
			'_ttc_sections'   => array(
				'label' => __( 'Course parts (comma separated)', 'ttc' ),
				'type'  => 'text',
				'help'  => __( 'e.g. Speaking, Writing — or Foundation, Booster, Exam. Empty = taken from the level.', 'ttc' ),
			),
			'_ttc_duration'   => array(
				'label' => __( 'Duration', 'ttc' ),
				'type'  => 'text',
				'help'  => __( 'e.g. 8 weeks', 'ttc' ),
			),
			'_ttc_sessions'   => array(
				'label' => __( 'Number of sessions', 'ttc' ),
				'type'  => 'text',
			),
			'_ttc_format'     => array(
				'label' => __( 'Format', 'ttc' ),
				'type'  => 'text',
				'help'  => __( 'e.g. Online — live classes', 'ttc' ),
			),
			'_ttc_status'     => array(
				'label'   => __( 'Enrollment status', 'ttc' ),
				'type'    => 'select',
				'options' => array(
					'open'   => __( 'Enrolling now', 'ttc' ),
					'soon'   => __( 'Coming soon', 'ttc' ),
					'closed' => __( 'Enrollment closed', 'ttc' ),
				),
			),
			'_ttc_price_text' => array(
				'label' => __( 'Price text (when not sold in the shop)', 'ttc' ),
				'type'  => 'text',
			),
			'_ttc_product_id' => array(
				'label' => __( 'WooCommerce product', 'ttc' ),
				'type'  => 'product',
				'help'  => __( 'Sell this course through the shop. Leave empty to use the enrollment link.', 'ttc' ),
			),
			'_ttc_enroll_url' => array(
				'label' => __( 'Enrollment link (optional)', 'ttc' ),
				'type'  => 'url',
				'help'  => __( 'Used when no product is linked. Empty = learners WhatsApp.', 'ttc' ),
			),
			'_ttc_teacher_id' => array(
				'label' => __( 'Teacher', 'ttc' ),
				'type'  => 'teacher',
			),
			'_ttc_curriculum' => array(
				'label' => __( 'Curriculum (one topic per line, "Title | description")', 'ttc' ),
				'type'  => 'textarea',
			),
			'_ttc_featured'   => array(
				'label' => __( 'Show on the home page (featured)', 'ttc' ),
				'type'  => 'checkbox',
			),
		),
		'ttc_teacher' => array(
			'_ttc_role'         => array(
				'label' => __( 'Title / role', 'ttc' ),
				'type'  => 'text',
				'help'  => __( 'e.g. Founder · MA in TEFL', 'ttc' ),
			),
			'_ttc_specialties'  => array(
				'label' => __( 'Specialties (comma separated)', 'ttc' ),
				'type'  => 'text',
			),
			'_ttc_certificates' => array(
				'label' => __( 'Certificates (one per line)', 'ttc' ),
				'type'  => 'textarea',
			),
			'_ttc_contact_url'  => array(
				'label' => __( 'Contact link', 'ttc' ),
				'type'  => 'url',
				'help'  => __( 'Empty = learners WhatsApp.', 'ttc' ),
			),
			'_ttc_featured'     => array(
				'label' => __( 'Show on the home page (featured)', 'ttc' ),
				'type'  => 'checkbox',
			),
		),
	);
}

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'ttc-course-details', __( 'Course details', 'ttc' ), 'ttc_render_meta_box', 'ttc_course', 'normal', 'high' );
		add_meta_box( 'ttc-teacher-details', __( 'Teacher details', 'ttc' ), 'ttc_render_meta_box', 'ttc_teacher', 'normal', 'high' );
	}
);

/**
 * Render fields.
 *
 * @param WP_Post $post Post.
 */
function ttc_render_meta_box( $post ) {
	$fields = ttc_meta_fields();
	if ( empty( $fields[ $post->post_type ] ) ) {
		return;
	}
	wp_nonce_field( 'ttc_meta_save', 'ttc_meta_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $fields[ $post->post_type ] as $key => $f ) {
		$val = get_post_meta( $post->ID, $key, true );
		$id  = esc_attr( ltrim( $key, '_' ) );
		echo '<tr><th scope="row"><label for="' . $id . '">' . esc_html( $f['label'] ) . '</label></th><td>'; // phpcs:ignore
		switch ( $f['type'] ) {
			case 'textarea':
				echo '<textarea class="large-text" rows="6" id="' . $id . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $val ) . '</textarea>'; // phpcs:ignore
				break;
			case 'checkbox':
				echo '<input type="checkbox" value="1" id="' . $id . '" name="' . esc_attr( $key ) . '" ' . checked( $val, '1', false ) . '>'; // phpcs:ignore
				break;
			case 'select':
				echo '<select id="' . $id . '" name="' . esc_attr( $key ) . '">'; // phpcs:ignore
				foreach ( $f['options'] as $ov => $ol ) {
					echo '<option value="' . esc_attr( $ov ) . '" ' . selected( $val, $ov, false ) . '>' . esc_html( $ol ) . '</option>';
				}
				echo '</select>';
				break;
			case 'product':
				if ( ! ttc_has_wc() ) {
					echo '<em>' . esc_html__( 'WooCommerce is not active.', 'ttc' ) . '</em>';
					echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
					break;
				}
				$products = get_posts(
					array(
						'post_type'      => 'product',
						'post_status'    => array( 'publish', 'private', 'draft' ),
						'posts_per_page' => 300,
						'orderby'        => 'title',
						'order'          => 'ASC',
						'ttc_lang'       => false,
					)
				);
				echo '<select id="' . $id . '" name="' . esc_attr( $key ) . '"><option value="">' . esc_html__( '— None —', 'ttc' ) . '</option>'; // phpcs:ignore
				foreach ( $products as $p ) {
					printf( '<option value="%d" %s>[%s] %s</option>', (int) $p->ID, selected( (int) $val, $p->ID, false ), esc_html( strtoupper( ttc_post_lang( $p ) ) ), esc_html( $p->post_title ) );
				}
				echo '</select>';
				break;
			case 'teacher':
				$teachers = get_posts(
					array(
						'post_type'      => 'ttc_teacher',
						'post_status'    => 'publish',
						'posts_per_page' => 100,
						'orderby'        => 'title',
						'order'          => 'ASC',
						'ttc_lang'       => false,
					)
				);
				echo '<select id="' . $id . '" name="' . esc_attr( $key ) . '"><option value="">' . esc_html__( '— None —', 'ttc' ) . '</option>'; // phpcs:ignore
				foreach ( $teachers as $t ) {
					printf( '<option value="%d" %s>[%s] %s</option>', (int) $t->ID, selected( (int) $val, $t->ID, false ), esc_html( strtoupper( ttc_post_lang( $t ) ) ), esc_html( $t->post_title ) );
				}
				echo '</select>';
				break;
			case 'url':
				echo '<input type="url" class="regular-text" id="' . $id . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">'; // phpcs:ignore
				break;
			default:
				echo '<input type="text" class="regular-text" id="' . $id . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">'; // phpcs:ignore
		}
		if ( ! empty( $f['help'] ) ) {
			echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		if ( ! isset( $_POST['ttc_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ttc_meta_nonce'] ) ), 'ttc_meta_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$fields = ttc_meta_fields();
		if ( empty( $fields[ $post->post_type ] ) ) {
			return;
		}
		foreach ( $fields[ $post->post_type ] as $key => $f ) {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			switch ( $f['type'] ) {
				case 'textarea':
					$val = sanitize_textarea_field( $raw );
					break;
				case 'checkbox':
					$val = $raw ? '1' : '';
					break;
				case 'url':
					$val = esc_url_raw( $raw );
					break;
				case 'product':
				case 'teacher':
					$val = $raw ? (string) absint( $raw ) : '';
					break;
				case 'select':
					$val = array_key_exists( $raw, $f['options'] ) ? $raw : '';
					break;
				default:
					$val = sanitize_text_field( $raw );
			}
			if ( '' === $val ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $val );
			}
		}
	},
	10,
	2
);
