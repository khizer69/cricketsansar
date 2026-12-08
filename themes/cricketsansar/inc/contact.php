<?php
/**
 * Contact page: editable details (Customizer), copy with the Figma text as
 * defaults, and the Contact Form 7 form used by the page.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug of the Contact Form 7 form the theme creates and shows on the page.
 */
const CS_CONTACT_FORM_SLUG = 'cs-contact';

/**
 * Whether the current request is the Contact page template.
 *
 * @return bool
 */
function cs_is_contact_page() {
	return is_page_template( 'page-templates/template-contact.php' );
}

/* ==========================================================================
   Settings
   ========================================================================== */

/**
 * Contact details from the Customizer, with the Figma text as defaults.
 *
 * @return array
 */
function cs_contact_settings() {
	return array(
		'phone'      => get_theme_mod( 'cs_contact_phone', '+977 01-XXXXXXX' ),
		'email'      => get_theme_mod( 'cs_contact_email', 'support@cricketsansar.com' ),
		'city'       => get_theme_mod( 'cs_contact_city', __( 'Kathmandu, Nepal', 'cricketsansar' ) ),
		'address'    => get_theme_mod( 'cs_contact_address', __( 'Street address, Kathmandu, Nepal', 'cricketsansar' ) ),
		'directions' => get_theme_mod( 'cs_contact_directions', 'https://www.google.com/maps/search/?api=1&query=Cricket+Sansar+Kathmandu' ),
		'map_embed'  => get_theme_mod( 'cs_contact_map_embed', '' ),
	);
}

/**
 * Customizer: Contact page.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function cs_contact_register_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'cs_contact',
		array(
			'title'       => __( 'Contact page', 'cricketsansar' ),
			'description' => __( 'Details on the Contact us page. The WhatsApp number is set in "Catalog help banner".', 'cricketsansar' ),
			'priority'    => 47,
		)
	);

	$defaults = cs_contact_settings();
	$fields   = array(
		'cs_contact_phone'      => array( __( 'Phone number', 'cricketsansar' ), 'text', $defaults['phone'], 'sanitize_text_field' ),
		'cs_contact_email'      => array( __( 'Email', 'cricketsansar' ), 'email', $defaults['email'], 'sanitize_email' ),
		'cs_contact_city'       => array( __( 'Store city (contact card)', 'cricketsansar' ), 'text', $defaults['city'], 'sanitize_text_field' ),
		'cs_contact_address'    => array( __( 'Store address (store card)', 'cricketsansar' ), 'text', $defaults['address'], 'sanitize_text_field' ),
		'cs_contact_directions' => array( __( 'Directions link (Google Maps)', 'cricketsansar' ), 'url', $defaults['directions'], 'esc_url_raw' ),
		'cs_contact_map_embed'  => array( __( 'Map embed URL (optional, Google Maps "Embed a map" src). Leave empty to show the map illustration.', 'cricketsansar' ), 'url', '', 'esc_url_raw' ),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[2],
				'sanitize_callback' => $field[3],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'cs_contact',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'cs_contact_register_customizer' );

/**
 * WhatsApp number for display, for example "+977 9800000000", or the design
 * placeholder when no number is set.
 *
 * @return string
 */
function cs_contact_whatsapp_display() {
	$number = function_exists( 'cs_catalog_cta_settings' ) ? cs_catalog_cta_settings()['number'] : '';
	if ( '' === $number ) {
		return '+977 98XX-XXXXXX';
	}
	if ( 0 === strpos( $number, '977' ) ) {
		return '+977 ' . substr( $number, 3 );
	}
	return '+' . $number;
}

/**
 * WhatsApp chat link, or the form on this page when no number is set.
 *
 * @return string
 */
function cs_contact_whatsapp_url() {
	$number = function_exists( 'cs_catalog_cta_settings' ) ? cs_catalog_cta_settings()['number'] : '';
	if ( '' === $number ) {
		return '#cs-contact-form';
	}
	return 'https://wa.me/' . rawurlencode( $number ) . '?text=' . rawurlencode( __( 'Hi Cricket Sansar team,', 'cricketsansar' ) );
}

/* ==========================================================================
   Content
   ========================================================================== */

/**
 * Contact page content.
 *
 * @return array
 */
function cs_contact_content() {
	$s   = cs_contact_settings();
	$wc  = function_exists( 'wc_get_account_endpoint_url' );
	$tel = preg_replace( '/[^\d+]/', '', $s['phone'] );

	return apply_filters(
		'cs_contact_content',
		array(
			'hero'     => array(
				'eyebrow'   => __( 'Contact us', 'cricketsansar' ),
				'title'     => __( 'Talk to a', 'cricketsansar' ),
				'highlight' => __( 'cricketer', 'cricketsansar' ),
				'text'      => __( 'Orders, sizing, custom kits or just choosing your first bat — the CS team is here to help. WhatsApp is the fastest way to reach us.', 'cricketsansar' ),
				'status'    => __( 'Online now · usually replies within the hour', 'cricketsansar' ),
			),
			'channels' => array(
				array(
					'icon'   => 'contact-whatsapp',
					'label'  => __( 'WhatsApp', 'cricketsansar' ),
					'value'  => cs_contact_whatsapp_display(),
					'note'   => __( 'Fastest · 9am – 8pm', 'cricketsansar' ),
					'link'   => __( 'Chat Now', 'cricketsansar' ),
					'url'    => cs_contact_whatsapp_url(),
					'accent' => true,
				),
				array(
					'icon'  => 'contact-phone',
					'label' => __( 'Call us', 'cricketsansar' ),
					'value' => $s['phone'],
					'note'  => __( 'Sun – Fri · 10am – 6pm', 'cricketsansar' ),
					'link'  => __( 'Call Now', 'cricketsansar' ),
					'url'   => 'tel:' . $tel,
				),
				array(
					'icon'  => 'contact-mail',
					'label' => __( 'Email', 'cricketsansar' ),
					'value' => $s['email'],
					'note'  => __( 'We reply within 24 hours', 'cricketsansar' ),
					'link'  => __( 'Send Email', 'cricketsansar' ),
					'url'   => 'mailto:' . $s['email'],
				),
				array(
					'icon'  => 'contact-pin',
					'label' => __( 'Visit the store', 'cricketsansar' ),
					'value' => $s['city'],
					'note'  => __( 'Sun – Fri · 10am – 7pm', 'cricketsansar' ),
					'link'  => __( 'Get Directions', 'cricketsansar' ),
					'url'   => $s['directions'],
				),
			),
			'form'     => array(
				'title' => __( 'Send us a message', 'cricketsansar' ),
				'text'  => __( 'Fill this in and the right person from our team will get back to you.', 'cricketsansar' ),
			),
			'help'     => array(
				'title' => __( 'Quick answers', 'cricketsansar' ),
				'text'  => __( 'Most questions are sorted here in a click.', 'cricketsansar' ),
				'items' => array(
					array( __( 'Track your order', 'cricketsansar' ), __( 'Live status of your delivery', 'cricketsansar' ), cs_page_url( 'track-order', $wc ? wc_get_account_endpoint_url( 'orders' ) : '' ) ),
					array( __( 'Returns & swaps', 'cricketsansar' ), __( '7-day size swaps', 'cricketsansar' ), cs_page_url( 'returns' ) ),
					array( __( 'Size guide', 'cricketsansar' ), __( 'Bats, gloves, pads & shoes', 'cricketsansar' ), cs_page_url( 'size-guide' ) ),
					array( __( 'Shipping & delivery', 'cricketsansar' ), __( 'Valley 1–2 days, Nepal-wide', 'cricketsansar' ), cs_page_url( 'delivery' ) ),
					array( __( 'Custom team kits', 'cricketsansar' ), __( 'Jerseys, caps & bulk orders', 'cricketsansar' ), cs_page_url( 'custom-jersey', cs_category_url( 'jerseys', __( 'Jerseys', 'cricketsansar' ) ) ) ),
				),
			),
			'store'    => array(
				'name'    => __( 'Cricket Sansar Store', 'cricketsansar' ),
				'address' => $s['address'],
				'hours'   => array(
					array( __( 'Sunday – Friday', 'cricketsansar' ), __( '10:00am – 7:00pm', 'cricketsansar' ), false ),
					array( __( 'Saturday', 'cricketsansar' ), __( 'Closed', 'cricketsansar' ), true ),
				),
				'url'     => $s['directions'],
				'embed'   => $s['map_embed'],
			),
			'faq'      => array(
				'eyebrow'   => __( 'FAQ', 'cricketsansar' ),
				'title'     => __( 'Before you', 'cricketsansar' ),
				'highlight' => __( 'ask', 'cricketsansar' ),
				'text'      => __( 'The questions we hear most. Still stuck? We’re one message away.', 'cricketsansar' ),
				'items'     => array(
					array( __( 'How long does delivery take?', 'cricketsansar' ), __( 'Kathmandu valley orders arrive in 1–2 days. Outside the valley, most orders arrive in 3–5 working days.', 'cricketsansar' ) ),
					array( __( 'Can I swap a size?', 'cricketsansar' ), __( 'Yes. Swap any unused item for a different size within 7 days of delivery. Message us with your order number and we’ll sort it out.', 'cricketsansar' ) ),
					array( __( 'Do you offer cash on delivery?', 'cricketsansar' ), __( 'Yes, cash on delivery is available across Nepal. You can also pay with eSewa, Khalti, Visa or Mastercard.', 'cricketsansar' ) ),
					array( __( 'Are your products genuine?', 'cricketsansar' ), __( 'Always. Every product comes straight from the brand or its official distributor in Nepal.', 'cricketsansar' ) ),
					array( __( 'Can I see a bat before buying?', 'cricketsansar' ), __( 'Visit our Kathmandu store to pick up and knock in bats, or ask us on WhatsApp for photos, weight and grain count.', 'cricketsansar' ) ),
					array( __( 'Do you do club or bulk orders?', 'cricketsansar' ), __( 'Yes. We kit out clubs, schools and corporate teams with custom jerseys, caps and gear. Choose “Bulk / club order” in the form and we’ll get back to you with a quote.', 'cricketsansar' ) ),
				),
			),
			'follow'   => array(
				'title' => __( 'Follow the game with us', 'cricketsansar' ),
				'text'  => __( 'Match updates, new drops and fan photos — every day.', 'cricketsansar' ),
			),
		)
	);
}

/* ==========================================================================
   Contact Form 7
   ========================================================================== */

/**
 * Form markup in Contact Form 7 syntax, matching the Figma form.
 *
 * @return string
 */
function cs_contact_form_template() {
	$req = '<span class="cs-cform__req" aria-hidden="true">*</span>';

	return '<div class="cs-cform__row">
	<div class="cs-cform__field">
		<label class="cs-cform__label" for="cs-cf-name">' . __( 'Full name', 'cricketsansar' ) . ' ' . $req . '</label>
		[text* full-name id:cs-cf-name autocomplete:name placeholder "Aarav Shrestha"]
	</div>
	<div class="cs-cform__field">
		<label class="cs-cform__label" for="cs-cf-phone">' . __( 'Phone', 'cricketsansar' ) . ' ' . $req . '</label>
		[tel* phone id:cs-cf-phone autocomplete:tel placeholder "98XX XXX XXX"]
	</div>
</div>
<div class="cs-cform__row">
	<div class="cs-cform__field">
		<label class="cs-cform__label" for="cs-cf-email">' . __( 'Email', 'cricketsansar' ) . '</label>
		[email your-email id:cs-cf-email autocomplete:email placeholder "you@example.com"]
	</div>
	<div class="cs-cform__field">
		<label class="cs-cform__label" for="cs-cf-order">' . __( 'Order number', 'cricketsansar' ) . '</label>
		[text order-number id:cs-cf-order placeholder "Optional, e.g. CS-10482"]
	</div>
</div>
<fieldset class="cs-cform__topic">
	<legend class="cs-cform__label">' . __( 'What’s it about?', 'cricketsansar' ) . ' ' . $req . '</legend>
	[radio topic use_label_element default:1 "My order" "Sizing help" "Custom team kit" "Returns & swaps" "Bulk / club order" "Something else"]
</fieldset>
<div class="cs-cform__field">
	<label class="cs-cform__label" for="cs-cf-message">' . __( 'Message', 'cricketsansar' ) . ' ' . $req . '</label>
	[textarea* your-message id:cs-cf-message placeholder "Tell us what you need — product name, size, height or anything that helps."]
</div>
<label class="cs-cform__attach">
	' . cs_get_icon( 'contact-clip', 'cs-cform__attach-icon' ) . '
	<span class="cs-cform__attach-text" data-cs-attach-text>' . __( 'Attach a photo (optional) — logo, damaged item or size chart', 'cricketsansar' ) . '</span>
	[file photo id:cs-cf-photo filetypes:jpg|jpeg|png|webp|heic limit:5mb]
</label>
<div class="cs-cform__submit">
	<p class="cs-cform__note">' . __( 'By sending, you agree to our', 'cricketsansar' ) . ' [cs_privacy_link].</p>
	<button type="submit" class="cs-btn cs-cform__btn wpcf7-submit">' . __( 'Send Message', 'cricketsansar' ) . ' ' . cs_get_icon( 'arrow-right-18' ) . '</button>
</div>';
}

/**
 * Mail sent to the site admin for each message.
 *
 * @return array Contact Form 7 mail properties.
 */
function cs_contact_form_mail() {
	return array(
		'active'             => true,
		'subject'            => '[_site_title] ' . __( 'contact', 'cricketsansar' ) . ': [topic] — [full-name]',
		'sender'             => '[_site_title] <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
		'recipient'          => '[_site_admin_email]',
		'body'               => __( 'Name', 'cricketsansar' ) . ": [full-name]\n" .
			__( 'Phone', 'cricketsansar' ) . ": [phone]\n" .
			__( 'Email', 'cricketsansar' ) . ": [your-email]\n" .
			__( 'Order number', 'cricketsansar' ) . ": [order-number]\n" .
			__( 'Topic', 'cricketsansar' ) . ": [topic]\n\n" .
			"[your-message]\n\n-- \n" .
			__( 'Sent from the Contact us page on', 'cricketsansar' ) . ' [_site_title] ([_site_url])',
		'additional_headers' => 'Reply-To: [your-email]',
		'attachments'        => '[photo]',
		'use_html'           => false,
		'exclude_blank'      => true,
	);
}

/**
 * Create the theme's Contact Form 7 form once, if it does not exist yet.
 */
function cs_contact_create_form() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) || ! current_user_can( 'manage_options' ) || cs_contact_form_id() ) {
		return;
	}

	$form = WPCF7_ContactForm::get_template( array( 'title' => __( 'Contact page', 'cricketsansar' ) ) );
	$form->set_properties(
		array(
			'form' => cs_contact_form_template(),
			'mail' => cs_contact_form_mail(),
		)
	);
	$id = $form->save();

	if ( $id ) {
		wp_update_post(
			array(
				'ID'        => $id,
				'post_name' => CS_CONTACT_FORM_SLUG,
			)
		);
	}
}
add_action( 'admin_init', 'cs_contact_create_form' );

/**
 * ID of the theme's Contact Form 7 form, or 0.
 *
 * @return int
 */
function cs_contact_form_id() {
	if ( ! post_type_exists( 'wpcf7_contact_form' ) ) {
		return 0;
	}
	$forms = get_posts(
		array(
			'post_type'   => 'wpcf7_contact_form',
			'name'        => CS_CONTACT_FORM_SLUG,
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	return (int) apply_filters( 'cs_contact_form_id', $forms ? $forms[0] : 0 );
}

/**
 * [cs_privacy_link] form tag: link to the privacy policy page, or plain text.
 */
function cs_contact_form_tags() {
	wpcf7_add_form_tag(
		'cs_privacy_link',
		function () {
			$label = esc_html__( 'privacy policy', 'cricketsansar' );
			$url   = get_privacy_policy_url();
			return $url ? '<a href="' . esc_url( $url ) . '">' . $label . '</a>' : $label;
		}
	);
}
add_action( 'wpcf7_init', 'cs_contact_form_tags' );

// The form markup is laid out by hand, so no automatic <p> and <br>.
add_filter( 'wpcf7_autop_or_not', '__return_false' );

// The theme styles the form (contact.css); load the plugin script only where a form is shown.
add_filter( 'wpcf7_load_css', '__return_false' );
add_filter(
	'wpcf7_load_js',
	function () {
		return cs_is_contact_page();
	}
);
