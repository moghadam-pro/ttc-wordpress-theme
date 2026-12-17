<?php
/**
 * Article / tip card.
 *
 * @package TTC
 */

$ttc_type   = ttc_tip_type();
$ttc_is_inf = $ttc_type && 'infographic' === $ttc_type->slug;
?>
<article <?php post_class( 'card card--post' . ( $ttc_is_inf ? ' card--infographic' : '' ) ); ?>>
	<a class="card__media<?php echo $ttc_is_inf ? ' card__media--portrait' : ''; ?>" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( $ttc_is_inf ? 'ttc-portrait' : 'ttc-card', array( 'loading' => 'lazy' ) );
		} else {
			echo '<span class="card__placeholder">' . ttc_icon( $ttc_is_inf ? 'image' : 'bulb', 48 ) . '</span>'; // phpcs:ignore
		}
		?>
	</a>
	<div class="card__body">
		<div class="badges">
			<?php if ( $ttc_type ) : ?>
				<a class="badge badge--tip" href="<?php echo esc_url( add_query_arg( 'type', $ttc_type->slug, ttc_url( 'hub' ) ) ); ?>"><?php echo esc_html( $ttc_type->name ); ?></a>
			<?php endif; ?>
			<span class="card__date"><?php ttc_the_icon( 'clock', 14 ); ?> <?php echo esc_html( sprintf( /* translators: %s: minutes */ __( '%s min read', 'ttc' ), ttc_num( ttc_reading_time() ) ) ); ?></span>
		</div>
		<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?></p>
	</div>
</article>
