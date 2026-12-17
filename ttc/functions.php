<?php
/**
 * TTC theme bootstrap.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

define( 'TTC_VERSION', '2.0.0' );
define( 'TTC_DIR', get_template_directory() );
define( 'TTC_URI', get_template_directory_uri() );

$ttc_includes = array(
	'inc/helpers.php',
	'inc/icons.php',
	'inc/i18n/languages.php',
	'inc/i18n/strings.php',
	'inc/i18n/admin.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/post-types.php',
	'inc/meta-boxes.php',
	'inc/customizer.php',
	'inc/template-tags.php',
	'inc/schema.php',
	'inc/setup-wizard.php',
	'inc/compat/woocommerce.php',
	'inc/compat/formlook.php',
	'inc/compat/rank-math.php',
	'inc/settings-page.php',
	'inc/demo-content.php',
);

foreach ( $ttc_includes as $ttc_file ) {
	require_once TTC_DIR . '/' . $ttc_file;
}
unset( $ttc_includes, $ttc_file );
