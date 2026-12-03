<?php
/**
 * Applies BIN SHAFI requirements (PDF 2026-12-02). Re-runnable; only fills gaps / sets store options.
 * Run: wp eval-file scripts/requirements-setup.php
 */
// Store basics: Pakistan only, PKR.
update_option( 'woocommerce_currency', 'PKR' );
update_option( 'woocommerce_default_country', 'PK:SD' );
update_option( 'woocommerce_allowed_countries', 'specific' );
update_option( 'woocommerce_specific_allowed_countries', array( 'PK' ) );
update_option( 'woocommerce_ship_to_countries', '' );
update_option( 'woocommerce_specific_ship_to_countries', array( 'PK' ) );
update_option( 'woocommerce_ship_to_destination', 'billing_only' );
update_option( 'woocommerce_enable_reviews', 'yes' );
update_option( 'woocommerce_enable_review_rating', 'yes' );
update_option( 'woocommerce_review_rating_verification_label', 'yes' );
update_option( 'woocommerce_enable_coupons', 'yes' );
update_option( 'woocommerce_calc_taxes', 'no' );
update_option( 'woocommerce_enable_guest_checkout', 'yes' );
update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );

// Payments: COD + Bank transfer (account details are entered by the owner).
$cod = get_option( 'woocommerce_cod_settings', array() );
$cod = array_merge( $cod, array( 'enabled' => 'yes', 'title' => 'Cash on Delivery', 'description' => 'Pay in cash when your order arrives. Delivery charges apply.' ) );
update_option( 'woocommerce_cod_settings', $cod );
$bacs = get_option( 'woocommerce_bacs_settings', array() );
$bacs = array_merge( $bacs, array(
	'enabled'      => 'yes',
	'title'        => 'Bank Transfer (free delivery)',
	'description'  => 'Pay in advance by bank transfer and enjoy free delivery. After placing your order, send the payment screenshot or transaction reference to confirm.',
	'instructions' => 'Transfer the total to the account below, then enter your transaction reference at checkout or send the screenshot on WhatsApp quoting your order number.',
) );
update_option( 'woocommerce_bacs_settings', $bacs );
update_option( 'woocommerce_cheque_settings', array_merge( get_option( 'woocommerce_cheque_settings', array() ), array( 'enabled' => 'no' ) ) );

// Shipping zone: Pakistan, flat rate (owner edits amount in WooCommerce > Settings > Shipping).
$zone_id = 0;
foreach ( WC_Shipping_Zones::get_zones() as $z ) {
	if ( 'Pakistan' === $z['zone_name'] ) {
		$zone_id = $z['id'];
	}
}
if ( ! $zone_id ) {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'Pakistan' );
	$zone->add_location( 'PK', 'country' );
	$zone->save();
	$zone_id = $zone->get_id();
	$inst    = $zone->add_shipping_method( 'flat_rate' );
	update_option( 'woocommerce_flat_rate_' . $inst . '_settings', array( 'title' => 'Standard delivery (Pakistan)', 'tax_status' => 'none', 'cost' => '250' ) );
	echo "Created Pakistan zone with PLACEHOLDER flat rate 250 PKR - owner to confirm.\n";
}

// Collections.
foreach ( array( 'Men', 'Women', 'Unisex' ) as $name ) {
	if ( ! term_exists( $name, 'product_cat' ) ) {
		wp_insert_term( $name, 'product_cat' );
	}
}

// Pages.
function bs_ensure_page( $slug, $title, $content ) {
	$p = get_page_by_path( $slug );
	if ( $p ) {
		echo "exists: $slug\n";
		return $p->ID;
	}
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content ) );
	echo "created: $slug\n";
	return $id;
}
$faq = '<h2>Frequently asked questions</h2>'
	. '<h3>Which sizes are available?</h3><p>Our fragrances currently come in 50 ML. More sizes will be added as the range grows.</p>'
	. '<h3>Do you deliver outside Pakistan?</h3><p>No. We deliver within Pakistan only.</p>'
	. '<h3>How can I pay?</h3><p>Cash on Delivery (delivery charges apply) or Bank Transfer in advance, which includes free delivery.</p>'
	. '<h3>How do I confirm a bank transfer?</h3><p>Enter your transaction reference at checkout, or send the payment screenshot to us on WhatsApp with your order number.</p>'
	. '<h3>How long does delivery take?</h3><p>Delivery timelines depend on your city and the courier. We will confirm once your order is dispatched.</p>'
	. '<h3>Can I return or exchange a perfume?</h3><p>Please see our <a href="/shipping-returns/">Shipping &amp; Returns</a> page for the return and refund policy.</p>'
	. '<h3>How can I track my order?</h3><p>Use the <a href="/order-tracking/">Order Tracking</a> page with your order number and billing email.</p>';
bs_ensure_page( 'faqs', 'FAQs', $faq );
bs_ensure_page( 'order-tracking', 'Order Tracking', '<p>Enter your order number and billing email to see your order status. Once dispatched, your courier tracking number appears in the order details.</p>[woocommerce_order_tracking]' );
bs_ensure_page( 'wishlist', 'Wishlist', '<p>Products you saved on this device.</p>[bs_wishlist]' );
bs_ensure_page( 'collections', 'Collections', '<h2>Shop by collection</h2><p><a href="/product-category/men/">Men</a> &middot; <a href="/product-category/women/">Women</a> &middot; <a href="/product-category/unisex/">Unisex</a></p>' );

// Menu: add missing links to the primary menu.
$loc  = get_nav_menu_locations();
$menu = ! empty( $loc['primary-menu'] ) ? $loc['primary-menu'] : 0;
if ( $menu ) {
	$have = array();
	foreach ( (array) wp_get_nav_menu_items( $menu ) as $i ) {
		$have[] = $i->title;
	}
	foreach ( array( 'collections' => 'Collections', 'order-tracking' => 'Track Order', 'faqs' => 'FAQs' ) as $slug => $label ) {
		$p = get_page_by_path( $slug );
		if ( $p && ! in_array( $label, $have, true ) ) {
			wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $p->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
			echo "menu + $label\n";
		}
	}
}
flush_rewrite_rules();
echo "done\n";
