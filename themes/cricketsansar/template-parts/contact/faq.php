<?php
/**
 * Contact: FAQ accordion (native details/summary, first one open).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_faq  = $args;
$cs_chat = cs_contact_whatsapp_url();
?>
<section class="cs-cfaq">
	<div class="cs-container cs-cfaq__inner">
		<div class="cs-cfaq__side">
			<div class="cs-chero__titles">
				<p class="cs-eyebrow cs-contact-eyebrow"><?php echo esc_html( $cs_faq['eyebrow'] ); ?></p>
				<h2 class="cs-contact-title cs-cfaq__title"><?php echo esc_html( $cs_faq['title'] ); ?> <span class="cs-hl"><?php echo esc_html( $cs_faq['highlight'] ); ?></span></h2>
			</div>
			<p class="cs-cfaq__text"><?php echo esc_html( $cs_faq['text'] ); ?></p>
			<a class="cs-btn cs-cfaq__btn" href="<?php echo esc_url( $cs_chat ); ?>"<?php echo 0 === strpos( $cs_chat, 'http' ) ? ' target="_blank" rel="noopener"' : ''; ?>>
				<?php cs_icon( 'contact-whatsapp-20' ); ?>
				<?php esc_html_e( 'Chat On WhatsApp', 'cricketsansar' ); ?>
			</a>
		</div>

		<div class="cs-cfaq__list">
			<?php foreach ( $cs_faq['items'] as $cs_i => $cs_item ) : ?>
				<?php // contact.js animates opening and closing; without it the details element works as is. ?>
				<details class="cs-cfaq__item<?php echo 0 === $cs_i ? ' is-open' : ''; ?>"<?php echo 0 === $cs_i ? ' open' : ''; ?> data-cs-faq>
					<summary class="cs-cfaq__q">
						<?php echo esc_html( $cs_item[0] ); ?>
						<span class="cs-cfaq__toggle" aria-hidden="true">
							<?php cs_icon( 'plus-16', 'cs-cfaq__plus' ); ?>
							<?php cs_icon( 'minus-16', 'cs-cfaq__minus' ); ?>
						</span>
					</summary>
					<div class="cs-cfaq__body">
						<p class="cs-cfaq__a"><?php echo esc_html( $cs_item[1] ); ?></p>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
