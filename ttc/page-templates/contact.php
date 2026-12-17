<?php
/**
 * Template Name: Contact TTC
 *
 * @package TTC
 */

get_header();
while ( have_posts() ) :
	the_post();
	$ttc_wa_t = ttc_whatsapp_url( ttc_opt( 'whatsapp_teachers' ) );
	$ttc_wa_l = ttc_whatsapp_url( ttc_opt( 'whatsapp_learners' ) );
	?>
	<main id="main" class="site-main">
		<?php ttc_page_hero( get_the_title(), __( 'Get in touch with us', 'ttc' ) ); ?>
		<section class="section">
			<div class="container">
				<div class="grid grid--2 contact-cards">
					<div class="contact-card">
						<span class="contact-card__icon"><?php ttc_the_icon( 'users', 44 ); ?></span>
						<h2><?php esc_html_e( 'For Teachers', 'ttc' ); ?></h2>
						<p><?php esc_html_e( 'Join our teaching community, collaborate or share resources.', 'ttc' ); ?></p>
						<?php if ( $ttc_wa_t ) : ?>
							<a class="btn btn--whatsapp btn--large" href="<?php echo esc_url( $ttc_wa_t ); ?>" target="_blank" rel="noopener"><?php ttc_the_icon( 'whatsapp', 22 ); ?> WhatsApp</a>
						<?php endif; ?>
					</div>
					<div class="contact-card">
						<span class="contact-card__icon"><?php ttc_the_icon( 'cap', 44 ); ?></span>
						<h2><?php esc_html_e( 'For Learners', 'ttc' ); ?></h2>
						<p><?php esc_html_e( 'Questions about courses, levels or enrollment? We are happy to help.', 'ttc' ); ?></p>
						<?php if ( $ttc_wa_l ) : ?>
							<a class="btn btn--whatsapp btn--large" href="<?php echo esc_url( $ttc_wa_l ); ?>" target="_blank" rel="noopener"><?php ttc_the_icon( 'whatsapp', 22 ); ?> WhatsApp</a>
						<?php endif; ?>
					</div>
				</div>

				<?php $ttc_form = ttc_contact_form_html(); ?>
				<?php if ( $ttc_form || trim( get_the_content() ) ) : ?>
					<div class="contact-form">
						<div class="contact-form__intro">
							<h2><?php esc_html_e( 'Send us a message', 'ttc' ); ?></h2>
							<p><?php esc_html_e( 'Fill in the form and we will get back to you as soon as possible.', 'ttc' ); ?></p>
							<?php if ( trim( get_the_content() ) ) : ?>
								<div class="entry-content"><?php the_content(); ?></div>
							<?php endif; ?>
						</div>
						<?php if ( $ttc_form ) : ?>
							<div class="contact-form__box"><?php echo $ttc_form; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered by Form LOOQ. ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="contact-extra">
					<?php if ( ttc_opt( 'email' ) ) : ?>
						<a href="mailto:<?php echo esc_attr( antispambot( ttc_opt( 'email' ) ) ); ?>"><?php ttc_the_icon( 'mail', 20 ); ?> <?php echo esc_html( antispambot( ttc_opt( 'email' ) ) ); ?></a>
					<?php endif; ?>
					<?php if ( ttc_opt( 'phone' ) ) : ?>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', ttc_opt( 'phone' ) ) ); ?>" dir="ltr"><?php ttc_the_icon( 'phone', 20 ); ?> <?php echo esc_html( ttc_num( ttc_opt( 'phone' ) ) ); ?></a>
					<?php endif; ?>
					<div class="contact-extra__follow"><span><?php esc_html_e( 'Follow Us', 'ttc' ); ?></span><?php ttc_social( 'social--large' ); ?></div>
				</div>
			</div>
		</section>
	</main>
	<?php
endwhile;
get_footer();
