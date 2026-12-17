<?php
/**
 * Footer.
 *
 * @package TTC
 */

?>
<footer class="site-footer">
	<div class="values-strip">
		<div class="container values-strip__inner">
			<div class="value"><?php ttc_the_icon( 'quality', 32 ); ?><span><?php echo esc_html( ttc_text( 'value_1' ) ); ?></span></div>
			<div class="value"><?php ttc_the_icon( 'handshake', 32 ); ?><span><?php echo esc_html( ttc_text( 'value_2' ) ); ?></span></div>
			<div class="value"><?php ttc_the_icon( 'growth', 32 ); ?><span><?php echo esc_html( ttc_text( 'value_3' ) ); ?></span></div>
		</div>
	</div>

	<div class="container site-footer__main">
		<div class="site-footer__about">
			<?php ttc_logo(); ?>
			<p><?php echo esc_html( ttc_text( 'footer_about' ) ); ?></p>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p class="site-footer__slogan"><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>

		<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer menu', 'ttc' ); ?>">
			<h2 class="site-footer__title"><?php esc_html_e( 'Explore', 'ttc' ); ?></h2>
			<?php ttc_nav( 'footer', 'menu footer-menu' ); ?>
		</nav>

		<div class="site-footer__contact">
			<h2 class="site-footer__title"><?php esc_html_e( 'Get in touch', 'ttc' ); ?></h2>
			<ul class="contact-list">
				<?php if ( ttc_opt( 'whatsapp_learners' ) ) : ?>
					<li><a href="<?php echo esc_url( ttc_whatsapp_url( ttc_opt( 'whatsapp_learners' ) ) ); ?>" target="_blank" rel="noopener"><?php ttc_the_icon( 'whatsapp', 18 ); ?> <?php esc_html_e( 'For learners', 'ttc' ); ?></a></li>
				<?php endif; ?>
				<?php if ( ttc_opt( 'whatsapp_teachers' ) ) : ?>
					<li><a href="<?php echo esc_url( ttc_whatsapp_url( ttc_opt( 'whatsapp_teachers' ) ) ); ?>" target="_blank" rel="noopener"><?php ttc_the_icon( 'whatsapp', 18 ); ?> <?php esc_html_e( 'For teachers', 'ttc' ); ?></a></li>
				<?php endif; ?>
				<?php if ( ttc_opt( 'email' ) ) : ?>
					<li><a href="mailto:<?php echo esc_attr( antispambot( ttc_opt( 'email' ) ) ); ?>"><?php ttc_the_icon( 'mail', 18 ); ?> <?php echo esc_html( antispambot( ttc_opt( 'email' ) ) ); ?></a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( ttc_url( 'contact' ) ); ?>"><?php ttc_the_icon( 'arrow', 18 ); ?> <?php esc_html_e( 'Contact page', 'ttc' ); ?></a></li>
			</ul>
		</div>

		<div class="site-footer__follow">
			<h2 class="site-footer__title"><?php esc_html_e( 'Follow Us', 'ttc' ); ?></h2>
			<?php ttc_social( 'social--large' ); ?>
			<p class="site-footer__cta"><?php echo esc_html( ttc_text( 'footer_cta' ) ); ?></p>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div class="container site-footer__bottom-inner">
			<p>© <?php echo esc_html( ttc_num( gmdate( 'Y' ) ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'ttc' ); ?></p>
			<?php ttc_lang_switcher(); ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
