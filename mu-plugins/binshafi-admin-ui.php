<?php
/**
 * Plugin Name: Bin Shafi Admin Experience
 * Description: Role start pages, tidier menus for staff, and a branded login page.
 */
defined( 'ABSPATH' ) || exit;

function bs_ui_has_role( $user, $role ) {
	return $user instanceof WP_User && in_array( $role, (array) $user->roles, true );
}

/* ---------- Start page after login ---------- */
function bs_ui_start_page( $user ) {
	if ( bs_ui_has_role( $user, 'administrator' ) || bs_ui_has_role( $user, 'shop_manager' ) ) {
		return admin_url( 'admin.php?page=bs-dashboard' );
	}
	if ( bs_ui_has_role( $user, 'bs_order_staff' ) ) {
		return admin_url( 'admin.php?page=wc-orders' );
	}
	return '';
}

add_filter( 'login_redirect', function ( $to, $requested, $user ) {
	$start = bs_ui_start_page( $user );
	// Respect a specific page the person was trying to reach.
	$generic = ! $requested || untrailingslashit( $requested ) === untrailingslashit( admin_url() );
	return $start && $generic ? $start : $to;
}, 20, 3 );

add_filter( 'woocommerce_login_redirect', function ( $to, $user ) {
	$start = bs_ui_start_page( $user );
	return $start ? $start : $to;
}, 20, 2 );

/* ---------- Tidier menus (the Administrator keeps everything) ---------- */
add_action( 'admin_menu', function () {
	$user = wp_get_current_user();
	if ( bs_ui_has_role( $user, 'administrator' ) ) {
		return;
	}
	$hide = array();
	if ( bs_ui_has_role( $user, 'shop_manager' ) ) {
		$hide = array( 'edit.php', 'edit-comments.php', 'tools.php', 'et_divi_options', 'edit.php?post_type=project' );
	} elseif ( bs_ui_has_role( $user, 'bs_order_staff' ) ) {
		$hide = array( 'index.php', 'edit.php', 'edit-comments.php', 'tools.php', 'upload.php', 'et_divi_options', 'edit.php?post_type=project' );
	}
	foreach ( $hide as $slug ) {
		remove_menu_page( $slug );
	}
}, 9999 );

/* Order Staff have no use for the WordPress welcome dashboard. */
add_action( 'load-index.php', function () {
	if ( bs_ui_has_role( wp_get_current_user(), 'bs_order_staff' ) ) {
		wp_safe_redirect( admin_url( 'admin.php?page=wc-orders' ) );
		exit;
	}
} );

/* ---------- Branded login page ---------- */
add_filter( 'login_headerurl', function () {
	return home_url( '/' );
} );
add_filter( 'login_headertext', function () {
	return get_bloginfo( 'name' );
} );
add_action( 'login_head', function () {
	$assets = (array) get_option( 'bs_brand_assets', array() );
	$logo   = ! empty( $assets['stack'] ) ? $assets['stack'] : '';
	$css    = 'body.login{background:#0b0a09 radial-gradient(60% 55% at 50% 0%,rgba(201,161,74,.18),transparent 70%)}'
		. '.login form{background:#161310!important;border:1px solid rgba(201,161,74,.3)!important;border-radius:16px;box-shadow:0 30px 60px -30px rgba(0,0,0,.9)}'
		. '.login label,.login form .forgetmenot label{color:#e3d8c0}'
		. '.login input[type=text],.login input[type=password],.login input[type=email]{background:#0b0a09;color:#f7f1e4;border-color:rgba(201,161,74,.35);border-radius:10px}'
		. '.login input:focus{border-color:#c9a14a!important;box-shadow:0 0 0 1px #c9a14a!important}'
		. '.login .button.wp-hide-pw,.login .button.wp-hide-pw .dashicons{color:#c9a14a}'
		. '.wp-core-ui .button-primary{background:#c9a14a!important;border-color:#c9a14a!important;color:#0b0a09!important;border-radius:999px!important;font-weight:600;padding:0 22px!important}'
		. '.wp-core-ui .button-primary:hover{background:#e8cf8f!important;border-color:#e8cf8f!important}'
		. '.login #nav a,.login #backtoblog a,.login .privacy-policy-page-link a{color:#cbbfa9!important}'
		. '.login #nav a:hover,.login #backtoblog a:hover{color:#e8cf8f!important}'
		. '.login .message,.login .notice,.login #login_error{background:#161310;color:#f7f1e4;border-left-color:#c9a14a}';
	if ( $logo ) {
		$css .= '.login h1 a{background-image:url(' . esc_url( $logo ) . ')!important;background-size:contain!important;background-position:center!important;width:200px!important;height:170px!important}';
	}
	echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput
} );
