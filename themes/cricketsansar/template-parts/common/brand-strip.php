<?php
/**
 * Shop by Brand: two rows of brand cards that scroll in opposite directions.
 * Brands come from the WooCommerce product_brand taxonomy; a brand without
 * an image shows its name. Shared by the Home and All Collections pages.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! taxonomy_exists( 'product_brand' ) ) {
	return;
}

$cs_terms = get_terms(
	apply_filters(
		'cs_brand_strip_args',
		array(
			'taxonomy'   => 'product_brand',
			'hide_empty' => false,
			'orderby'    => 'name',
		)
	)
);
if ( is_wp_error( $cs_terms ) || ! $cs_terms ) {
	return;
}

$cs_brands = array();
foreach ( $cs_terms as $cs_term ) {
	$cs_link = get_term_link( $cs_term );
	if ( is_wp_error( $cs_link ) ) {
		continue;
	}
	$cs_brands[] = array(
		'name'  => $cs_term->name,
		'url'   => $cs_link,
		'image' => (int) get_term_meta( $cs_term->term_id, 'thumbnail_id', true ),
	);
}
if ( ! $cs_brands ) {
	return;
}

// Row 2 starts from the middle of the list.
$cs_half = (int) floor( count( $cs_brands ) / 2 );
$cs_rows = array(
	'left'  => $cs_brands,
	'right' => array_merge( array_slice( $cs_brands, $cs_half ), array_slice( $cs_brands, 0, $cs_half ) ),
);

// Keep the scroll speed steady whatever the number of brands.
$cs_duration = max( 24, count( $cs_brands ) * 8 );
?>
<section class="cs-brands">
	<div class="cs-container cs-brands__intro">
		<p class="cs-eyebrow cs-brands__eyebrow"><?php esc_html_e( 'Brands we stock', 'cricketsansar' ); ?></p>
		<h2 class="cs-brands__title"><?php esc_html_e( 'Shop by', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'brand', 'cricketsansar' ); ?></span></h2>
		<p class="cs-brands__text">
			<span class="cs-desktop-only"><?php esc_html_e( 'Bats, pads, gloves, helmets and shoes from the names cricketers trust, all in one place.', 'cricketsansar' ); ?></span>
			<span class="cs-mobile-only"><?php esc_html_e( 'Bats, pads, gloves, helmets and shoes from the names cricketers trust.', 'cricketsansar' ); ?></span>
		</p>
	</div>

	<div class="cs-brands__marquee" style="<?php echo esc_attr( '--cs-duration:' . $cs_duration . 's' ); ?>">
		<?php foreach ( $cs_rows as $cs_direction => $cs_row ) : ?>
			<div class="cs-brands__row cs-brands__row--<?php echo esc_attr( $cs_direction ); ?>">
				<ul class="cs-brands__track">
					<?php
					// Printed three times for a seamless loop; the copies are hidden from assistive tech.
					foreach ( array( false, true, true ) as $cs_copy ) :
						foreach ( $cs_row as $cs_brand ) :
							?>
							<li<?php echo $cs_copy ? ' aria-hidden="true"' : ''; ?>>
								<a class="cs-brands__card" href="<?php echo esc_url( $cs_brand['url'] ); ?>"<?php echo $cs_copy ? ' tabindex="-1"' : ''; ?>>
									<?php if ( $cs_brand['image'] ) : ?>
										<span class="cs-brand__logo">
											<?php echo wp_get_attachment_image( $cs_brand['image'], 'medium', false, array( 'class' => 'cs-brands__img', 'alt' => $cs_brand['name'] ) ); ?>
										</span>
									<?php else : ?>
										<span class="cs-brands__name"><?php echo esc_html( $cs_brand['name'] ); ?></span>
									<?php endif; ?>
								</a>
							</li>
							<?php
						endforeach;
					endforeach;
					?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
</section>
