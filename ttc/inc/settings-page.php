<?php
/**
 * TTC Settings: one admin page for all global theme options.
 *
 * Values are stored as theme mods, so the Customizer and this page edit the same data.
 * Site title, tagline, logo and site icon stay in WordPress' own settings.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/** Home sections that can be switched off. */
function ttc_home_sections() {
	return array(
		'courses'  => __( 'Featured courses', 'ttc' ),
		'teachers' => __( 'Our teachers', 'ttc' ),
		'products' => __( 'Educational products', 'ttc' ),
		'banner'   => __( 'Teaching community banner', 'ttc' ),
		'articles' => __( 'Latest articles', 'ttc' ),
	);
}

/** Is a home section enabled? */
function ttc_section_on( $key ) {
	return (bool) get_theme_mod( 'home_show_' . $key, true );
}

add_action(
	'admin_menu',
	function () {
		add_menu_page( __( 'TTC Settings', 'ttc' ), __( 'TTC Settings', 'ttc' ), 'manage_options', 'ttc-settings', 'ttc_settings_screen', 'dashicons-admin-customizer', 59 );
		add_submenu_page( 'ttc-settings', __( 'TTC Settings', 'ttc' ), __( 'Settings', 'ttc' ), 'manage_options', 'ttc-settings', 'ttc_settings_screen' );
		add_submenu_page( 'ttc-settings', __( 'TTC Setup', 'ttc' ), __( 'Setup & demo', 'ttc' ), 'manage_options', 'themes.php?page=ttc-setup' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'toplevel_page_ttc-settings' === $hook ) {
			wp_enqueue_media();
		}
	}
);

/** Save handler. */
function ttc_settings_save( $tab ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	check_admin_referer( 'ttc_settings_' . $tab );
	$post = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	if ( 'general' === $tab ) {
		foreach ( ttc_option_defaults() as $key => $def ) {
			if ( ! isset( $post[ $key ] ) ) {
				continue;
			}
			$val = $post[ $key ];
			switch ( $def[1] ) {
				case 'url':
					$val = esc_url_raw( $val );
					break;
				case 'email':
					$val = sanitize_email( $val );
					break;
				case 'image':
					$val = absint( $val );
					break;
				default:
					$val = sanitize_text_field( $val );
			}
			set_theme_mod( $key, $val );
		}
		foreach ( array( 'blogname_fa', 'blogdescription_fa' ) as $key ) {
			if ( isset( $post[ $key ] ) ) {
				set_theme_mod( $key, sanitize_text_field( $post[ $key ] ) );
			}
		}
		foreach ( array_keys( ttc_languages() ) as $lang ) {
			if ( isset( $post[ 'contact_form_' . $lang ] ) ) {
				set_theme_mod( 'contact_form_' . $lang, absint( $post[ 'contact_form_' . $lang ] ) );
			}
		}
	} elseif ( 'home' === $tab ) {
		foreach ( array_keys( ttc_home_sections() ) as $key ) {
			set_theme_mod( 'home_show_' . $key, ! empty( $post[ 'home_show_' . $key ] ) );
		}
	} elseif ( ttc_is_lang( $tab ) ) {
		foreach ( ttc_text_defaults() as $key => $def ) {
			$id = $key . '_' . $tab;
			if ( isset( $post[ $id ] ) ) {
				$is_area = isset( $def['type'] ) && 'textarea' === $def['type'];
				set_theme_mod( $id, $is_area ? sanitize_textarea_field( $post[ $id ] ) : sanitize_text_field( $post[ $id ] ) );
			}
		}
	}
	add_settings_error( 'ttc', 'saved', __( 'Settings saved.', 'ttc' ), 'success' );
}

/** Settings screen. */
function ttc_settings_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$tabs = array( 'general' => __( 'General & contact', 'ttc' ) );
	foreach ( ttc_languages() as $code => $l ) {
		/* translators: %s: language name */
		$tabs[ $code ] = sprintf( __( 'Texts — %s', 'ttc' ), $l['name'] );
	}
	$tabs['home'] = __( 'Home sections', 'ttc' );

	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification
	$tab = isset( $tabs[ $tab ] ) ? $tab : 'general';

	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) { // phpcs:ignore
		ttc_settings_save( $tab );
	}
	?>
	<div class="wrap ttc-settings">
		<h1><?php esc_html_e( 'TTC Settings', 'ttc' ); ?></h1>
		<p>
			<?php esc_html_e( 'Site title, tagline, logo and site icon come from WordPress itself:', 'ttc' ); ?>
			<a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>"><?php esc_html_e( 'Settings → General', 'ttc' ); ?></a> ·
			<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=title_tagline' ) ); ?>"><?php esc_html_e( 'Logo & site icon', 'ttc' ); ?></a> ·
			<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Menus', 'ttc' ); ?></a> ·
			<a href="<?php echo esc_url( admin_url( 'themes.php?page=ttc-setup' ) ); ?>"><?php esc_html_e( 'Setup & demo content', 'ttc' ); ?></a>
		</p>
		<?php settings_errors( 'ttc' ); ?>
		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $key => $label ) : ?>
				<a class="nav-tab<?php echo $key === $tab ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=ttc-settings&tab=' . $key ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<form method="post">
			<?php wp_nonce_field( 'ttc_settings_' . $tab ); ?>
			<table class="form-table" role="presentation"><tbody>
			<?php
			if ( 'general' === $tab ) {
				ttc_settings_row_text( 'blogname_fa', __( 'Site title in Persian (optional)', 'ttc' ), get_theme_mod( 'blogname_fa', '' ), 'rtl', __( 'Shown on Persian pages instead of the site title.', 'ttc' ) );
				ttc_settings_row_text( 'blogdescription_fa', __( 'Tagline in Persian (optional)', 'ttc' ), get_theme_mod( 'blogdescription_fa', '' ), 'rtl' );

				foreach ( ttc_option_defaults() as $key => $def ) {
					if ( 'image' === $def[1] ) {
						$id  = (int) get_theme_mod( $key, 0 );
						$src = $id ? wp_get_attachment_image_url( $id, 'thumbnail' ) : '';
						echo '<tr><th scope="row">' . esc_html( $def[0] ) . '</th><td class="ttc-media">';
						echo '<img src="' . esc_url( $src ) . '" style="max-width:120px;display:' . ( $src ? 'block' : 'none' ) . ';margin-bottom:8px;border-radius:8px">';
						echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $id ? $id : '' ) . '">';
						echo '<button type="button" class="button ttc-media-pick">' . esc_html__( 'Choose image', 'ttc' ) . '</button> ';
						echo '<button type="button" class="button-link ttc-media-clear">' . esc_html__( 'Remove', 'ttc' ) . '</button>';
						echo '</td></tr>';
						continue;
					}
					ttc_settings_row_text( $key, $def[0], get_theme_mod( $key, '' ), 'ltr' );
				}

				$forms = ttc_formlook_forms();
				foreach ( ttc_languages() as $code => $l ) {
					/* translators: %s: language name */
					echo '<tr><th scope="row">' . esc_html( sprintf( __( 'Contact form (%s)', 'ttc' ), $l['name'] ) ) . '</th><td>';
					if ( ! ttc_has_formlook() ) {
						echo '<em>' . esc_html__( 'Install and activate Form LOOQ to choose a contact form.', 'ttc' ) . '</em>';
					} else {
						$cur = (int) get_theme_mod( 'contact_form_' . $code, 0 );
						echo '<select name="contact_form_' . esc_attr( $code ) . '"><option value="0">' . esc_html__( '— None —', 'ttc' ) . '</option>';
						foreach ( $forms as $fid => $title ) {
							printf( '<option value="%d" %s>#%d %s</option>', (int) $fid, selected( $cur, $fid, false ), (int) $fid, esc_html( $title ) );
						}
						echo '</select> <a href="' . esc_url( admin_url( 'admin.php?page=form-looq' ) ) . '">' . esc_html__( 'Form LOOQ forms & entries →', 'ttc' ) . '</a>';
					}
					echo '</td></tr>';
				}
			} elseif ( 'home' === $tab ) {
				foreach ( ttc_home_sections() as $key => $label ) {
					echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td><label><input type="checkbox" name="home_show_' . esc_attr( $key ) . '" value="1" ' . checked( ttc_section_on( $key ), true, false ) . '> ' . esc_html__( 'Show on the home page', 'ttc' ) . '</label></td></tr>';
				}
			} else {
				$langs = ttc_languages();
				foreach ( ttc_text_defaults() as $key => $def ) {
					$id  = $key . '_' . $tab;
					$val = get_theme_mod( $id, $def[ $tab ] );
					if ( isset( $def['type'] ) && 'textarea' === $def['type'] ) {
						echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $def['label'] ) . '</label></th><td><textarea class="large-text" rows="3" dir="' . esc_attr( $langs[ $tab ]['dir'] ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">' . esc_textarea( $val ) . '</textarea></td></tr>';
					} else {
						ttc_settings_row_text( $id, $def['label'], $val, $langs[ $tab ]['dir'] );
					}
				}
			}
			?>
			</tbody></table>
			<?php submit_button(); ?>
		</form>
	</div>
	<script>
	document.addEventListener('click', function (e) {
		var pick = e.target.closest('.ttc-media-pick'), clear = e.target.closest('.ttc-media-clear');
		if (!pick && !clear) { return; }
		var cell = e.target.closest('.ttc-media'), input = cell.querySelector('input'), img = cell.querySelector('img');
		if (clear) { input.value = ''; img.style.display = 'none'; return; }
		var frame = wp.media({ library: { type: 'image' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			input.value = a.id; img.src = (a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url); img.style.display = 'block';
		});
		frame.open();
	});
	</script>
	<?php
}

/** Text input row. */
function ttc_settings_row_text( $name, $label, $value, $dir = 'ltr', $help = '' ) {
	echo '<tr><th scope="row"><label for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label></th><td>';
	echo '<input type="text" class="regular-text" dir="' . esc_attr( $dir ) . '" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
	if ( $help ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
	echo '</td></tr>';
}
