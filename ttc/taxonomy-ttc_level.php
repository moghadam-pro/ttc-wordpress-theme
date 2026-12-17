<?php
/**
 * Courses of one level (e.g. Grade 10, B1).
 *
 * @package TTC
 */

get_header();
$ttc_term  = get_queried_object();
$ttc_parts = array_filter( array_map( 'trim', explode( ',', (string) get_term_meta( $ttc_term->term_id, 'ttc_sections', true ) ) ) );
$ttc_lead  = $ttc_term->description ? $ttc_term->description : ( $ttc_parts ? implode( ' – ', array_map( function ( $p ) { return __( $p, 'ttc' ); }, $ttc_parts ) ) : '' ); // phpcs:ignore
$ttc_parent = $ttc_term->parent ? get_term( $ttc_term->parent, 'ttc_level' ) : null;
?>
<main id="main" class="site-main">
	<?php ttc_page_hero( $ttc_term->name, $ttc_lead, $ttc_parent ? $ttc_parent->name : __( 'Courses', 'ttc' ) ); ?>
	<section class="section">
		<div class="container">
			<?php
			$ttc_children = ttc_get_levels( $ttc_term->term_id );
			if ( $ttc_children ) :
				?>
				<ul class="chips">
					<?php foreach ( $ttc_children as $ttc_child ) : ?>
						<li><a class="chip" href="<?php echo esc_url( ttc_convert_url( get_term_link( $ttc_child ), ttc_current_lang() ) ); ?>"><?php echo esc_html( $ttc_child->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( have_posts() ) : ?>
				<div class="grid grid--3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/course/card' );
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
