<?php
/**
 * Home: Featured Products.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wc_get_template_part' ) ) {
	return;
}

$cs_ids = cs_home_featured_product_ids( 10 );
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
?>
<section class="cs-section cs-featured">
	<div class="cs-container">
		<div class="cs-home-head">
			<div class="cs-home-head__titles">
				<p class="cs-eyebrow"><?php esc_html_e( 'Top picks', 'cricketsansar' ); ?></p>
				<h2 class="cs-home-head__title"><?php esc_html_e( 'Featured', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'products', 'cricketsansar' ); ?></span></h2>
			</div>
			<a class="cs-link-underline cs-home-head__link" href="<?php echo esc_url( cs_shop_url() ); ?>"><?php esc_html_e( 'View All', 'cricketsansar' ); ?></a>
		</div>

		<ul class="products cs-products">
			<?php
			while ( $cs_query->have_posts() ) {
				$cs_query->the_post();
				wc_get_template_part( 'content', 'product' );
			}
			wp_reset_postdata();
			?>
		</ul>

		<div class="cs-featured__more">
			<a class="cs-btn cs-featured__btn" href="<?php echo esc_url( cs_shop_url() ); ?>">
				<?php esc_html_e( 'View All Products', 'cricketsansar' ); ?>
				<?php cs_icon( 'arrow-right-18', 'cs-mobile-only' ); ?>
			</a>
		</div>
	</div>
</section>
