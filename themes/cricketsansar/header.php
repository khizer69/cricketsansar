<?php
/**
 * Site header.
 *
 * @package cricketsansar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cs_user     = wp_get_current_user();
$cs_greeting = is_user_logged_in() && $cs_user->display_name
	/* translators: %s: customer first name. */
	? sprintf( __( 'Hello, %s', 'cricketsansar' ), $cs_user->first_name ? $cs_user->first_name : $cs_user->display_name )
	: __( 'Hello, fan', 'cricketsansar' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'cricketsansar' ); ?></a>

<div class="cs-topbar">
	<div class="cs-container cs-topbar__inner">
		<p><?php esc_html_e( 'Delivering across Nepal', 'cricketsansar' ); ?></p>
		<p><?php esc_html_e( 'Kathmandu valley orders in 1-2 days', 'cricketsansar' ); ?></p>
		<p><?php esc_html_e( '100% official Cricket Sansar merchandise', 'cricketsansar' ); ?></p>
	</div>
</div>

<header class="cs-header">
	<div class="cs-container cs-header__main">
		<div class="cs-header__brand">
			<button class="cs-icon-link cs-header__menu-btn" type="button" aria-expanded="false" aria-controls="cs-drawer" data-cs-drawer-open>
				<?php cs_icon( 'menu' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'cricketsansar' ); ?></span>
			</button>
			<?php cs_logo( 'header' ); ?>
		</div>

		<div class="cs-header__search">
			<?php cs_search_form( 'cs-search-header' ); ?>
		</div>

		<div class="cs-header__actions">
			<a class="cs-account" href="<?php echo esc_url( cs_account_url() ); ?>">
				<span class="cs-account__hello"><?php echo esc_html( $cs_greeting ); ?></span>
				<span class="cs-account__label"><?php esc_html_e( 'My account', 'cricketsansar' ); ?></span>
			</a>
			<a class="cs-icon-link" href="<?php echo esc_url( cs_wishlist_url() ); ?>">
				<?php cs_icon( 'wishlist' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Wishlist', 'cricketsansar' ); ?></span>
			</a>
			<?php cs_cart_link( 'bag' ); ?>
			<span class="cs-currency">
				<?php cs_icon( 'flag' ); ?>
				<span><?php esc_html_e( 'NPR', 'cricketsansar' ); ?></span>
			</span>
		</div>

		<div class="cs-header__icons">
			<button class="cs-icon-link" type="button" data-cs-focus-search="cs-search-header">
				<?php cs_icon( 'search-22' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'cricketsansar' ); ?></span>
			</button>
			<a class="cs-icon-link" href="<?php echo esc_url( cs_wishlist_url() ); ?>">
				<?php cs_icon( 'heart-22' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Wishlist', 'cricketsansar' ); ?></span>
			</a>
			<a class="cs-icon-link" href="<?php echo esc_url( cs_account_url() ); ?>">
				<?php cs_icon( 'user-22' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'My account', 'cricketsansar' ); ?></span>
			</a>
			<?php cs_cart_link( 'bag-22', 'cs-icon-link cs-cart cs-cart--mobile' ); ?>
		</div>
	</div>

	<nav class="cs-nav" aria-label="<?php esc_attr_e( 'Primary', 'cricketsansar' ); ?>">
		<div class="cs-container">
			<?php cs_primary_menu( 'desktop' ); ?>
		</div>
	</nav>
</header>

<div class="cs-drawer" id="cs-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'cricketsansar' ); ?>">
	<div class="cs-drawer__overlay" data-cs-drawer-close></div>
	<div class="cs-drawer__panel">
		<div class="cs-drawer__main">
			<div class="cs-drawer__head">
				<button class="cs-round-btn" type="button" data-cs-drawer-close>
					<?php cs_icon( 'close' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'cricketsansar' ); ?></span>
				</button>
				<div class="cs-drawer__logo"><?php cs_logo( 'drawer' ); ?></div>
				<?php cs_cart_link( 'bag-22', 'cs-icon-link cs-cart cs-cart--drawer' ); ?>
			</div>

			<div class="cs-drawer__body">
				<?php cs_search_form( 'cs-search-drawer', 'drawer' ); ?>

				<ul class="cs-drawer__tiles">
					<?php
					$cs_tiles = array(
						array( __( 'New in', 'cricketsansar' ), 'tile-new-in.jpg', add_query_arg( 'orderby', 'date', cs_shop_url() ) ),
						array( __( 'Jerseys', 'cricketsansar' ), 'tile-jerseys.jpg', cs_category_url( 'jerseys', __( 'Jerseys', 'cricketsansar' ) ) ),
						array( __( 'Bats', 'cricketsansar' ), 'tile-bats.jpg', cs_category_url( 'bats', __( 'Bats', 'cricketsansar' ) ) ),
					);
					foreach ( $cs_tiles as $cs_tile ) :
						?>
						<li>
							<a class="cs-drawer__tile" href="<?php echo esc_url( $cs_tile[2] ); ?>">
								<img src="<?php echo esc_url( cs_img( $cs_tile[1] ) ); ?>" alt="" loading="lazy" decoding="async">
								<span><?php echo esc_html( $cs_tile[0] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php cs_primary_menu( 'drawer' ); ?>

				<div class="cs-drawer__custom">
					<p class="cs-drawer__label"><?php esc_html_e( 'Make it yours', 'cricketsansar' ); ?></p>
					<ul class="cs-drawer__custom-list">
						<?php
						$cs_custom = array(
							array( __( 'Custom bat', 'cricketsansar' ), 'custom-bat.jpg', 'custom-bat' ),
							array( __( 'Custom jersey', 'cricketsansar' ), 'custom-jersey.jpg', 'custom-jersey' ),
							array( __( 'Custom ball', 'cricketsansar' ), 'custom-ball.jpg', 'custom-ball' ),
						);
						foreach ( $cs_custom as $cs_item ) :
							?>
							<li>
								<a href="<?php echo esc_url( cs_category_url( $cs_item[2], $cs_item[0] ) ); ?>">
									<img src="<?php echo esc_url( cs_img( $cs_item[1] ) ); ?>" alt="" loading="lazy" decoding="async">
									<span><?php echo esc_html( $cs_item[0] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>

			<div class="cs-drawer__account">
				<ul class="cs-drawer__quick">
					<?php
					$cs_quick = array(
						array( 'user-20', __( 'Account', 'cricketsansar' ), cs_account_url() ),
						array( 'heart-20', __( 'Wishlist', 'cricketsansar' ), cs_wishlist_url() ),
						array( 'truck-20', __( 'Track order', 'cricketsansar' ), cs_page_url( 'track-order', cs_account_url() ) ),
						array( 'help-20', __( 'Help', 'cricketsansar' ), cs_page_url( 'contact' ) ),
					);
					foreach ( $cs_quick as $cs_link ) :
						?>
						<li>
							<a href="<?php echo esc_url( $cs_link[2] ); ?>">
								<?php cs_icon( $cs_link[0] ); ?>
								<span><?php echo esc_html( $cs_link[1] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<div class="cs-drawer__currency">
					<span class="cs-currency">
						<?php cs_icon( 'flag' ); ?>
						<span><?php esc_html_e( 'Nepal · NPR', 'cricketsansar' ); ?></span>
					</span>
					<?php if ( is_user_logged_in() ) : ?>
						<a class="cs-drawer__signin" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Sign Out', 'cricketsansar' ); ?></a>
					<?php else : ?>
						<a class="cs-drawer__signin" href="<?php echo esc_url( cs_account_url() ); ?>"><?php esc_html_e( 'Sign In', 'cricketsansar' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<main id="content" class="cs-site-main">
