<?php
/**
 * Home: New Arrivals carousel.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wc_get_template_part' ) ) {
	return;
}

$cs_ids = cs_home_new_arrival_ids( 10 );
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
<section class="cs-section cs-new" data-cs-carousel data-cs-autoplay="4000">
	<div class="cs-container">
		<div class="cs-home-head">
			<div class="cs-home-head__titles">
				<p class="cs-eyebrow"><?php esc_html_e( 'Just dropped', 'cricketsansar' ); ?></p>
				<h2 class="cs-home-head__title">
					<?php esc_html_e( 'New', 'cricketsansar' ); ?>
					<span class="cs-new__hl"><?php esc_html_e( 'arrivals', 'cricketsansar' ); ?></span>
				</h2>
			</div>
			<div class="cs-new__arrows">
				<button class="cs-new__arrow cs-new__arrow--prev" type="button" data-cs-carousel-prev aria-label="<?php esc_attr_e( 'Previous products', 'cricketsansar' ); ?>">
					<?php cs_icon( 'chevron-left-22', 'cs-desktop-only' ); ?>
					<?php cs_icon( 'arrow-left-16', 'cs-mobile-only' ); ?>
				</button>
				<button class="cs-new__arrow cs-new__arrow--next" type="button" data-cs-carousel-next aria-label="<?php esc_attr_e( 'Next products', 'cricketsansar' ); ?>">
					<?php cs_icon( 'chevron-right-22', 'cs-desktop-only' ); ?>
					<?php cs_icon( 'arrow-right-16', 'cs-mobile-only' ); ?>
				</button>
			</div>
		</div>

		<ul class="products cs-products cs-products--carousel" data-cs-carousel-track>
			<?php
			while ( $cs_query->have_posts() ) {
				$cs_query->the_post();
				wc_get_template_part( 'content', 'product' );
			}
			wp_reset_postdata();
			?>
		</ul>

		<div class="cs-new__progress" aria-hidden="true"><span data-cs-carousel-thumb></span></div>
	</div>
</section>
