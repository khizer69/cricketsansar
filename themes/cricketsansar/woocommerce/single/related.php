<?php
/**
 * Product page: "Players also bought" carousel. Upsells first, otherwise
 * related products (same category or tags). Uses the product card and the
 * carousel script from the home page.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $cs_product instanceof WC_Product ) {
	return;
}

$cs_ids = $cs_product->get_upsell_ids();
if ( count( $cs_ids ) < 4 ) {
	$cs_ids = array_unique( array_merge( $cs_ids, wc_get_related_products( $cs_product->get_id(), 10, $cs_ids ) ) );
}
$cs_ids = array_slice( array_filter( $cs_ids ), 0, 10 );
if ( ! $cs_ids ) {
	return;
}

$cs_query = new WP_Query(
	array(
		'post_type'           => 'product',
		'post__in'            => $cs_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $cs_ids ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $cs_query->have_posts() ) {
	return;
}
?>
<section class="cs-pdp-related" data-cs-carousel aria-labelledby="cs-pdp-related-title">
	<div class="cs-container">
		<div class="cs-pdp-sec-head">
			<div>
				<p class="cs-pdp-sec-head__label"><?php esc_html_e( 'More to explore', 'cricketsansar' ); ?></p>
				<h2 class="cs-pdp-sec-head__title" id="cs-pdp-related-title">
					<?php esc_html_e( 'Players also', 'cricketsansar' ); ?>
					<span class="cs-pdp-sec-head__hl"><?php esc_html_e( 'bought', 'cricketsansar' ); ?></span>
				</h2>
			</div>
			<div class="cs-new__arrows">
				<button class="cs-new__arrow cs-new__arrow--prev" type="button" data-cs-carousel-prev aria-label="<?php esc_attr_e( 'Previous products', 'cricketsansar' ); ?>">
					<?php cs_icon( 'chevron-left-22', 'cs-desktop-only' ); ?>
					<?php cs_icon( 'arrow-left-16', 'cs-mobile-only' ); ?>
				</button>
				<button class="cs-new__arrow cs-new__arrow--next is-active" type="button" data-cs-carousel-next aria-label="<?php esc_attr_e( 'Next products', 'cricketsansar' ); ?>">
					<?php cs_icon( 'chevron-right-22', 'cs-desktop-only' ); ?>
					<?php cs_icon( 'arrow-right-16', 'cs-mobile-only' ); ?>
				</button>
			</div>
		</div>

		<ul class="products cs-products cs-products--carousel cs-pdp-related__list" data-cs-carousel-track>
			<?php
			while ( $cs_query->have_posts() ) {
				$cs_query->the_post();
				wc_get_template_part( 'content', 'product' );
			}
			wp_reset_postdata();
			?>
		</ul>
	</div>
</section>
