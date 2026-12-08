<?php
/**
 * Cart: "Goes well with" (cross-sells of the products in the cart), with the
 * theme's product cards.
 *
 * Based on woocommerce/templates/cart/cross-sells.php.
 *
 * @package cricketsansar
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! $cross_sells ) {
	return;
}
?>
<section class="cross-sells cs-cart-more">
	<?php
	$heading = apply_filters( 'woocommerce_product_cross_sells_products_heading', __( 'Goes well with', 'cricketsansar' ) );
	?>
	<div class="cs-cart-more__head">
		<p class="cs-eyebrow cs-flow-eyebrow"><?php esc_html_e( 'Complete your kit', 'cricketsansar' ); ?></p>
		<?php if ( $heading ) : ?>
			<h2 class="cs-cart-more__title"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>
	</div>

	<ul class="products cs-products cs-cart-more__list">
		<?php
		foreach ( $cross_sells as $cross_sell ) {
			$post_object = get_post( $cross_sell->get_id() );
			setup_postdata( $GLOBALS['post'] =& $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
			wc_get_template_part( 'content', 'product' );
		}
		?>
	</ul>
</section>
<?php
wp_reset_postdata();
