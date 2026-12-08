<?php
/**
 * Catalog: filters. One form that is a sticky sidebar from 1280px, a right
 * side drawer from 641px to 1279px and a bottom sheet up to 640px.
 *
 * Every control is a real form field. With JavaScript each change updates
 * the URL and the results at once (catalog.js); without it the Apply button
 * submits the form and cs_catalog_form_redirect() builds the filter URL.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_state   = isset( $args['state'] ) ? $args['state'] : cs_catalog_state();
$cs_total   = isset( $args['total'] ) ? (int) $args['total'] : 0;
$cs_data    = cs_catalog_data();
// Option counts follow the other active filters (faceted), as on most shops.
$cs_facets  = cs_catalog_facet_counts( $cs_state );
$cs_chips   = cs_catalog_active_chips( $cs_state );
$cs_applied = count( $cs_chips );
$cs_clear   = cs_catalog_clear_url( $cs_state );
$cs_symbol  = function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '';

// Build the groups that have something to show.
$cs_groups = array();
foreach ( cs_catalog_groups() as $cs_group ) {
	$cs_key = $cs_group['key'];

	if ( 'price' === $cs_group['type'] ) {
		if ( $cs_data['max'] <= 0 ) {
			continue;
		}
		$cs_group['selected'] = null !== $cs_state['min'] || null !== $cs_state['max'] ? 1 : 0;
	} elseif ( 'stock' === $cs_group['type'] ) {
		$cs_group['selected'] = $cs_state['instock'] ? 1 : 0;
	} else {
		$cs_terms = get_terms(
			array(
				'taxonomy'   => $cs_key,
				'hide_empty' => false,
			)
		);
		if ( is_wp_error( $cs_terms ) || ! $cs_terms ) {
			continue;
		}

		$cs_counts  = isset( $cs_data['counts'][ $cs_key ] ) ? $cs_data['counts'][ $cs_key ] : array();
		$cs_live    = isset( $cs_facets[ $cs_key ] ) ? $cs_facets[ $cs_key ] : array();
		$cs_chosen  = isset( $cs_state['terms'][ $cs_key ] ) ? $cs_state['terms'][ $cs_key ] : array();
		$cs_options = array();
		foreach ( $cs_terms as $cs_term ) {
			$cs_options[] = array(
				'term'    => $cs_term,
				'base'    => isset( $cs_counts[ $cs_term->term_id ] ) ? (int) $cs_counts[ $cs_term->term_id ] : 0,
				'count'   => isset( $cs_live[ $cs_term->term_id ] ) ? (int) $cs_live[ $cs_term->term_id ] : 0,
				'checked' => isset( $cs_chosen[ $cs_term->slug ] ),
			);
		}

		// Skip a group where nothing in this archive has any of its terms.
		if ( ! array_filter( wp_list_pluck( $cs_options, 'base' ) ) && ! $cs_chosen ) {
			continue;
		}

		// Brands: most products in this archive first (a fixed order, so the
		// list does not jump around while filtering).
		if ( 'brand' === $cs_group['type'] ) {
			usort(
				$cs_options,
				function ( $a, $b ) {
					return $b['base'] === $a['base'] ? strcasecmp( $a['term']->name, $b['term']->name ) : $b['base'] - $a['base'];
				}
			);
		}

		$cs_group['options']  = $cs_options;
		$cs_group['selected'] = count( $cs_chosen );
	}

	$cs_groups[] = $cs_group;
}

// Price slider values.
$cs_lo    = (int) $cs_data['min'];
$cs_hi    = (int) $cs_data['max'];
$cs_from  = null !== $cs_state['min'] ? max( $cs_lo, min( $cs_hi, $cs_state['min'] ) ) : $cs_lo;
$cs_to    = null !== $cs_state['max'] ? max( $cs_lo, min( $cs_hi, $cs_state['max'] ) ) : $cs_hi;
$cs_span  = max( 1, $cs_hi - $cs_lo );
$cs_peak  = max( 1, max( $cs_data['hist'] ) );
$cs_picks = array(
	/* translators: %s: price. */
	array( null, 5000, sprintf( __( 'Under %s', 'cricketsansar' ), cs_catalog_money( 5000 ) ) ),
	array( 5000, 15000, $cs_symbol . ' ' . __( '5k-15k', 'cricketsansar' ) ),
	array( 15000, 30000, $cs_symbol . ' ' . __( '15k-30k', 'cricketsansar' ) ),
	array( 30000, null, $cs_symbol . ' ' . __( '30k+', 'cricketsansar' ) ),
);
?>
<aside class="cs-filters" id="cs-filters" aria-label="<?php esc_attr_e( 'Product filters', 'cricketsansar' ); ?>" data-cs-filters>
	<div class="cs-filters__overlay" data-cs-filters-close></div>

	<form class="cs-filters__panel" method="get" action="<?php echo esc_url( cs_catalog_base_url() ); ?>" data-cs-filters-form data-min="<?php echo esc_attr( $cs_lo ); ?>" data-max="<?php echo esc_attr( $cs_hi ); ?>">
		<input type="hidden" name="cs_apply" value="1">
		<?php if ( $cs_state['orderby'] ) : ?>
			<input type="hidden" name="orderby" value="<?php echo esc_attr( $cs_state['orderby'] ); ?>" data-cs-orderby>
		<?php endif; ?>

		<span class="cs-filters__grabber" aria-hidden="true"></span>

		<div class="cs-filters__head">
			<h2 class="cs-filters__title">
				<?php cs_icon( 'filter-20', 'cs-filters__icon cs-filters__icon--side' ); ?>
				<?php cs_icon( 'sliders-22', 'cs-filters__icon cs-filters__icon--drawer' ); ?>
				<span><?php esc_html_e( 'Filters', 'cricketsansar' ); ?></span>
				<span class="cs-cat-badge cs-filters__badge" data-cs-region="filters-badge"<?php echo $cs_applied ? '' : ' hidden'; ?>><?php echo esc_html( number_format_i18n( $cs_applied ) ); ?></span>
			</h2>
			<a class="cs-filters__clear" href="<?php echo esc_url( $cs_clear ); ?>" data-cs-link data-cs-region="filters-clear"<?php echo $cs_applied ? '' : ' hidden'; ?>><?php esc_html_e( 'Clear all', 'cricketsansar' ); ?></a>
			<button class="cs-filters__close" type="button" data-cs-filters-close aria-label="<?php esc_attr_e( 'Close filters', 'cricketsansar' ); ?>">
				<?php cs_icon( 'close-18', 'cs-filters__close-lg' ); ?>
				<?php cs_icon( 'close-16', 'cs-filters__close-sm' ); ?>
			</button>
		</div>

		<div class="cs-filters__body">
			<div class="cs-filters__applied" data-cs-region="applied"<?php echo $cs_applied ? '' : ' hidden'; ?>>
				<div class="cs-filters__applied-head">
					<span>
						<?php
						/* translators: %s: number of applied filters. */
						echo esc_html( sprintf( __( 'Applied (%s)', 'cricketsansar' ), number_format_i18n( $cs_applied ) ) );
						?>
					</span>
					<a href="<?php echo esc_url( $cs_clear ); ?>" data-cs-link><?php esc_html_e( 'Clear all', 'cricketsansar' ); ?></a>
				</div>
				<div class="cs-filters__applied-chips">
					<?php foreach ( $cs_chips as $cs_chip ) : ?>
						<a class="cs-chip cs-chip--dark" href="<?php echo esc_url( $cs_chip['url'] ); ?>" data-cs-link>
							<span><?php echo esc_html( $cs_chip['label'] ); ?></span>
							<?php cs_icon( 'x-14', 'cs-chip__x' ); ?>
							<span class="screen-reader-text"><?php esc_html_e( 'Remove filter', 'cricketsansar' ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<?php foreach ( $cs_groups as $cs_group ) : ?>
				<?php
				$cs_id   = 'cs-fg-' . sanitize_html_class( $cs_group['key'] );
				$cs_open = $cs_group['open'] || $cs_group['selected'];
				?>
				<section class="cs-fgroup cs-fgroup--<?php echo esc_attr( $cs_group['type'] ); ?><?php echo $cs_open ? '' : ' is-closed'; ?>" data-cs-group="<?php echo esc_attr( $cs_group['key'] ); ?>">
					<h3 class="cs-fgroup__head">
						<button class="cs-fgroup__toggle" type="button" aria-expanded="<?php echo $cs_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $cs_id ); ?>">
							<span class="cs-fgroup__title"><?php echo esc_html( $cs_group['label'] ); ?></span>
							<span class="cs-fgroup__count" data-cs-region="<?php echo esc_attr( 'group-' . $cs_group['key'] ); ?>"<?php echo $cs_group['selected'] ? '' : ' hidden'; ?>><?php echo esc_html( number_format_i18n( $cs_group['selected'] ) ); ?></span>
							<?php cs_icon( 'chevron-up-16', 'cs-fgroup__chev' ); ?>
						</button>
						<a class="cs-fgroup__clear" href="<?php echo esc_url( cs_catalog_group_clear_url( $cs_state, $cs_group['key'] ) ); ?>" data-cs-link data-cs-region="<?php echo esc_attr( 'gclear-' . $cs_group['key'] ); ?>"<?php echo $cs_group['selected'] ? '' : ' hidden'; ?>>
							<?php esc_html_e( 'Clear', 'cricketsansar' ); ?>
							<span class="screen-reader-text"><?php echo esc_html( $cs_group['label'] ); ?></span>
						</a>
					</h3>

					<div class="cs-fgroup__body" id="<?php echo esc_attr( $cs_id ); ?>">
						<?php if ( 'price' === $cs_group['type'] ) : ?>
							<div class="cs-price" data-cs-price data-step="100" data-symbol="<?php echo esc_attr( $cs_symbol ); ?>">
								<div class="cs-price__hist" aria-hidden="true">
									<?php foreach ( $cs_data['hist'] as $cs_bar => $cs_n ) : ?>
										<?php
										$cs_bar_from = $cs_lo + $cs_span / 16 * $cs_bar;
										$cs_bar_to   = $cs_bar_from + $cs_span / 16;
										$cs_in       = $cs_bar_to > $cs_from && $cs_bar_from < $cs_to;
										?>
										<span class="<?php echo $cs_in ? 'is-in' : ''; ?>" style="height: <?php echo esc_attr( max( 4, round( $cs_n / $cs_peak * 52 ) ) ); ?>px;"></span>
									<?php endforeach; ?>
								</div>
								<div class="cs-price__range" style="<?php echo esc_attr( sprintf( '--lo: %s%%; --hi: %s%%;', round( ( $cs_from - $cs_lo ) / $cs_span * 100, 3 ), round( ( $cs_to - $cs_lo ) / $cs_span * 100, 3 ) ) ); ?>">
									<span class="cs-price__track" aria-hidden="true"></span>
									<input type="range" min="<?php echo esc_attr( $cs_lo ); ?>" max="<?php echo esc_attr( $cs_hi ); ?>" step="100" value="<?php echo esc_attr( $cs_from ); ?>" data-cs-price-lo aria-label="<?php esc_attr_e( 'Minimum price', 'cricketsansar' ); ?>">
									<input type="range" min="<?php echo esc_attr( $cs_lo ); ?>" max="<?php echo esc_attr( $cs_hi ); ?>" step="100" value="<?php echo esc_attr( $cs_to ); ?>" data-cs-price-hi aria-label="<?php esc_attr_e( 'Maximum price', 'cricketsansar' ); ?>">
									<output class="cs-price__tip" data-cs-price-tip hidden></output>
								</div>
								<div class="cs-price__inputs">
									<label class="cs-price__field">
										<span class="cs-price__label"><?php esc_html_e( 'Min', 'cricketsansar' ); ?></span>
										<span class="cs-price__value">
											<span class="cs-price__symbol"><?php echo esc_html( $cs_symbol ); ?></span>
											<input type="text" name="min_price" inputmode="numeric" autocomplete="off" value="<?php echo esc_attr( number_format_i18n( $cs_from ) ); ?>" aria-label="<?php esc_attr_e( 'Minimum price', 'cricketsansar' ); ?>" data-cs-price-min>
										</span>
									</label>
									<span class="cs-price__dash" aria-hidden="true">-</span>
									<label class="cs-price__field">
										<span class="cs-price__label"><?php esc_html_e( 'Max', 'cricketsansar' ); ?></span>
										<span class="cs-price__value">
											<span class="cs-price__symbol"><?php echo esc_html( $cs_symbol ); ?></span>
											<input type="text" name="max_price" inputmode="numeric" autocomplete="off" value="<?php echo esc_attr( number_format_i18n( $cs_to ) ); ?>" aria-label="<?php esc_attr_e( 'Maximum price', 'cricketsansar' ); ?>" data-cs-price-max>
										</span>
									</label>
								</div>
								<p class="cs-price__picks-title"><?php esc_html_e( 'Quick picks', 'cricketsansar' ); ?></p>
								<div class="cs-price__picks">
									<?php foreach ( $cs_picks as $cs_pick ) : ?>
										<?php
										$cs_picked        = $cs_state;
										$cs_picked['min'] = $cs_pick[0];
										$cs_picked['max'] = $cs_pick[1];
										$cs_pick_on       = $cs_state['min'] === $cs_pick[0] && $cs_state['max'] === $cs_pick[1];
										?>
										<a class="cs-price__pick<?php echo $cs_pick_on ? ' is-active' : ''; ?>" href="<?php echo esc_url( cs_catalog_url( $cs_picked ) ); ?>" data-cs-link data-min="<?php echo esc_attr( (string) $cs_pick[0] ); ?>" data-max="<?php echo esc_attr( (string) $cs_pick[1] ); ?>"><?php echo esc_html( $cs_pick[2] ); ?></a>
									<?php endforeach; ?>
								</div>
							</div>

						<?php elseif ( 'stock' === $cs_group['type'] ) : ?>
							<label class="cs-switch">
								<span class="cs-switch__label"><?php esc_html_e( 'In stock only', 'cricketsansar' ); ?></span>
								<input class="cs-switch__input" type="checkbox" role="switch" name="instock" value="1"<?php checked( $cs_state['instock'] ); ?> data-cs-instock>
								<span class="cs-switch__ui" aria-hidden="true"></span>
							</label>

						<?php else : ?>
							<?php if ( 'brand' === $cs_group['type'] ) : ?>
								<label class="cs-fsearch">
									<?php cs_icon( 'search-16' ); ?>
									<span class="screen-reader-text"><?php esc_html_e( 'Search brands', 'cricketsansar' ); ?></span>
									<input type="search" placeholder="<?php esc_attr_e( 'Search brands', 'cricketsansar' ); ?>" autocomplete="off" data-cs-brand-search>
								</label>
							<?php endif; ?>

							<div class="cs-fopts<?php echo 'pills' === $cs_group['type'] ? ' cs-fopts--pills' : ''; ?>">
								<?php foreach ( $cs_group['options'] as $cs_index => $cs_option ) : ?>
									<?php
									$cs_term = $cs_option['term'];
									$cs_off  = ! $cs_option['count'] && ! $cs_option['checked'];
									$cs_cls  = 'pills' === $cs_group['type'] ? 'cs-fpill' : 'cs-fopt';
									if ( $cs_off ) {
										$cs_cls .= ' is-off';
									}
									// Brands behind "Show more": after six on desktop, after four in the
									// mobile sheet (ticked ones always show).
									if ( 'brand' === $cs_group['type'] && $cs_index >= 6 && ! $cs_option['checked'] ) {
										$cs_cls .= ' is-extra';
									} elseif ( 'brand' === $cs_group['type'] && $cs_index >= 4 && ! $cs_option['checked'] ) {
										$cs_cls .= ' is-extra-m';
									}
									?>
									<label class="<?php echo esc_attr( $cs_cls ); ?>" data-cs-name="<?php echo esc_attr( strtolower( $cs_term->name ) ); ?>">
										<input class="cs-fopt__input" type="checkbox" name="<?php echo esc_attr( 'cs_terms[' . $cs_group['key'] . '][]' ); ?>" value="<?php echo esc_attr( $cs_term->slug ); ?>" data-cs-tax="<?php echo esc_attr( $cs_group['key'] ); ?>"<?php checked( $cs_option['checked'] ); ?><?php disabled( $cs_off ); ?>>
										<?php if ( 'pills' === $cs_group['type'] ) : ?>
											<span class="cs-fpill__label"><?php echo esc_html( $cs_term->name ); ?></span>
										<?php else : ?>
											<span class="cs-fopt__box" aria-hidden="true"><?php cs_icon( 'tick-12' ); ?></span>
											<span class="cs-fopt__label"><?php echo esc_html( $cs_term->name ); ?></span>
											<span class="cs-fopt__count"><?php echo esc_html( number_format_i18n( $cs_option['count'] ) ); ?></span>
										<?php endif; ?>
									</label>
								<?php endforeach; ?>
							</div>

							<?php
							// Hidden brands: after six on desktop (cs_more), after four in the
							// mobile sheet (cs_more_m). Ticked ones always show.
							$cs_more   = 0;
							$cs_more_m = 0;
							if ( 'brand' === $cs_group['type'] ) {
								foreach ( $cs_group['options'] as $cs_index => $cs_option ) {
									if ( $cs_option['checked'] ) {
										continue;
									}
									$cs_more   += $cs_index >= 6 ? 1 : 0;
									$cs_more_m += $cs_index >= 4 ? 1 : 0;
								}
							}
							?>
							<?php if ( $cs_more_m ) : ?>
								<button class="cs-fmore<?php echo $cs_more ? '' : ' cs-fmore--mobile'; ?>" type="button" aria-expanded="false" data-cs-brand-more>
									<span class="cs-fmore__more cs-fmore__more--d">
										<?php
										/* translators: %s: number of hidden brands. */
										echo esc_html( sprintf( __( '+ Show %s more', 'cricketsansar' ), number_format_i18n( $cs_more ) ) );
										?>
									</span>
									<span class="cs-fmore__more cs-fmore__more--m">
										<?php
										/* translators: %s: number of hidden brands. */
										echo esc_html( sprintf( __( '+ Show %s more', 'cricketsansar' ), number_format_i18n( $cs_more_m ) ) );
										?>
									</span>
									<span class="cs-fmore__less"><?php esc_html_e( '- Show less', 'cricketsansar' ); ?></span>
								</button>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				</section>
			<?php endforeach; ?>

			<noscript>
				<button class="cs-btn cs-filters__apply" type="submit"><?php esc_html_e( 'Apply', 'cricketsansar' ); ?></button>
			</noscript>
		</div>

		<div class="cs-filters__foot">
			<a class="cs-filters__reset" href="<?php echo esc_url( $cs_clear ); ?>" data-cs-link>
				<span class="cs-filters__reset-drawer"><?php esc_html_e( 'Reset', 'cricketsansar' ); ?></span>
				<span class="cs-filters__reset-sheet"><?php esc_html_e( 'Clear All', 'cricketsansar' ); ?></span>
				<?php cs_icon( 'arrow-right-18', 'cs-filters__foot-icon' ); ?>
			</a>
			<button class="cs-filters__show" type="button" data-cs-filters-close>
				<span data-cs-region="show" data-cs-swap="text">
					<?php
					/* translators: %s: number of products. */
					echo esc_html( sprintf( _n( 'Show %s Product', 'Show %s Products', $cs_total, 'cricketsansar' ), number_format_i18n( $cs_total ) ) );
					?>
				</span>
				<?php cs_icon( 'arrow-right-18', 'cs-filters__foot-icon' ); ?>
			</button>
		</div>
	</form>
</aside>
