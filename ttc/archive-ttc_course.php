<?php
/**
 * Courses: two groups (General English / School English) with their levels, then all courses.
 *
 * @package TTC
 */

get_header();
?>
<main id="main" class="site-main">
	<?php ttc_page_hero( __( 'Our Courses', 'ttc' ), __( 'Find the right course for your level.', 'ttc' ), __( 'Courses', 'ttc' ) ); ?>

	<section class="section">
		<div class="container">
			<div class="level-groups">
				<?php foreach ( ttc_get_levels( 0 ) as $ttc_group ) : ?>
					<div class="level-group">
						<h2 class="level-group__title"><?php echo esc_html( $ttc_group->name ); ?></h2>
						<ul class="level-list">
							<?php foreach ( ttc_get_levels( $ttc_group->term_id ) as $ttc_level ) : ?>
								<?php
								$ttc_parts = array_filter( array_map( 'trim', explode( ',', (string) get_term_meta( $ttc_level->term_id, 'ttc_sections', true ) ) ) );
								$ttc_parts = array_map(
									function ( $p ) {
										return __( $p, 'ttc' ); // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
									},
									$ttc_parts
								);
								?>
								<li>
									<a class="level-list__item" href="<?php echo esc_url( ttc_convert_url( get_term_link( $ttc_level ), ttc_current_lang() ) ); ?>">
										<span class="level-list__name"><?php echo esc_html( $ttc_level->name ); ?></span>
										<?php if ( $ttc_parts ) : ?>
											<span class="level-list__parts"><?php echo esc_html( implode( ' – ', $ttc_parts ) ); ?></span>
										<?php endif; ?>
										<span class="level-list__arrow" aria-hidden="true"><?php echo esc_html( ttc_arrow() ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section--tint">
		<div class="container">
			<?php ttc_section_head( __( 'All courses', 'ttc' ) ); ?>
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
