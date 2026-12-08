<?php
/**
 * Product page: customer reviews. A card with the rating (or "No reviews
 * yet") and "Write a review"; the reviews and the WooCommerce review form
 * are below it.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $cs_product instanceof WC_Product || ! comments_open( $cs_product->get_id() ) || 'yes' !== get_option( 'woocommerce_enable_reviews', 'yes' ) ) {
	return;
}

$cs_count  = (int) $cs_product->get_review_count();
$cs_rating = (float) $cs_product->get_average_rating();
?>
<section class="cs-pdp-reviews" id="cs-pdp-reviews">
	<div class="cs-container">
		<div class="cs-pdp-reviews__card">
			<div class="cs-pdp-reviews__text">
				<p class="cs-pdp-reviews__label"><?php esc_html_e( 'Customer reviews', 'cricketsansar' ); ?></p>
				<h2 class="cs-pdp-reviews__title">
					<?php if ( $cs_count ) : ?>
						<?php
						/* translators: %s: average rating. */
						echo esc_html( sprintf( __( 'Rated %s', 'cricketsansar' ), number_format_i18n( $cs_rating, 1 ) ) );
						?>
						<span><?php esc_html_e( 'out of 5', 'cricketsansar' ); ?></span>
					<?php else : ?>
						<?php esc_html_e( 'No reviews', 'cricketsansar' ); ?>
						<span><?php esc_html_e( 'yet', 'cricketsansar' ); ?></span>
					<?php endif; ?>
				</h2>
				<p class="cs-pdp-reviews__sub">
					<?php
					if ( $cs_count ) {
						/* translators: %s: number of reviews. */
						echo esc_html( sprintf( _n( 'Based on %s review from players who bought it.', 'Based on %s reviews from players who bought it.', $cs_count, 'cricketsansar' ), number_format_i18n( $cs_count ) ) );
					} else {
						esc_html_e( 'Bought this bat? Tell other players how it plays.', 'cricketsansar' );
					}
					?>
				</p>
			</div>
			<button class="cs-pdp-reviews__btn" type="button" aria-expanded="false" aria-controls="cs-pdp-reviews-panel" data-cs-reviews-toggle>
				<?php esc_html_e( 'Write a review', 'cricketsansar' ); ?>
				<?php cs_icon( 'arrow-right-18', 'cs-pdp-btn-arrow' ); ?>
			</button>
		</div>

		<div class="cs-pdp-reviews__panel<?php echo $cs_count ? ' has-reviews' : ''; ?>" id="cs-pdp-reviews-panel">
			<?php comments_template(); ?>
		</div>
	</div>
</section>
