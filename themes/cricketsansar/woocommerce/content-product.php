<?php
/**
 * Product card used in product loops.
 *
 * Overrides woocommerce/templates/content-product.php.
 *
 * @package cricketsansar
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$cs_price    = cs_product_price_parts( $product );
$cs_category = cs_product_first_category( $product );
?>
<li <?php wc_product_class( 'cs-card', $product ); ?>>
	<div class="cs-card__media">
		<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'cs-card__img' ) ) ); ?>

		<?php // Shown only by layouts that style it, such as the New Arrivals carousel on mobile. ?>
		<span class="cs-card__new"><?php esc_html_e( 'New', 'cricketsansar' ); ?></span>

		<?php if ( $cs_price['save'] ) : ?>
			<span class="cs-card__badge">
				<?php
				/* translators: %d: discount percentage. */
				echo esc_html( sprintf( __( '-%d%%', 'cricketsansar' ), $cs_price['save'] ) );
				?>
			</span>
		<?php endif; ?>
	</div>

	<div class="cs-card__body">
		<?php if ( $cs_category ) : ?>
			<p class="cs-card__cat"><?php echo esc_html( $cs_category ); ?></p>
		<?php endif; ?>

		<h3 class="cs-card__title">
			<a class="cs-card__link" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
		</h3>

		<?php if ( $cs_price['price'] ) : ?>
			<p class="cs-card__price">
				<span class="cs-card__now"><?php echo wp_kses_post( $cs_price['price'] ); ?></span>
				<?php if ( $cs_price['regular'] ) : ?>
					<del class="cs-card__was"><?php echo wp_kses_post( $cs_price['regular'] ); ?></del>
				<?php endif; ?>
				<?php if ( $cs_price['save'] ) : ?>
					<span class="cs-card__save">
						<?php
						/* translators: %d: discount percentage. */
						echo esc_html( sprintf( __( 'Save %d%%', 'cricketsansar' ), $cs_price['save'] ) );
						?>
					</span>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</li>
