<?php
/**
 * Appearance → TTC Setup: creates the theme pages in both languages and links them.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/** Pages created by the wizard. */
function ttc_setup_pages() {
	return array(
		'hub'     => array(
			'template' => 'page-templates/learning-hub.php',
			'en'       => array( 'Learning Hub', 'learning-hub', '' ),
			'fa'       => array( 'مرکز یادگیری', 'learning-hub-fa', '' ),
		),
		'about'   => array(
			'template' => 'page-templates/about.php',
			'en'       => array( 'About TTC', 'about', ttc_about_content( 'en' ) ),
			'fa'       => array( 'درباره TTC', 'about-fa', ttc_about_content( 'fa' ) ),
		),
		'contact' => array(
			'template' => 'page-templates/contact.php',
			'en'       => array( 'Contact TTC', 'contact', '' ),
			'fa'       => array( 'تماس با TTC', 'contact-fa', '' ),
		),
		'shop'    => array(
			'template' => 'page-templates/shop-landing.php',
			'en'       => array( 'Educational Shop', 'educational-shop', '' ),
			'fa'       => array( 'فروشگاه آموزشی', 'educational-shop-fa', '' ),
		),
	);
}

/**
 * Starter content for the About page: the eight approved sections.
 *
 * @param string $lang Language.
 */
function ttc_about_content( $lang ) {
	$sections = array(
		'en' => array(
			'Who we are?'               => 'TTC — The Teachers Club — is an English education hub founded by an English teacher with an MA in English and international teaching certificates.',
			'Our mission'               => 'Quality English education for everyone, online and accessible.',
			'Our vision'                => 'Better English. A Brighter Future.',
			'Our core values'           => 'Quality education for all · Professional collaboration · A growing learning community.',
			'What we offer'             => 'General English courses (A1–B2), School English courses (Grade 7–12), educational products and learning tips.',
			'Who we serve'              => 'Adult learners, school students and English teachers.',
			'Our approach'              => 'Learn · Teach · Grow Together.',
			'Contact and collaboration' => 'Teachers and learners are welcome to get in touch with us.',
		),
		'fa' => array(
			'ما که هستیم؟'          => 'TTC، باشگاه معلمان، مرکز آموزش زبان انگلیسی است که توسط یک مدرس زبان انگلیسی با مدرک کارشناسی ارشد و مدارک بین‌المللی تدریس بنیان‌گذاری شده است.',
			'مأموریت ما'            => 'آموزش باکیفیت زبان انگلیسی برای همه، به‌صورت آنلاین و در دسترس.',
			'چشم‌انداز ما'          => 'انگلیسی بهتر، آینده‌ای روشن‌تر.',
			'ارزش‌های ما'           => 'آموزش باکیفیت برای همه · همکاری حرفه‌ای · جامعه یادگیری رو به رشد.',
			'چه چیزی ارائه می‌دهیم' => 'دوره‌های زبان عمومی (A1 تا B2)، زبان مدرسه (پایه هفتم تا دوازدهم)، محصولات آموزشی و نکته‌های یادگیری.',
			'به چه کسانی خدمت می‌کنیم' => 'یادگیرنده‌های بزرگسال، دانش‌آموزان و معلم‌های زبان انگلیسی.',
			'رویکرد ما'             => 'یاد بگیر · یاد بده · با هم رشد کنیم.',
			'تماس و همکاری'         => 'معلم‌ها و یادگیرنده‌ها می‌توانند با ما در ارتباط باشند.',
		),
	);
	$html = '';
	foreach ( $sections[ $lang ] as $title => $text ) {
		$html .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $title ) . "</h2>\n<!-- /wp:heading -->\n\n";
		$html .= "<!-- wp:paragraph -->\n<p>" . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	return $html;
}

/** Create missing pages; returns a log of what happened. */
function ttc_run_setup() {
	ttc_seed_terms();
	$log = array();
	foreach ( ttc_setup_pages() as $key => $p ) {
		$ids = array();
		foreach ( array_keys( ttc_languages() ) as $lang ) {
			$existing = ttc_page_by_template( $p['template'], $lang );
			wp_cache_delete( 'tpl_' . $p['template'] . '_' . $lang, 'ttc' );
			if ( $existing ) {
				$ids[ $lang ] = $existing;
				/* translators: %s: page title */
				$log[] = sprintf( __( 'Exists: %s', 'ttc' ), get_the_title( $existing ) );
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $p[ $lang ][0],
					'post_name'    => $p[ $lang ][1],
					'post_content' => $p[ $lang ][2],
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				$log[] = $id->get_error_message();
				continue;
			}
			update_post_meta( $id, '_wp_page_template', $p['template'] );
			update_post_meta( $id, '_ttc_lang', $lang );
			$ids[ $lang ] = $id;
			/* translators: %s: page title */
			$log[] = sprintf( __( 'Created: %s', 'ttc' ), $p[ $lang ][0] );
		}
		if ( isset( $ids['en'], $ids['fa'] ) ) {
			update_post_meta( $ids['en'], '_ttc_translation', $ids['fa'] );
			update_post_meta( $ids['fa'], '_ttc_translation', $ids['en'] );
		}
	}
	flush_rewrite_rules();
	$log = array_merge( $log, ttc_setup_menus() );
	return $log;
}

/**
 * Create the header and footer menus in WordPress (Appearance → Menus) for each language
 * and assign them to the theme locations. Existing assigned menus are kept.
 */
function ttc_setup_menus() {
	$log       = array();
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$fa        = ttc_fa_strings();

	foreach ( array_keys( ttc_languages() ) as $lang ) {
		$t = function ( $en ) use ( $lang, $fa ) {
			return ( 'fa' === $lang && isset( $fa[ $en ] ) ) ? $fa[ $en ] : $en;
		};
		$link = function ( $url ) use ( $lang ) {
			return ttc_convert_url( $url, $lang );
		};
		$page = function ( $template ) use ( $lang ) {
			wp_cache_delete( 'tpl_' . $template . '_' . $lang, 'ttc' );
			return ttc_page_by_template( $template, $lang );
		};

		$items = array(
			'home'     => array( 'custom', $t( 'Home' ), $link( trailingslashit( get_option( 'home' ) ) ) ),
			'courses'  => array( 'custom', $t( 'Courses' ), $link( get_post_type_archive_link( 'ttc_course' ) ) ),
			'teachers' => array( 'custom', $t( 'Find a Teacher' ), $link( get_post_type_archive_link( 'ttc_teacher' ) ) ),
			'shop'     => array( 'page', $t( 'Shop' ), $page( 'page-templates/shop-landing.php' ) ),
			'hub'      => array( 'page', $t( 'Learning Hub' ), $page( 'page-templates/learning-hub.php' ) ),
			'about'    => array( 'page', $t( 'About' ), $page( 'page-templates/about.php' ) ),
			'contact'  => array( 'page', $t( 'Contact' ), $page( 'page-templates/contact.php' ) ),
		);

		$menus = array(
			'primary_' . $lang => array( 'TTC Header (' . strtoupper( $lang ) . ')', array_keys( $items ) ),
			'footer_' . $lang  => array( 'TTC Footer (' . strtoupper( $lang ) . ')', array( 'courses', 'teachers', 'shop', 'hub', 'about', 'contact' ) ),
		);

		foreach ( $menus as $location => $menu ) {
			if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
				/* translators: %s: menu name */
				$log[] = sprintf( __( 'Menu kept: %s', 'ttc' ), wp_get_nav_menu_object( $locations[ $location ] )->name );
				continue;
			}
			$existing = wp_get_nav_menu_object( $menu[0] );
			$menu_id  = $existing ? (int) $existing->term_id : (int) wp_create_nav_menu( $menu[0] );
			if ( ! $menu_id || is_wp_error( $menu_id ) ) {
				continue;
			}
			if ( ! $existing ) {
				$pos = 0;
				foreach ( $menu[1] as $key ) {
					$item = $items[ $key ];
					$args = array(
						'menu-item-title'    => $item[1],
						'menu-item-status'   => 'publish',
						'menu-item-position' => ++$pos,
					);
					if ( 'page' === $item[0] && $item[2] ) {
						$args['menu-item-type']      = 'post_type';
						$args['menu-item-object']    = 'page';
						$args['menu-item-object-id'] = (int) $item[2];
					} else {
						$args['menu-item-type'] = 'custom';
						$args['menu-item-url']  = 'page' === $item[0] ? $link( home_url( '/' ) ) : $item[2];
					}
					wp_update_nav_menu_item( $menu_id, 0, $args );
				}
			}
			$locations[ $location ] = $menu_id;
			/* translators: %s: menu name */
			$log[] = sprintf( __( 'Menu created: %s', 'ttc' ), $menu[0] );
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	return $log;
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'TTC Setup', 'ttc' ), __( 'TTC Setup', 'ttc' ), 'manage_options', 'ttc-setup', 'ttc_setup_screen' );
	}
);

/** Setup screen. */
function ttc_setup_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$log = array();
	if ( isset( $_POST['ttc_setup_run'] ) && check_admin_referer( 'ttc_setup' ) ) {
		$log = ttc_run_setup();
	} elseif ( isset( $_POST['ttc_demo_run'] ) && check_admin_referer( 'ttc_setup' ) ) {
		$log = ttc_import_demo();
	} elseif ( isset( $_POST['ttc_demo_remove'] ) && check_admin_referer( 'ttc_setup' ) ) {
		$log = ttc_remove_demo();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'TTC Setup', 'ttc' ); ?></h1>
		<p><?php esc_html_e( 'Creates the Learning Hub, About, Contact and Educational Shop pages in English and Persian, links each pair as translations, adds the course levels, and builds the header and footer menus (Appearance → Menus) for both languages. Existing pages and menus are kept.', 'ttc' ); ?></p>
		<?php if ( $log ) : ?>
			<div class="notice notice-success"><ul>
				<?php foreach ( $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'ttc_setup' ); ?>
			<p><button class="button button-primary" name="ttc_setup_run" value="1"><?php esc_html_e( 'Create pages, menus and levels', 'ttc' ); ?></button></p>
			<h2><?php esc_html_e( 'Demo content', 'ttc' ); ?></h2>
			<p><?php esc_html_e( 'Adds demo teachers, courses, articles, infographics, products (with WooCommerce) and contact forms (with Form LOOQ) in both languages, with demo images. Replace them with real content later, or remove them all with one click.', 'ttc' ); ?></p>
			<p>
				<button class="button button-primary" name="ttc_demo_run" value="1"><?php esc_html_e( 'Create demo content', 'ttc' ); ?></button>
				<button class="button" name="ttc_demo_remove" value="1" onclick="return confirm('<?php echo esc_js( __( 'Delete all demo content and demo images?', 'ttc' ) ); ?>');"><?php esc_html_e( 'Remove demo content', 'ttc' ); ?></button>
			</p>
		</form>
		<h2><?php esc_html_e( 'Next steps', 'ttc' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'Appearance → Customize → Site Identity: choose the logo.', 'ttc' ); ?></li>
			<li><?php esc_html_e( 'TTC Settings: texts per language, contact form, WhatsApp numbers and social links.', 'ttc' ); ?></li>
			<li><?php esc_html_e( 'Appearance → Menus: edit the TTC Header / Footer menus of each language.', 'ttc' ); ?></li>
			<li><?php esc_html_e( 'Courses / Teachers: add content. Use the Language box to set the language and link translations.', 'ttc' ); ?></li>
		</ol>
	</div>
	<?php
}

/** Nudge after activation. */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ttc_page_by_template( 'page-templates/about.php', 'en' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && 'appearance_page_ttc-setup' === $screen->id ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p>%s <a class="button button-primary" href="%s">%s</a></p></div>',
			esc_html__( 'TTC theme: create the theme pages in both languages.', 'ttc' ),
			esc_url( admin_url( 'themes.php?page=ttc-setup' ) ),
			esc_html__( 'Open TTC Setup', 'ttc' )
		);
	}
);
