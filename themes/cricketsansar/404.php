<?php
/**
 * 404 template.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="cs-container cs-entry">
	<h1 class="cs-entry__title"><?php esc_html_e( 'Page not found', 'cricketsansar' ); ?></h1>
	<p><?php esc_html_e( 'The page you are looking for does not exist.', 'cricketsansar' ); ?></p>
	<p><a class="cs-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'cricketsansar' ); ?></a></p>
</div>

<?php
get_footer();
