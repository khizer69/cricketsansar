<?php
/**
 * Contact: the Contact Form 7 form, quick answers and the store card.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_form  = $args['form'];
$cs_help  = $args['help'];
$cs_store = $args['store'];
$cs_id    = cs_contact_form_id();
?>
<section class="cs-cmain">
	<div class="cs-container cs-cmain__inner">
		<div class="cs-cform" id="cs-contact-form">
			<div class="cs-cform__head">
				<h2 class="cs-cform__title"><?php echo esc_html( $cs_form['title'] ); ?></h2>
				<p class="cs-cform__intro"><?php echo esc_html( $cs_form['text'] ); ?></p>
			</div>

			<?php
			if ( $cs_id ) {
				echo do_shortcode( '[contact-form-7 id="' . $cs_id . '" html_class="cs-cform__form"]' );
			} elseif ( current_user_can( 'manage_options' ) ) {
				echo '<p class="cs-cform__missing">' . esc_html__( 'Activate Contact Form 7, then open any admin page once: the theme creates the "Contact page" form for you.', 'cricketsansar' ) . '</p>';
			}
			?>
		</div>

		<aside class="cs-cside">
			<div class="cs-chelp">
				<h2 class="cs-chelp__title"><?php echo esc_html( $cs_help['title'] ); ?></h2>
				<p class="cs-chelp__text"><?php echo esc_html( $cs_help['text'] ); ?></p>
				<ul class="cs-chelp__list">
					<?php foreach ( $cs_help['items'] as $cs_item ) : ?>
						<li>
							<a class="cs-chelp__item" href="<?php echo esc_url( $cs_item[2] ); ?>">
								<span class="cs-chelp__name">
									<strong><?php echo esc_html( $cs_item[0] ); ?></strong>
									<span><?php echo esc_html( $cs_item[1] ); ?></span>
								</span>
								<?php cs_icon( 'arrow-right-18' ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="cs-cstore">
				<div class="cs-cstore__map">
					<?php if ( $cs_store['embed'] ) : ?>
						<iframe src="<?php echo esc_url( $cs_store['embed'] ); ?>" title="<?php echo esc_attr( $cs_store['name'] ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
					<?php else : ?>
						<img class="cs-cstore__roads" src="<?php echo esc_url( cs_img( 'contact-map.svg' ) ); ?>" alt="" width="520" height="220">
						<span class="cs-cstore__pin" aria-hidden="true"><?php cs_icon( 'contact-pin-24' ); ?></span>
					<?php endif; ?>
				</div>
				<div class="cs-cstore__body">
					<h2 class="cs-cstore__name"><?php echo esc_html( $cs_store['name'] ); ?></h2>
					<p class="cs-cstore__address"><?php echo esc_html( $cs_store['address'] ); ?></p>
					<dl class="cs-cstore__hours">
						<?php foreach ( $cs_store['hours'] as $cs_row ) : ?>
							<div>
								<dt><?php echo esc_html( $cs_row[0] ); ?></dt>
								<dd<?php echo $cs_row[2] ? ' class="is-closed"' : ''; ?>><?php echo esc_html( $cs_row[1] ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
					<a class="cs-btn cs-cstore__btn" href="<?php echo esc_url( $cs_store['url'] ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Get Directions', 'cricketsansar' ); ?>
						<?php cs_icon( 'arrow-right-18' ); ?>
					</a>
				</div>
			</div>
		</aside>
	</div>
</section>
