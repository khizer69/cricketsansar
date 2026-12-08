<?php
/**
 * About: "Got a question?" contact band.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_contact = $args;
$cs_chat    = $cs_contact['chat_url'];
?>
<section class="cs-acontact">
	<div class="cs-container">
		<div class="cs-acontact__band">
			<div class="cs-acontact__text">
				<h2 class="cs-acontact__title"><?php echo esc_html( $cs_contact['title'] ); ?></h2>
				<p class="cs-acontact__sub"><?php cs_about_text( $cs_contact['text'], $cs_contact['text_mobile'] ); ?></p>
			</div>
			<div class="cs-acontact__actions">
				<a class="cs-btn cs-about-btn cs-about-btn--light" href="<?php echo esc_url( $cs_contact['contact_url'] ); ?>">
					<?php esc_html_e( 'Contact Us', 'cricketsansar' ); ?>
					<?php cs_icon( 'arrow-right-18' ); ?>
				</a>
				<a class="cs-btn cs-about-btn cs-about-btn--ink" href="<?php echo esc_url( $cs_chat ); ?>"<?php echo 0 === strpos( $cs_chat, 'https://wa.me/' ) ? ' target="_blank" rel="noopener"' : ''; ?>>
					<?php esc_html_e( 'Chat On WhatsApp', 'cricketsansar' ); ?>
					<?php cs_icon( 'arrow-right-18' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
