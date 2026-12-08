<?php
/**
 * Home: Stories from Cricket Sansar (newsroom).
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_stories = cs_home_stories();
$cs_items   = $cs_stories['items'];
if ( ! $cs_items ) {
	return;
}

$cs_lead   = array_shift( $cs_items );
$cs_target = 0 === strpos( $cs_lead['url'], home_url() ) ? '' : ' target="_blank" rel="noopener"';
?>
<section class="cs-section cs-stories">
	<div class="cs-container">
		<div class="cs-home-head">
			<div class="cs-home-head__titles">
				<p class="cs-eyebrow"><?php esc_html_e( 'Latest news', 'cricketsansar' ); ?></p>
				<h2 class="cs-home-head__title">
					<span class="cs-desktop-only"><?php esc_html_e( 'From the Cricket Sansar', 'cricketsansar' ); ?></span>
					<span class="cs-mobile-only"><?php esc_html_e( 'From the', 'cricketsansar' ); ?></span>
					<span class="cs-hl"><?php esc_html_e( 'newsroom', 'cricketsansar' ); ?></span>
				</h2>
			</div>
			<?php if ( $cs_stories['more'] ) : ?>
				<a class="cs-link-underline cs-home-head__link cs-stories__more" href="<?php echo esc_url( $cs_stories['more'] ); ?>"<?php echo $cs_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed attribute string. ?>><?php esc_html_e( 'View All Stories', 'cricketsansar' ); ?></a>
			<?php endif; ?>
		</div>

		<div class="cs-stories__grid<?php echo $cs_items ? '' : ' cs-stories__grid--single'; ?>">
			<a class="cs-stories__lead" href="<?php echo esc_url( $cs_lead['url'] ); ?>"<?php echo $cs_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed attribute string. ?>>
				<?php cs_home_story_image( $cs_lead, 'large' ); ?>
				<span class="cs-stories__copy">
					<span class="cs-stories__tag"><?php esc_html_e( 'Latest story', 'cricketsansar' ); ?></span>
					<span class="cs-stories__lead-title"><?php echo esc_html( $cs_lead['title'] ); ?></span>
					<?php if ( $cs_lead['excerpt'] ) : ?>
						<span class="cs-stories__excerpt"><?php echo esc_html( $cs_lead['excerpt'] ); ?></span>
					<?php endif; ?>
					<span class="cs-stories__read cs-stories__read--lead">
						<?php esc_html_e( 'Read story', 'cricketsansar' ); ?>
						<?php cs_icon( 'arrow-bold-14', 'cs-desktop-only' ); ?>
						<?php cs_icon( 'arrow-right-14', 'cs-mobile-only' ); ?>
					</span>
				</span>
			</a>

			<?php if ( $cs_items ) : ?>
			<ul class="cs-stories__list" style="--cs-story-rows: <?php echo esc_attr( count( $cs_items ) ); ?>">
				<?php foreach ( $cs_items as $cs_story ) : ?>
					<li>
						<a class="cs-stories__item" href="<?php echo esc_url( $cs_story['url'] ); ?>"<?php echo $cs_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed attribute string. ?>>
							<span class="cs-stories__thumb"><?php cs_home_story_image( $cs_story, 'medium_large' ); ?></span>
							<span class="cs-stories__text">
								<?php if ( $cs_story['category'] ) : ?>
									<span class="cs-stories__cat"><?php echo esc_html( $cs_story['category'] ); ?></span>
								<?php endif; ?>
								<span class="cs-stories__title"><?php echo esc_html( $cs_story['title'] ); ?></span>
								<span class="cs-stories__read"><?php esc_html_e( 'Read story', 'cricketsansar' ); ?><?php cs_icon( 'arrow-bold-14' ); ?></span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>

		<?php if ( $cs_stories['more'] ) : ?>
			<a class="cs-stories__btn" href="<?php echo esc_url( $cs_stories['more'] ); ?>"<?php echo $cs_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed attribute string. ?>>
				<?php esc_html_e( 'View All Stories', 'cricketsansar' ); ?>
				<?php cs_icon( 'arrow-right-18' ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
