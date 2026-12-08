<?php
/**
 * Image picker for term edit screens (brand banner, category banner).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Taxonomies whose add/edit screens get the media library and picker script.
 *
 * @return string[]
 */
function cs_term_image_taxonomies() {
	return apply_filters( 'cs_term_image_taxonomies', array( 'product_brand', 'product_cat' ) );
}

/**
 * Image picker markup. Saves the attachment ID in a hidden input.
 *
 * @param string $name        Input name (also the term meta key).
 * @param int    $image_id    Current attachment ID.
 * @param string $description Help text below the picker.
 */
function cs_term_image_picker( $name, $image_id, $description ) {
	$preview = $image_id ? wp_get_attachment_image( $image_id, 'medium', false, array( 'style' => 'max-width:300px;height:auto;display:block;' ) ) : '';
	wp_nonce_field( 'cs_term_image_' . $name, $name . '_nonce' );
	?>
	<div class="cs-term-image" data-cs-term-image>
		<div class="cs-term-image__preview" style="margin-bottom:8px;"><?php echo wp_kses_post( $preview ); ?></div>
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $image_id ? $image_id : '' ); ?>" data-cs-term-image-input>
		<button type="button" class="button" data-cs-term-image-pick><?php esc_html_e( 'Choose image', 'cricketsansar' ); ?></button>
		<button type="button" class="button" data-cs-term-image-remove<?php echo $image_id ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove image', 'cricketsansar' ); ?></button>
	</div>
	<p class="description"><?php echo esc_html( $description ); ?></p>
	<?php
}

/**
 * Save a picked image as term meta.
 *
 * @param int    $term_id Term ID.
 * @param string $name    Input name and meta key.
 */
function cs_term_image_save( $term_id, $name ) {
	$nonce = $name . '_nonce';
	if ( ! isset( $_POST[ $nonce ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce ] ) ), 'cs_term_image_' . $name ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}

	$image_id = isset( $_POST[ $name ] ) ? absint( $_POST[ $name ] ) : 0;
	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		update_term_meta( $term_id, $name, $image_id );
	} else {
		delete_term_meta( $term_id, $name );
	}
}

/**
 * Media library and picker script on the term screens.
 *
 * @param string $hook Admin page.
 */
function cs_term_image_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->taxonomy, cs_term_image_taxonomies(), true ) ) {
		return;
	}

	wp_enqueue_media();

	$title  = esc_js( __( 'Choose image', 'cricketsansar' ) );
	$button = esc_js( __( 'Use this image', 'cricketsansar' ) );
	$script = <<<JS
document.addEventListener('click', function (event) {
	var pick = event.target.closest('[data-cs-term-image-pick]');
	var remove = event.target.closest('[data-cs-term-image-remove]');
	if (!pick && !remove) { return; }
	var box = (pick || remove).closest('[data-cs-term-image]');
	var input = box.querySelector('[data-cs-term-image-input]');
	var preview = box.querySelector('.cs-term-image__preview');
	var removeBtn = box.querySelector('[data-cs-term-image-remove]');
	event.preventDefault();
	if (remove) {
		input.value = '';
		preview.innerHTML = '';
		removeBtn.hidden = true;
		return;
	}
	var frame = wp.media({ title: '{$title}', button: { text: '{$button}' }, library: { type: 'image' }, multiple: false });
	frame.on('select', function () {
		var image = frame.state().get('selection').first().toJSON();
		var size = image.sizes && image.sizes.medium ? image.sizes.medium : image;
		input.value = image.id;
		preview.innerHTML = '';
		var img = document.createElement('img');
		img.src = size.url;
		img.alt = '';
		img.style.cssText = 'max-width:300px;height:auto;display:block;';
		preview.appendChild(img);
		removeBtn.hidden = false;
	});
	frame.open();
});
// Clear the pickers after a term is added with AJAX.
if (window.jQuery) {
	jQuery(document).ajaxComplete(function (e, xhr, settings) {
		if (!settings.data || typeof settings.data !== 'string' || settings.data.indexOf('action=add-tag') === -1) { return; }
		document.querySelectorAll('#addtag [data-cs-term-image]').forEach(function (box) {
			box.querySelector('[data-cs-term-image-input]').value = '';
			box.querySelector('.cs-term-image__preview').innerHTML = '';
			box.querySelector('[data-cs-term-image-remove]').hidden = true;
		});
	});
}
JS;
	wp_add_inline_script( 'media-editor', $script );
}
add_action( 'admin_enqueue_scripts', 'cs_term_image_admin_assets' );
