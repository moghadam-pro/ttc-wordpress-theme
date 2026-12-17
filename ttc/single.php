<?php
/**
 * Single article / tip.
 *
 * @package TTC
 */

get_header();
while ( have_posts() ) :
	the_post();
	$ttc_type   = ttc_tip_type();
	$ttc_is_inf = $ttc_type && 'infographic' === $ttc_type->slug;
	?>
	<main id="main" class="site-main">
		<article <?php post_class( 'article' ); ?>>
			<header class="page-hero page-hero--article">
				<div class="container container--narrow">
					<?php ttc_breadcrumbs(); ?>
					<div class="badges">
						<?php if ( $ttc_type ) : ?>
							<a class="badge badge--light" href="<?php echo esc_url( add_query_arg( 'type', $ttc_type->slug, ttc_url( 'hub' ) ) ); ?>"><?php echo esc_html( $ttc_type->name ); ?></a>
						<?php endif; ?>
						<span class="card__date"><?php ttc_the_icon( 'clock', 14 ); ?> <?php echo esc_html( sprintf( /* translators: %s: minutes */ __( '%s min read', 'ttc' ), ttc_num( ttc_reading_time() ) ) ); ?></span>
						<span class="card__date"><?php ttc_the_icon( 'calendar', 14 ); ?> <?php echo esc_html( ttc_num( get_the_date() ) ); ?></span>
					</div>
					<h1 class="page-hero__title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="page-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</header>

			<div class="container container--narrow section">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="feature-image<?php echo $ttc_is_inf ? ' feature-image--infographic' : ''; ?>">
						<?php if ( $ttc_is_inf ) : ?>
							<a href="<?php echo esc_url( get_the_post_thumbnail_url( null, 'full' ) ); ?>" target="_blank" rel="noopener"><?php the_post_thumbnail( 'full' ); ?></a>
							<figcaption><?php esc_html_e( 'Tap the poster to open it in full size.', 'ttc' ); ?></figcaption>
						<?php else : ?>
							<?php the_post_thumbnail( 'large' ); ?>
						<?php endif; ?>
					</figure>
				<?php endif; ?>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
				<footer class="article__foot">
					<?php the_tags( '<ul class="chips"><li class="chip">', '</li><li class="chip">', '</li></ul>' ); ?>
					<div class="share">
						<span><?php esc_html_e( 'Share:', 'ttc' ); ?></span>
						<a href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . get_permalink() ) ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php ttc_the_icon( 'whatsapp', 20 ); ?></a>
						<a href="<?php echo esc_url( 'https://t.me/share/url?url=' . rawurlencode( get_permalink() ) . '&text=' . rawurlencode( get_the_title() ) ); ?>" target="_blank" rel="noopener" aria-label="Telegram"><?php ttc_the_icon( 'telegram', 20 ); ?></a>
						<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><?php ttc_the_icon( 'linkedin', 20 ); ?></a>
					</div>
				</footer>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>

		<?php
		$ttc_more = get_posts(
			array(
				'post_type'        => 'post',
				'posts_per_page'   => 3,
				'post__not_in'     => array( get_the_ID() ),
				'suppress_filters' => false,
			)
		);
		if ( $ttc_more ) :
			?>
			<section class="section section--tint">
				<div class="container">
					<?php ttc_section_head( __( 'Keep learning', 'ttc' ), '', ttc_url( 'hub' ), __( 'Learning Hub', 'ttc' ) ); ?>
					<div class="grid grid--3">
						<?php
						foreach ( $ttc_more as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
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
endwhile;
get_footer();
