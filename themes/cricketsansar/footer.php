<?php
/**
 * Site footer.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_columns = array(
	'footer_shop'    => __( 'Shop', 'cricketsansar' ),
	'footer_help'    => __( 'Help', 'cricketsansar' ),
	'footer_account' => __( 'Your account', 'cricketsansar' ),
	'footer_company' => __( 'Cricket Sansar', 'cricketsansar' ),
);
?>
</main>

<footer class="cs-footer">
	<div class="cs-container cs-footer__inner">
		<div class="cs-footer__top">
			<div class="cs-footer__brand">
				<?php cs_logo( 'footer' ); ?>
				<p class="cs-footer__about"><?php esc_html_e( 'The official store of Cricket Sansar. Made with pride in Nepal.', 'cricketsansar' ); ?></p>
				<ul class="cs-footer__social">
					<?php foreach ( cs_social_links() as $cs_icon_name => $cs_social ) : ?>
						<li>
							<a href="<?php echo esc_url( $cs_social[1] ); ?>" target="_blank" rel="noopener">
								<?php cs_icon( $cs_icon_name ); ?>
								<span class="screen-reader-text"><?php echo esc_html( $cs_social[0] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="cs-footer__cols">
				<?php foreach ( $cs_columns as $cs_location => $cs_heading ) : ?>
					<div class="cs-footer__col">
						<h2 class="cs-footer__heading">
							<button class="cs-footer__toggle" type="button" aria-expanded="false" aria-controls="cs-<?php echo esc_attr( $cs_location ); ?>">
								<?php echo esc_html( $cs_heading ); ?>
								<?php cs_icon( 'plus' ); ?>
							</button>
						</h2>
						<div class="cs-footer__panel" id="cs-<?php echo esc_attr( $cs_location ); ?>">
							<?php cs_footer_menu( $cs_location ); ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="cs-footer__payments">
			<div class="cs-footer__pay">
				<p class="cs-footer__label"><?php esc_html_e( 'We accept', 'cricketsansar' ); ?></p>
				<ul class="cs-footer__pay-list">
					<li class="cs-pay cs-pay--esewa"><img src="<?php echo esc_url( cs_img( 'pay-esewa.png' ) ); ?>" alt="<?php esc_attr_e( 'eSewa', 'cricketsansar' ); ?>" loading="lazy" decoding="async"></li>
					<li class="cs-pay cs-pay--khalti"><img src="<?php echo esc_url( cs_img( 'pay-khalti.png' ) ); ?>" alt="<?php esc_attr_e( 'Khalti', 'cricketsansar' ); ?>" loading="lazy" decoding="async"></li>
					<li class="cs-pay cs-pay--visa"><?php cs_icon( 'visa' ); ?><span class="screen-reader-text"><?php esc_html_e( 'VISA', 'cricketsansar' ); ?></span></li>
					<li class="cs-pay cs-pay--mastercard"><span class="cs-pay__clip"><?php cs_icon( 'mastercard' ); ?></span><span class="screen-reader-text"><?php esc_html_e( 'Mastercard', 'cricketsansar' ); ?></span></li>
					<li class="cs-pay cs-pay--cod"><?php cs_icon( 'cash' ); ?><?php esc_html_e( 'Cash on Delivery', 'cricketsansar' ); ?></li>
				</ul>
			</div>

			<div class="cs-footer__app" id="cs-app">
				<p class="cs-footer__label"><?php esc_html_e( 'Get the Cricket Sansar app', 'cricketsansar' ); ?></p>
				<ul class="cs-footer__badges">
					<?php foreach ( cs_app_links() as $cs_icon_name => $cs_app ) : ?>
						<li>
							<a class="cs-footer__badge" href="<?php echo esc_url( $cs_app[1] ); ?>">
								<?php cs_icon( $cs_icon_name ); ?>
								<span class="screen-reader-text"><?php echo esc_html( $cs_app[0] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<div class="cs-footer__bottom">
			<p>
				<?php
				/* translators: %s: current year. */
				echo esc_html( sprintf( __( '© %s Cricket Sansar Pvt. Ltd. All rights reserved.', 'cricketsansar' ), gmdate( 'Y' ) ) );
				?>
			</p>
			<?php cs_footer_menu( 'footer_legal', 'cs-footer__legal' ); ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
