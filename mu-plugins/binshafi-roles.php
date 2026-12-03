<?php
/**
 * Plugin Name: Bin Shafi Roles
 * Description: "Order Staff" role for packing, dispatch and WhatsApp order handling.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BS_ORDER_STAFF = 'bs_order_staff';
const BS_ROLES_VER   = '1';

/* Create (or refresh) the role once per version. */
add_action( 'init', function () {
	if ( get_option( 'bs_roles_version' ) === BS_ROLES_VER && get_role( BS_ORDER_STAFF ) ) {
		return;
	}
	remove_role( BS_ORDER_STAFF );
	add_role(
		BS_ORDER_STAFF,
		'Order Staff',
		array(
			'read'                       => true,
			'view_admin_dashboard'       => true, // lets WooCommerce allow wp-admin.
			'edit_shop_order'            => true,
			'read_shop_order'            => true,
			'edit_shop_orders'           => true,
			'edit_others_shop_orders'    => true,
			'edit_private_shop_orders'   => true,
			'edit_published_shop_orders' => true,
			'publish_shop_orders'        => true,
			'read_private_shop_orders'   => true,
		)
	);
	update_option( 'bs_roles_version', BS_ROLES_VER );
} );

function bs_is_order_staff() {
	$user = wp_get_current_user();
	return $user && in_array( BS_ORDER_STAFF, (array) $user->roles, true );
}

/* Order Staff change status and add notes, but cannot edit items or prices. */
add_filter( 'wc_order_is_editable', function ( $editable ) {
	return bs_is_order_staff() ? false : $editable;
}, 99 );

/* ...and cannot issue refunds. */
add_action( 'woocommerce_create_refund', function () {
	if ( bs_is_order_staff() ) {
		throw new Exception( 'Refunds can only be made by a Shop Manager or Administrator.' );
	}
} );

add_action( 'admin_head', function () {
	if ( bs_is_order_staff() ) {
		echo '<style>.refund-items{display:none!important}</style>';
	}
} );
