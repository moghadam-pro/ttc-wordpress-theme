<?php
/**
 * Form LOOQ (FormLook) integration. The contact page shows a Form LOOQ form chosen
 * in TTC Settings; entries are stored by Form LOOQ itself. Nothing breaks without it.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/** Is Form LOOQ active? */
function ttc_has_formlook() {
	return class_exists( '\FormLooq\Form_Repository' ) && shortcode_exists( 'looq_form' );
}

/**
 * Active Form LOOQ forms as [id => title].
 *
 * @return array<int, string>
 */
function ttc_formlook_forms() {
	if ( ! ttc_has_formlook() ) {
		return array();
	}
	$out = array();
	foreach ( \FormLooq\Form_Repository::query( array( 'per_page' => 100 ) ) as $form ) {
		$out[ (int) $form['id'] ] = (string) $form['title'];
	}
	return $out;
}

/**
 * Render the contact form of the current language.
 *
 * @return string HTML, empty when no form is set.
 */
function ttc_contact_form_html() {
	if ( ! ttc_has_formlook() ) {
		return '';
	}
	$id = (int) get_theme_mod( 'contact_form_' . ttc_current_lang(), 0 );
	if ( ! $id ) {
		$id = (int) get_theme_mod( 'contact_form_' . ttc_default_lang(), 0 );
	}
	if ( ! $id ) {
		return '';
	}
	return do_shortcode( sprintf( '[looq_form id="%d" dir="%s"]', $id, ttc_is_rtl() ? 'rtl' : 'ltr' ) );
}

/**
 * Create the demo contact forms (English and Persian) in Form LOOQ.
 *
 * @return array<string, int> lang => form id
 */
function ttc_formlook_create_demo_forms() {
	if ( ! ttc_has_formlook() ) {
		return array();
	}
	$defs = array(
		'en' => array(
			'title'    => 'TTC Contact (EN)',
			'fields'   => array(
				array( 'type' => 'text', 'label' => 'Full name', 'name' => 'full_name', 'required' => true, 'width' => 'half' ),
				array( 'type' => 'email', 'label' => 'Email', 'name' => 'email', 'required' => true, 'width' => 'half' ),
				array( 'type' => 'tel', 'label' => 'Phone / WhatsApp', 'name' => 'phone', 'width' => 'half' ),
				array( 'type' => 'select', 'label' => 'I am a…', 'name' => 'role', 'options' => array( 'Learner', 'Parent', 'Teacher' ), 'required' => true, 'width' => 'half' ),
				array( 'type' => 'textarea', 'label' => 'Message', 'name' => 'message', 'required' => true ),
			),
			'settings' => array(
				'submit_label'    => 'Send message',
				'success_message' => 'Thank you! We will get back to you soon.',
			),
		),
		'fa' => array(
			'title'    => 'TTC Contact (FA)',
			'fields'   => array(
				array( 'type' => 'text', 'label' => 'نام و نام خانوادگی', 'name' => 'full_name', 'required' => true, 'width' => 'half' ),
				array( 'type' => 'email', 'label' => 'ایمیل', 'name' => 'email', 'required' => true, 'width' => 'half' ),
				array( 'type' => 'tel', 'label' => 'تلفن / واتس‌اپ', 'name' => 'phone', 'width' => 'half' ),
				array( 'type' => 'select', 'label' => 'من … هستم', 'name' => 'role', 'options' => array( 'زبان‌آموز', 'والدین', 'معلم' ), 'required' => true, 'width' => 'half' ),
				array( 'type' => 'textarea', 'label' => 'پیام', 'name' => 'message', 'required' => true ),
			),
			'settings' => array(
				'submit_label'    => 'ارسال پیام',
				'success_message' => 'ممنون! به‌زودی با شما تماس می‌گیریم.',
			),
		),
	);
	$ids = array();
	foreach ( $defs as $lang => $def ) {
		$existing = (int) get_theme_mod( 'contact_form_' . $lang, 0 );
		if ( $existing && \FormLooq\Form_Repository::get( $existing ) ) {
			$ids[ $lang ] = $existing;
			continue;
		}
		$id = \FormLooq\Form_Repository::create( $def );
		if ( $id ) {
			set_theme_mod( 'contact_form_' . $lang, $id );
			$ids[ $lang ] = $id;
		}
	}
	return $ids;
}
