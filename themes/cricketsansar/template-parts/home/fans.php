<?php
/**
 * Home: Fans in CS Gear (Instagram photo strip).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_social    = cs_social_links();
$cs_instagram = isset( $cs_social['instagram'] ) ? $cs_social['instagram'][1] : '';
$cs_handle    = apply_filters( 'cs_home_fans_handle', '@cricketsansarapp' );
?>
<section class="cs-fans" data-cs-dots-scope>
	<div class="cs-container">
		<div class="cs-home-head">
			<div class="cs-home-head__titles">
				<p class="cs-eyebrow cs-fans__eyebrow"><?php esc_html_e( 'Community', 'cricketsansar' ); ?></p>
				<h2 class="cs-home-head__title cs-fans__title"><?php esc_html_e( 'Fans in', 'cricketsansar' ); ?> <span class="cs-hl"><?php esc_html_e( 'CS gear', 'cricketsansar' ); ?></span></h2>
			</div>
			<?php if ( $cs_instagram ) : ?>
				<a class="cs-link-underline cs-home-head__link cs-fans__link" href="<?php echo esc_url( $cs_instagram ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Follow On Instagram', 'cricketsansar' ); ?></a>
			<?php endif; ?>
		</div>

		<ul class="cs-fans__list" data-cs-dots-track>
			<?php for ( $cs_i = 1; $cs_i <= 6; $cs_i++ ) : ?>
				<?php $cs_image = (int) cs_home_get( 'fans_' . $cs_i . '_image' ); ?>
				<li>
					<a class="cs-fans__photo" href="<?php echo esc_url( $cs_instagram ? $cs_instagram : home_url( '/' ) ); ?>" target="_blank" rel="noopener">
						<?php
						if ( $cs_image ) {
							echo wp_get_attachment_image( $cs_image, 'large', false, array( 'alt' => '' ) );
						} else {
							printf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( cs_img( 'fans-' . $cs_i . '.jpg' ) ) );
						}
						?>
						<span class="cs-fans__handle"><?php echo esc_html( $cs_handle ); ?></span>
					</a>
				</li>
			<?php endfor; ?>
		</ul>

		<div class="cs-fans__dots" data-cs-dots aria-hidden="true">
			<?php for ( $cs_i = 1; $cs_i <= 6; $cs_i++ ) : ?>
				<span<?php echo 1 === $cs_i ? ' class="is-active"' : ''; ?>></span>
			<?php endfor; ?>
		</div>

		<?php if ( $cs_instagram ) : ?>
			<a class="cs-fans__btn" href="<?php echo esc_url( $cs_instagram ); ?>" target="_blank" rel="noopener">
				<?php
				/* translators: %s: Instagram handle. */
				echo esc_html( sprintf( __( 'Follow %s', 'cricketsansar' ), $cs_handle ) );
				?>
				<?php cs_icon( 'arrow-right-18' ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
