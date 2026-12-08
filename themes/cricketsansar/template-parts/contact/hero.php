<?php
/**
 * Contact: hero with the four contact channels.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_hero = $args['hero'];
?>
<section class="cs-chero">
	<div class="cs-container cs-chero__inner">
		<nav class="cs-chero__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php the_title(); ?></span>
		</nav>

		<div class="cs-chero__top">
			<div class="cs-chero__titles">
				<p class="cs-eyebrow cs-contact-eyebrow"><?php echo esc_html( $cs_hero['eyebrow'] ); ?></p>
				<h1 class="cs-contact-title cs-chero__title"><?php echo esc_html( $cs_hero['title'] ); ?> <span class="cs-hl"><?php echo esc_html( $cs_hero['highlight'] ); ?></span></h1>
			</div>
			<div class="cs-chero__side">
				<p class="cs-chero__text"><?php echo esc_html( $cs_hero['text'] ); ?></p>
				<p class="cs-chero__status"><span class="cs-chero__dot" aria-hidden="true"></span><?php echo esc_html( $cs_hero['status'] ); ?></p>
			</div>
		</div>

		<ul class="cs-channels">
			<?php foreach ( $args['channels'] as $cs_channel ) : ?>
				<?php $cs_external = 0 === strpos( $cs_channel['url'], 'http' ); ?>
				<li class="cs-channel<?php echo empty( $cs_channel['accent'] ) ? '' : ' cs-channel--accent'; ?>">
					<span class="cs-channel__icon"><?php cs_icon( $cs_channel['icon'] ); ?></span>
					<span class="cs-channel__text">
						<span class="cs-channel__label"><?php echo esc_html( $cs_channel['label'] ); ?></span>
						<strong class="cs-channel__value"><?php echo esc_html( $cs_channel['value'] ); ?></strong>
						<span class="cs-channel__note"><?php echo esc_html( $cs_channel['note'] ); ?></span>
					</span>
					<a class="cs-channel__link" href="<?php echo esc_url( $cs_channel['url'] ); ?>"<?php echo $cs_external ? ' target="_blank" rel="noopener"' : ''; ?>>
						<?php echo esc_html( $cs_channel['link'] ); ?>
						<?php cs_icon( 'arrow-right-18' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
