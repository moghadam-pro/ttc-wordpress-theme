<?php
/**
 * 404.
 *
 * @package TTC
 */

get_header();
?>
<main id="main" class="site-main">
	<section class="section">
		<div class="container container--narrow not-found">
			<p class="not-found__code"><?php echo esc_html( ttc_num( '404' ) ); ?></p>
			<h1><?php esc_html_e( 'Oops! This page is not here.', 'ttc' ); ?></h1>
			<p><?php esc_html_e( 'The page you are looking for may have moved. Try a search or pick one of these:', 'ttc' ); ?></p>
			<?php get_search_form(); ?>
			<ul class="chips">
				<li><a class="chip" href="<?php echo esc_url( ttc_url( 'courses' ) ); ?>"><?php esc_html_e( 'Courses', 'ttc' ); ?></a></li>
				<li><a class="chip" href="<?php echo esc_url( ttc_url( 'teachers' ) ); ?>"><?php esc_html_e( 'Find a Teacher', 'ttc' ); ?></a></li>
				<li><a class="chip" href="<?php echo esc_url( ttc_url( 'hub' ) ); ?>"><?php esc_html_e( 'Learning Hub', 'ttc' ); ?></a></li>
				<li><a class="chip" href="<?php echo esc_url( ttc_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'ttc' ); ?></a></li>
			</ul>
		</div>
	</section>
</main>
<?php
get_footer();
