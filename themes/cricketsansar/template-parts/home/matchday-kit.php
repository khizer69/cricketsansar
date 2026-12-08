<?php
/**
 * Home: Your First Matchday Kit (starter bundle with photo hotspots).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_items = cs_home_kit_items();
if ( ! $cs_items ) {
	return;
}

$cs_rate  = cs_home_kit_discount();
$cs_total = 0;
foreach ( $cs_items as $cs_item ) {
	$cs_total += (float) wc_get_price_to_display( $cs_item['product'] );
}
$cs_bundle = round( $cs_total * ( 100 - $cs_rate ) / 100, wc_get_price_decimals() );

$cs_image        = (int) cs_home_get( 'kit_image' );
$cs_image_mobile = (int) cs_home_get( 'kit_image_mobile' );
$cs_mobile_src   = $cs_image_mobile ? wp_get_attachment_image_url( $cs_image_mobile, 'large' ) : ( $cs_image ? '' : cs_img( 'matchday-kit-m.jpg' ) );
?>
<section class="cs-kit" data-cs-kit>
	<div class="cs-container cs-kit__inner">
		<div class="cs-kit__head">
			<p class="cs-eyebrow cs-kit__eyebrow"><?php esc_html_e( 'Starter bundle', 'cricketsansar' ); ?></p>
			<h2 class="cs-kit__title">
				<span class="cs-desktop-only cs-kit__title-desktop">
					<span><?php esc_html_e( 'Your first', 'cricketsansar' ); ?></span>
					<span><?php esc_html_e( 'matchday', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'kit', 'cricketsansar' ); ?></span></span>
				</span>
				<span class="cs-mobile-only cs-kit__title-mobile">
					<?php esc_html_e( 'Your first', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'matchday kit', 'cricketsansar' ); ?></span>
				</span>
			</h2>
			<p class="cs-kit__text">
				<span class="cs-desktop-only"><?php esc_html_e( 'Everything you need for your first match, picked by the CS team: a bat, helmet, training jersey, batting gloves, pads and spike shoes.', 'cricketsansar' ); ?></span>
				<span class="cs-mobile-only"><?php esc_html_e( 'Everything you need for your first match, picked by the CS team.', 'cricketsansar' ); ?></span>
			</p>
		</div>

		<div class="cs-kit__photo">
			<picture>
				<?php if ( $cs_mobile_src ) : ?>
					<source media="(max-width: 1024px)" srcset="<?php echo esc_url( $cs_mobile_src ); ?>">
				<?php endif; ?>
				<?php
				if ( $cs_image ) {
					echo wp_get_attachment_image( $cs_image, 'full', false, array( 'alt' => '' ) );
				} else {
					printf( '<img src="%s" alt="" width="1140" height="1380" loading="lazy" decoding="async">', esc_url( cs_img( 'matchday-kit.jpg' ) ) );
				}
				?>
			</picture>
			<?php foreach ( $cs_items as $cs_item ) : ?>
				<?php // Each dot links to its product; hovering it lifts the matching row in the list. ?>
				<a
					class="cs-kit__dot"
					href="<?php echo esc_url( $cs_item['product']->get_permalink() ); ?>"
					data-cs-kit-dot="<?php echo esc_attr( $cs_item['number'] ); ?>"
					style="<?php echo esc_attr( sprintf( '--x:%1$s%%;--y:%2$s%%;--mx:%3$s%%;--my:%4$s%%', $cs_item['dot'][0], $cs_item['dot'][1], $cs_item['dot'][2], $cs_item['dot'][3] ) ); ?>"
					aria-label="<?php echo esc_attr( $cs_item['product']->get_name() ); ?>"
				><?php echo esc_html( $cs_item['number'] ); ?></a>
			<?php endforeach; ?>
		</div>

		<div class="cs-kit__main">
			<ol class="cs-kit__list">
				<?php foreach ( $cs_items as $cs_item ) : ?>
					<?php $cs_product = $cs_item['product']; ?>
					<li>
						<a class="cs-kit__row" href="<?php echo esc_url( $cs_product->get_permalink() ); ?>" data-cs-kit-row="<?php echo esc_attr( $cs_item['number'] ); ?>">
							<span class="cs-kit__thumb"><?php echo wp_kses_post( $cs_product->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ) ); ?></span>
							<span class="cs-kit__info">
								<span class="cs-kit__cat"><?php echo esc_html( cs_product_first_category( $cs_product ) ); ?></span>
								<span class="cs-kit__name"><?php echo esc_html( $cs_product->get_name() ); ?></span>
								<span class="cs-kit__meta">
									<span class="cs-kit__price"><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $cs_product ) ) ); ?></span>
									<?php if ( $cs_item['option'] ) : ?>
										<span class="cs-kit__option"><?php echo esc_html( $cs_item['option'] ); ?><?php cs_icon( 'chevron-down-14-bold', 'cs-desktop-only' ); ?></span>
									<?php endif; ?>
								</span>
							</span>
							<span class="cs-kit__num" aria-hidden="true"><?php echo esc_html( $cs_item['number'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>

			<div class="cs-kit__total">
				<p class="cs-kit__note">
					<?php
					/* translators: %s: discount percentage, for example 10%. */
					printf( esc_html__( 'Get %s off when you add all items to cart.', 'cricketsansar' ), '<strong>' . esc_html( $cs_rate . '%' ) . '</strong>' );
					?>
				</p>
				<p class="cs-kit__sum">
					<span class="cs-kit__label">
						<span class="cs-desktop-only"><?php esc_html_e( 'Total:', 'cricketsansar' ); ?></span>
						<span class="cs-mobile-only">
							<?php
							/* translators: %d: number of items in the bundle. */
							echo esc_html( sprintf( _n( 'Bundle total · %d item', 'Bundle total · %d items', count( $cs_items ), 'cricketsansar' ), count( $cs_items ) ) );
							?>
						</span>
					</span>
					<del class="cs-kit__was"><?php echo wp_kses_post( wc_price( $cs_total ) ); ?></del>
					<strong class="cs-kit__now"><?php echo wp_kses_post( wc_price( $cs_bundle ) ); ?></strong>
				</p>
				<a class="cs-kit__btn" href="<?php echo esc_url( add_query_arg( 'cs_add_kit', '1', home_url( '/' ) ) ); ?>" rel="nofollow">
					<?php esc_html_e( 'Add All To Cart', 'cricketsansar' ); ?>
					<?php cs_icon( 'plus-18', 'cs-desktop-only' ); ?>
					<?php cs_icon( 'arrow-right-18', 'cs-mobile-only' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
