<?php
/**
 * Single course.
 *
 * @package TTC
 */

get_header();

while ( have_posts() ) :
	the_post();
	$ttc_id      = get_the_ID();
	$ttc_levels  = ttc_course_levels( $ttc_id );
	$ttc_parts   = ttc_course_sections( $ttc_id );
	$ttc_action  = ttc_course_action( $ttc_id );
	$ttc_teacher = (int) get_post_meta( $ttc_id, '_ttc_teacher_id', true );
	$ttc_curr    = array_filter( array_map( 'trim', preg_split( '/\r?\n/', (string) get_post_meta( $ttc_id, '_ttc_curriculum', true ) ) ) );
	$ttc_meta    = array(
		array( 'clock', __( 'Duration', 'ttc' ), get_post_meta( $ttc_id, '_ttc_duration', true ) ),
		array( 'calendar', __( 'Sessions', 'ttc' ), ttc_num( get_post_meta( $ttc_id, '_ttc_sessions', true ) ) ),
		array( 'globe', __( 'Format', 'ttc' ), get_post_meta( $ttc_id, '_ttc_format', true ) ),
		array( 'level', __( 'Parts', 'ttc' ), implode( ' · ', $ttc_parts ) ),
	);
	?>
	<main id="main" class="site-main">
		<header class="page-hero page-hero--course">
			<div class="container">
				<?php ttc_breadcrumbs(); ?>
				<?php if ( $ttc_levels ) : ?>
					<div class="badges">
						<?php foreach ( $ttc_levels as $ttc_level ) : ?>
							<a class="badge badge--light" href="<?php echo esc_url( ttc_convert_url( get_term_link( $ttc_level ), ttc_current_lang() ) ); ?>"><?php echo esc_html( $ttc_level->name ); ?></a>
						<?php endforeach; ?>
						<span class="badge badge--status badge--<?php echo esc_attr( $ttc_action['status'] ); ?>"><?php echo esc_html( ttc_status_label( $ttc_action['status'] ) ); ?></span>
					</div>
				<?php endif; ?>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="page-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="container section layout-sidebar">
			<div class="layout-sidebar__main">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="feature-image"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>

				<ul class="facts">
					<?php foreach ( $ttc_meta as $ttc_m ) : ?>
						<?php if ( $ttc_m[2] ) : ?>
							<li class="facts__item"><?php ttc_the_icon( $ttc_m[0], 22 ); ?><span class="facts__label"><?php echo esc_html( $ttc_m[1] ); ?></span><strong><?php echo esc_html( $ttc_m[2] ); ?></strong></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<?php if ( $ttc_curr ) : ?>
					<section class="curriculum">
						<h2><?php esc_html_e( 'Curriculum', 'ttc' ); ?></h2>
						<?php foreach ( $ttc_curr as $ttc_i => $ttc_line ) : ?>
							<?php $ttc_bits = array_map( 'trim', explode( '|', $ttc_line, 2 ) ); ?>
							<details class="accordion"<?php echo 0 === $ttc_i ? ' open' : ''; ?>>
								<summary><span class="accordion__num"><?php echo esc_html( ttc_num( $ttc_i + 1 ) ); ?></span><?php echo esc_html( $ttc_bits[0] ); ?></summary>
								<?php if ( ! empty( $ttc_bits[1] ) ) : ?>
									<div class="accordion__body"><p><?php echo esc_html( $ttc_bits[1] ); ?></p></div>
								<?php endif; ?>
							</details>
						<?php endforeach; ?>
					</section>
				<?php endif; ?>
			</div>

			<aside class="layout-sidebar__aside">
				<div class="buy-box">
					<?php if ( $ttc_action['price'] ) : ?>
						<p class="buy-box__price"><?php echo wp_kses_post( $ttc_action['price'] ); ?></p>
					<?php endif; ?>
					<?php if ( $ttc_action['url'] ) : ?>
						<a class="btn btn--primary btn--block btn--large" href="<?php echo esc_url( $ttc_action['url'] ); ?>"<?php echo $ttc_action['external'] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $ttc_action['label'] ); ?></a>
					<?php else : ?>
						<span class="btn btn--block btn--disabled"><?php echo esc_html( $ttc_action['label'] ); ?></span>
					<?php endif; ?>
					<ul class="buy-box__list">
						<li><?php ttc_the_icon( 'check', 18 ); ?> <?php esc_html_e( 'Live online classes', 'ttc' ); ?></li>
						<li><?php ttc_the_icon( 'check', 18 ); ?> <?php esc_html_e( 'Certified teacher', 'ttc' ); ?></li>
						<li><?php ttc_the_icon( 'check', 18 ); ?> <?php esc_html_e( 'Learning materials included', 'ttc' ); ?></li>
					</ul>
					<?php $ttc_q = ttc_whatsapp_url( ttc_opt( 'whatsapp_learners' ), sprintf( /* translators: %s: course */ __( 'I have a question about: %s', 'ttc' ), get_the_title() ) ); ?>
					<?php if ( $ttc_q ) : ?>
						<a class="buy-box__ask" href="<?php echo esc_url( $ttc_q ); ?>" target="_blank" rel="noopener"><?php ttc_the_icon( 'whatsapp', 18 ); ?> <?php esc_html_e( 'Ask a question', 'ttc' ); ?></a>
					<?php endif; ?>
				</div>

				<?php if ( $ttc_teacher && 'publish' === get_post_status( $ttc_teacher ) ) : ?>
					<?php $ttc_teacher = ttc_get_translation( $ttc_teacher, ttc_current_lang() ) ? ttc_get_translation( $ttc_teacher, ttc_current_lang() ) : $ttc_teacher; ?>
					<a class="mini-teacher" href="<?php echo esc_url( get_permalink( $ttc_teacher ) ); ?>">
						<?php echo get_the_post_thumbnail( $ttc_teacher, 'thumbnail', array( 'class' => 'mini-teacher__img' ) ); ?>
						<span><small><?php esc_html_e( 'Your teacher', 'ttc' ); ?></small><strong><?php echo esc_html( get_the_title( $ttc_teacher ) ); ?></strong></span>
					</a>
				<?php endif; ?>
			</aside>
		</div>

		<?php
		$ttc_related = get_posts(
			array(
				'post_type'        => 'ttc_course',
				'posts_per_page'   => 3,
				'post__not_in'     => array( $ttc_id ),
				'suppress_filters' => false,
				'tax_query'        => $ttc_levels ? array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'ttc_level',
						'terms'    => array_unique( array_merge( wp_list_pluck( $ttc_levels, 'parent' ) ) ),
						'include_children' => true,
					),
				) : array(),
			)
		);
		if ( $ttc_related ) :
			?>
			<section class="section section--tint">
				<div class="container">
					<?php ttc_section_head( __( 'Related courses', 'ttc' ) ); ?>
					<div class="grid grid--3">
						<?php
						foreach ( $ttc_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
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
