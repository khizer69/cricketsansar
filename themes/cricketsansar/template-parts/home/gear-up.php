<?php
/**
 * Home: Gear Up for the Season.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_terms = cs_home_gear_categories();
$cs_bats  = isset( $cs_terms['bats'] ) ? $cs_terms['bats'] : null;
unset( $cs_terms['bats'] );

if ( ! $cs_bats && ! $cs_terms ) {
	return;
}
?>
<section class="cs-section cs-gear">
	<div class="cs-container">
		<div class="cs-home-head">
			<div class="cs-home-head__titles">
				<p class="cs-eyebrow"><?php esc_html_e( 'Find your gear', 'cricketsansar' ); ?></p>
				<h2 class="cs-home-head__title"><?php esc_html_e( 'Gear up for the', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'season', 'cricketsansar' ); ?></span></h2>
			</div>
			<a class="cs-link-underline cs-home-head__link" href="<?php echo esc_url( cs_page_url( 'all-collections', cs_shop_url() ) ); ?>">
				<span class="cs-desktop-only"><?php esc_html_e( 'Shop Everything', 'cricketsansar' ); ?></span>
				<span class="cs-mobile-only"><?php esc_html_e( 'Shop All', 'cricketsansar' ); ?></span>
			</a>
		</div>

		<div class="cs-gear__layout">
			<?php if ( $cs_bats ) : ?>
				<?php $cs_bats_thumb = (int) get_term_meta( $cs_bats->term_id, 'thumbnail_id', true ); ?>
				<a class="cs-gear__big" href="<?php echo esc_url( get_term_link( $cs_bats ) ); ?>">
					<?php if ( $cs_bats_thumb ) : ?>
						<?php echo wp_get_attachment_image( $cs_bats_thumb, 'large', false, array( 'class' => 'cs-gear__big-img', 'alt' => '' ) ); ?>
					<?php else : ?>
						<picture>
							<source media="(max-width: 640px)" srcset="<?php echo esc_url( cs_img( 'gear-bats-m.jpg' ) ); ?>">
							<img class="cs-gear__big-img" src="<?php echo esc_url( cs_img( 'gear-bats.jpg' ) ); ?>" alt="" width="1024" height="1536" loading="lazy" decoding="async">
						</picture>
					<?php endif; ?>
					<span class="cs-gear__big-text">
						<span class="cs-gear__big-title"><?php echo esc_html( $cs_bats->name ); ?></span>
						<span class="cs-gear__big-sub"><?php echo esc_html( cs_home_get( 'gear_bats_text' ) ); ?></span>
						<span class="cs-gear__big-btn">
							<?php
							/* translators: %s: category name. */
							echo esc_html( sprintf( __( 'Shop %s', 'cricketsansar' ), $cs_bats->name ) );
							?>
						</span>
					</span>
					<span class="cs-gear__big-arrow" aria-hidden="true"><?php cs_icon( 'arrow-right-18' ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( $cs_terms ) : ?>
				<ul class="cs-gear__grid">
					<?php foreach ( $cs_terms as $cs_term ) : ?>
						<?php $cs_thumb = (int) get_term_meta( $cs_term->term_id, 'thumbnail_id', true ); ?>
						<li>
							<a class="cs-gear__card" href="<?php echo esc_url( get_term_link( $cs_term ) ); ?>">
								<span class="cs-gear__img">
									<?php
									if ( $cs_thumb ) {
										echo wp_get_attachment_image( $cs_thumb, 'woocommerce_thumbnail', false, array( 'alt' => '' ) );
									}
									?>
								</span>
								<span class="cs-gear__label">
									<span class="cs-gear__name"><?php echo esc_html( $cs_term->name ); ?></span>
									<span class="cs-gear__arrow" aria-hidden="true"><?php cs_icon( 'arrow-bold-16' ); ?></span>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
