<?php
/**
 * Plugin Name: Bin Shafi Admin
 * Description: "Bin Shafi" dashboard menu with screens and forms that control the website.
 *
 * Contact, social, store and tracking fields live in "bs_settings"; page content lives in "bs_content".
 * An empty content field means "keep what the website shows now".
 */
defined( 'ABSPATH' ) || exit;

const BS_ADMIN_CAP     = 'manage_woocommerce';
const BS_BUILT_WA      = '923280328481'; // Number written into the built pages.
const BS_BUILT_DISPLAY = '0328 0328481';

function bs_content( $key, $default = '' ) {
	$o = get_option( 'bs_content', array() );
	return isset( $o[ $key ] ) && '' !== $o[ $key ] ? $o[ $key ] : $default;
}

/* ---------- Screens definition ---------- */
function bs_admin_screens() {
	$text = function ( $label, $default = '', $hint = '', $type = 'text', $store = 'bs_content' ) {
		return compact( 'label', 'default', 'hint', 'type', 'store' );
	};
	$set = function ( $label, $hint = '', $type = 'text' ) use ( $text ) {
		return $text( $label, '', $hint, $type, 'bs_settings' );
	};

	$home = array(
		'#hero'         => 'Hero section',
		'hero_pill'     => $text( 'Small label', 'Luxury Eau de Parfum' ),
		'hero_title'    => $text( 'Headline', 'The scent of *royalty*, bottled.', 'Put *stars* around the word to show in gold italic.' ),
		'hero_text'     => $text( 'Description', 'Luxury eau de parfum in a crystal-capped 50 ml flacon, gift-boxed in black and gold. Discover Zevaro, Velora, Silver Edge, Black Monarch and Noble Empire.', '', 'textarea' ),
		'btn1_text'     => $text( 'Button 1 text', 'Shop the collection' ),
		'btn1_url'      => $text( 'Button 1 link', home_url( '/shop/' ), '', 'url' ),
		'btn2_text'     => $text( 'Button 2 text', 'Try the Discovery Set' ),
		'btn2_url'      => $text( 'Button 2 link', home_url( '/product/discovery-set/' ), '', 'url' ),
		'#points'       => 'Points under the buttons',
		'points_hide'   => $text( 'Hide these points', '', '', 'checkbox' ),
		'point1'        => $text( 'Point 1', 'Cash on Delivery' ),
		'point2'        => $text( 'Point 2', 'Free delivery with bank transfer' ),
		'point3'        => $text( 'Point 3', 'Order on WhatsApp' ),
		'#rows'         => 'Best Sellers and New Arrivals',
		'best_hide'     => $text( 'Hide Best Sellers', '', '', 'checkbox' ),
		'best_title'    => $text( 'Best Sellers heading', 'Best *sellers*', 'Shows top-selling products. Until there are sales, it shows the products you star as Featured under Products.' ),
		'new_hide'      => $text( 'Hide New Arrivals', '', '', 'checkbox' ),
		'new_title'     => $text( 'New Arrivals heading', 'New *arrivals*', 'Shows the most recently added products.' ),
		'#strip'        => 'Benefits strip',
	);
	$strip = array(
		array( 'Long-lasting', 'Eau de parfum concentration' ),
		array( 'Gift-boxed', 'Black & gold presentation' ),
		array( 'Cash on Delivery', 'Delivered across Pakistan' ),
		array( 'WhatsApp support', '' ),
	);
	foreach ( $strip as $i => $s ) {
		$n                      = $i + 1;
		$home[ "ben{$n}_title" ] = $text( "Box $n title", $s[0] );
		$home[ "ben{$n}_text" ]  = $text( "Box $n text", $s[1], 4 === $n ? 'Leave empty to show the phone number.' : '' );
	}

	return array(
		'bs-home'     => array( 'Home Page', $home ),
		'bs-header'   => array(
			'Header & Offers',
			array(
				'announcement' => $set( 'Top offer bar messages', 'One message per line; they slide one after another. Leave empty for the default offers.', 'lines' ),
			),
		),
		'bs-contact'  => array(
			'Contact & Social',
			array(
				'#contact'  => 'Contact (used across the whole website)',
				'whatsapp'  => $set( 'WhatsApp number', 'International format, digits only, e.g. 923280328481' ),
				'phone'     => $set( 'Phone as shown to visitors', 'e.g. 0328 0328481' ),
				'email'     => $set( 'Business email', 'Shown in the footer Contact column when filled.', 'email' ),
				'#social'   => 'Social profiles (footer icons)',
				'facebook'  => $set( 'Facebook URL', '', 'url' ),
				'instagram' => $set( 'Instagram URL', '', 'url' ),
				'tiktok'    => $set( 'TikTok URL', '', 'url' ),
				'youtube'   => $set( 'YouTube URL', '', 'url' ),
			),
		),
		'bs-store'    => array(
			'Shop Settings',
			array(
				'#banner'         => 'Shop page banner',
				'banner_hide'     => $text( 'Hide the banner', '', '', 'checkbox' ),
				'banner_id'       => $text( 'Banner picture', '', 'Leave empty to keep the current line-up photo.', 'image' ),
				'#products'       => 'Products and orders',
				'size_label'      => $set( 'Default bottle size label', 'Used when a product has no Size attribute, e.g. 50 ML' ),
				'giftwrap'        => $set( 'Offer gift packaging at checkout', '', 'checkbox' ),
				'giftwrap_fee'    => $set( 'Gift packaging fee (PKR)', '0 for free' ),
				'courier_url'     => $set( 'Courier tracking URL', 'Use {tracking} where the number goes.' ),
			),
		),
		'bs-tracking' => array(
			'Analytics',
			array(
				'ga_id'    => $set( 'Google Analytics ID', 'G-XXXXXXXXXX (loads only after visitor consent)' ),
				'pixel_id' => $set( 'Meta Pixel ID', 'Loads only after visitor consent' ),
			),
		),
	);
}

/* ---------- Menu ---------- */
add_action( 'admin_menu', function () {
	add_menu_page( 'Bin Shafi', 'Bin Shafi', BS_ADMIN_CAP, 'bs-dashboard', 'bs_admin_dashboard', 'dashicons-store', 3 );
	add_submenu_page( 'bs-dashboard', 'Overview', 'Overview', BS_ADMIN_CAP, 'bs-dashboard', 'bs_admin_dashboard' );
	foreach ( bs_admin_screens() as $slug => $s ) {
		add_submenu_page( 'bs-dashboard', $s[0], $s[0], BS_ADMIN_CAP, $slug, 'bs_admin_form' );
	}
} );

/* ---------- Overview ---------- */
function bs_admin_dashboard() {
	$cards = array(
		'New orders (processing)'          => array( wc_orders_count( 'processing' ), 'wc-processing' ),
		'Awaiting bank transfer (on hold)' => array( wc_orders_count( 'on-hold' ), 'wc-on-hold' ),
		'Pending payment'                  => array( wc_orders_count( 'pending' ), 'wc-pending' ),
		'Completed'                        => array( wc_orders_count( 'completed' ), 'wc-completed' ),
	);
	echo '<div class="wrap bs-admin"><h1>Bin Shafi Overview</h1><div class="bs-cards">';
	foreach ( $cards as $label => $c ) {
		printf( '<a class="bs-card" href="%s"><b>%d</b><span>%s</span></a>', esc_url( admin_url( 'admin.php?page=wc-orders&status=' . $c[1] ) ), (int) $c[0], esc_html( $label ) );
	}
	echo '</div><h2>Quick actions</h2><p class="bs-actions">';
	$links = array(
		'Add product'   => 'post-new.php?post_type=product',
		'Products'      => 'edit.php?post_type=product',
		'Orders'        => 'admin.php?page=wc-orders',
		'Coupons'       => 'edit.php?post_type=shop_coupon',
		'Reviews'       => 'edit.php?post_type=product&page=product-reviews',
		'Edit home page' => 'admin.php?page=bs-home',
	);
	foreach ( $links as $label => $url ) {
		printf( '<a class="button" href="%s">%s</a> ', esc_url( admin_url( $url ) ), esc_html( $label ) );
	}
	printf( '<a class="button button-primary" href="%s" target="_blank">View website</a></p>', esc_url( home_url( '/' ) ) );

	echo '<h2>Manage the store</h2><p class="bs-actions">';
	$page = function ( $slug ) {
		$p = get_page_by_path( $slug );
		return $p ? 'post.php?action=edit&post=' . $p->ID : 'edit.php?post_type=page';
	};
	$manage = array(
		'Bank account details'   => array( 'admin.php?page=wc-settings&tab=checkout&section=bacs', 'manage_woocommerce' ),
		'Cash on Delivery'       => array( 'admin.php?page=wc-settings&tab=checkout&section=cod', 'manage_woocommerce' ),
		'Delivery charges & areas' => array( 'admin.php?page=wc-settings&tab=shipping', 'manage_woocommerce' ),
		'Collections (categories)' => array( 'edit-tags.php?taxonomy=product_cat&post_type=product', 'manage_product_terms' ),
		'Sizes & attributes'     => array( 'edit.php?post_type=product&page=product_attributes', 'manage_product_terms' ),
		'Customers'              => array( 'users.php?role=customer', 'list_users' ),
		'FAQs'                   => array( $page( 'faqs' ), 'edit_pages' ),
		'About Us'               => array( $page( 'about-us' ), 'edit_pages' ),
		'All pages & policies'   => array( 'edit.php?post_type=page', 'edit_pages' ),
		'Menus'                  => array( 'nav-menus.php', 'edit_theme_options' ),
		'Staff logins'           => array( 'user-new.php', 'create_users' ),
	);
	foreach ( $manage as $label => $m ) {
		if ( current_user_can( $m[1] ) ) {
			printf( '<a class="button" href="%s">%s</a> ', esc_url( admin_url( $m[0] ) ), esc_html( $label ) );
		}
	}
	echo '</p>';
	bs_admin_checklist();

	echo '<h2>Latest orders</h2><table class="widefat striped"><thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Status</th><th>Total</th></tr></thead><tbody>';
	$orders = wc_get_orders( array( 'limit' => 8, 'orderby' => 'date', 'order' => 'DESC', 'type' => 'shop_order' ) );
	foreach ( $orders as $o ) {
		printf(
			'<tr><td><a href="%s">#%s</a></td><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>',
			esc_url( $o->get_edit_order_url() ),
			esc_html( $o->get_order_number() ),
			esc_html( $o->get_date_created() ? $o->get_date_created()->date_i18n( 'j M Y, g:i a' ) : '' ),
			esc_html( $o->get_formatted_billing_full_name() ),
			esc_html( wc_get_order_status_name( $o->get_status() ) ),
			wp_kses_post( $o->get_formatted_order_total() )
		);
	}
	if ( ! $orders ) {
		echo '<tr><td colspan="5">No orders yet.</td></tr>';
	}
	echo '</tbody></table>';
	$subs = get_option( 'bs_subscribers', array() );
	printf( '<p>Newsletter subscribers: <strong>%d</strong></p></div>', is_array( $subs ) ? count( $subs ) : 0 );
}

/* Details the owner still has to supply; each disappears once filled. */
function bs_admin_checklist() {
	$accounts = array_filter( (array) get_option( 'woocommerce_bacs_accounts', array() ), function ( $a ) {
		return ! empty( $a['account_number'] );
	} );
	$contact = 'admin.php?page=bs-contact';
	$items   = array();
	if ( ! $accounts ) {
		$items['Add bank account details'] = 'admin.php?page=wc-settings&tab=checkout&section=bacs';
	}
	foreach ( array( 'whatsapp' => 'WhatsApp number', 'email' => 'business email', 'facebook' => 'Facebook link', 'instagram' => 'Instagram link', 'tiktok' => 'TikTok link', 'youtube' => 'YouTube link' ) as $k => $label ) {
		if ( ! bs_opt( $k ) ) {
			$items[ 'Add ' . $label ] = $contact;
		}
	}
	if ( ! bs_opt( 'courier_url' ) ) {
		$items['Add courier tracking link'] = 'admin.php?page=bs-store';
	}
	if ( ! bs_opt( 'ga_id' ) ) {
		$items['Add Google Analytics ID'] = 'admin.php?page=bs-tracking';
	}
	if ( ! bs_opt( 'pixel_id' ) ) {
		$items['Add Meta Pixel ID'] = 'admin.php?page=bs-tracking';
	}
	if ( ! $items ) {
		return;
	}
	echo '<h2>Still to fill in before launch</h2><ul class="ul-disc">';
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( admin_url( $url ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

/* ---------- Generic form screen ---------- */
function bs_admin_form() {
	if ( ! current_user_can( BS_ADMIN_CAP ) ) {
		return;
	}
	$slug    = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$screens = bs_admin_screens();
	if ( ! isset( $screens[ $slug ] ) ) {
		return;
	}
	list( $title, $fields ) = $screens[ $slug ];
	$saved = false;

	if ( isset( $_POST['bs_save'] ) && check_admin_referer( 'bs_save_' . $slug ) ) {
		$stores = array();
		foreach ( $fields as $key => $f ) {
			if ( ! is_array( $f ) ) {
				continue;
			}
			$raw = isset( $_POST['bs'][ $key ] ) ? wp_unslash( $_POST['bs'][ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$raw = is_string( $raw ) ? $raw : '';
			switch ( $f['type'] ) {
				case 'checkbox':
					$v = $raw ? '1' : '';
					break;
				case 'url':
					$v = esc_url_raw( trim( $raw ) );
					break;
				case 'email':
					$v = sanitize_email( $raw );
					break;
				case 'image':
					$v = absint( $raw ) ? (string) absint( $raw ) : '';
					break;
				case 'textarea':
					$v = sanitize_textarea_field( $raw );
					break;
				case 'lines':
					$v = implode( ' | ', array_filter( array_map( 'sanitize_text_field', preg_split( '/[\r\n|]+/', $raw ) ), 'strlen' ) );
					break;
				default:
					$v = sanitize_text_field( $raw );
			}
			if ( 'whatsapp' === $key ) {
				$v = preg_replace( '/\D/', '', $v );
			}
			$stores[ $f['store'] ][ $key ] = $v;
		}
		foreach ( $stores as $name => $values ) {
			update_option( $name, array_merge( (array) get_option( $name, array() ), $values ) );
		}
		$saved = true;
	}

	echo '<div class="wrap bs-admin"><h1>' . esc_html( $title ) . '</h1>';
	if ( $saved ) {
		printf( '<div class="notice notice-success"><p>Saved. <a href="%s" target="_blank">View website</a></p></div>', esc_url( home_url( 'bs-store' === $slug ? '/shop/' : '/' ) ) );
	}
	echo '<form method="post">';
	wp_nonce_field( 'bs_save_' . $slug );
	echo '<table class="form-table" role="presentation">';
	foreach ( $fields as $key => $f ) {
		if ( ! is_array( $f ) ) {
			echo '</table><h2>' . esc_html( $f ) . '</h2><table class="form-table" role="presentation">';
			continue;
		}
		$store = (array) get_option( $f['store'], array() );
		$val   = isset( $store[ $key ] ) ? $store[ $key ] : '';
		$id    = 'bs-' . $key;
		$name  = 'bs[' . $key . ']';
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . '</label></th><td>';
		if ( 'checkbox' === $f['type'] ) {
			printf( '<input type="checkbox" id="%s" name="%s" value="1" %s>', esc_attr( $id ), esc_attr( $name ), checked( $val, '1', false ) );
		} elseif ( 'textarea' === $f['type'] || 'lines' === $f['type'] ) {
			if ( 'lines' === $f['type'] ) {
				$val = implode( "\n", array_map( 'trim', explode( '|', $val ) ) );
			}
			printf( '<textarea id="%s" name="%s" rows="4" class="large-text" placeholder="%s">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_attr( $f['default'] ), esc_textarea( $val ) );
		} elseif ( 'image' === $f['type'] ) {
			printf(
				'<div class="bs-image"><img src="%s" alt="" %s><input type="hidden" id="%s" name="%s" value="%s"><button type="button" class="button bs-pick">Choose picture</button> <button type="button" class="button bs-clear">Use default</button></div>',
				esc_url( $val ? wp_get_attachment_image_url( (int) $val, 'medium' ) : '' ),
				$val ? '' : 'hidden',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $val )
			);
		} else {
			printf( '<input type="%s" id="%s" name="%s" value="%s" placeholder="%s" class="large-text">', esc_attr( $f['type'] ), esc_attr( $id ), esc_attr( $name ), esc_attr( $val ), esc_attr( $f['default'] ) );
		}
		if ( $f['hint'] ) {
			echo '<p class="description">' . esc_html( $f['hint'] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</table><p><button class="button button-primary button-large" name="bs_save" value="1">Save changes</button></p></form></div>';
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( false === strpos( $hook, 'bs-' ) ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_style( 'common', '.bs-admin{max-width:980px}.bs-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin:18px 0}.bs-card{background:#0b0a09;color:#f3e9d3;border-radius:12px;padding:18px;text-decoration:none;border:1px solid #c9a14a}.bs-card b{display:block;font-size:32px;line-height:1.2;color:#e8cf8f}.bs-card:hover,.bs-card:focus{color:#fff}.bs-actions .button{margin-bottom:6px}.bs-image img{display:block;max-width:320px;height:auto;margin-bottom:8px;border-radius:8px}.bs-image img[hidden]{display:none}' );
	wp_add_inline_script( 'media-editor', 'jQuery(function($){$(".bs-pick").on("click",function(){var box=$(this).closest(".bs-image"),f=wp.media({title:"Choose picture",multiple:false,library:{type:"image"}});f.on("select",function(){var a=f.state().get("selection").first().toJSON();box.find("input").val(a.id);box.find("img").attr("src",a.url).prop("hidden",false);});f.open();});$(".bs-clear").on("click",function(){var box=$(this).closest(".bs-image");box.find("input").val("");box.find("img").prop("hidden",true);});});' );
} );

/* ---------- Home product rows: Best Sellers and New Arrivals ---------- */
function bs_title_html( $text ) {
	return preg_replace( '/\*([^*]+)\*/', '<em>$1</em>', esc_html( $text ) );
}

function bs_home_rows() {
	$sold = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => 'total_sales', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC' ) ) ) );
	$rows = array(
		'best' => array( 'Most loved', 'Best *sellers*', $sold ? 'orderby="popularity"' : 'visibility="featured"' ),
		'new'  => array( 'Just added', 'New *arrivals*', 'orderby="date" order="DESC"' ),
	);
	$out = array();
	foreach ( $rows as $key => $r ) {
		if ( bs_content( $key . '_hide' ) ) {
			continue;
		}
		$grid = do_shortcode( '[products limit="4" columns="4" ' . $r[2] . ']' );
		if ( false === strpos( $grid, '<li' ) ) {
			continue;
		}
		$out[] = array(
			'key'  => $key,
			'html' => '<div class="et_pb_row"><div class="et_pb_column"><div class="bs-head"><div><p class="bs-eyebrow">' . esc_html( $r[0] ) . '</p><h2>' . bs_title_html( bs_content( $key . '_title', $r[1] ) ) . '</h2></div></div>' . $grid . '</div></div></div>',
		);
	}
	return $out;
}

/* Insert the rows before the featured-fragrance section, keeping light/darker backgrounds alternating. */
function bs_insert_rows( $html ) {
	$rows = isset( $GLOBALS['bs_home_rows'] ) ? $GLOBALS['bs_home_rows'] : array();
	$mark = strpos( $html, 'class="bs-feature' );
	if ( ! $rows || false === $mark || ! preg_match_all( '#<div class="et_pb_section_\d+ et_pb_section[ "]#', substr( $html, 0, $mark ), $m, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	$at    = end( $m[0] )[1];
	$block = '';
	foreach ( $rows as $i => $row ) {
		$block .= '<div class="et_pb_section bs-sec bs-home-row bs-row-' . $row['key'] . ( $i % 2 ? ' bs-sec-ivory' : '' ) . '">' . $row['html'];
	}
	$tail = substr( $html, $at );
	if ( count( $rows ) % 2 ) {
		$flipped = preg_replace_callback( '#class="(et_pb_section_\d+ et_pb_section [^"]*\bbs-sec\b[^"]*)"#', function ( $c ) {
			return 'class="' . ( false !== strpos( $c[1], ' bs-sec-ivory' ) ? str_replace( ' bs-sec-ivory', '', $c[1] ) : $c[1] . ' bs-sec-ivory' ) . '"';
		}, $tail );
		$tail    = null === $flipped ? $tail : $flipped;
	}
	return substr( $html, 0, $at ) . $block . $tail;
}

/* ---------- Apply saved content to the website ---------- */
add_action( 'template_redirect', function () {
	if ( is_feed() || is_robots() ) {
		return;
	}
	// Rendered up front: shortcodes cannot run inside an output-buffer callback.
	$GLOBALS['bs_home_rows'] = is_front_page() ? bs_home_rows() : array();
	ob_start( 'bs_apply_content' );
}, 1 );

function bs_replace_once( $pattern, $callback, $html ) {
	$out = preg_replace_callback( $pattern, $callback, $html, 1 );
	return null === $out ? $html : $out;
}

function bs_apply_home( $html ) {
	if ( '' !== bs_content( 'hero_pill' ) ) {
		$html = bs_replace_once( '#<span class="bs-pill">.*?</span>#s', function () {
			return '<span class="bs-pill">' . esc_html( bs_content( 'hero_pill' ) ) . '</span>';
		}, $html );
	}
	if ( '' !== bs_content( 'hero_title' ) ) {
		$html = bs_replace_once( '#<h1>.*?</h1>#s', function () {
			return '<h1>' . preg_replace( '/\*([^*]+)\*/', '<em>$1</em>', esc_html( bs_content( 'hero_title' ) ) ) . '</h1>';
		}, $html );
	}
	if ( '' !== bs_content( 'hero_text' ) ) {
		$html = bs_replace_once( '#<p class="bs-sub">.*?</p>#s', function () {
			return '<p class="bs-sub">' . esc_html( bs_content( 'hero_text' ) ) . '</p>';
		}, $html );
	}
	$html = bs_replace_once( '#<div class="bs-btn-row"><a href="([^"]*)">(.*?)</a><a class="bs-ghost bs-arrow" href="([^"]*)">(.*?)</a></div>#s', function ( $m ) {
		$t1 = bs_content( 'btn1_text' );
		$t2 = bs_content( 'btn2_text' );
		return '<div class="bs-btn-row"><a href="' . esc_url( bs_content( 'btn1_url', $m[1] ) ) . '">' . ( '' !== $t1 ? esc_html( $t1 ) : $m[2] ) . '</a><a class="bs-ghost bs-arrow" href="' . esc_url( bs_content( 'btn2_url', $m[3] ) ) . '">' . ( '' !== $t2 ? esc_html( $t2 ) : $m[4] ) . '</a></div>';
	}, $html );
	$html = bs_replace_once( '#<ul class="bs-hero-points">(.*?)</ul>#s', function ( $m ) {
		if ( bs_content( 'points_hide' ) ) {
			return '';
		}
		$i    = 0;
		$list = preg_replace_callback( '#</svg>([^<]*)</li>#', function ( $li ) use ( &$i ) {
			$t = bs_content( 'point' . ( ++$i ) );
			return '</svg>' . ( '' !== $t ? esc_html( $t ) : $li[1] ) . '</li>';
		}, $m[1] );
		return '<ul class="bs-hero-points">' . $list . '</ul>';
	}, $html );
	$start = strpos( $html, 'class="bs-benefits"' );
	if ( false !== $start ) {
		$i    = 0;
		$tail = preg_replace_callback( '#<p><strong>(.*?)</strong><span>(.*?)</span></p>#s', function ( $m ) use ( &$i ) {
			$n = ++$i;
			$t = bs_content( "ben{$n}_title" );
			$s = bs_content( "ben{$n}_text" );
			return '<p><strong>' . ( '' !== $t ? esc_html( $t ) : $m[1] ) . '</strong><span>' . ( '' !== $s ? esc_html( $s ) : $m[2] ) . '</span></p>';
		}, substr( $html, $start ), 4 );
		if ( null !== $tail ) {
			$html = substr( $html, 0, $start ) . $tail;
		}
	}
	return $html;
}

function bs_apply_content( $html ) {
	if ( false === stripos( $html, '<body' ) ) {
		return $html;
	}
	if ( is_front_page() ) {
		$html = bs_insert_rows( bs_apply_home( $html ) );
	}
	$wa = preg_replace( '/\D/', '', bs_opt( 'whatsapp' ) );
	if ( $wa && BS_BUILT_WA !== $wa ) {
		$html = str_replace( BS_BUILT_WA, $wa, $html );
	}
	$phone = bs_opt( 'phone' );
	if ( $phone && BS_BUILT_DISPLAY !== $phone ) {
		$html = str_replace( BS_BUILT_DISPLAY, esc_html( $phone ), $html );
	}
	return $html;
}

/* Footer Contact column: add the email when one is saved. */
add_filter( 'widget_text', function ( $text ) {
	$email = bs_opt( 'email' );
	if ( $email && false !== strpos( $text, '[bs_social]' ) ) {
		$text = str_replace( '[bs_social]', '<p>Email:<br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></p>[bs_social]', $text );
	}
	return $text;
}, 5 );
