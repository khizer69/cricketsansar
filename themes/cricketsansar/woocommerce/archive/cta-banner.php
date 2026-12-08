<?php
/**
 * Catalog: "Not sure which [bat]?" help banner inside the product grid.
 * Two copies are printed, one placed for desktop and one for mobile.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_object = get_queried_object();
if ( ! $cs_object instanceof WP_Term || 'product_cat' !== $cs_object->taxonomy ) {
	return;
}

$cs_variant  = isset( $args['variant'] ) && 'mobile' === $args['variant'] ? 'mobile' : 'desktop';
$cs_item     = cs_catalog_singular( $cs_object->name );
$cs_settings = cs_catalog_cta_settings();
$cs_heading  = str_replace( '{item}', '%%ITEM%%', $cs_settings['heading'] );
$cs_text     = str_replace( '{item}', $cs_item, $cs_settings['text'] );

// The part from {item} to the end of the heading is red.
$cs_split = strpos( $cs_heading, '%%ITEM%%' );
$cs_lead  = false === $cs_split ? $cs_heading : substr( $cs_heading, 0, $cs_split );
$cs_red   = false === $cs_split ? '' : str_replace( '%%ITEM%%', $cs_item, substr( $cs_heading, $cs_split ) );
$cs_image = apply_filters( 'cs_catalog_cta_image', cs_img( 'catalog-help.jpg' ), $cs_object );
?>
<li class="cs-cta cs-cta--<?php echo esc_attr( $cs_variant ); ?>">
	<img class="cs-cta__img" src="<?php echo esc_url( $cs_image ); ?>" alt="" width="1140" height="1380" loading="lazy" decoding="async">
	<div class="cs-cta__text">
		<p class="cs-cta__title">
			<?php echo esc_html( trim( $cs_lead ) ); ?>
			<?php if ( '' !== $cs_red ) : ?>
				<span><?php echo esc_html( $cs_red ); ?></span>
			<?php endif; ?>
		</p>
		<p class="cs-cta__desc"><?php echo esc_html( $cs_text ); ?></p>
	</div>
	<a class="cs-cta__btn" href="<?php echo esc_url( cs_catalog_cta_url( $cs_item ) ); ?>" target="_blank" rel="noopener">
		<?php cs_icon( 'whatsapp-18', 'cs-cta__wa' ); ?>
		<?php esc_html_e( 'Chat On WhatsApp', 'cricketsansar' ); ?>
		<?php cs_icon( 'arrow-right-18', 'cs-cta__arrow' ); ?>
	</a>
</li>
