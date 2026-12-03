<?php
/**
 * Plugin Name: Bin Shafi Store Features
 * Description: WhatsApp ordering, bank-transfer proof, free delivery on advance payment, gift wrap, wishlist, courier tracking, fragrance fields, analytics with consent.
 * Version: 1.0.0
 *
 * Settings live in the option "bs_settings" (edit under the "Bin Shafi" dashboard menu).
 */
defined( 'ABSPATH' ) || exit;

function bs_opt( $key, $default = '' ) {
	$o = get_option( 'bs_settings', array() );
	return isset( $o[ $key ] ) && '' !== $o[ $key ] ? $o[ $key ] : $default;
}

/* Settings screens live in binshafi-admin.php (dashboard menu "Bin Shafi"). */

/* ---------- Product fields: fragrance family, longevity, projection ---------- */
add_action( 'woocommerce_product_options_general_product_data', function () {
	echo '<div class="options_group">';
	woocommerce_wp_text_input( array( 'id' => '_bs_family', 'label' => 'Fragrance family', 'placeholder' => 'e.g. Oriental Woody' ) );
	woocommerce_wp_text_input( array( 'id' => '_bs_top_notes', 'label' => 'Top notes' ) );
	woocommerce_wp_text_input( array( 'id' => '_bs_heart_notes', 'label' => 'Middle (heart) notes' ) );
	woocommerce_wp_text_input( array( 'id' => '_bs_base_notes', 'label' => 'Base notes' ) );
	woocommerce_wp_text_input( array( 'id' => '_bs_longevity', 'label' => 'Longevity (verified only)', 'description' => 'Leave empty unless verified; shown only when filled.', 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_bs_projection', 'label' => 'Projection (verified only)', 'desc_tip' => true, 'description' => 'Leave empty unless verified.' ) );
	echo '</div>';
} );
add_action( 'woocommerce_process_product_meta', function ( $id ) {
	foreach ( array( '_bs_family', '_bs_top_notes', '_bs_heart_notes', '_bs_base_notes', '_bs_longevity', '_bs_projection' ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			update_post_meta( $id, $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) );
		}
	}
} );
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! $product ) {
		return;
	}
	$rows = array(
		'Size'             => bs_opt( 'size_label', '50 ML' ),
		'Fragrance family' => get_post_meta( $product->get_id(), '_bs_family', true ),
		'Longevity'        => get_post_meta( $product->get_id(), '_bs_longevity', true ),
		'Projection'       => get_post_meta( $product->get_id(), '_bs_projection', true ),
	);
	$size = $product->get_attribute( 'size' );
	if ( $size ) {
		$rows['Size'] = $size;
	}
	echo '<ul class="bs-facts">';
	foreach ( array_filter( $rows ) as $l => $v ) {
		printf( '<li><strong>%s:</strong> %s</li>', esc_html( $l ), esc_html( $v ) );
	}
	echo '</ul>';
}, 24 );

/* ---------- WhatsApp ---------- */
function bs_wa_link( $text = '' ) {
	$n = preg_replace( '/\D/', '', bs_opt( 'whatsapp' ) );
	return $n ? 'https://wa.me/' . $n . ( $text ? '?text=' . rawurlencode( $text ) : '' ) : '';
}
add_action( 'woocommerce_after_add_to_cart_form', function () {
	global $product;
	if ( ! $product ) {
		return;
	}
	$size = $product->get_attribute( 'size' ) ?: bs_opt( 'size_label', '50 ML' );
	$msg  = sprintf( "Assalam o Alaikum, I would like to order:\nProduct: %s\nSize: %s\nPrice: %s\nLink: %s", $product->get_name(), $size, wp_strip_all_tags( html_entity_decode( wc_price( $product->get_price() ) ) ), get_permalink( $product->get_id() ) );
	$url  = bs_wa_link( $msg );
	if ( ! $url ) {
		return;
	}
	printf( '<p class="bs-wa-order"><a class="button bs-wa-btn" target="_blank" rel="noopener" href="%s">Order on WhatsApp</a> <a class="bs-wa-ask" target="_blank" rel="noopener" href="%s">Ask a question</a></p>', esc_attr( $url ), esc_attr( bs_wa_link( 'Hi, I have a question about ' . $product->get_name() ) ) );
} );
add_action( 'wp_footer', function () {
	$url = bs_wa_link( 'Assalam o Alaikum, I need help with Bin Shafi.' );
	if ( ! $url ) {
		return;
	}
	printf( '<a class="bs-wa-float" href="%s" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg viewBox="0 0 32 32" width="30" height="30" fill="#fff"><path d="M16 3C9 3 3.4 8.6 3.4 15.5c0 2.3.6 4.4 1.7 6.3L3 29l7.4-2c1.8 1 3.800 1.500 5.600 1.500 6.900 0 12.600-5.600 12.600-12.500S22.900 3 16 3zm6.200 17.600c-.3.800-1.500 1.500-2.100 1.600-.5.100-1.200.1-1.900-.1-.4-.1-1-.3-1.700-.6-3-1.300-4.900-4.300-5-4.500-.1-.2-1.200-1.600-1.200-3s.8-2.200 1-2.500c.3-.3.600-.3.800-.3h.600c.2 0 .4 0 .6.500l.9 2.200c.1.200.1.400 0 .500l-.4.600-.5.500c-.2.200-.3.400-.1.700.2.300.8 1.300 1.700 2.100 1.200 1 2.100 1.300 2.400 1.500.3.100.5.100.600-.1l.9-1.100c.2-.3.400-.2.600-.1l2 1c.3.100.5.200.5.300.1.200.1.800-.2 1.600z"/></svg></a>', esc_url( $url ) );
}, 5 );
add_action( 'wp_head', function () {
	echo '<style>.bs-wa-float{position:fixed;right:18px;bottom:18px;z-index:9999;width:56px;height:56px;border-radius:50%;background:#25d366;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(0,0,0,.35)}.bs-wa-btn{background:#25d366!important;color:#fff!important;border-color:#25d366!important}.bs-wa-order{margin-top:14px}.bs-facts{list-style:none;padding:0;margin:12px 0}.bs-fav{cursor:pointer;background:none;border:1px solid #c9a24a;color:#c9a24a;border-radius:999px;padding:6px 14px;margin-top:10px}.bs-fav.on{background:#c9a24a;color:#000}.bs-consent{position:fixed;left:0;right:0;bottom:0;z-index:10000;background:#0b0a09;color:#eee;padding:14px 18px;display:flex;gap:12px;flex-wrap:wrap;align-items:center;justify-content:center;font-size:14px}.bs-consent button{border:1px solid #c9a24a;background:#c9a24a;color:#000;border-radius:999px;padding:6px 16px;cursor:pointer}.bs-consent button.alt{background:none;color:#c9a24a}</style>';
} );

/* ---------- Delivery: free on advance (bank transfer) payment ---------- */
add_filter( 'woocommerce_package_rates', function ( $rates ) {
	$chosen = WC()->session ? WC()->session->get( 'chosen_payment_method' ) : '';
	if ( 'bacs' === $chosen ) {
		foreach ( $rates as $r ) {
			$r->set_cost( 0 );
			$r->set_taxes( array() );
			$r->set_label( $r->get_label() . ' (free with advance payment)' );
		}
	}
	return $rates;
}, 100 );
// Make the shipping-rate cache depend on the chosen payment method, otherwise the free-delivery rule is skipped on cached rates.
add_filter( 'woocommerce_cart_shipping_packages', function ( $packages ) {
	$chosen = WC()->session ? WC()->session->get( 'chosen_payment_method' ) : '';
	foreach ( $packages as $k => $p ) {
		$packages[ $k ]['bs_pay'] = ( 'bacs' === $chosen ) ? 'bacs' : 'other';
	}
	return $packages;
} );
add_action( 'wp_footer', function () {
	if ( ! is_checkout() ) {
		return;
	}
	echo '<script>jQuery(function($){$(document.body).on("change","input[name=payment_method]",function(){$(document.body).trigger("update_checkout");});});</script>';
} );
add_action( 'woocommerce_review_order_before_payment', function () {
	echo '<p class="bs-note">Free delivery when you pay in advance by bank transfer. Cash on Delivery: delivery charges apply.</p>';
} );

/* ---------- Pakistan checkout: postcode optional ---------- */
add_filter( 'woocommerce_default_address_fields', function ( $f ) {
	if ( isset( $f['postcode'] ) ) {
		$f['postcode']['required'] = false;
	}
	return $f;
} );

/* ---------- Bank transfer proof ---------- */
add_filter( 'woocommerce_checkout_fields', function ( $f ) {
	$f['order']['bs_txn_ref'] = array( 'type' => 'text', 'label' => 'Bank transfer transaction reference (if paying by bank transfer)', 'required' => false, 'class' => array( 'form-row-wide' ), 'priority' => 5 );
	return $f;
} );
add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	if ( ! empty( $_POST['bs_txn_ref'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$order->update_meta_data( '_bs_txn_ref', sanitize_text_field( wp_unslash( $_POST['bs_txn_ref'] ) ) );
	}
	if ( ! empty( $_POST['bs_giftwrap'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$order->update_meta_data( '_bs_giftwrap', '1' );
	}
} );
add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	if ( $order->get_meta( '_bs_txn_ref' ) ) {
		echo '<p><strong>Bank transfer reference:</strong> ' . esc_html( $order->get_meta( '_bs_txn_ref' ) ) . '</p>';
	}
	if ( $order->get_meta( '_bs_giftwrap' ) ) {
		echo '<p><strong>Gift packaging requested</strong></p>';
	}
	woocommerce_wp_text_input( array( 'id' => '_bs_tracking', 'label' => 'Courier tracking number', 'value' => $order->get_meta( '_bs_tracking' ), 'wrapper_class' => 'form-field-wide' ) );
} );
add_action( 'woocommerce_process_shop_order_meta', function ( $id ) {
	if ( isset( $_POST['_bs_tracking'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$o = wc_get_order( $id );
		$o->update_meta_data( '_bs_tracking', sanitize_text_field( wp_unslash( $_POST['_bs_tracking'] ) ) );
		$o->save();
	}
} );
add_action( 'woocommerce_thankyou_bacs', function ( $id ) {
	$url = bs_wa_link( 'Payment proof for order #' . $id );
	if ( $url ) {
		printf( '<p>Send your payment screenshot on <a target="_blank" rel="noopener" href="%s">WhatsApp</a>, quoting order #%d, so we can verify and dispatch your order.</p>', esc_url( $url ), (int) $id );
	}
} );

/* ---------- Courier tracking shown in order view / tracking page ---------- */
add_action( 'woocommerce_order_details_after_order_table', function ( $order ) {
	$t = $order->get_meta( '_bs_tracking' );
	if ( ! $t ) {
		return;
	}
	$tpl = bs_opt( 'courier_url' );
	echo '<p><strong>Courier tracking number:</strong> ' . esc_html( $t );
	if ( $tpl ) {
		echo ' &mdash; <a target="_blank" rel="noopener" href="' . esc_url( str_replace( '{tracking}', rawurlencode( $t ), $tpl ) ) . '">Track parcel</a>';
	}
	echo '</p>';
} );

/* ---------- Gift packaging ---------- */
add_action( 'woocommerce_review_order_before_payment', function () {
	if ( bs_opt( 'giftwrap' ) ) {
		$fee = (float) bs_opt( 'giftwrap_fee', 0 );
		printf( '<p><label><input type="checkbox" id="bs_giftwrap" name="bs_giftwrap" value="1"> Add gift packaging%s</label></p>', $fee ? ' (+' . wp_strip_all_tags( wc_price( $fee ) ) . ')' : ' (free)' );
		echo '<script>jQuery(function($){$("#bs_giftwrap").on("change",function(){$(document.body).trigger("update_checkout");});});</script>';
	}
} );
add_action( 'woocommerce_cart_calculate_fees', function ( $cart ) {
	if ( ! bs_opt( 'giftwrap' ) || ! (float) bs_opt( 'giftwrap_fee', 0 ) ) {
		return;
	}
	$post = array();
	if ( isset( $_POST['post_data'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		parse_str( wp_unslash( $_POST['post_data'] ), $post ); // phpcs:ignore
	}
	if ( ! empty( $post['bs_giftwrap'] ) || ! empty( $_POST['bs_giftwrap'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$cart->add_fee( 'Gift packaging', (float) bs_opt( 'giftwrap_fee' ) );
	}
} );

/* ---------- Wishlist (browser-based, no account needed) ---------- */
add_action( 'woocommerce_after_add_to_cart_form', function () {
	global $product;
	printf( '<button type="button" class="bs-fav" data-id="%d">&#9825; Save to wishlist</button>', $product ? $product->get_id() : 0 );
}, 20 );
add_shortcode( 'bs_wishlist', function () {
	return '<div id="bs-wishlist"><p>Your saved products appear here.</p></div>';
} );
add_action( 'wp_footer', function () {
	$ajax = admin_url( 'admin-ajax.php' );
	?>
	<script>
	(function(){
	  function get(){try{return JSON.parse(localStorage.getItem('bs-wish')||'[]');}catch(e){return [];}}
	  function set(a){try{localStorage.setItem('bs-wish',JSON.stringify(a));}catch(e){}}
	  document.querySelectorAll('.bs-fav').forEach(function(b){
	    var id=+b.dataset.id; function paint(){var on=get().indexOf(id)>-1;b.classList.toggle('on',on);b.innerHTML=on?'&#9829; Saved':'&#9825; Save to wishlist';} paint();
	    b.addEventListener('click',function(){var a=get(),i=a.indexOf(id);if(i>-1)a.splice(i,1);else a.push(id);set(a);paint();});
	  });
	  var box=document.getElementById('bs-wishlist'); var a=get();
	  if(box&&a.length){fetch('<?php echo esc_url( $ajax ); ?>?action=bs_wishlist&ids='+a.join(',')).then(function(r){return r.text();}).then(function(h){box.innerHTML=h;});}
	})();
	</script>
	<?php
}, 30 );
add_action( 'wp_ajax_bs_wishlist', 'bs_wishlist_ajax' );
add_action( 'wp_ajax_nopriv_bs_wishlist', 'bs_wishlist_ajax' );
function bs_wishlist_ajax() {
	$ids = array_filter( array_map( 'absint', explode( ',', isset( $_GET['ids'] ) ? sanitize_text_field( wp_unslash( $_GET['ids'] ) ) : '' ) ) ); // phpcs:ignore
	echo do_shortcode( '[products ids="' . esc_attr( implode( ',', array_slice( $ids, 0, 40 ) ) ) . '" columns="3"]' );
	wp_die();
}

/* ---------- Analytics with consent (GA4 + Meta Pixel load only after Accept) ---------- */
add_action( 'wp_footer', function () {
	$ga = preg_replace( '/[^A-Za-z0-9\-]/', '', bs_opt( 'ga_id' ) );
	$px = preg_replace( '/\D/', '', bs_opt( 'pixel_id' ) );
	if ( ! $ga && ! $px ) {
		return;
	}
	?>
	<script>
	(function(){
	  var k='bs-consent',v=null;try{v=localStorage.getItem(k);}catch(e){}
	  function load(){
	    <?php if ( $ga ) : ?>var s=document.createElement('script');s.async=1;s.src='https://www.googletagmanager.com/gtag/js?id=<?php echo esc_js( $ga ); ?>';document.head.appendChild(s);window.dataLayer=window.dataLayer||[];window.gtag=function(){dataLayer.push(arguments);};gtag('js',new Date());gtag('config','<?php echo esc_js( $ga ); ?>');<?php endif; ?>
	    <?php if ( $px ) : ?>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?php echo esc_js( $px ); ?>');fbq('track','PageView');<?php endif; ?>
	  }
	  if(v==='yes'){load();return;} if(v==='no')return;
	  var d=document.createElement('div');d.className='bs-consent';d.innerHTML='<span>We use cookies for analytics and advertising. See our <a href="/privacy-policy/" style="color:#c9a24a">Privacy Policy</a>.</span><button class="yes">Accept</button><button class="alt no">Decline</button>';
	  document.body.appendChild(d);
	  d.addEventListener('click',function(e){var c=e.target.className;if(c.indexOf('yes')>-1){try{localStorage.setItem(k,'yes');}catch(x){}load();d.remove();}else if(c.indexOf('no')>-1){try{localStorage.setItem(k,'no');}catch(x){}d.remove();}});
	})();
	</script>
	<?php
}, 50 );

/** [bs_social]: round icon links for the profiles filled in under Bin Shafi Settings (empty ones are not shown). */
add_shortcode( 'bs_social', function () {
	$icons = array(
		'facebook'  => array( 'Facebook', 'M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z' ),
		'instagram' => array( 'Instagram', 'M7.8 2h8.4A5.8 5.8 0 0 1 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8A5.8 5.8 0 0 1 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm0 1.8A4 4 0 0 0 3.8 7.8v8.4a4 4 0 0 0 4 4h8.4a4 4 0 0 0 4-4V7.8a4 4 0 0 0-4-4H7.8zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4zM17.3 5.5a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4z' ),
		'tiktok'    => array( 'TikTok', 'M16.6 2h-3.2v13.3a2.7 2.7 0 1 1-2.7-2.7c.3 0 .5 0 .8.1V9.4a6 6 0 1 0 5.1 5.9V8.6a7.4 7.4 0 0 0 4.3 1.4V6.8a4.3 4.3 0 0 1-4.3-4.8z' ),
		'youtube'   => array( 'YouTube', 'M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3L10 15z' ),
	);
	$out = '';
	foreach ( $icons as $k => $i ) {
		$url = bs_opt( $k );
		if ( $url && 0 === strpos( $url, 'http' ) ) {
			$out .= '<a class="bs-soc" href="' . esc_url( $url ) . '" target="_blank" rel="noopener me" aria-label="' . esc_attr( $i[0] ) . '" title="' . esc_attr( $i[0] ) . '"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="' . esc_attr( $i[1] ) . '"/></svg></a>';
		} else {
			// Profile link not set yet: show the icon greyed out (no link) until it is added in Bin Shafi Settings.
			$out .= '<span class="bs-soc bs-soc-off" role="img" aria-label="' . esc_attr( $i[0] ) . ' (coming soon)" title="' . esc_attr( $i[0] ) . ' - coming soon"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="' . esc_attr( $i[1] ) . '"/></svg></span>';
		}
	}
	return '<div class="bs-socials">' . $out . '</div>';
} );
add_action( 'wp_head', function () {
	echo '<style>.bs-socials{display:flex;gap:10px;margin-top:14px}.bs-soc{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;border:1px solid rgba(243,233,211,.25);color:#e7dfcf!important;transition:.25s}.bs-soc-off{cursor:default}.bs-soc:hover{background:#f3e9d3;color:#0b0a09!important;transform:translateY(-2px)}</style>' . "\n";
}, 40 );
