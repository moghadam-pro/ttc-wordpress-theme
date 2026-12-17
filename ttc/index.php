<?php
/**
 * Fallback template.
 *
 * @package TTC
 */

get_header();
?>
<main id="main" class="site-main">
	<?php
	if ( is_home() ) {
		ttc_page_hero( __( 'Learning Hub', 'ttc' ), __( 'Short articles and infographics for better learning.', 'ttc' ) );
	} elseif ( is_search() ) {
		/* translators: %s: search query */
		ttc_page_hero( sprintf( __( 'Search results for “%s”', 'ttc' ), get_search_query() ) );
	} else {
		ttc_page_hero( wp_strip_all_tags( get_the_archive_title() ), wp_strip_all_tags( get_the_archive_description() ) );
	}
	?>
	<section class="section">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="grid grid--3">
					<?php
					while ( have_posts() ) :
						the_post();
						$ttc_part = 'ttc_course' === get_post_type() ? 'course/card' : ( 'ttc_teacher' === get_post_type() ? 'teacher/card' : 'post/card' );
						get_template_part( 'template-parts/' . $ttc_part );
					endwhile;
					?>
				</div>
				<?php ttc_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/global/none' ); ?>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
