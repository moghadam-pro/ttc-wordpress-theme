<?php
/**
 * Teacher card.
 *
 * @package TTC
 */

$ttc_id   = get_the_ID();
$ttc_role = get_post_meta( $ttc_id, '_ttc_role', true );
?>
<article <?php post_class( 'card card--teacher' ); ?>>
	<a class="card__media card__media--portrait" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'ttc-portrait', array( 'loading' => 'lazy' ) );
		} else {
			echo '<span class="card__placeholder">' . ttc_icon( 'teacher', 56 ) . '</span>'; // phpcs:ignore
		}
		?>
	</a>
	<div class="card__body">
		<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $ttc_role ) : ?>
			<p class="card__meta"><?php echo esc_html( $ttc_role ); ?></p>
		<?php endif; ?>
		<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '…' ) ); ?></p>
		<div class="card__foot">
			<a class="btn btn--small btn--outline" href="<?php echo esc_url( ttc_teacher_contact_url( $ttc_id ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Contact Me', 'ttc' ); ?></a>
			<a class="link-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Profile', 'ttc' ); ?> <span aria-hidden="true"><?php echo esc_html( ttc_arrow() ); ?></span></a>
		</div>
	</div>
</article>
