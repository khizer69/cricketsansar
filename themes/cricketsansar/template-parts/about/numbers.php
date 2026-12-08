<?php
/**
 * About: by the numbers.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="cs-anums" aria-label="<?php esc_attr_e( 'Cricket Sansar in numbers', 'cricketsansar' ); ?>">
	<ul class="cs-container cs-anums__list">
		<?php foreach ( $args['items'] as $cs_stat ) : ?>
			<li class="cs-anums__item">
				<strong class="cs-anums__value"><?php echo esc_html( $cs_stat[0] ); ?></strong>
				<span class="cs-anums__label"><?php cs_about_text( $cs_stat[1], $cs_stat[2] ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
