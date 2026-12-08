<?php
/**
 * Trust Strip: five reasons to shop with us. Shared by the Home and All Collections pages.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Desktop and mobile copy differ in the design; mobile shows four items.
$cs_trust = apply_filters(
	'cs_home_trust_items',
	array(
		array(
			'icon'        => 'trust-truck',
			'icon_mobile' => 'trust-truck-m',
			'title'       => __( 'Fast dispatch', 'cricketsansar' ),
			'text'        => __( 'Kathmandu valley in 1-2 days', 'cricketsansar' ),
			'text_mobile' => __( 'Valley in 1-2 days', 'cricketsansar' ),
		),
		array(
			'icon'        => 'trust-shield',
			'icon_mobile' => 'trust-shield-m',
			'title'       => __( '100% official', 'cricketsansar' ),
			'text'        => __( 'Straight from Cricket Sansar', 'cricketsansar' ),
			'text_mobile' => __( 'From Cricket Sansar', 'cricketsansar' ),
		),
		array(
			'icon'        => 'trust-star',
			'icon_mobile' => '',
			'title'       => __( 'Loved by fans', 'cricketsansar' ),
			'text'        => __( 'From the stands to the nets', 'cricketsansar' ),
			'text_mobile' => '',
		),
		array(
			'icon'        => 'trust-card',
			'icon_mobile' => 'trust-card-m',
			'title'       => __( 'Flexible payments', 'cricketsansar' ),
			'text'        => __( 'COD, eSewa and Khalti', 'cricketsansar' ),
			'text_mobile' => __( 'COD, eSewa, Khalti', 'cricketsansar' ),
		),
		array(
			'icon'        => 'trust-chat',
			'icon_mobile' => 'trust-headset-m',
			'title'       => __( 'Expert support', 'cricketsansar' ),
			'text'        => __( 'Sizing help from the CS team', 'cricketsansar' ),
			'text_mobile' => __( 'Sizing help', 'cricketsansar' ),
		),
	)
);
?>
<section class="cs-trust" aria-label="<?php esc_attr_e( 'Why shop with us', 'cricketsansar' ); ?>">
	<ul class="cs-container cs-trust__list">
		<?php foreach ( $cs_trust as $cs_item ) : ?>
			<li class="cs-trust__item<?php echo $cs_item['icon_mobile'] ? '' : ' cs-trust__item--desktop'; ?>">
				<span class="cs-trust__icon">
					<?php cs_icon( $cs_item['icon'], 'cs-desktop-only' ); ?>
					<?php if ( $cs_item['icon_mobile'] ) : ?>
						<?php cs_icon( $cs_item['icon_mobile'], 'cs-mobile-only' ); ?>
					<?php endif; ?>
				</span>
				<span class="cs-trust__text">
					<strong><?php echo esc_html( $cs_item['title'] ); ?></strong>
					<span class="cs-desktop-only"><?php echo esc_html( $cs_item['text'] ); ?></span>
					<?php if ( $cs_item['text_mobile'] ) : ?>
						<span class="cs-mobile-only"><?php echo esc_html( $cs_item['text_mobile'] ); ?></span>
					<?php endif; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
