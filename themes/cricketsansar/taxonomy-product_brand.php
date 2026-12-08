<?php
/**
 * Brand page: archive of a WooCommerce brand (product_brand), for example
 * /brand/mrf/.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cs_brand = get_queried_object();

if ( $cs_brand instanceof WP_Term ) {
	$cs_product_ids = cs_brand_product_ids( $cs_brand );
	$cs_args        = array(
		'brand'       => $cs_brand,
		'product_ids' => $cs_product_ids,
		'categories'  => cs_brand_categories( $cs_product_ids ),
	);

	get_template_part( 'template-parts/brand/hero', null, $cs_args );
	get_template_part( 'template-parts/brand/categories', null, $cs_args );
	get_template_part( 'template-parts/common/trust-strip' );
}

get_footer();
