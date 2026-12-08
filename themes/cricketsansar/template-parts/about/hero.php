<?php
/**
 * About: hero. The page's featured image replaces the bundled photo.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_hero = $args;
?>
<section class="cs-ahero">
	<?php
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			'full',
			array(
				'class'         => 'cs-ahero__img',
				'alt'           => '',
				'fetchpriority' => 'high',
			)
		);
	} else {
		printf( '<img class="cs-ahero__img" src="%s" alt="" width="1792" height="768" fetchpriority="high">', esc_url( cs_img( $cs_hero['image'] ) ) );
	}
	?>

	<div class="cs-container cs-ahero__inner">
		<nav class="cs-ahero__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cricketsansar' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'cricketsansar' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php the_title(); ?></span>
		</nav>

		<div class="cs-ahero__titles">
			<p class="cs-eyebrow cs-about-eyebrow cs-ahero__eyebrow"><?php echo esc_html( $cs_hero['eyebrow'] ); ?></p>
			<h1 class="cs-about-title cs-about-title--stack cs-ahero__title">
				<span><?php echo esc_html( $cs_hero['title'] ); ?></span>
				<span class="cs-hl"><?php echo esc_html( $cs_hero['highlight'] ); ?></span>
			</h1>
		</div>

		<p class="cs-ahero__text"><?php cs_about_text( $cs_hero['text'], $cs_hero['text_mobile'] ); ?></p>

		<div class="cs-ahero__actions">
			<?php foreach ( $cs_hero['buttons'] as $cs_i => $cs_button ) : ?>
				<a class="cs-btn cs-about-btn<?php echo $cs_i ? ' cs-about-btn--light cs-ahero__btn--ghost' : ''; ?>" href="<?php echo esc_url( $cs_button[1] ); ?>">
					<?php echo esc_html( $cs_button[0] ); ?>
					<?php cs_icon( 'arrow-right-18' ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
