<?php
/**
 * All Collections: directory of top level product categories.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_categories = cs_collections_categories();
if ( ! $cs_categories ) {
	return;
}
?>
<section class="cs-dir" id="cs-dir" aria-label="<?php esc_attr_e( 'Collections', 'cricketsansar' ); ?>">
	<div class="cs-container">
		<div class="cs-dir__grid">
			<?php foreach ( $cs_categories as $cs_index => $cs_term ) : ?>
				<?php
				$cs_link     = get_term_link( $cs_term );
				$cs_thumb    = (int) get_term_meta( $cs_term->term_id, 'thumbnail_id', true );
				$cs_count    = cs_collections_count( $cs_term );
				$cs_children = cs_collections_children( $cs_term, 4 );
				if ( is_wp_error( $cs_link ) ) {
					continue;
				}
				?>
				<article class="cs-dir__card" id="cs-col-<?php echo esc_attr( $cs_term->slug ); ?>" data-cs-col="<?php echo esc_attr( $cs_term->slug ); ?>">
					<a class="cs-dir__media" href="<?php echo esc_url( $cs_link ); ?>" tabindex="-1" aria-hidden="true">
						<?php
						if ( $cs_thumb ) {
							echo wp_get_attachment_image( $cs_thumb, 'large', false, array( 'alt' => '' ) );
						}
						?>
						<span class="cs-dir__count">
							<?php
							/* translators: %s: number of products. */
							echo esc_html( sprintf( _n( '%s product', '%s products', $cs_count, 'cricketsansar' ), number_format_i18n( $cs_count ) ) );
							?>
						</span>
					</a>

					<div class="cs-dir__body">
						<div class="cs-dir__head">
							<h2 class="cs-dir__name"><a href="<?php echo esc_url( $cs_link ); ?>"><?php echo esc_html( $cs_term->name ); ?></a></h2>
							<span class="cs-dir__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $cs_index + 1 ) ); ?></span>
							<a class="cs-dir__shopall" href="<?php echo esc_url( $cs_link ); ?>">
								<?php esc_html_e( 'Shop All', 'cricketsansar' ); ?>
								<?php cs_icon( 'arrow-right-16' ); ?>
							</a>
						</div>

						<?php if ( $cs_children ) : ?>
							<ul class="cs-dir__subs">
								<?php foreach ( $cs_children as $cs_child ) : ?>
									<?php
									$cs_child_link = get_term_link( $cs_child );
									if ( is_wp_error( $cs_child_link ) ) {
										continue;
									}
									?>
									<li>
										<a href="<?php echo esc_url( $cs_child_link ); ?>">
											<?php echo esc_html( $cs_child->name ); ?>
											<?php cs_icon( 'arrow-right-16' ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<a class="cs-dir__btn" href="<?php echo esc_url( $cs_link ); ?>">
							<?php
							/* translators: %s: category name. */
							echo esc_html( sprintf( __( 'Shop All %s', 'cricketsansar' ), $cs_term->name ) );
							?>
							<?php cs_icon( 'arrow-right-18' ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
