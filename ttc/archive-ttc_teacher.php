<?php
/**
 * Find a Teacher.
 *
 * @package TTC
 */

get_header();
?>
<main id="main" class="site-main">
	<?php ttc_page_hero( __( 'Find a Teacher', 'ttc' ), __( 'Certified English teachers for every level — online.', 'ttc' ), __( 'Teachers', 'ttc' ) ); ?>
	<section class="section">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="grid grid--4">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/teacher/card' );
					endwhile;
					?>
				</div>
				<?php ttc_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/global/none' ); ?>
			<?php endif; ?>
		</div>
	</section>
	<section class="section">
		<div class="container">
			<div class="banner">
				<div class="banner__text">
					<h2 class="banner__title"><?php echo esc_html( ttc_text( 'join_title' ) ); ?></h2>
					<p><?php echo esc_html( ttc_text( 'join_text' ) ); ?></p>
					<?php $ttc_join_url = ttc_whatsapp_url( ttc_opt( 'whatsapp_teachers' ) ); ?>
					<a class="btn btn--primary" href="<?php echo esc_url( $ttc_join_url ? $ttc_join_url : ttc_url( 'contact' ) ); ?>"><?php echo esc_html( ttc_text( 'join_cta' ) ); ?> <span aria-hidden="true"><?php echo esc_html( ttc_arrow() ); ?></span></a>
				</div>
				<div class="banner__media"><img src="<?php echo esc_url( TTC_URI . '/assets/images/community.svg' ); ?>" alt="" width="480" height="320" loading="lazy"></div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
