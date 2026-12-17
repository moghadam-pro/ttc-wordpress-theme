<?php
/**
 * Home page.
 *
 * @package TTC
 */

get_header();

$ttc_hero_img = (int) ttc_opt( 'hero_image' );
$ttc_join_img = (int) ttc_opt( 'join_image' );
?>
<main id="main" class="site-main home">

	<section class="hero">
		<div class="container hero__inner">
			<div class="hero__text">
				<p class="hero__kicker"><?php echo esc_html( ttc_text( 'hero_kicker' ) ); ?></p>
				<h1 class="hero__title"><?php echo esc_html( ttc_text( 'hero_title' ) ); ?></h1>
				<p class="hero__lead"><?php echo esc_html( ttc_text( 'hero_text' ) ); ?></p>
				<div class="hero__actions">
					<a class="btn btn--primary btn--large" href="<?php echo esc_url( ttc_url( 'courses' ) ); ?>"><?php echo esc_html( ttc_text( 'hero_cta' ) ); ?> <span aria-hidden="true"><?php echo esc_html( ttc_arrow() ); ?></span></a>
					<a class="btn btn--outline btn--large" href="<?php echo esc_url( ttc_url( 'teachers' ) ); ?>"><?php echo esc_html( ttc_text( 'hero_cta2' ) ); ?></a>
				</div>
				<ul class="hero__facts">
					<li><?php ttc_the_icon( 'cap', 20 ); ?> <?php esc_html_e( 'General & School English', 'ttc' ); ?></li>
					<li><?php ttc_the_icon( 'users', 20 ); ?> <?php esc_html_e( 'Certified teachers', 'ttc' ); ?></li>
					<li><?php ttc_the_icon( 'globe', 20 ); ?> <?php esc_html_e( '100% online', 'ttc' ); ?></li>
				</ul>
			</div>
			<div class="hero__media">
				<span class="hero__shape" aria-hidden="true"></span>
				<?php
				if ( $ttc_hero_img ) {
					echo wp_get_attachment_image( $ttc_hero_img, 'ttc-hero', false, array( 'class' => 'hero__img', 'loading' => 'eager', 'fetchpriority' => 'high' ) );
				} else {
					echo '<img class="hero__img" src="' . esc_url( TTC_URI . '/assets/images/hero.svg' ) . '" alt="" width="600" height="520">';
				}
				?>
				<?php if ( ttc_text( 'hero_note' ) ) : ?>
					<p class="hero__note"><?php echo esc_html( ttc_text( 'hero_note' ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section quick-access" aria-label="<?php esc_attr_e( 'Quick access', 'ttc' ); ?>">
		<div class="container">
			<ul class="tiles">
				<?php
				$ttc_tiles = array(
					array( 'teachers', 'teacher', __( 'Find a Teacher', 'ttc' ), __( 'Meet our certified teachers', 'ttc' ), 'tile--1' ),
					array( 'courses', 'cap', __( 'Courses', 'ttc' ), __( 'General & School English', 'ttc' ), 'tile--2' ),
					array( 'hub', 'bulb', __( 'Learning Tips', 'ttc' ), __( 'Articles & infographics', 'ttc' ), 'tile--3' ),
					array( 'shop', 'bag', __( 'Shop', 'ttc' ), __( 'PDF notes, booklets & videos', 'ttc' ), 'tile--4' ),
				);
				foreach ( $ttc_tiles as $ttc_tile ) :
					?>
					<li>
						<a class="tile <?php echo esc_attr( $ttc_tile[4] ); ?>" href="<?php echo esc_url( ttc_url( $ttc_tile[0] ) ); ?>">
							<span class="tile__icon"><?php ttc_the_icon( $ttc_tile[1], 36 ); ?></span>
							<span class="tile__title"><?php echo esc_html( $ttc_tile[2] ); ?></span>
							<span class="tile__text"><?php echo esc_html( $ttc_tile[3] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<?php
	$ttc_courses = ttc_featured_posts( 'ttc_course', 2 );
	if ( ttc_section_on( 'courses' ) && $ttc_courses ) :
		?>
		<section class="section">
			<div class="container">
				<?php ttc_section_head( ttc_text( 'courses_title' ), ttc_text( 'courses_text' ), ttc_url( 'courses' ), __( 'All courses', 'ttc' ) ); ?>
				<div class="grid grid--2">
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

	<?php
	$ttc_teachers = ttc_featured_posts( 'ttc_teacher', 4 );
	if ( ttc_section_on( 'teachers' ) && $ttc_teachers ) :
		?>
		<section class="section section--tint">
			<div class="container">
				<?php ttc_section_head( ttc_text( 'teachers_title' ), ttc_text( 'teachers_text' ), ttc_url( 'teachers' ), __( 'All teachers', 'ttc' ) ); ?>
				<div class="grid grid--4">
					<?php
					foreach ( $ttc_teachers as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/teacher/card' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$ttc_products = ttc_get_products(
		array(
			'limit'    => 4,
			'featured' => true,
		)
	);
	if ( count( $ttc_products ) < 4 ) {
		$ttc_products = array_merge(
			$ttc_products,
			ttc_get_products(
				array(
					'limit'   => 4 - count( $ttc_products ),
					'exclude' => array_map(
						function ( $p ) {
							return $p->get_id();
						},
						$ttc_products
					),
				)
			)
		);
	}
	if ( ttc_section_on( 'products' ) && $ttc_products ) :
		?>
		<section class="section">
			<div class="container">
				<?php ttc_section_head( ttc_text( 'products_title' ), ttc_text( 'products_text' ), ttc_url( 'shop' ), __( 'Visit the shop', 'ttc' ) ); ?>
				<div class="grid grid--4">
					<?php
					foreach ( $ttc_products as $ttc_product ) {
						get_template_part( 'template-parts/global/product-card', null, array( 'product' => $ttc_product ) );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ttc_section_on( 'banner' ) ) : ?>
	<section class="section">
		<div class="container">
			<div class="banner">
				<div class="banner__text">
					<h2 class="banner__title"><?php echo esc_html( ttc_text( 'join_title' ) ); ?></h2>
					<p><?php echo esc_html( ttc_text( 'join_text' ) ); ?></p>
					<?php $ttc_join_url = ttc_whatsapp_url( ttc_opt( 'whatsapp_teachers' ) ); ?>
					<a class="btn btn--primary" href="<?php echo esc_url( $ttc_join_url ? $ttc_join_url : ttc_url( 'contact' ) ); ?>"<?php echo $ttc_join_url ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( ttc_text( 'join_cta' ) ); ?> <span aria-hidden="true"><?php echo esc_html( ttc_arrow() ); ?></span></a>
				</div>
				<div class="banner__media">
					<?php
					if ( $ttc_join_img ) {
						echo wp_get_attachment_image( $ttc_join_img, 'ttc-card', false, array( 'loading' => 'lazy' ) );
					} else {
						echo '<img src="' . esc_url( TTC_URI . '/assets/images/community.svg' ) . '" alt="" width="480" height="320" loading="lazy">';
					}
					?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	$ttc_posts = get_posts(
		array(
			'post_type'        => 'post',
			'posts_per_page'   => 3,
			'suppress_filters' => false,
		)
	);
	if ( ttc_section_on( 'articles' ) && $ttc_posts ) :
		?>
		<section class="section section--tint">
			<div class="container">
				<?php ttc_section_head( ttc_text( 'articles_title' ), ttc_text( 'articles_text' ), ttc_url( 'hub' ), __( 'Learning Hub', 'ttc' ) ); ?>
				<div class="grid grid--3">
					<?php
					foreach ( $ttc_posts as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/post/card' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</main>
<?php
get_footer();
