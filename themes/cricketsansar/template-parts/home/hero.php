<?php
/**
 * Home: hero.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_image        = (int) cs_home_get( 'hero_image' );
$cs_image_mobile = (int) cs_home_get( 'hero_image_mobile' );
$cs_mobile_src   = $cs_image_mobile ? wp_get_attachment_image_url( $cs_image_mobile, 'large' ) : '';

// Without any custom image, use the bundled mobile photo with the design crop.
$cs_design_mobile = ! $cs_mobile_src && ! $cs_image;
if ( $cs_design_mobile ) {
	$cs_mobile_src = cs_img( 'hero-mobile.jpg' );
}

$cs_card_product = null;
$cs_card_id      = (int) cs_home_get( 'hero_card_product' );
if ( $cs_card_id && function_exists( 'wc_get_product' ) ) {
	$cs_card_product = wc_get_product( $cs_card_id );
	if ( ! $cs_card_product || ! $cs_card_product->is_visible() ) {
		$cs_card_product = null;
	}
}
?>
<section class="cs-hero<?php echo $cs_design_mobile ? ' cs-hero--design-crop' : ''; ?>">
	<picture class="cs-hero__media">
		<?php if ( $cs_mobile_src ) : ?>
			<source media="(max-width: 640px)" srcset="<?php echo esc_url( $cs_mobile_src ); ?>">
		<?php endif; ?>
		<?php
		if ( $cs_image ) {
			echo wp_get_attachment_image(
				$cs_image,
				'full',
				false,
				array(
					'class'         => 'cs-hero__img',
					'alt'           => '',
					'sizes'         => '100vw',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
				)
			);
		} else {
			printf(
				'<img class="cs-hero__img" src="%s" alt="" width="1832" height="859" fetchpriority="high">',
				esc_url( cs_img( 'hero-desktop.jpg' ) )
			);
		}
		?>
	</picture>

	<div class="cs-container cs-hero__inner">
		<div class="cs-hero__content">
			<p class="cs-eyebrow cs-hero__eyebrow"><?php echo esc_html( cs_home_get( 'hero_eyebrow' ) ); ?></p>

			<h1 class="cs-hero__title">
				<span><?php echo esc_html( cs_home_get( 'hero_title_1' ) ); ?></span>
				<span><?php echo esc_html( cs_home_get( 'hero_title_2' ) ); ?></span>
				<span class="cs-hl"><?php echo esc_html( cs_home_get( 'hero_title_highlight' ) ); ?></span>
			</h1>

			<p class="cs-hero__text"><?php echo esc_html( cs_home_get( 'hero_text' ) ); ?></p>

			<div class="cs-hero__actions">
				<a class="cs-btn cs-hero__btn" href="<?php echo esc_url( cs_home_get( 'hero_btn1_url' ) ); ?>">
					<?php echo esc_html( cs_home_get( 'hero_btn1_label' ) ); ?>
					<?php cs_icon( 'arrow-bold-18', 'cs-desktop-only' ); ?>
					<?php cs_icon( 'arrow-right-18', 'cs-mobile-only' ); ?>
				</a>
				<a class="cs-btn cs-btn--outline cs-hero__btn cs-hero__btn--outline" href="<?php echo esc_url( cs_home_get( 'hero_btn2_url' ) ); ?>">
					<?php echo esc_html( cs_home_get( 'hero_btn2_label' ) ); ?>
					<?php cs_icon( 'arrow-bold-18', 'cs-desktop-only' ); ?>
					<?php cs_icon( 'arrow-right-18', 'cs-mobile-only' ); ?>
				</a>
			</div>
		</div>

		<?php if ( $cs_card_product ) : ?>
			<a class="cs-hero-card" href="<?php echo esc_url( $cs_card_product->get_permalink() ); ?>">
				<span class="cs-hero-card__thumb">
					<?php echo wp_kses_post( $cs_card_product->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ) ); ?>
				</span>
				<span class="cs-hero-card__text">
					<span class="cs-hero-card__label"><?php echo esc_html( cs_home_get( 'hero_card_label' ) ); ?></span>
					<span class="cs-hero-card__row">
						<span class="cs-hero-card__name"><?php echo esc_html( $cs_card_product->get_name() ); ?></span>
						<span class="cs-hero-card__price"><?php echo wp_kses_post( cs_product_price_parts( $cs_card_product )['price'] ); ?></span>
					</span>
				</span>
			</a>
		<?php else : ?>
			<a class="cs-hero-card" href="<?php echo esc_url( cs_category_url( 'jerseys', __( 'Jerseys', 'cricketsansar' ) ) ); ?>">
				<span class="cs-hero-card__thumb cs-hero-card__thumb--design">
					<img src="<?php echo esc_url( cs_img( 'hero-thumb.jpg' ) ); ?>" alt="" width="160" height="192">
				</span>
				<span class="cs-hero-card__text">
					<span class="cs-hero-card__label"><?php echo esc_html( cs_home_get( 'hero_card_label' ) ); ?></span>
					<span class="cs-hero-card__row">
						<span class="cs-hero-card__name"><?php esc_html_e( 'Jersey', 'cricketsansar' ); ?></span>
						<span class="cs-hero-card__price"><?php esc_html_e( 'रु 2,999', 'cricketsansar' ); ?></span>
					</span>
				</span>
			</a>
		<?php endif; ?>
	</div>
</section>
