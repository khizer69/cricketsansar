<?php
/**
 * About: our promise (four cards in a 2 x 2 grid).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_promise = $args;
?>
<section class="cs-apromise">
	<div class="cs-container cs-apromise__inner">
		<div class="cs-apromise__side">
			<div class="cs-astory__titles">
				<p class="cs-eyebrow cs-about-eyebrow"><?php echo esc_html( $cs_promise['eyebrow'] ); ?></p>
				<h2 class="cs-about-title cs-about-title--stack">
					<span><?php echo esc_html( $cs_promise['title'] ); ?></span>
					<span class="cs-hl"><?php echo esc_html( $cs_promise['highlight'] ); ?></span>
				</h2>
			</div>
			<p class="cs-apromise__intro"><?php echo esc_html( $cs_promise['text'] ); ?></p>
		</div>

		<ul class="cs-apromise__grid">
			<?php foreach ( $cs_promise['items'] as $cs_item ) : ?>
				<li class="cs-apromise__card">
					<span class="cs-apromise__icon"><?php cs_icon( $cs_item['icon'] ); ?></span>
					<span class="cs-apromise__body">
						<strong class="cs-apromise__title"><?php echo esc_html( $cs_item['title'] ); ?></strong>
						<span class="cs-apromise__text"><?php cs_about_text( $cs_item['text'], $cs_item['text_mobile'] ); ?></span>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
