<?php
/**
 * Template Name: Learning Hub
 *
 * @package TTC
 */

get_header();
the_post();
$ttc_type  = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$ttc_paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$ttc_args  = array(
	'post_type'      => 'post',
	'posts_per_page' => 9,
	'paged'          => $ttc_paged,
);
if ( $ttc_type ) {
	$ttc_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'taxonomy' => 'ttc_tip_type',
			'field'    => 'slug',
			'terms'    => $ttc_type,
		),
	);
}
$ttc_q     = new WP_Query( $ttc_args );
$ttc_types = get_terms(
	array(
		'taxonomy'   => 'ttc_tip_type',
		'hide_empty' => false,
	)
);
?>
<main id="main" class="site-main">
	<?php ttc_page_hero( get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'Tips for Better Learning — short articles and infographic posters.', 'ttc' ), __( 'Learning Tips', 'ttc' ) ); ?>
	<section class="section">
		<div class="container">
			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="entry-content"><?php the_content(); ?></div>
			<?php endif; ?>
			<ul class="tabs" role="list">
				<li><a class="tab<?php echo $ttc_type ? '' : ' is-active'; ?>" href="<?php the_permalink(); ?>"><?php esc_html_e( 'All', 'ttc' ); ?></a></li>
				<?php if ( ! is_wp_error( $ttc_types ) ) : ?>
					<?php foreach ( $ttc_types as $ttc_t ) : ?>
						<li><a class="tab<?php echo $ttc_type === $ttc_t->slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'type', $ttc_t->slug, get_permalink() ) ); ?>"><?php ttc_the_icon( 'infographic' === $ttc_t->slug ? 'image' : 'file', 18 ); ?> <?php echo esc_html( $ttc_t->name ); ?></a></li>
					<?php endforeach; ?>
				<?php endif; ?>
			</ul>
			<?php if ( $ttc_q->have_posts() ) : ?>
				<div class="grid grid--3">
					<?php
					while ( $ttc_q->have_posts() ) :
						$ttc_q->the_post();
						get_template_part( 'template-parts/post/card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php ttc_pagination( $ttc_q ); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/global/none' ); ?>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
