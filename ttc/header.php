<?php
/**
 * Header.
 *
 * @package TTC
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#E6BE1F">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'ttc' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<p class="topbar__msg"><?php echo esc_html( ttc_text( 'topbar_text' ) ); ?></p>
		<div class="topbar__end">
			<?php if ( ttc_opt( 'email' ) ) : ?>
				<a class="topbar__link" href="mailto:<?php echo esc_attr( antispambot( ttc_opt( 'email' ) ) ); ?>"><?php ttc_the_icon( 'mail', 16 ); ?><span><?php echo esc_html( antispambot( ttc_opt( 'email' ) ) ); ?></span></a>
			<?php endif; ?>
			<?php if ( ttc_opt( 'whatsapp_learners' ) ) : ?>
				<a class="topbar__link" href="<?php echo esc_url( ttc_whatsapp_url( ttc_opt( 'whatsapp_learners' ) ) ); ?>" target="_blank" rel="noopener"><?php ttc_the_icon( 'whatsapp', 16 ); ?><span dir="ltr"><?php echo esc_html( ttc_num( ttc_opt( 'whatsapp_learners' ) ) ); ?></span></a>
			<?php endif; ?>
			<?php ttc_social( 'social--small' ); ?>
		</div>
	</div>
</div>

<header class="site-header" id="site-header">
	<div class="container site-header__inner">
		<div class="site-header__brand"><?php ttc_logo(); ?></div>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Main menu', 'ttc' ); ?>">
			<?php ttc_nav( 'primary', 'menu primary-menu' ); ?>
		</nav>

		<div class="site-header__actions">
			<?php ttc_lang_switcher(); ?>
			<button class="icon-btn search-toggle" type="button" aria-controls="search-panel" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'ttc' ); ?>"><?php ttc_the_icon( 'search', 22 ); ?></button>
			<?php ttc_header_cart(); ?>
			<button class="icon-btn nav-toggle" type="button" aria-controls="mobile-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'ttc' ); ?>">
				<span class="nav-toggle__open"><?php ttc_the_icon( 'menu', 24 ); ?></span>
				<span class="nav-toggle__close"><?php ttc_the_icon( 'close', 24 ); ?></span>
			</button>
		</div>
	</div>

	<div class="search-panel" id="search-panel" hidden>
		<div class="container"><?php get_search_form(); ?></div>
	</div>

	<div class="mobile-nav" id="mobile-nav" hidden>
		<div class="container">
			<?php ttc_nav( 'primary', 'menu mobile-menu' ); ?>
			<div class="mobile-nav__foot">
				<?php ttc_lang_switcher( 'lang-switch--large' ); ?>
				<?php ttc_social(); ?>
			</div>
		</div>
	</div>
</header>
