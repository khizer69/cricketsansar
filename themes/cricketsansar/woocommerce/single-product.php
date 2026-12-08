<?php
/**
 * Product page (Figma: Product Page 87:8166, mobile 198:1687).
 *
 * Overrides woocommerce/templates/single-product.php. Sections: breadcrumb,
 * gallery and buy panel, Make It Yours, Players also bought, Fans in CS Gear
 * and reviews.
 *
 * @package cricketsansar
 * @version 1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	global $product;

	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product ) {
		continue;
	}

	// Product rich results (WooCommerce normally prints these in its summary hook).
	if ( isset( WC()->structured_data ) ) {
		WC()->structured_data->generate_product_data( $product );
	}
	?>
	<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'cs-pdp', $product ); ?>>
		<?php
		if ( function_exists( 'woocommerce_output_all_notices' ) ) {
			echo '<div class="cs-container cs-pdp__notices">';
			woocommerce_output_all_notices();
			echo '</div>';
		}

		get_template_part( 'woocommerce/single/main', null, array( 'product' => $product ) );
		?>
	</div>
	<?php
	get_template_part( 'template-parts/home/make-it-yours' );
	get_template_part( 'woocommerce/single/related', null, array( 'product' => $product ) );
	get_template_part( 'template-parts/home/fans' );
	get_template_part( 'woocommerce/single/reviews', null, array( 'product' => $product ) );
endwhile;

get_footer();
