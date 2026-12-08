<?php
/**
 * Home: Make It Yours (personalised bat, jersey and ball).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="cs-section cs-make">
	<div class="cs-container">
		<div class="cs-home-head">
			<div class="cs-home-head__titles">
				<p class="cs-eyebrow"><?php esc_html_e( 'Personalise', 'cricketsansar' ); ?></p>
				<h2 class="cs-home-head__title"><?php esc_html_e( 'Make it', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'yours', 'cricketsansar' ); ?></span></h2>
			</div>
		</div>

		<ul class="cs-make__list">
			<?php foreach ( cs_home_custom_defaults() as $cs_index => $cs_card ) : ?>
				<?php
				$cs_number = $cs_index + 1;
				$cs_image  = (int) cs_home_get( 'custom_' . $cs_number . '_image' );
				?>
				<li>
					<a class="cs-make__card" href="<?php echo esc_url( cs_home_get( 'custom_' . $cs_number . '_url' ) ); ?>">
						<?php
						if ( $cs_image ) {
							echo wp_get_attachment_image( $cs_image, 'large', false, array( 'class' => 'cs-make__img', 'alt' => '' ) );
						} else {
							printf(
								'<img class="cs-make__img" src="%1$s" alt="" width="%2$d" height="%3$d" style="%4$s" loading="lazy" decoding="async">',
								esc_url( cs_img( $cs_card['image'] ) ),
								(int) $cs_card['size'][0],
								(int) $cs_card['size'][1],
								esc_attr( '--cs-pos:' . $cs_card['position'] )
							);
						}
						?>
						<span class="cs-make__label">
							<span class="cs-make__text">
								<span class="cs-make__eyebrow"><?php echo esc_html( $cs_card['eyebrow'] ); ?></span>
								<span class="cs-make__title"><?php echo esc_html( cs_home_get( 'custom_' . $cs_number . '_title' ) ); ?></span>
							</span>
							<span class="cs-make__arrow" aria-hidden="true">
								<?php cs_icon( 'arrow-bold-18', 'cs-desktop-only' ); ?>
								<?php cs_icon( 'arrow-right-16', 'cs-mobile-only' ); ?>
							</span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
