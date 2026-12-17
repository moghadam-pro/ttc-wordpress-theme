<?php
/**
 * Single teacher.
 *
 * @package TTC
 */

get_header();

while ( have_posts() ) :
	the_post();
	$ttc_id    = get_the_ID();
	$ttc_role  = get_post_meta( $ttc_id, '_ttc_role', true );
	$ttc_specs = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $ttc_id, '_ttc_specialties', true ) ) ) );
	$ttc_certs = array_filter( array_map( 'trim', preg_split( '/\r?\n/', (string) get_post_meta( $ttc_id, '_ttc_certificates', true ) ) ) );
	?>
	<main id="main" class="site-main">
		<div class="container section">
			<?php ttc_breadcrumbs(); ?>
			<div class="profile">
				<div class="profile__media">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'ttc-portrait' );
					} else {
						echo '<span class="card__placeholder">' . ttc_icon( 'teacher', 80 ) . '</span>'; // phpcs:ignore
					}
					?>
				</div>
				<div class="profile__body">
					<h1 class="profile__name"><?php the_title(); ?></h1>
					<?php if ( $ttc_role ) : ?>
						<p class="profile__role"><?php echo esc_html( $ttc_role ); ?></p>
					<?php endif; ?>
					<?php if ( $ttc_specs ) : ?>
						<ul class="chips">
							<?php foreach ( $ttc_specs as $ttc_s ) : ?>
								<li><span class="chip"><?php echo esc_html( $ttc_s ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<div class="entry-content"><?php the_content(); ?></div>
					<?php if ( $ttc_certs ) : ?>
						<h2 class="profile__subtitle"><?php esc_html_e( 'Certificates', 'ttc' ); ?></h2>
						<ul class="check-list">
							<?php foreach ( $ttc_certs as $ttc_c ) : ?>
								<li><?php ttc_the_icon( 'check', 18 ); ?> <?php echo esc_html( $ttc_c ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<p><a class="btn btn--primary btn--large" href="<?php echo esc_url( ttc_teacher_contact_url( $ttc_id ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Contact Me', 'ttc' ); ?> <span aria-hidden="true"><?php echo esc_html( ttc_arrow() ); ?></span></a></p>
				</div>
			</div>
		</div>

		<?php
		$ttc_ids     = array_filter( array( $ttc_id, (int) get_post_meta( $ttc_id, '_ttc_translation', true ) ) );
		$ttc_courses = get_posts(
			array(
				'post_type'        => 'ttc_course',
				'posts_per_page'   => 6,
				'suppress_filters' => false,
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => '_ttc_teacher_id',
						'value'   => array_map( 'strval', $ttc_ids ),
						'compare' => 'IN',
					),
				),
			)
		);
		if ( $ttc_courses ) :
			?>
			<section class="section section--tint">
				<div class="container">
					<?php ttc_section_head( __( 'Courses by this teacher', 'ttc' ) ); ?>
					<div class="grid grid--3">
						<?php
						foreach ( $ttc_courses as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
							setup_postdata( $post );
							get_template_part( 'template-parts/course/card' );
						endforeach;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
