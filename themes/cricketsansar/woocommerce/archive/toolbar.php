<?php
/**
 * Catalog: results toolbar. Filters button (drawer and bottom sheet), active
 * filter chips, product count and the sort dropdown.
 *
 * Parts marked data-cs-region are swapped by catalog.js after each filter
 * change.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_state   = isset( $args['state'] ) ? $args['state'] : cs_catalog_state();
$cs_total   = isset( $args['total'] ) ? (int) $args['total'] : 0;
$cs_chips   = cs_catalog_active_chips( $cs_state );
$cs_applied = count( $cs_chips );
$cs_sorts   = cs_catalog_sort_options();
$cs_current = $cs_state['orderby'] ? $cs_state['orderby'] : cs_catalog_default_orderby();
?>
<div class="cs-cat-bar">
	<button class="cs-cat-bar__filters" type="button" aria-controls="cs-filters" aria-expanded="false" data-cs-filters-open>
		<?php cs_icon( 'filter-18' ); ?>
		<span><?php esc_html_e( 'Filters', 'cricketsansar' ); ?></span>
		<span class="cs-cat-badge" data-cs-region="bar-badge"<?php echo $cs_applied ? '' : ' hidden'; ?>><?php echo esc_html( number_format_i18n( $cs_applied ) ); ?></span>
	</button>

	<div class="cs-cat-bar__active" data-cs-region="active"<?php echo $cs_applied ? '' : ' hidden'; ?>>
		<span class="cs-cat-bar__label"><?php esc_html_e( 'Active:', 'cricketsansar' ); ?></span>
		<?php
		// One chip per filter group: "Brand: SG" for a single value, or
		// "Bat type (2)" with a dropdown of the values to remove one by one.
		foreach ( cs_catalog_chip_groups( $cs_state ) as $cs_group ) :
			?>
			<?php if ( 1 === count( $cs_group['chips'] ) ) : ?>
				<?php $cs_chip = $cs_group['chips'][0]; ?>
				<a class="cs-chip" href="<?php echo esc_url( $cs_chip['url'] ); ?>" data-cs-link>
					<?php cs_icon( 'x-14', 'cs-chip__x' ); ?>
					<span><?php echo esc_html( $cs_group['label'] ? $cs_group['label'] . ': ' . $cs_chip['label'] : $cs_chip['label'] ); ?></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Remove filter', 'cricketsansar' ); ?></span>
				</a>
			<?php else : ?>
				<details class="cs-chipdrop" data-cs-chipdrop>
					<summary class="cs-chip cs-chipdrop__btn">
						<span>
							<?php
							/* translators: 1: filter group, 2: number of selected values. */
							echo esc_html( sprintf( __( '%1$s (%2$s)', 'cricketsansar' ), $cs_group['label'], number_format_i18n( count( $cs_group['chips'] ) ) ) );
							?>
						</span>
						<?php cs_icon( 'chevron-down-16b', 'cs-chipdrop__chev' ); ?>
					</summary>
					<ul class="cs-chipdrop__list">
						<?php foreach ( $cs_group['chips'] as $cs_chip ) : ?>
							<li>
								<a class="cs-chipdrop__item" href="<?php echo esc_url( $cs_chip['url'] ); ?>" data-cs-link>
									<span class="cs-chipdrop__box" aria-hidden="true"><?php cs_icon( 'tick-12' ); ?></span>
									<span><?php echo esc_html( $cs_chip['label'] ); ?></span>
									<span class="screen-reader-text"><?php esc_html_e( '(remove)', 'cricketsansar' ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
						<li class="cs-chipdrop__foot">
							<a href="<?php echo esc_url( $cs_group['clear'] ); ?>" data-cs-link>
								<?php
								/* translators: %s: filter group. */
								echo esc_html( sprintf( __( 'Clear %s', 'cricketsansar' ), strtolower( $cs_group['label'] ) ) );
								?>
							</a>
						</li>
					</ul>
				</details>
			<?php endif; ?>
		<?php endforeach; ?>
		<a class="cs-cat-bar__clear" href="<?php echo esc_url( cs_catalog_clear_url( $cs_state ) ); ?>" data-cs-link><?php esc_html_e( 'Clear all', 'cricketsansar' ); ?></a>
	</div>

	<p class="cs-cat-bar__count" aria-live="polite" data-cs-region="count" data-cs-swap="text">
		<?php
		/* translators: %s: number of products. */
		echo esc_html( sprintf( _n( '%s product', '%s products', $cs_total, 'cricketsansar' ), number_format_i18n( $cs_total ) ) );
		?>
	</p>

	<div class="cs-sort" data-cs-sort data-cs-region="sort">
		<button class="cs-sort__btn" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="cs-sort-list">
			<span>
				<?php
				/* translators: %s: sort order, for example Featured. */
				echo esc_html( sprintf( __( 'Sort: %s', 'cricketsansar' ), $cs_sorts[ $cs_current ] ) );
				?>
			</span>
			<?php cs_icon( 'chevron-down-16b', 'cs-sort__chev' ); ?>
		</button>
		<ul class="cs-sort__list" id="cs-sort-list">
			<?php foreach ( $cs_sorts as $cs_value => $cs_label ) : ?>
				<?php
				$cs_sorted            = $cs_state;
				$cs_sorted['orderby'] = $cs_value;
				$cs_on                = $cs_value === $cs_current;
				?>
				<li>
					<a class="cs-sort__item<?php echo $cs_on ? ' is-active' : ''; ?>" href="<?php echo esc_url( cs_catalog_url( $cs_sorted ) ); ?>" data-cs-link<?php echo $cs_on ? ' aria-current="true"' : ''; ?>>
						<span><?php echo esc_html( $cs_label ); ?></span>
						<?php cs_icon( 'check-18', 'cs-sort__check' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
