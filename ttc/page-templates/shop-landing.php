<?php
/**
 * Template Name: Educational Shop
 *
 * @package TTC
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="site-main">
		<?php ttc_page_hero( get_the_title(), has_excerpt() ? get_the_excerpt() : ttc_text( 'products_text' ), __( 'Shop', 'ttc' ) ); ?>

		<?php if ( trim( get_the_content() ) ) : ?>
			<div class="container section"><div class="entry-content"><?php the_content(); ?></div></div>
		<?php endif; ?>

		<section class="section">
			<div class="container">
				<?php ttc_section_head( __( 'Print Products', 'ttc' ), __( 'PDF notes to download and printed booklets to order.', 'ttc' ), ( ttc_has_wc() && wc_get_page_id( 'shop' ) > 0 ) ? get_permalink( wc_get_page_id( 'shop' ) ) : '', __( 'All products', 'ttc' ) ); ?>
				<?php
				$ttc_groups = array(
					'pdf-notes' => array( __( 'PDF Notes', 'ttc' ), 'download' ),
					'booklets'  => array( __( 'Booklets', 'ttc' ), 'book' ),
				);
				$ttc_any    = false;
				foreach ( $ttc_groups as $ttc_slug => $ttc_g ) :
					$ttc_items = ttc_get_products(
						array(
							'limit'    => 4,
							'category' => array( $ttc_slug ),
						)
					);
					if ( ! $ttc_items ) {
						continue;
					}
					$ttc_any = true;
					?>
					<h3 class="group-title"><?php ttc_the_icon( $ttc_g[1], 22 ); ?> <?php echo esc_html( $ttc_g[0] ); ?></h3>
					<div class="grid grid--4">
						<?php
						foreach ( $ttc_items as $ttc_p ) {
							get_template_part( 'template-parts/global/product-card', null, array( 'product' => $ttc_p ) );
						}
						?>
					</div>
				<?php endforeach; ?>
				<?php
				if ( ! $ttc_any ) :
					$ttc_items = ttc_get_products( array( 'limit' => 8 ) );
					if ( $ttc_items ) :
						?>
						<div class="grid grid--4">
							<?php
							foreach ( $ttc_items as $ttc_p ) {
								get_template_part( 'template-parts/global/product-card', null, array( 'product' => $ttc_p ) );
							}
							?>
						</div>
					<?php else : ?>
						<div class="empty"><?php ttc_the_icon( 'bag', 40 ); ?><p><?php esc_html_e( 'Products will be available here soon.', 'ttc' ); ?></p></div>
						<?php
					endif;
				endif;
				?>
			</div>
		</section>

		<?php if ( ttc_opt( 'aparat' ) || ttc_opt( 'youtube' ) ) : ?>
			<section class="section section--tint">
				<div class="container">
					<?php ttc_section_head( __( 'Video Products', 'ttc' ), __( 'Watch our video lessons on our channels.', 'ttc' ) ); ?>
					<div class="grid grid--2">
						<?php if ( ttc_opt( 'aparat' ) ) : ?>
							<a class="channel channel--aparat" href="<?php echo esc_url( ttc_opt( 'aparat' ) ); ?>" target="_blank" rel="noopener">
								<?php ttc_the_icon( 'aparat', 48 ); ?>
								<span class="channel__name"><?php esc_html_e( 'Aparat Channel', 'ttc' ); ?></span>
								<span class="btn btn--small"><?php esc_html_e( 'Click Here', 'ttc' ); ?></span>
							</a>
						<?php endif; ?>
						<?php if ( ttc_opt( 'youtube' ) ) : ?>
							<a class="channel channel--youtube" href="<?php echo esc_url( ttc_opt( 'youtube' ) ); ?>" target="_blank" rel="noopener">
								<?php ttc_the_icon( 'youtube', 48 ); ?>
								<span class="channel__name"><?php esc_html_e( 'YouTube Channel', 'ttc' ); ?></span>
								<span class="btn btn--small"><?php esc_html_e( 'Click Here', 'ttc' ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;
get_footer();
