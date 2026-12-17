<?php
/**
 * Page.
 *
 * @package TTC
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="site-main">
		<?php ttc_page_hero( get_the_title(), has_excerpt() ? get_the_excerpt() : '' ); ?>
		<div class="container section">
			<div class="entry-content entry-content--narrow">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
	</main>
	<?php
endwhile;
get_footer();
