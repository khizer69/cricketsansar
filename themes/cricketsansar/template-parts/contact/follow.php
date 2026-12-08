<?php
/**
 * Contact: "Follow the game with us" with round social buttons. Shows the
 * networks from cs_social_links() that have an icon here, in the design order.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_links   = cs_social_links();
$cs_network = array( 'instagram', 'facebook', 'youtube', 'x' );
?>
<section class="cs-cfollow">
	<div class="cs-container cs-cfollow__inner">
		<div class="cs-cfollow__text">
			<h2 class="cs-cfollow__title"><?php echo esc_html( $args['title'] ); ?></h2>
			<p class="cs-cfollow__sub"><?php echo esc_html( $args['text'] ); ?></p>
		</div>
		<ul class="cs-cfollow__social">
			<?php foreach ( $cs_network as $cs_key ) : ?>
				<?php
				if ( empty( $cs_links[ $cs_key ] ) ) {
					continue;
				}
				?>
				<li>
					<a href="<?php echo esc_url( $cs_links[ $cs_key ][1] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $cs_links[ $cs_key ][0] ); ?>">
						<?php cs_icon( 'social-' . $cs_key ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
