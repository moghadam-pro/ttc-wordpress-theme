<?php
/**
 * Admin UI for languages: language box, translation link, list column and filter.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'add_meta_boxes',
	function () {
		foreach ( ttc_translatable_post_types() as $type ) {
			add_meta_box( 'ttc-language', __( 'Language', 'ttc' ), 'ttc_language_meta_box', $type, 'side', 'high' );
		}
	}
);

/**
 * Render the language box.
 *
 * @param WP_Post $post Post.
 */
function ttc_language_meta_box( $post ) {
	wp_nonce_field( 'ttc_language_save', 'ttc_language_nonce' );
	$lang = get_post_meta( $post->ID, '_ttc_lang', true );
	// New post created through "Add translation" link.
	if ( ! $lang && isset( $_GET['ttc_lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$lang = sanitize_key( wp_unslash( $_GET['ttc_lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	$lang        = ttc_is_lang( $lang ) ? $lang : ttc_default_lang();
	$translation = (int) get_post_meta( $post->ID, '_ttc_translation', true );
	if ( ! $translation && isset( $_GET['ttc_from'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$translation = absint( $_GET['ttc_from'] ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	?>
	<p>
		<label for="ttc_lang"><strong><?php esc_html_e( 'Content language', 'ttc' ); ?></strong></label><br>
		<select name="ttc_lang" id="ttc_lang" style="width:100%">
			<?php foreach ( ttc_languages() as $code => $l ) : ?>
				<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $lang, $code ); ?>><?php echo esc_html( $l['name'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="ttc_translation"><strong><?php esc_html_e( 'Translation of this content', 'ttc' ); ?></strong></label><br>
		<select name="ttc_translation" id="ttc_translation" style="width:100%">
			<option value="0"><?php esc_html_e( '— None —', 'ttc' ); ?></option>
			<?php
			$candidates = get_posts(
				array(
					'post_type'      => $post->post_type,
					'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
					'posts_per_page' => 300,
					'post__not_in'   => array( $post->ID ),
					'orderby'        => 'title',
					'order'          => 'ASC',
					'ttc_lang'       => false,
				)
			);
			foreach ( $candidates as $c ) {
				$c_lang = ttc_post_lang( $c );
				printf(
					'<option value="%d" %s>[%s] %s</option>',
					(int) $c->ID,
					selected( $translation, $c->ID, false ),
					esc_html( strtoupper( $c_lang ) ),
					esc_html( $c->post_title ? $c->post_title : '#' . $c->ID )
				);
			}
			?>
		</select>
	</p>
	<?php
	if ( $translation && get_post( $translation ) ) {
		printf( '<p><a href="%s">%s</a></p>', esc_url( get_edit_post_link( $translation ) ), esc_html__( 'Edit the translation →', 'ttc' ) );
	} elseif ( 'auto-draft' !== $post->post_status ) {
		foreach ( ttc_languages() as $code => $l ) {
			if ( $code === $lang ) {
				continue;
			}
			$url = add_query_arg(
				array(
					'post_type' => $post->post_type,
					'ttc_lang'  => $code,
					'ttc_from'  => $post->ID,
				),
				admin_url( 'post-new.php' )
			);
			/* translators: %s: language name */
			printf( '<p><a class="button" href="%s">%s</a></p>', esc_url( $url ), esc_html( sprintf( __( '+ Add %s version', 'ttc' ), $l['name'] ) ) );
		}
	}
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		if ( ! isset( $_POST['ttc_language_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ttc_language_nonce'] ) ), 'ttc_language_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$lang = isset( $_POST['ttc_lang'] ) ? sanitize_key( wp_unslash( $_POST['ttc_lang'] ) ) : '';
		if ( ttc_is_lang( $lang ) ) {
			update_post_meta( $post_id, '_ttc_lang', $lang );
		}

		$old = (int) get_post_meta( $post_id, '_ttc_translation', true );
		$new = isset( $_POST['ttc_translation'] ) ? absint( $_POST['ttc_translation'] ) : 0;
		if ( $new === $post_id ) {
			$new = 0;
		}
		if ( $old && $old !== $new && (int) get_post_meta( $old, '_ttc_translation', true ) === $post_id ) {
			delete_post_meta( $old, '_ttc_translation' );
		}
		if ( $new ) {
			// Unlink whatever the target was linked to, then link both ways.
			$prev = (int) get_post_meta( $new, '_ttc_translation', true );
			if ( $prev && $prev !== $post_id ) {
				delete_post_meta( $prev, '_ttc_translation' );
			}
			update_post_meta( $post_id, '_ttc_translation', $new );
			update_post_meta( $new, '_ttc_translation', $post_id );
		} else {
			delete_post_meta( $post_id, '_ttc_translation' );
		}
	},
	10,
	2
);

/* List table: language column and filter. */
add_action(
	'admin_init',
	function () {
		foreach ( ttc_translatable_post_types() as $type ) {
			add_filter(
				"manage_{$type}_posts_columns",
				function ( $cols ) {
					$cols['ttc_lang'] = __( 'Lang', 'ttc' );
					return $cols;
				}
			);
			add_action(
				"manage_{$type}_posts_custom_column",
				function ( $col, $post_id ) {
					if ( 'ttc_lang' !== $col ) {
						return;
					}
					echo esc_html( strtoupper( ttc_post_lang( $post_id ) ) );
					if ( get_post_meta( $post_id, '_ttc_translation', true ) ) {
						echo ' ⇄';
					}
				},
				10,
				2
			);
		}
	}
);

add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( ! in_array( $post_type, ttc_translatable_post_types(), true ) ) {
			return;
		}
		$current = isset( $_GET['ttc_admin_lang'] ) ? sanitize_key( wp_unslash( $_GET['ttc_admin_lang'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="ttc_admin_lang"><option value="">' . esc_html__( 'All languages', 'ttc' ) . '</option>';
		foreach ( ttc_languages() as $code => $l ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $code ), selected( $current, $code, false ), esc_html( $l['name'] ) );
		}
		echo '</select>';
	}
);

add_action(
	'pre_get_posts',
	function ( WP_Query $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || empty( $_GET['ttc_admin_lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$lang = sanitize_key( wp_unslash( $_GET['ttc_admin_lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( ttc_is_lang( $lang ) ) {
			$q->set( 'meta_query', array( ttc_lang_meta_query( $lang ) ) );
		}
	}
);

/* Persian name for terms (course levels, categories, product categories). */
function ttc_term_fa_name_field( $term = null ) {
	$value = $term instanceof WP_Term ? get_term_meta( $term->term_id, 'ttc_name_fa', true ) : '';
	wp_nonce_field( 'ttc_term_save', 'ttc_term_nonce' );
	if ( $term instanceof WP_Term ) {
		echo '<tr class="form-field"><th scope="row"><label for="ttc_name_fa">' . esc_html__( 'Persian name', 'ttc' ) . '</label></th><td>';
		echo '<input type="text" dir="rtl" name="ttc_name_fa" id="ttc_name_fa" value="' . esc_attr( $value ) . '"></td></tr>';
	} else {
		echo '<div class="form-field"><label for="ttc_name_fa">' . esc_html__( 'Persian name', 'ttc' ) . '</label>';
		echo '<input type="text" dir="rtl" name="ttc_name_fa" id="ttc_name_fa" value=""></div>';
	}
}

function ttc_term_fa_name_save( $term_id ) {
	if ( ! isset( $_POST['ttc_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ttc_term_nonce'] ) ), 'ttc_term_save' ) ) {
		return;
	}
	if ( isset( $_POST['ttc_name_fa'] ) ) {
		update_term_meta( $term_id, 'ttc_name_fa', sanitize_text_field( wp_unslash( $_POST['ttc_name_fa'] ) ) );
	}
}

add_action(
	'init',
	function () {
		foreach ( array( 'ttc_level', 'category', 'post_tag', 'ttc_tip_type', 'product_cat' ) as $tax ) {
			add_action( "{$tax}_add_form_fields", 'ttc_term_fa_name_field' );
			add_action( "{$tax}_edit_form_fields", 'ttc_term_fa_name_field' );
			add_action( "created_{$tax}", 'ttc_term_fa_name_save' );
			add_action( "edited_{$tax}", 'ttc_term_fa_name_save' );
		}
	},
	20
);

/** Show the Persian term name on Persian pages. */
add_filter(
	'get_term',
	function ( $term ) {
		if ( is_admin() || ! $term instanceof WP_Term || 'fa' !== ttc_current_lang() ) {
			return $term;
		}
		$fa = get_term_meta( $term->term_id, 'ttc_name_fa', true );
		if ( $fa ) {
			$term->name = $fa;
		}
		return $term;
	}
);
