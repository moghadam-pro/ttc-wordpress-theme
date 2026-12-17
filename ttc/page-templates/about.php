<?php
/**
 * Template Name: About TTC
 *
 * @package TTC
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="site-main">
		<section class="about-hero">
			<div class="container about-hero__inner">
				<div>
					<?php ttc_breadcrumbs(); ?>
					<h1 class="page-hero__title"><?php the_title(); ?></h1>
					<p class="page-hero__lead"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : ttc_text( 'hero_text' ) ); ?></p>
				</div>
				<div class="about-hero__media">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'ttc-card' );
					} else {
						echo '<img src="' . esc_url( TTC_URI . '/assets/images/about.svg' ) . '" alt="" width="560" height="380">';
					}
					?>
				</div>
			</div>
		</section>
		<div class="container section">
			<div class="entry-content about-content"><?php the_content(); ?></div>
		</div>
		<section class="section">
			<div class="container">
				<div class="banner">
					<div class="banner__text">
						<h2 class="banner__title"><?php esc_html_e( 'Contact and collaboration', 'ttc' ); ?></h2>
						<p><?php esc_html_e( 'Teachers and learners are welcome to get in touch with us.', 'ttc' ); ?></p>
						<a class="btn btn--primary" href="<?php echo esc_url( ttc_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact TTC', 'ttc' ); ?> <span aria-hidden="true"><?php echo esc_html( ttc_arrow() ); ?></span></a>
					</div>
					<div class="banner__media"><img src="<?php echo esc_url( TTC_URI . '/assets/images/community.svg' ); ?>" alt="" width="480" height="320" loading="lazy"></div>
				</div>
			</div>
		</section>
	</main>
	<?php
endwhile;
get_footer();
