<?php
/**
 * Template Name: Full width
 *
 * @package TTC
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="site-main">
		<div class="entry-content entry-content--full"><?php the_content(); ?></div>
	</main>
	<?php
endwhile;
get_footer();
