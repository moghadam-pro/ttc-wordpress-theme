<?php
/**
 * Product card (WooCommerce product passed in $args['product']).
 *
 * @package TTC
 */

$ttc_product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $ttc_product instanceof WC_Product ) {
	return;
}
$ttc_pid  = $ttc_product->get_id();
$ttc_link = get_permalink( $ttc_pid );
$ttc_cats = wp_get_post_terms( $ttc_pid, 'product_cat' );
?>
<article class="card card--product">
	<a class="card__media" href="<?php echo esc_url( $ttc_link ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		$ttc_img = $ttc_product->get_image( 'ttc-card', array( 'loading' => 'lazy' ), false );
		echo $ttc_img ? wp_kses_post( $ttc_img ) : '<span class="card__placeholder">' . ttc_icon( 'bag', 48 ) . '</span>'; // phpcs:ignore
		?>
		<?php if ( $ttc_product->is_on_sale() ) : ?>
			<span class="badge badge--status badge--sale"><?php esc_html_e( 'Sale', 'ttc' ); ?></span>
		<?php endif; ?>
	</a>
	<div class="card__body">
		<?php if ( $ttc_cats && ! is_wp_error( $ttc_cats ) ) : ?>
			<div class="badges"><span class="badge"><?php echo esc_html( $ttc_cats[0]->name ); ?></span></div>
		<?php endif; ?>
		<h3 class="card__title"><a href="<?php echo esc_url( $ttc_link ); ?>"><?php echo esc_html( $ttc_product->get_name() ); ?></a></h3>
		<div class="card__foot">
			<span class="price"><?php echo wp_kses_post( $ttc_product->get_price_html() ); ?></span>
			<?php if ( $ttc_product->is_type( 'simple' ) && $ttc_product->is_purchasable() && $ttc_product->is_in_stock() ) : ?>
				<a class="btn btn--small btn--primary" href="<?php echo esc_url( add_query_arg( 'add-to-cart', $ttc_pid, wc_get_cart_url() ) ); ?>" rel="nofollow"><?php ttc_the_icon( $ttc_product->is_downloadable() ? 'download' : 'cart', 16 ); ?> <?php echo esc_html( $ttc_product->is_downloadable() ? __( 'Buy & download', 'ttc' ) : __( 'Order', 'ttc' ) ); ?></a>
			<?php else : ?>
				<a class="btn btn--small btn--outline" href="<?php echo esc_url( $ttc_link ); ?>"><?php esc_html_e( 'View', 'ttc' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>
