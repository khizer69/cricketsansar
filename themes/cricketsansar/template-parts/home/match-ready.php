<?php
/**
 * Home: Your Kit, Match-Ready (how it works accordion).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Step 01 copy is from the design; steps 02 and 03 are closed in the design, so
// their copy uses facts already shown elsewhere on the site.
$cs_steps = apply_filters(
	'cs_home_match_steps',
	array(
		array(
			'title'        => __( 'Pick your size', 'cricketsansar' ),
			'text'         => __( 'Every brand fits a little differently, so we list chest, length and hand sizes on each product.', 'cricketsansar' ),
			'items'        => array(
				__( 'Size charts for bats, gloves, pads and shoes', 'cricketsansar' ),
				__( 'Not sure? Ask the CS team on WhatsApp before you order', 'cricketsansar' ),
				__( 'Wrong size? Swap it within 7 days', 'cricketsansar' ),
			),
			'items_mobile' => array(
				__( 'Size charts for bats, gloves, pads and shoes', 'cricketsansar' ),
				__( 'Not sure? Ask the CS team on WhatsApp', 'cricketsansar' ),
				__( 'Wrong size? Swap it within 7 days', 'cricketsansar' ),
			),
			'link'         => __( 'Open size guide', 'cricketsansar' ),
			'url'          => cs_page_url( 'size-guide' ),
		),
		array(
			'title' => __( 'Pay your way', 'cricketsansar' ),
			'text'  => __( 'Pay in Nepali rupees with the method that suits you.', 'cricketsansar' ),
			'items' => array(
				__( 'Cash on delivery', 'cricketsansar' ),
				__( 'eSewa and Khalti wallets', 'cricketsansar' ),
				__( 'VISA and Mastercard cards', 'cricketsansar' ),
			),
			'link'  => '',
			'url'   => '',
		),
		array(
			'title' => __( 'Delivered across Nepal', 'cricketsansar' ),
			'text'  => __( 'We deliver to every province of Nepal, straight from Cricket Sansar.', 'cricketsansar' ),
			'items' => array(
				__( 'Kathmandu valley orders in 1-2 days', 'cricketsansar' ),
				__( 'Delivery to all seven provinces', 'cricketsansar' ),
				__( 'Track your order from your account', 'cricketsansar' ),
			),
			'link'  => __( 'Delivery details', 'cricketsansar' ),
			'url'   => cs_page_url( 'delivery' ),
		),
	)
);

$cs_image = (int) cs_home_get( 'match_image' );
?>
<section class="cs-match">
	<div class="cs-container cs-match__inner">
		<div class="cs-match__main">
			<div class="cs-home-head__titles">
				<p class="cs-eyebrow cs-match__eyebrow"><?php esc_html_e( 'How it works', 'cricketsansar' ); ?></p>
				<h2 class="cs-home-head__title cs-match__title"><?php esc_html_e( 'Your kit,', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'match-ready', 'cricketsansar' ); ?></span></h2>
			</div>

			<div class="cs-match__steps" data-cs-accordion>
				<?php foreach ( $cs_steps as $cs_index => $cs_step ) : ?>
					<?php $cs_mobile_items = isset( $cs_step['items_mobile'] ) ? $cs_step['items_mobile'] : $cs_step['items']; ?>
					<details class="cs-match__step" name="cs-match-steps"<?php echo 0 === $cs_index ? ' open' : ''; ?>>
						<summary class="cs-match__head">
							<span class="cs-match__num"><?php echo esc_html( sprintf( '%02d', $cs_index + 1 ) ); ?></span>
							<span class="cs-match__name"><?php echo esc_html( $cs_step['title'] ); ?></span>
							<span class="cs-match__toggle" aria-hidden="true">
								<?php cs_icon( 'chevron-down-17', 'cs-desktop-only' ); ?>
								<?php cs_icon( 'chevron-down-14', 'cs-mobile-only' ); ?>
							</span>
						</summary>
						<div class="cs-match__body">
							<p class="cs-match__text"><?php echo esc_html( $cs_step['text'] ); ?></p>
							<ul class="cs-match__list cs-desktop-only">
								<?php foreach ( $cs_step['items'] as $cs_item ) : ?>
									<li><?php cs_icon( 'check-circle-18' ); ?><?php echo esc_html( $cs_item ); ?></li>
								<?php endforeach; ?>
							</ul>
							<ul class="cs-match__list cs-match__list--dots cs-mobile-only">
								<?php foreach ( $cs_mobile_items as $cs_item ) : ?>
									<li><?php echo esc_html( $cs_item ); ?></li>
								<?php endforeach; ?>
							</ul>
							<?php if ( $cs_step['link'] && $cs_step['url'] ) : ?>
								<a class="cs-match__link" href="<?php echo esc_url( $cs_step['url'] ); ?>">
									<?php echo esc_html( $cs_step['link'] ); ?>
									<?php cs_icon( 'arrow-bold-16', 'cs-desktop-only' ); ?>
									<?php cs_icon( 'arrow-right-14', 'cs-mobile-only' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="cs-match__photo">
			<?php
			if ( $cs_image ) {
				echo wp_get_attachment_image( $cs_image, 'large', false, array( 'alt' => '' ) );
			} else {
				printf( '<img src="%s" alt="" width="1120" height="1120" loading="lazy" decoding="async">', esc_url( cs_img( 'match-ready.jpg' ) ) );
			}
			?>
		</div>
	</div>
</section>
