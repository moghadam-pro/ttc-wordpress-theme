<?php
/**
 * Course card (Bitesize-style image card).
 *
 * @package TTC
 */

$ttc_id     = get_the_ID();
$ttc_levels = ttc_course_levels( $ttc_id );
$ttc_status = get_post_meta( $ttc_id, '_ttc_status', true );
$ttc_action = ttc_course_action( $ttc_id );
?>
<article <?php post_class( 'card card--course' ); ?>>
	<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'ttc-card', array( 'loading' => 'lazy' ) );
		} else {
			echo '<span class="card__placeholder">' . ttc_icon( 'cap', 48 ) . '</span>'; // phpcs:ignore
		}
		?>
		<?php if ( $ttc_status && 'open' !== $ttc_status ) : ?>
			<span class="badge badge--status badge--<?php echo esc_attr( $ttc_status ); ?>"><?php echo esc_html( ttc_status_label( $ttc_status ) ); ?></span>
		<?php endif; ?>
	</a>
	<div class="card__body">
		<?php if ( $ttc_levels ) : ?>
			<div class="badges">
				<?php foreach ( $ttc_levels as $ttc_level ) : ?>
					<a class="badge" href="<?php echo esc_url( ttc_convert_url( get_term_link( $ttc_level ), ttc_current_lang() ) ); ?>"><?php echo esc_html( $ttc_level->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( has_excerpt() || get_the_content() ) : ?>
			<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?></p>
		<?php endif; ?>
		<?php $ttc_parts = ttc_course_sections( $ttc_id ); ?>
		<?php if ( $ttc_parts ) : ?>
			<p class="card__meta"><?php ttc_the_icon( 'level', 16 ); ?> <?php echo esc_html( implode( ' · ', $ttc_parts ) ); ?></p>
		<?php endif; ?>
		<div class="card__foot">
			<?php if ( $ttc_action['price'] ) : ?>
				<span class="price"><?php echo wp_kses_post( $ttc_action['price'] ); ?></span>
			<?php endif; ?>
			<a class="link-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Details', 'ttc' ); ?> <span aria-hidden="true"><?php echo esc_html( ttc_arrow() ); ?></span></a>
		</div>
	</div>
</article>
