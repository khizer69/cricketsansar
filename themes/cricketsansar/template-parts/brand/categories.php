<?php
/**
 * Brand page: "Everything [Brand]" grid of the categories that hold this
 * brand's products. Each card opens the category filtered by the brand.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_brand = isset( $args['brand'] ) ? $args['brand'] : null;
if ( ! $cs_brand instanceof WP_Term ) {
	return;
}

$cs_categories = isset( $args['categories'] ) ? $args['categories'] : array();
$cs_products   = isset( $args['product_ids'] ) ? count( $args['product_ids'] ) : 0;
$cs_classes    = cs_brand_card_classes( count( $cs_categories ) );
$cs_shop_url   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<section class="cs-bcats" aria-labelledby="cs-bcats-title">
	<div class="cs-container">
		<div class="cs-bcats__head">
			<div class="cs-bcats__titles">
				<p class="cs-bcats__label"><?php esc_html_e( 'Shop by category', 'cricketsansar' ); ?></p>
				<h2 class="cs-bcats__title" id="cs-bcats-title">
					<?php esc_html_e( 'Everything', 'cricketsansar' ); ?>
					<span><?php echo esc_html( $cs_brand->name ); ?></span>
				</h2>
			</div>
			<?php if ( $cs_categories ) : ?>
				<p class="cs-bcats__meta">
					<?php
					echo esc_html(
						sprintf(
							/* translators: 1: number of categories, 2: number of products. */
							__( '%1$s · %2$s', 'cricketsansar' ),
							/* translators: %s: number of categories. */
							sprintf( _n( '%s category', '%s categories', count( $cs_categories ), 'cricketsansar' ), number_format_i18n( count( $cs_categories ) ) ),
							/* translators: %s: number of products. */
							sprintf( _n( '%s product', '%s products', $cs_products, 'cricketsansar' ), number_format_i18n( $cs_products ) )
						)
					);
					?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( $cs_categories ) : ?>
			<div class="cs-bcats__grid">
				<?php foreach ( $cs_categories as $cs_index => $cs_item ) : ?>
					<?php
					$cs_term = $cs_item['term'];
					$cs_link = get_term_link( $cs_term );
					if ( is_wp_error( $cs_link ) ) {
						continue;
					}
					$cs_link     = add_query_arg( 'product_brand', $cs_brand->slug, $cs_link );
					$cs_thumb    = (int) get_term_meta( $cs_term->term_id, 'thumbnail_id', true );
					$cs_subtitle = cs_brand_category_subtitle( $cs_term );
					?>
					<a class="cs-bcats__card <?php echo esc_attr( $cs_classes[ $cs_index ] ); ?>" href="<?php echo esc_url( $cs_link ); ?>">
						<?php
						if ( $cs_thumb ) {
							echo wp_get_attachment_image(
								$cs_thumb,
								0 === $cs_index ? 'large' : 'medium_large',
								false,
								array(
									'class' => 'cs-bcats__img',
									'alt'   => '',
								)
							);
						}
						?>
						<span class="cs-bcats__body">
							<span class="cs-bcats__text">
								<span class="cs-bcats__name"><?php echo esc_html( $cs_term->name ); ?></span>
								<?php if ( '' !== $cs_subtitle ) : ?>
									<span class="cs-bcats__sub"><?php echo esc_html( $cs_subtitle ); ?></span>
								<?php endif; ?>
							</span>
							<span class="cs-bcats__arrow" aria-hidden="true"><?php cs_icon( 'arrow-right-20' ); ?></span>
						</span>
						<span class="screen-reader-text">
							<?php
							/* translators: %s: number of products. */
							echo esc_html( sprintf( _n( '%s product', '%s products', $cs_item['count'], 'cricketsansar' ), number_format_i18n( $cs_item['count'] ) ) );
							?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="cs-bcats__empty">
				<p>
					<?php
					/* translators: %s: brand name. */
					echo esc_html( sprintf( __( 'No %s products yet. New stock is on the way, so check back soon.', 'cricketsansar' ), $cs_brand->name ) );
					?>
				</p>
				<a class="cs-btn" href="<?php echo esc_url( $cs_shop_url ); ?>">
					<?php esc_html_e( 'Browse the shop', 'cricketsansar' ); ?>
					<?php cs_icon( 'arrow-right-18' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
