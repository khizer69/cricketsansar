<?php
/**
 * Bat size guide: the "Size guide" link on a bat's product page opens this
 * modal (Figma 87:8933). The lineup of bats highlights a row of the chart;
 * it opens on the size picked on the product.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Chart rows, shortest bat first. Keys match the pa_size term slugs, so the
 * size picked on the product opens its own row.
 *
 * @return array[] Key => label, short, length, length_in, height, height_cm, age.
 */
function cs_bat_size_chart() {
	return apply_filters(
		'cs_bat_size_chart',
		array(
			'size-3' => array(
				'label'     => __( 'Size 3', 'cricketsansar' ),
				'short'     => '3',
				'length'    => __( '70–72 cm', 'cricketsansar' ),
				'length_in' => __( '27.6″–28.3″', 'cricketsansar' ),
				'height'    => __( '4.4–4.7 ft', 'cricketsansar' ),
				'height_cm' => __( '134–143 cm', 'cricketsansar' ),
				'age'       => __( '8–9', 'cricketsansar' ),
			),
			'size-4' => array(
				'label'     => __( 'Size 4', 'cricketsansar' ),
				'short'     => '4',
				'length'    => __( '72–75 cm', 'cricketsansar' ),
				'length_in' => __( '28.3″–29.5″', 'cricketsansar' ),
				'height'    => __( '4.7–4.9 ft', 'cricketsansar' ),
				'height_cm' => __( '143–149 cm', 'cricketsansar' ),
				'age'       => __( '9–10', 'cricketsansar' ),
			),
			'size-5' => array(
				'label'     => __( 'Size 5', 'cricketsansar' ),
				'short'     => '5',
				'length'    => __( '75–77.5 cm', 'cricketsansar' ),
				'length_in' => __( '29.5″–30.5″', 'cricketsansar' ),
				'height'    => __( '4.9–5.2 ft', 'cricketsansar' ),
				'height_cm' => __( '149–158 cm', 'cricketsansar' ),
				'age'       => __( '11–12', 'cricketsansar' ),
			),
			'size-6' => array(
				'label'     => __( 'Size 6', 'cricketsansar' ),
				'short'     => '6',
				'length'    => __( '77.5–81 cm', 'cricketsansar' ),
				'length_in' => __( '30.5″–31.9″', 'cricketsansar' ),
				'height'    => __( '5.2–5.4 ft', 'cricketsansar' ),
				'height_cm' => __( '158–165 cm', 'cricketsansar' ),
				'age'       => __( '13–14', 'cricketsansar' ),
			),
			'harrow' => array(
				'label'     => __( 'Harrow', 'cricketsansar' ),
				'short'     => 'H',
				'length'    => __( '81–83 cm', 'cricketsansar' ),
				'length_in' => __( '31.9″–32.7″', 'cricketsansar' ),
				'height'    => __( '5.4–5.6 ft', 'cricketsansar' ),
				'height_cm' => __( '165–171 cm', 'cricketsansar' ),
				'age'       => __( '14–15', 'cricketsansar' ),
			),
			'sh'     => array(
				'label'     => __( 'Short handle (SH)', 'cricketsansar' ),
				'short'     => 'SH',
				'length'    => __( '83–85 cm', 'cricketsansar' ),
				'length_in' => __( '32.7″–33.5″', 'cricketsansar' ),
				'height'    => __( '5.7–6.0 ft', 'cricketsansar' ),
				'height_cm' => __( '174–183 cm', 'cricketsansar' ),
				'age'       => __( '16–20', 'cricketsansar' ),
			),
			'lh'     => array(
				'label'     => __( 'Long handle (LH)', 'cricketsansar' ),
				'short'     => 'LH',
				'length'    => __( '85–87 cm', 'cricketsansar' ),
				'length_in' => __( '33.5″–34.3″', 'cricketsansar' ),
				'height'    => __( '6.0–6.3 ft', 'cricketsansar' ),
				'height_cm' => __( '183–192 cm', 'cricketsansar' ),
				'age'       => __( '20+', 'cricketsansar' ),
			),
		)
	);
}

/**
 * Whether a product is a bat: in the Bats category (or below it), but not
 * a bat accessory.
 *
 * @param int $product_id Product ID.
 * @return bool
 */
function cs_product_is_bat( $product_id ) {
	$cats = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'ids' ) );
	if ( is_wp_error( $cats ) ) {
		return false;
	}
	$slugs = array();
	foreach ( $cats as $cat_id ) {
		foreach ( array_merge( array( $cat_id ), get_ancestors( $cat_id, 'product_cat', 'taxonomy' ) ) as $id ) {
			$term = get_term( $id, 'product_cat' );
			if ( $term instanceof WP_Term ) {
				$slugs[] = $term->slug;
			}
		}
	}
	return in_array( 'bats', $slugs, true ) && ! in_array( 'bat-care-accessories', $slugs, true );
}

/**
 * WhatsApp link for "Still not sure?", or the contact page without a number.
 *
 * @return string
 */
function cs_size_guide_chat_url() {
	$number = function_exists( 'cs_catalog_cta_settings' ) ? cs_catalog_cta_settings()['number'] : '';
	if ( '' === $number ) {
		return cs_page_url( 'contact', home_url( '/' ) );
	}
	return 'https://wa.me/' . rawurlencode( $number ) . '?text=' . rawurlencode( __( 'Hi, which bat size should I get?', 'cricketsansar' ) );
}

/**
 * Print the size guide modal.
 *
 * @param string $selected Size slug to highlight when it opens.
 */
function cs_size_guide( $selected = 'sh' ) {
	$chart = cs_bat_size_chart();
	if ( ! $chart ) {
		return;
	}
	if ( ! isset( $chart[ $selected ] ) ) {
		$selected = isset( $chart['sh'] ) ? 'sh' : array_key_first( $chart );
	}
	$steps = array(
		__( 'Stand straight in your cricket shoes.', 'cricketsansar' ),
		__( 'Hold the bat upright beside your leg, toe on the floor.', 'cricketsansar' ),
		__( 'The top of the handle should sit at your hip bone.', 'cricketsansar' ),
	);
	?>
	<div class="cs-sg" id="cs-size-guide" data-cs-size-guide hidden>
		<div class="cs-sg__overlay" data-cs-sg-close></div>
		<div class="cs-sg__box" role="dialog" aria-modal="true" aria-labelledby="cs-sg-title">
			<div class="cs-sg__head">
				<div class="cs-sg__heading">
					<p class="cs-sg__eyebrow"><?php esc_html_e( 'Size guide', 'cricketsansar' ); ?></p>
					<h2 class="cs-sg__title" id="cs-sg-title">
						<?php esc_html_e( 'Find your', 'cricketsansar' ); ?>
						<span><?php esc_html_e( 'bat size', 'cricketsansar' ); ?></span>
					</h2>
				</div>
				<button class="cs-sg__close" type="button" data-cs-sg-close aria-label="<?php esc_attr_e( 'Close size guide', 'cricketsansar' ); ?>"><?php cs_icon( 'close-18' ); ?></button>
			</div>

			<div class="cs-sg__body">
				<div class="cs-sg__lineup">
					<div class="cs-sg__lineup-head">
						<p class="cs-sg__lineup-title"><?php esc_html_e( 'Bat size lineup', 'cricketsansar' ); ?></p>
						<p class="cs-sg__lineup-hint"><?php esc_html_e( 'Tap a size to see its row', 'cricketsansar' ); ?></p>
					</div>
					<div class="cs-sg__bats" role="group" aria-label="<?php esc_attr_e( 'Bat sizes', 'cricketsansar' ); ?>">
						<?php foreach ( $chart as $key => $row ) : ?>
							<?php $on = $key === $selected; ?>
							<button class="cs-sg-bat<?php echo $on ? ' is-active' : ''; ?>" type="button" data-cs-sg-size="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo $on ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $row['label'] ); ?>">
								<?php cs_icon( 'size-bat-' . sanitize_key( strtolower( $row['short'] ) ), 'cs-sg-bat__img' ); ?>
								<span class="cs-sg-bat__label"><?php echo esc_html( $row['short'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="cs-sg__chart">
					<div class="cs-sg__table-wrap">
						<table class="cs-sg__table">
							<thead>
								<tr>
									<th scope="col"><?php esc_html_e( 'Bat size', 'cricketsansar' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Bat length', 'cricketsansar' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Player height', 'cricketsansar' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Approx. age', 'cricketsansar' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $chart as $key => $row ) : ?>
									<tr class="cs-sg__row<?php echo $key === $selected ? ' is-active' : ''; ?>" data-cs-sg-row="<?php echo esc_attr( $key ); ?>">
										<th scope="row"><span class="cs-sg__name"><?php echo esc_html( $row['label'] ); ?></span></th>
										<td>
											<span class="cs-sg__main"><?php echo esc_html( $row['length'] ); ?></span>
											<span class="cs-sg__sub"><?php echo esc_html( $row['length_in'] ); ?></span>
										</td>
										<td>
											<span class="cs-sg__main"><?php echo esc_html( $row['height'] ); ?></span>
											<span class="cs-sg__sub"><?php echo esc_html( $row['height_cm'] ); ?></span>
										</td>
										<td><?php echo esc_html( $row['age'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
					<p class="cs-sg__note"><?php esc_html_e( 'Ages are a guide only. Always size by height first.', 'cricketsansar' ); ?></p>
				</div>

				<div class="cs-sg__measure">
					<h3 class="cs-sg__measure-title"><?php esc_html_e( 'How to measure', 'cricketsansar' ); ?></h3>
					<ol class="cs-sg__steps">
						<?php foreach ( $steps as $index => $step ) : ?>
							<li class="cs-sg__step">
								<span class="cs-sg__step-num" aria-hidden="true"><?php echo esc_html( number_format_i18n( $index + 1 ) ); ?></span>
								<p><?php echo esc_html( $step ); ?></p>
							</li>
						<?php endforeach; ?>
					</ol>
					<p class="cs-sg__tip">
						<strong><?php esc_html_e( 'Between two sizes?', 'cricketsansar' ); ?></strong>
						<span><?php esc_html_e( 'Pick the smaller one. A lighter bat is easier to control.', 'cricketsansar' ); ?></span>
					</p>
				</div>
			</div>

			<div class="cs-sg__foot">
				<?php cs_icon( 'whatsapp-20', 'cs-sg__chat-icon' ); ?>
				<p>
					<?php esc_html_e( 'Still not sure?', 'cricketsansar' ); ?>
					<a href="<?php echo esc_url( cs_size_guide_chat_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat with the CS team on WhatsApp', 'cricketsansar' ); ?></a>
				</p>
			</div>
		</div>
	</div>
	<?php
}
