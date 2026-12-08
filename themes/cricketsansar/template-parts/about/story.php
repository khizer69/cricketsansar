<?php
/**
 * About: our story, with the three photo mosaic. On mobile the mosaic moves
 * between the heading and the paragraphs (see about.css).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_story = $args;
?>
<section class="cs-astory">
	<div class="cs-container cs-astory__inner">
		<div class="cs-astory__text">
			<div class="cs-astory__titles">
				<p class="cs-eyebrow cs-about-eyebrow"><?php echo esc_html( $cs_story['eyebrow'] ); ?></p>
				<h2 class="cs-about-title cs-about-title--stack">
					<span><?php echo esc_html( $cs_story['title'] ); ?></span>
					<span class="cs-hl"><?php echo esc_html( $cs_story['highlight'] ); ?></span>
				</h2>
			</div>

			<?php foreach ( $cs_story['paragraphs'] as $cs_paragraph ) : ?>
				<p class="cs-astory__para"><?php cs_about_text( $cs_paragraph[0], $cs_paragraph[1] ); ?></p>
			<?php endforeach; ?>

			<div class="cs-astory__sign">
				<span class="cs-astory__avatar" aria-hidden="true">CS</span>
				<span class="cs-astory__name">
					<strong><?php echo esc_html( $cs_story['signature'] ); ?></strong>
					<span><?php echo esc_html( $cs_story['location'] ); ?></span>
				</span>
			</div>
		</div>

		<div class="cs-astory__mosaic">
			<?php foreach ( $cs_story['images'] as $cs_i => $cs_image ) : ?>
				<span class="cs-astory__photo cs-astory__photo--<?php echo esc_attr( $cs_i + 1 ); ?>">
					<img src="<?php echo esc_url( cs_img( $cs_image ) ); ?>" alt="" loading="lazy" decoding="async">
				</span>
			<?php endforeach; ?>
		</div>
	</div>
</section>
