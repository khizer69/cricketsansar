<?php
/**
 * Product page: breadcrumb, gallery and buy panel.
 *
 * The buy panel is one add to cart form: size (variations), match-ready
 * add-ons, quantity, Add to cart / Buy It Now and the "Finish the setup"
 * accessories. It works without JavaScript; product.js adds the live
 * price, size switching and the gallery.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $cs_product instanceof WC_Product ) {
	return;
}

$cs_id       = $cs_product->get_id();
$cs_brand    = cs_product_brand( $cs_id );
$cs_top      = cs_product_top_category( $cs_id );
$cs_variable = $cs_product->is_type( 'variable' );
$cs_services = cs_product_services_for( $cs_id );
$cs_setup    = cs_product_setup_items( $cs_product );
$cs_format   = cs_product_price_format();

/*
 * Variations: attributes, the default choice and the data for product.js.
 */
$cs_variations = array();
$cs_attributes = array();
$cs_selected   = array();
$cs_current    = $cs_product;
if ( $cs_variable ) {
	foreach ( $cs_product->get_available_variations( 'objects' ) as $cs_variation ) {
		$cs_variations[] = array(
			'id'      => $cs_variation->get_id(),
			'raw'     => $cs_variation->get_attributes(),
			// Keys as the form fields: attribute_pa_size.
			'attrs'   => array_combine(
				array_map(
					function ( $key ) {
						return 'attribute_' . $key;
					},
					array_keys( $cs_variation->get_attributes() )
				),
				array_values( $cs_variation->get_attributes() )
			),
			'price'   => (float) wc_get_price_to_display( $cs_variation ),
			'regular' => (float) wc_get_price_to_display( $cs_variation, array( 'price' => $cs_variation->get_regular_price() ) ),
			'sku'     => $cs_variation->get_sku() ? $cs_variation->get_sku() : $cs_product->get_sku(),
			'stock'   => $cs_variation->is_in_stock(),
			'low'     => $cs_variation->managing_stock() && $cs_variation->is_in_stock() && $cs_variation->get_stock_quantity() <= max( 1, (int) wc_get_low_stock_amount( $cs_variation ) ),
			'max'     => $cs_variation->get_max_purchase_quantity(),
			'image'   => (int) $cs_variation->get_image_id(),
		);
	}

	foreach ( $cs_product->get_variation_attributes() as $cs_attr => $cs_options ) {
		$cs_terms = taxonomy_exists( $cs_attr ) ? wc_get_product_terms( $cs_id, $cs_attr, array( 'fields' => 'all' ) ) : array();
		$cs_list  = array();
		if ( $cs_terms ) {
			foreach ( $cs_terms as $cs_term ) {
				if ( in_array( $cs_term->slug, $cs_options, true ) ) {
					$cs_list[] = array(
						'value' => $cs_term->slug,
						'short' => $cs_term->name,
						'long'  => '' !== trim( $cs_term->description ) ? wp_strip_all_tags( $cs_term->description ) : $cs_term->name,
					);
				}
			}
		} else {
			foreach ( $cs_options as $cs_option ) {
				$cs_list[] = array(
					'value' => $cs_option,
					'short' => $cs_option,
					'long'  => $cs_option,
				);
			}
		}
		$cs_attributes[ $cs_attr ] = array(
			'label'   => wc_attribute_label( $cs_attr, $cs_product ),
			'options' => $cs_list,
		);
	}

	// Default: the product's default attributes, otherwise the first variation in stock.
	$cs_selected = $cs_product->get_default_attributes();
	if ( ! $cs_selected ) {
		foreach ( $cs_variations as $cs_v ) {
			if ( $cs_v['stock'] ) {
				$cs_selected = $cs_v['raw'];
				break;
			}
		}
	}
	foreach ( $cs_variations as $cs_v ) {
		$cs_match = true;
		foreach ( $cs_selected as $cs_key => $cs_value ) {
			if ( isset( $cs_v['raw'][ $cs_key ] ) && '' !== $cs_v['raw'][ $cs_key ] && $cs_v['raw'][ $cs_key ] !== $cs_value ) {
				$cs_match = false;
			}
		}
		if ( $cs_match ) {
			$cs_current = wc_get_product( $cs_v['id'] );
			break;
		}
	}
}

$cs_price      = (float) wc_get_price_to_display( $cs_current );
$cs_regular    = (float) wc_get_price_to_display( $cs_current, array( 'price' => $cs_current->get_regular_price() ) );
$cs_sku        = $cs_current->get_sku() ? $cs_current->get_sku() : $cs_product->get_sku();
$cs_in_stock   = $cs_current->is_in_stock();
$cs_rating     = (float) $cs_product->get_average_rating();
$cs_reviews    = (int) $cs_product->get_review_count();
$cs_short_text = wp_strip_all_tags( $cs_product->get_short_description() );

// Gallery: main image, gallery images, then the video.
$cs_images = array_values( array_unique( array_filter( array_merge( array( (int) $cs_product->get_image_id() ), array_map( 'intval', $cs_product->get_gallery_image_ids() ) ) ) ) );
$cs_video  = (string) $cs_product->get_meta( '_cs_video_url' );
$cs_badge  = (string) $cs_product->get_meta( '_cs_badge' );
$cs_low    = $cs_current->managing_stock() && $cs_in_stock && $cs_current->get_stock_quantity() <= max( 1, (int) wc_get_low_stock_amount( $cs_current ) );
$cs_wa     = function_exists( 'cs_catalog_cta_settings' ) ? cs_catalog_cta_settings()['number'] : '';
/* translators: %s: product name. */
$cs_wa_msg = sprintf( __( 'Hi, can I see real photos of the %s before I order?', 'cricketsansar' ), $cs_product->get_name() );
$cs_wa_url = '' !== $cs_wa ? 'https://wa.me/' . rawurlencode( $cs_wa ) . '?text=' . rawurlencode( $cs_wa_msg ) : cs_page_url( 'contact', home_url( '/' ) );

// Bats with a size choice get the size guide modal (inc/size-guide.php).
$cs_size_guide = isset( $cs_attributes['pa_size'] ) && function_exists( 'cs_size_guide' ) && cs_product_is_bat( $cs_id );

$cs_data = array(
	'price'      => $cs_price,
	'variations' => $cs_variations,
	'format'     => $cs_format,
	'i18n'       => array(
		'add'      => __( 'Add To Cart', 'cricketsansar' ),
		'soldOut'  => __( 'Out of stock', 'cricketsansar' ),
		'lowStock' => __( 'Low stock', 'cricketsansar' ),
		'choose'   => __( 'Choose a size', 'cricketsansar' ),
		'addAll'   => __( 'Add all', 'cricketsansar' ),
		'removeAll' => __( 'Remove all', 'cricketsansar' ),
		'copied'   => __( 'Link copied', 'cricketsansar' ),
	),
);
?>
<nav class="cs-container cs-pdp-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
	<?php if ( $cs_top ) : ?>
		<span aria-hidden="true">/</span>
		<a href="<?php echo esc_url( get_term_link( $cs_top ) ); ?>"><?php echo esc_html( $cs_top->name ); ?></a>
	<?php endif; ?>
	<?php if ( $cs_brand ) : ?>
		<span aria-hidden="true">/</span>
		<a href="<?php echo esc_url( get_term_link( $cs_brand ) ); ?>"><?php echo esc_html( $cs_brand->name ); ?></a>
	<?php endif; ?>
	<span aria-hidden="true">/</span>
	<span aria-current="page"><?php echo esc_html( $cs_product->get_name() ); ?></span>
</nav>

<div class="cs-container cs-pdp-main">
	<?php /* Gallery */ ?>
	<div class="cs-pdp-gallery" data-cs-gallery>
		<?php if ( count( $cs_images ) > 1 || $cs_video ) : ?>
			<div class="cs-pdp-thumbs">
				<?php foreach ( $cs_images as $cs_index => $cs_image ) : ?>
					<button class="cs-pdp-thumb<?php echo 0 === $cs_index ? ' is-active' : ''; ?>" type="button" data-cs-thumb="<?php echo esc_attr( $cs_index ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: photo number. */ __( 'Show photo %d', 'cricketsansar' ), $cs_index + 1 ) ); ?>"<?php echo 0 === $cs_index ? ' aria-current="true"' : ''; ?>>
						<?php echo wp_get_attachment_image( $cs_image, 'woocommerce_gallery_thumbnail', false, array( 'alt' => '' ) ); ?>
					</button>
				<?php endforeach; ?>
				<?php if ( $cs_video ) : ?>
					<button class="cs-pdp-thumb cs-pdp-thumb--video" type="button" data-cs-video="<?php echo esc_url( $cs_video ); ?>" aria-label="<?php esc_attr_e( 'Play the product video', 'cricketsansar' ); ?>">
						<?php cs_icon( 'pdp-play' ); ?>
					</button>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="cs-pdp-stage">
			<div class="cs-pdp-track" data-cs-track tabindex="0" aria-label="<?php esc_attr_e( 'Product photos', 'cricketsansar' ); ?>">
				<?php if ( $cs_images ) : ?>
					<?php foreach ( $cs_images as $cs_index => $cs_image ) : ?>
						<figure class="cs-pdp-slide" data-image-id="<?php echo esc_attr( $cs_image ); ?>">
							<?php
							echo wp_get_attachment_image(
								$cs_image,
								'woocommerce_single',
								false,
								array(
									'alt'     => 0 === $cs_index ? $cs_product->get_name() : '',
									'loading' => 0 === $cs_index ? 'eager' : 'lazy',
								)
							);
							?>
						</figure>
					<?php endforeach; ?>
				<?php else : ?>
					<figure class="cs-pdp-slide"><?php echo wp_kses_post( wc_placeholder_img( 'woocommerce_single' ) ); ?></figure>
				<?php endif; ?>
			</div>

			<?php if ( $cs_badge || $cs_low || ! $cs_in_stock ) : ?>
				<div class="cs-pdp-tags">
					<?php if ( $cs_badge ) : ?>
						<span class="cs-pdp-tag"><?php echo esc_html( $cs_badge ); ?></span>
					<?php endif; ?>
					<span class="cs-pdp-tag cs-pdp-tag--red" data-cs-stock-tag<?php echo $cs_low || ! $cs_in_stock ? '' : ' hidden'; ?>><?php echo $cs_in_stock ? esc_html__( 'Low stock', 'cricketsansar' ) : esc_html__( 'Out of stock', 'cricketsansar' ); ?></span>
				</div>
			<?php endif; ?>

			<div class="cs-pdp-actions">
				<button class="cs-pdp-action" type="button" data-cs-share aria-label="<?php esc_attr_e( 'Share this product', 'cricketsansar' ); ?>"><?php cs_icon( 'pdp-share' ); ?></button>
			</div>

			<?php if ( count( $cs_images ) > 1 ) : ?>
				<div class="cs-pdp-pager" aria-hidden="true">
					<?php foreach ( $cs_images as $cs_index => $cs_image ) : ?>
						<span class="<?php echo 0 === $cs_index ? 'is-active' : ''; ?>"></span>
					<?php endforeach; ?>
				</div>
				<span class="cs-pdp-counter" aria-hidden="true"><span data-cs-counter>1</span> / <?php echo esc_html( count( $cs_images ) ); ?></span>
			<?php endif; ?>
		</div>
	</div>

	<?php /* Buy panel */ ?>
	<div class="cs-pdp-panel">
		<div class="cs-pdp-head">
			<div class="cs-pdp-meta">
				<?php if ( $cs_brand ) : ?>
					<a class="cs-pdp-brand" href="<?php echo esc_url( get_term_link( $cs_brand ) ); ?>"><?php echo esc_html( $cs_brand->name ); ?></a>
				<?php endif; ?>
				<?php if ( $cs_sku ) : ?>
					<span class="cs-pdp-sku"><?php esc_html_e( 'SKU', 'cricketsansar' ); ?>&nbsp; <span data-cs-sku><?php echo esc_html( $cs_sku ); ?></span></span>
				<?php endif; ?>
			</div>
			<h1 class="cs-pdp-title"><?php echo esc_html( $cs_product->get_name() ); ?></h1>
			<a class="cs-pdp-rating" href="#cs-pdp-reviews">
				<span class="cs-pdp-stars" aria-hidden="true">
					<?php for ( $cs_i = 1; $cs_i <= 5; $cs_i++ ) : ?>
						<span class="<?php echo $cs_reviews && $cs_i <= round( $cs_rating ) ? 'is-on' : ''; ?>"><?php cs_icon( 'pdp-star' ); ?></span>
					<?php endfor; ?>
				</span>
				<span class="cs-pdp-rating__text">
					<?php
					if ( $cs_reviews ) {
						/* translators: 1: average rating, 2: number of reviews. */
						echo esc_html( sprintf( _n( '%1$s  ·  %2$s review', '%1$s  ·  %2$s reviews', $cs_reviews, 'cricketsansar' ), number_format_i18n( $cs_rating, 1 ), number_format_i18n( $cs_reviews ) ) );
					} else {
						esc_html_e( 'No reviews yet  ·  Be the first to review', 'cricketsansar' );
					}
					?>
				</span>
			</a>
			<div class="cs-pdp-price">
				<span class="cs-pdp-price__now" data-cs-price><?php echo wp_kses_post( wc_price( $cs_price ) ); ?></span>
				<del class="cs-pdp-price__was" data-cs-was<?php echo $cs_regular > $cs_price ? '' : ' hidden'; ?>><?php echo wp_kses_post( wc_price( $cs_regular ) ); ?></del>
				<span class="cs-pdp-price__tax"><?php esc_html_e( 'Tax included', 'cricketsansar' ); ?></span>
			</div>
		</div>

		<?php if ( '' !== $cs_short_text ) : ?>
			<p class="cs-pdp-intro"><?php echo esc_html( $cs_short_text ); ?></p>
		<?php endif; ?>

		<hr class="cs-pdp-rule">

		<form class="cs-pdp-form" method="post" action="<?php echo esc_url( $cs_product->get_permalink() ); ?>" enctype="multipart/form-data" data-cs-pdp data-product="<?php echo esc_attr( wp_json_encode( $cs_data ) ); ?>">
			<input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $cs_id ); ?>">

			<?php if ( $cs_variable ) : ?>
				<input type="hidden" name="product_id" value="<?php echo esc_attr( $cs_id ); ?>">
				<input type="hidden" name="variation_id" value="<?php echo esc_attr( $cs_current->get_id() !== $cs_id ? $cs_current->get_id() : 0 ); ?>" data-cs-variation>
				<?php foreach ( $cs_attributes as $cs_attr => $cs_info ) : ?>
					<?php
					$cs_key   = 'attribute_' . sanitize_title( $cs_attr );
					$cs_value = isset( $cs_selected[ sanitize_title( $cs_attr ) ] ) ? $cs_selected[ sanitize_title( $cs_attr ) ] : '';
					$cs_name  = '';
					foreach ( $cs_info['options'] as $cs_option ) {
						if ( $cs_option['value'] === $cs_value ) {
							$cs_name = $cs_option['long'];
						}
					}
					?>
					<div class="cs-pdp-size" role="group" aria-label="<?php echo esc_attr( $cs_info['label'] ); ?>" data-cs-attr="<?php echo esc_attr( $cs_key ); ?>">
						<div class="cs-pdp-size__head">
							<p class="cs-pdp-size__label">
								<span><?php echo esc_html( $cs_info['label'] ); ?>:</span>
								<strong data-cs-attr-name><?php echo esc_html( $cs_name ); ?></strong>
							</p>
							<?php if ( 'pa_size' === $cs_attr ) : ?>
								<a class="cs-pdp-size__guide" href="<?php echo esc_url( cs_page_url( 'size-guide' ) ); ?>"<?php echo $cs_size_guide ? ' data-cs-sg-open aria-haspopup="dialog" aria-controls="cs-size-guide"' : ''; ?>><?php esc_html_e( 'Size guide', 'cricketsansar' ); ?></a>
							<?php endif; ?>
						</div>
						<input type="hidden" name="<?php echo esc_attr( $cs_key ); ?>" value="<?php echo esc_attr( $cs_value ); ?>" data-cs-attr-input>
						<div class="cs-pdp-size__options" role="radiogroup" aria-label="<?php echo esc_attr( $cs_info['label'] ); ?>">
							<?php foreach ( $cs_info['options'] as $cs_option ) : ?>
								<button class="cs-pdp-size__option<?php echo $cs_option['value'] === $cs_value ? ' is-active' : ''; ?>" type="button" role="radio" aria-checked="<?php echo $cs_option['value'] === $cs_value ? 'true' : 'false'; ?>" data-value="<?php echo esc_attr( $cs_option['value'] ); ?>" data-long="<?php echo esc_attr( $cs_option['long'] ); ?>"><?php echo esc_html( $cs_option['short'] ); ?></button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>

			<?php if ( $cs_services ) : ?>
				<div class="cs-pdp-addons">
					<p class="cs-pdp-addons__title"><?php esc_html_e( 'Make it match-ready', 'cricketsansar' ); ?></p>
					<?php foreach ( $cs_services as $cs_key => $cs_service ) : ?>
						<div class="cs-pdp-addon" data-cs-service="<?php echo esc_attr( $cs_key ); ?>" data-price="<?php echo esc_attr( $cs_service['price'] ); ?>">
							<span class="cs-pdp-addon__icon" aria-hidden="true"><?php cs_icon( $cs_service['icon'] ); ?></span>
							<span class="cs-pdp-addon__text">
								<span class="cs-pdp-addon__name" id="<?php echo esc_attr( 'cs-addon-' . $cs_key ); ?>"><?php echo esc_html( $cs_service['label'] ); ?></span>
								<span class="cs-pdp-addon__note">
									+ <?php echo wp_kses_post( wc_price( $cs_service['price'] ) ); ?> ·
									<span class="cs-pdp-addon__long"><?php echo esc_html( $cs_service['note'] ); ?></span><span class="cs-pdp-addon__short"><?php echo esc_html( $cs_service['note_short'] ); ?></span>
								</span>
							</span>
							<span class="cs-pdp-yesno" role="radiogroup" aria-labelledby="<?php echo esc_attr( 'cs-addon-' . $cs_key ); ?>">
								<label class="cs-pdp-yesno__opt">
									<input type="radio" name="<?php echo esc_attr( 'cs_service[' . $cs_key . ']' ); ?>" value="1">
									<span><?php esc_html_e( 'Yes', 'cricketsansar' ); ?></span>
								</label>
								<label class="cs-pdp-yesno__opt">
									<input type="radio" name="<?php echo esc_attr( 'cs_service[' . $cs_key . ']' ); ?>" value="0" checked>
									<span><?php esc_html_e( 'No', 'cricketsansar' ); ?></span>
								</label>
								<button class="cs-pdp-switch" type="button" role="switch" aria-checked="false" aria-labelledby="<?php echo esc_attr( 'cs-addon-' . $cs_key ); ?>"></button>
							</span>
							<?php if ( $cs_service['text'] ) : ?>
								<label class="cs-pdp-addon__field">
									<span class="screen-reader-text"><?php esc_html_e( 'Name or initials', 'cricketsansar' ); ?></span>
									<input type="text" name="<?php echo esc_attr( 'cs_service_text[' . $cs_key . ']' ); ?>" maxlength="<?php echo esc_attr( $cs_service['max'] ); ?>" placeholder="<?php echo esc_attr( sprintf( /* translators: %d: maximum characters. */ __( 'Name or initials (up to %d letters)', 'cricketsansar' ), $cs_service['max'] ) ); ?>" autocomplete="off" data-cs-service-text>
								</label>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="cs-pdp-cart">
				<div class="cs-pdp-qty">
					<button type="button" data-cs-qty="-1" aria-label="<?php esc_attr_e( 'Decrease quantity', 'cricketsansar' ); ?>"><?php cs_icon( 'pdp-minus' ); ?></button>
					<label class="screen-reader-text" for="cs-pdp-qty"><?php esc_html_e( 'Quantity', 'cricketsansar' ); ?></label>
					<input id="cs-pdp-qty" type="number" name="quantity" value="1" min="1" max="<?php echo esc_attr( $cs_current->get_max_purchase_quantity() > 0 ? $cs_current->get_max_purchase_quantity() : '' ); ?>" step="1" inputmode="numeric" data-cs-qty-input>
					<button type="button" data-cs-qty="1" aria-label="<?php esc_attr_e( 'Increase quantity', 'cricketsansar' ); ?>"><?php cs_icon( 'pdp-plus' ); ?></button>
				</div>
				<button class="cs-pdp-add" type="submit" name="cs_add" value="1" data-cs-add<?php disabled( ! $cs_in_stock ); ?>>
					<span data-cs-add-label>
						<?php
						if ( $cs_in_stock ) {
							echo esc_html__( 'Add To Cart', 'cricketsansar' ) . '&nbsp; · &nbsp;' . wp_kses_post( wc_price( $cs_price ) );
						} else {
							esc_html_e( 'Out of stock', 'cricketsansar' );
						}
						?>
					</span>
					<?php cs_icon( 'arrow-right-18', 'cs-pdp-btn-arrow' ); ?>
				</button>
			</div>
			<button class="cs-pdp-buy" type="submit" name="cs_buy_now" value="1"<?php disabled( ! $cs_in_stock ); ?>>
				<?php esc_html_e( 'Buy It Now', 'cricketsansar' ); ?>
				<?php cs_icon( 'arrow-right-18', 'cs-pdp-btn-arrow' ); ?>
			</button>

			<?php if ( $cs_setup ) : ?>
				<?php $cs_setup_total = array_sum( array_map( 'wc_get_price_to_display', $cs_setup ) ); ?>
				<div class="cs-pdp-setup" data-cs-setup>
					<div class="cs-pdp-setup__head">
						<div>
							<p class="cs-pdp-setup__title"><?php esc_html_e( 'Finish the setup', 'cricketsansar' ); ?></p>
							<p class="cs-pdp-setup__sub"><?php echo esc_html( $cs_variable || $cs_services ? __( 'Add these with your bat', 'cricketsansar' ) : __( 'Add these to your order', 'cricketsansar' ) ); ?></p>
						</div>
						<button class="cs-pdp-setup__all" type="button" data-cs-setup-all>
							<?php
							/* translators: 1: number of items, 2: total price. */
							echo wp_kses_post( sprintf( __( 'Add all %1$s · %2$s', 'cricketsansar' ), number_format_i18n( count( $cs_setup ) ), wc_price( $cs_setup_total ) ) );
							?>
						</button>
					</div>
					<?php foreach ( $cs_setup as $cs_item ) : ?>
						<?php $cs_item_brand = cs_product_brand( $cs_item->get_id() ); ?>
						<label class="cs-pdp-setup__item">
							<input type="checkbox" name="cs_setup[]" value="<?php echo esc_attr( $cs_item->get_id() ); ?>">
							<span class="cs-pdp-setup__img"><?php echo wp_kses_post( $cs_item->get_image( 'woocommerce_gallery_thumbnail', array( 'alt' => '' ) ) ); ?></span>
							<span class="cs-pdp-setup__text">
								<span class="cs-pdp-setup__name"><?php echo esc_html( $cs_item->get_name() ); ?></span>
								<span class="cs-pdp-setup__brand">
									<?php echo esc_html( $cs_item_brand ? $cs_item_brand->name : '' ); ?><span class="cs-pdp-setup__mprice"><?php echo $cs_item_brand ? ' · ' : ''; ?><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $cs_item ) ) ); ?></span>
								</span>
							</span>
							<span class="cs-pdp-setup__price"><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $cs_item ) ) ); ?></span>
							<span class="cs-pdp-setup__box" aria-hidden="true"><?php cs_icon( 'pdp-check' ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</form>

		<a class="cs-pdp-photos" href="<?php echo esc_url( $cs_wa_url ); ?>" target="_blank" rel="noopener">
			<?php cs_icon( 'pdp-camera', 'cs-pdp-photos__icon' ); ?>
			<span class="cs-pdp-photos__text">
				<span class="cs-pdp-photos__title"><?php esc_html_e( 'See real photos of this bat', 'cricketsansar' ); ?></span>
				<span class="cs-pdp-photos__sub">
					<span class="cs-pdp-photos__long"><?php esc_html_e( 'Grains, ping and weight, sent on WhatsApp before you pay', 'cricketsansar' ); ?></span>
					<span class="cs-pdp-photos__short"><?php esc_html_e( 'Grains, ping and weight on WhatsApp', 'cricketsansar' ); ?></span>
				</span>
			</span>
			<span class="cs-pdp-photos__cta"><?php esc_html_e( 'Ask Us', 'cricketsansar' ); ?> &rarr;</span>
		</a>

		<ul class="cs-pdp-trust">
			<li>
				<?php cs_icon( 'pdp-shield', 'cs-pdp-trust__icon' ); ?>
				<strong><?php esc_html_e( '100% original', 'cricketsansar' ); ?></strong>
				<span>
					<?php
					if ( $cs_brand ) {
						/* translators: %s: brand name. */
						echo '<span class="cs-pdp-trust__long">' . esc_html( sprintf( __( 'Sourced from %s', 'cricketsansar' ), $cs_brand->name ) ) . '</span><span class="cs-pdp-trust__short">' . esc_html( sprintf( /* translators: %s: brand name. */ __( 'From %s', 'cricketsansar' ), $cs_brand->name ) ) . '</span>';
					} else {
						esc_html_e( 'From Cricket Sansar', 'cricketsansar' );
					}
					?>
				</span>
			</li>
			<li>
				<?php cs_icon( 'pdp-truck', 'cs-pdp-trust__icon' ); ?>
				<strong><?php esc_html_e( 'Fast dispatch', 'cricketsansar' ); ?></strong>
				<span><span class="cs-pdp-trust__long"><?php esc_html_e( 'Valley in 1-2 days', 'cricketsansar' ); ?></span><span class="cs-pdp-trust__short"><?php esc_html_e( 'Valley 1-2 days', 'cricketsansar' ); ?></span></span>
			</li>
			<li>
				<?php cs_icon( 'pdp-chat', 'cs-pdp-trust__icon' ); ?>
				<strong><?php esc_html_e( 'Expert advice', 'cricketsansar' ); ?></strong>
				<span><span class="cs-pdp-trust__long"><?php esc_html_e( 'Talk to a cricketer', 'cricketsansar' ); ?></span><span class="cs-pdp-trust__short"><?php esc_html_e( 'Talk to us', 'cricketsansar' ); ?></span></span>
			</li>
		</ul>

		<?php
		// Details accordion: the product description, then the shared texts.
		$cs_desc    = $cs_product->get_description();
		$cs_points  = cs_product_description_points( $cs_desc );
		$cs_details = array();
		if ( '' !== trim( wp_strip_all_tags( $cs_desc ) ) ) {
			$cs_details['description'] = array(
				'title'  => __( 'Description', 'cricketsansar' ),
				'points' => $cs_points,
				'html'   => $cs_points ? '' : $cs_desc,
			);
		}
		foreach ( cs_product_info_sections() as $cs_key => $cs_section ) {
			$cs_details[ $cs_key ] = array(
				'title'  => $cs_section['title'],
				'points' => array_filter( array_map( 'trim', explode( "\n", $cs_section['text'] ) ) ),
				'html'   => '',
			);
		}
		$cs_number = 0;
		?>
		<div class="cs-pdp-details" data-cs-accordion>
			<?php foreach ( $cs_details as $cs_key => $cs_detail ) : ?>
				<?php ++$cs_number; ?>
				<details class="cs-pdp-detail" name="cs-pdp-details"<?php echo 1 === $cs_number ? ' open' : ''; ?>>
					<summary class="cs-pdp-detail__head">
						<span class="cs-pdp-detail__num"><?php echo esc_html( sprintf( '%02d', $cs_number ) ); ?></span>
						<span class="cs-pdp-detail__title"><?php echo esc_html( $cs_detail['title'] ); ?></span>
						<span class="cs-pdp-detail__toggle" aria-hidden="true"><?php cs_icon( 'pdp-acc' ); ?></span>
					</summary>
					<div class="cs-pdp-detail__body">
						<?php if ( $cs_detail['points'] ) : ?>
							<ul class="cs-pdp-points">
								<?php foreach ( $cs_detail['points'] as $cs_point ) : ?>
									<li><?php echo esc_html( $cs_point ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<div class="cs-pdp-detail__html"><?php echo wp_kses_post( wpautop( $cs_detail['html'] ) ); ?></div>
						<?php endif; ?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<div class="cs-pdp-video" data-cs-video-modal hidden>
	<div class="cs-pdp-video__overlay" data-cs-video-close></div>
	<div class="cs-pdp-video__box" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Product video', 'cricketsansar' ); ?>">
		<button class="cs-pdp-video__close" type="button" data-cs-video-close aria-label="<?php esc_attr_e( 'Close video', 'cricketsansar' ); ?>"><?php cs_icon( 'close-18' ); ?></button>
		<div class="cs-pdp-video__frame" data-cs-video-frame></div>
	</div>
</div>

<?php
if ( $cs_size_guide ) {
	cs_size_guide( isset( $cs_selected['pa_size'] ) ? $cs_selected['pa_size'] : 'sh' );
}
