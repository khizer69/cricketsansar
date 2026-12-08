<?php
/**
 * Home: Shop the Range (Women and Juniors).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_ranges = array(
	array(
		'image'   => (int) cs_home_get( 'range_1_image' ),
		'default' => 'range-women.jpg',
		'size'    => array( 735, 678 ),
		'label'   => cs_home_get( 'range_1_label' ),
		'url'     => cs_home_get( 'range_1_url' ),
	),
	array(
		'image'   => (int) cs_home_get( 'range_2_image' ),
		'default' => 'range-juniors.jpg',
		'size'    => array( 735, 490 ),
		'label'   => cs_home_get( 'range_2_label' ),
		'url'     => cs_home_get( 'range_2_url' ),
	),
);
?>
<section class="cs-range">
	<div class="cs-container cs-range__inner">
		<?php foreach ( $cs_ranges as $cs_index => $cs_range ) : ?>
			<a class="cs-range__card cs-range__card--<?php echo esc_attr( $cs_index + 1 ); ?>" href="<?php echo esc_url( $cs_range['url'] ); ?>">
				<?php
				if ( $cs_range['image'] ) {
					echo wp_get_attachment_image( $cs_range['image'], 'large', false, array( 'class' => 'cs-range__img', 'alt' => '' ) );
				} else {
					printf(
						'<img class="cs-range__img cs-range__img--design" src="%s" alt="" width="%d" height="%d" loading="lazy" decoding="async">',
						esc_url( cs_img( $cs_range['default'] ) ),
						(int) $cs_range['size'][0],
						(int) $cs_range['size'][1]
					);
				}
				?>
				<span class="cs-range__text">
					<span class="cs-range__eyebrow"><?php esc_html_e( 'Shop the range', 'cricketsansar' ); ?></span>
					<span class="cs-range__title"><?php echo esc_html( $cs_range['label'] ); ?></span>
				</span>
				<span class="cs-range__arrow" aria-hidden="true">
					<?php cs_icon( 'arrow-bold-24', 'cs-desktop-only' ); ?>
					<?php cs_icon( 'arrow-right-18', 'cs-mobile-only' ); ?>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
