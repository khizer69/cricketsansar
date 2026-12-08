<?php
/**
 * About: what we do (three numbered cards; a swipe row on mobile).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_pillars = $args;
?>
<section class="cs-apillars">
	<div class="cs-container">
		<div class="cs-home-head cs-apillars__head">
			<div class="cs-home-head__titles">
				<p class="cs-eyebrow cs-about-eyebrow"><?php echo esc_html( $cs_pillars['eyebrow'] ); ?></p>
				<h2 class="cs-home-head__title cs-about-title"><?php echo esc_html( $cs_pillars['title'] ); ?> <span class="cs-hl"><?php echo esc_html( $cs_pillars['highlight'] ); ?></span></h2>
			</div>
			<p class="cs-apillars__intro"><?php echo esc_html( $cs_pillars['text'] ); ?></p>
		</div>

		<ul class="cs-apillars__list">
			<?php foreach ( $cs_pillars['items'] as $cs_i => $cs_item ) : ?>
				<li class="cs-apillars__card">
					<a class="cs-apillars__media" href="<?php echo esc_url( $cs_item['url'] ); ?>" tabindex="-1" aria-hidden="true">
						<img src="<?php echo esc_url( cs_img( $cs_item['image'] ) ); ?>" alt="" loading="lazy" decoding="async">
						<span class="cs-apillars__num"><?php echo esc_html( sprintf( '%02d', $cs_i + 1 ) ); ?></span>
					</a>
					<div class="cs-apillars__body">
						<h3 class="cs-apillars__title"><?php echo esc_html( $cs_item['title'] ); ?></h3>
						<p class="cs-apillars__text"><?php cs_about_text( $cs_item['text'], $cs_item['text_mobile'] ); ?></p>
						<a class="cs-apillars__link" href="<?php echo esc_url( $cs_item['url'] ); ?>">
							<?php echo esc_html( $cs_item['link'] ); ?>
							<?php cs_icon( 'arrow-right-18' ); ?>
						</a>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
