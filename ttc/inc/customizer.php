<?php
/**
 * Customizer: home page texts (per language), contact details and social links.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/**
 * Translatable options with their default values per language.
 * Defaults come from the approved content (docs/CONTENT.md).
 */
function ttc_text_defaults() {
	return array(
		'topbar_text'      => array(
			'label' => __( 'Top bar message', 'ttc' ),
			'en'    => 'Better English. A Brighter Future.',
			'fa'    => 'انگلیسی بهتر، آینده‌ای روشن‌تر.',
		),
		'hero_kicker'      => array(
			'label' => __( 'Hero: small title', 'ttc' ),
			'en'    => 'The Teachers Club',
			'fa'    => 'باشگاه معلمان TTC',
		),
		'hero_title'       => array(
			'label' => __( 'Hero: title', 'ttc' ),
			'en'    => 'Learn English with TTC',
			'fa'    => 'انگلیسی را با TTC یاد بگیر',
		),
		'hero_text'        => array(
			'label' => __( 'Hero: text', 'ttc' ),
			'type'  => 'textarea',
			'en'    => 'Your One-Stop Hub for English Education. Learn · Teach · Grow Together.',
			'fa'    => 'مرجع جامع آموزش زبان انگلیسی. یاد بگیر · یاد بده · با هم رشد کنیم.',
		),
		'hero_note'        => array(
			'label' => __( 'Hero: floating note', 'ttc' ),
			'en'    => 'Better English. A Brighter Future.',
			'fa'    => 'انگلیسی بهتر، آینده روشن‌تر.',
		),
		'hero_cta'         => array(
			'label' => __( 'Hero: main button', 'ttc' ),
			'en'    => 'Explore Our Courses',
			'fa'    => 'مشاهده دوره‌ها',
		),
		'hero_cta2'        => array(
			'label' => __( 'Hero: second button', 'ttc' ),
			'en'    => 'Find a Teacher',
			'fa'    => 'پیدا کردن معلم',
		),
		'courses_title'    => array(
			'label' => __( 'Home: courses title', 'ttc' ),
			'en'    => 'Featured Courses',
			'fa'    => 'دوره‌های منتخب',
		),
		'courses_text'     => array(
			'label' => __( 'Home: courses text', 'ttc' ),
			'en'    => 'Find the right course for your level.',
			'fa'    => 'دوره مناسب سطح خودت را پیدا کن.',
		),
		'teachers_title'   => array(
			'label' => __( 'Home: teachers title', 'ttc' ),
			'en'    => 'Our Teachers',
			'fa'    => 'معلم‌های ما',
		),
		'teachers_text'    => array(
			'label' => __( 'Home: teachers text', 'ttc' ),
			'en'    => 'Experienced, certified and here to help you grow.',
			'fa'    => 'باتجربه، دارای مدرک و همراه تو در مسیر یادگیری.',
		),
		'products_title'   => array(
			'label' => __( 'Home: products title', 'ttc' ),
			'en'    => 'Educational Products',
			'fa'    => 'محصولات آموزشی',
		),
		'products_text'    => array(
			'label' => __( 'Home: products text', 'ttc' ),
			'en'    => 'PDF notes, booklets and video lessons made by our teachers.',
			'fa'    => 'جزوه‌های PDF، کتابچه‌ها و ویدیوهای آموزشی ساخته معلم‌های ما.',
		),
		'articles_title'   => array(
			'label' => __( 'Home: articles title', 'ttc' ),
			'en'    => 'Latest Articles',
			'fa'    => 'آخرین مطالب',
		),
		'articles_text'    => array(
			'label' => __( 'Home: articles text', 'ttc' ),
			'en'    => 'Short articles and infographics for better learning.',
			'fa'    => 'مقاله‌های کوتاه و اینفوگرافیک برای یادگیری بهتر.',
		),
		'join_title'       => array(
			'label' => __( 'Banner: title', 'ttc' ),
			'en'    => 'Join our Teaching Community',
			'fa'    => 'به جامعه معلمان ما بپیوند',
		),
		'join_text'        => array(
			'label' => __( 'Banner: text', 'ttc' ),
			'type'  => 'textarea',
			'en'    => 'Are you an English teacher? Grow with TTC through professional collaboration, shared resources and a growing community.',
			'fa'    => 'معلم زبان انگلیسی هستی؟ با همکاری حرفه‌ای، منابع مشترک و یک جامعه رو به رشد، همراه TTC پیشرفت کن.',
		),
		'join_cta'         => array(
			'label' => __( 'Banner: button', 'ttc' ),
			'en'    => 'Contact Me',
			'fa'    => 'با من در تماس باش',
		),
		'value_1'          => array(
			'label' => __( 'Footer value 1', 'ttc' ),
			'en'    => 'Quality Education for All',
			'fa'    => 'آموزش باکیفیت برای همه',
		),
		'value_2'          => array(
			'label' => __( 'Footer value 2', 'ttc' ),
			'en'    => 'Professional Collaboration',
			'fa'    => 'همکاری حرفه‌ای',
		),
		'value_3'          => array(
			'label' => __( 'Footer value 3', 'ttc' ),
			'en'    => 'A Growing Learning Community',
			'fa'    => 'جامعه یادگیری رو به رشد',
		),
		'footer_about'     => array(
			'label' => __( 'Footer: about text', 'ttc' ),
			'type'  => 'textarea',
			'en'    => 'TTC — The Teachers Club. Your one-stop hub for English education: online courses, expert teachers and learning resources.',
			'fa'    => 'TTC، باشگاه معلمان. مرجع جامع آموزش زبان انگلیسی: دوره‌های آنلاین، معلم‌های متخصص و منابع آموزشی.',
		),
		'footer_cta'       => array(
			'label' => __( 'Footer: closing line', 'ttc' ),
			'en'    => "Let's stay connected!",
			'fa'    => 'در ارتباط بمانیم!',
		),
	);
}

/** Non-translatable options. */
function ttc_option_defaults() {
	return array(
		'whatsapp_learners' => array( __( 'WhatsApp number — learners', 'ttc' ), 'text' ),
		'whatsapp_teachers' => array( __( 'WhatsApp number — teachers', 'ttc' ), 'text' ),
		'email'             => array( __( 'Email', 'ttc' ), 'email' ),
		'phone'             => array( __( 'Phone', 'ttc' ), 'text' ),
		'instagram'         => array( __( 'Instagram URL', 'ttc' ), 'url' ),
		'linkedin'          => array( __( 'LinkedIn URL', 'ttc' ), 'url' ),
		'telegram'          => array( __( 'Telegram URL', 'ttc' ), 'url' ),
		'aparat'            => array( __( 'Aparat channel URL', 'ttc' ), 'url' ),
		'youtube'           => array( __( 'YouTube channel URL', 'ttc' ), 'url' ),
		'hero_image'        => array( __( 'Hero image', 'ttc' ), 'image' ),
		'join_image'        => array( __( 'Banner image', 'ttc' ), 'image' ),
	);
}

/**
 * Get a translatable text in the current language.
 *
 * @param string $key Option key.
 */
function ttc_text( $key ) {
	$lang     = ttc_current_lang();
	$defaults = ttc_text_defaults();
	$default  = isset( $defaults[ $key ][ $lang ] ) ? $defaults[ $key ][ $lang ] : '';
	$value    = get_theme_mod( $key . '_' . $lang, $default );
	return '' === trim( (string) $value ) ? $default : $value;
}

/**
 * Get a plain option.
 *
 * @param string $key Option key.
 */
function ttc_opt( $key ) {
	return get_theme_mod( $key, '' );
}

/** Social links that are filled in. */
function ttc_social_links() {
	$links = array();
	$wa    = ttc_whatsapp_url( ttc_opt( 'whatsapp_learners' ) );
	$map   = array(
		'instagram' => array( 'Instagram', ttc_opt( 'instagram' ) ),
		'whatsapp'  => array( 'WhatsApp', $wa ),
		'linkedin'  => array( 'LinkedIn', ttc_opt( 'linkedin' ) ),
		'telegram'  => array( 'Telegram', ttc_opt( 'telegram' ) ),
		'youtube'   => array( 'YouTube', ttc_opt( 'youtube' ) ),
		'aparat'    => array( 'Aparat', ttc_opt( 'aparat' ) ),
	);
	foreach ( $map as $icon => $item ) {
		if ( $item[1] ) {
			$links[ $icon ] = array(
				'label' => $item[0],
				'url'   => $item[1],
			);
		}
	}
	return $links;
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_panel(
			'ttc',
			array(
				'title'    => __( 'TTC Theme', 'ttc' ),
				'priority' => 30,
			)
		);

		foreach ( ttc_languages() as $code => $l ) {
			$section = 'ttc_texts_' . $code;
			$wp_customize->add_section(
				$section,
				array(
					/* translators: %s: language name */
					'title' => sprintf( __( 'Texts — %s', 'ttc' ), $l['name'] ),
					'panel' => 'ttc',
				)
			);
			foreach ( ttc_text_defaults() as $key => $def ) {
				$id = $key . '_' . $code;
				$wp_customize->add_setting(
					$id,
					array(
						'default'           => $def[ $code ],
						'sanitize_callback' => ( isset( $def['type'] ) && 'textarea' === $def['type'] ) ? 'sanitize_textarea_field' : 'sanitize_text_field',
						'transport'         => 'refresh',
					)
				);
				$wp_customize->add_control(
					$id,
					array(
						'label'       => $def['label'],
						'section'     => $section,
						'type'        => isset( $def['type'] ) ? $def['type'] : 'text',
						'input_attrs' => array( 'dir' => $l['dir'] ),
					)
				);
			}
		}

		$wp_customize->add_section(
			'ttc_contact',
			array(
				'title' => __( 'Contact, social & media', 'ttc' ),
				'panel' => 'ttc',
			)
		);
		foreach ( ttc_option_defaults() as $key => $def ) {
			$sanitize = array(
				'url'   => 'esc_url_raw',
				'email' => 'sanitize_email',
				'image' => 'absint',
				'text'  => 'sanitize_text_field',
			);
			$wp_customize->add_setting(
				$key,
				array(
					'default'           => '',
					'sanitize_callback' => $sanitize[ $def[1] ],
				)
			);
			if ( 'image' === $def[1] ) {
				$wp_customize->add_control(
					new WP_Customize_Media_Control(
						$wp_customize,
						$key,
						array(
							'label'     => $def[0],
							'section'   => 'ttc_contact',
							'mime_type' => 'image',
						)
					)
				);
			} else {
				$wp_customize->add_control(
					$key,
					array(
						'label'   => $def[0],
						'section' => 'ttc_contact',
						'type'    => 'email' === $def[1] ? 'email' : ( 'url' === $def[1] ? 'url' : 'text' ),
					)
				);
			}
		}
	}
);
