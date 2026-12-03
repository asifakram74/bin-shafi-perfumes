<?php
/**
 * Bin Shafi Perfumes — Divi child theme.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'binshafi-fonts',
		'https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	// Divi 5 already enqueues the child style.css as "divi-style-child".
}, 20 );

/** Cache-bust the child stylesheet by file modification time (Divi versions it with the parent version). */
add_filter( 'style_loader_src', function ( $src, $handle ) {
	if ( 'divi-style-child' === $handle ) {
		$src = add_query_arg( 'ver', (string) filemtime( get_stylesheet_directory() . '/style.css' ), remove_query_arg( 'ver', $src ) );
	}
	return $src;
}, 10, 2 );

add_filter( 'widget_text', 'do_shortcode' );

/**
 * Newsletter signup: [bs_newsletter]. Stores subscribers in the bs_subscribers option
 * with both instant AJAX submission and non-JS admin-post.php fallback.
 */
add_shortcode( 'bs_newsletter', function ( $atts ) {
	$atts = shortcode_atts( array( 'variant' => 'default' ), $atts );
	static $nl_idx = 0;
	$nl_idx++;
	$input_id = 'bs-nl-email-' . $nl_idx;
	$msg      = '';
	if ( isset( $_GET['bs_nl'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$msg = 'ok' === $_GET['bs_nl']
			? '<p class="bs-nl-msg" role="status">Thank you — welcome to the Bin Shafi Inner Circle.</p>'
			: '<p class="bs-nl-msg bs-nl-err" role="alert">Please enter a valid email address.</p>';
	}
	$cls = 'bs-newsletter' . ( 'footer' === $atts['variant'] ? ' bs-newsletter-footer' : '' );
	return '<form class="' . esc_attr( $cls ) . '" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" data-bs-nl>'
		. '<label for="' . esc_attr( $input_id ) . '" class="screen-reader-text">Email address</label>'
		. '<input id="' . esc_attr( $input_id ) . '" type="email" name="bs_email" required placeholder="Your email address" autocomplete="email">'
		. '<input type="hidden" name="action" value="bs_newsletter">'
		. wp_nonce_field( 'bs_newsletter', '_bsnonce', true, false )
		. '<button type="submit">Subscribe</button></form>' . $msg;
} );

function bs_save_newsletter_email( $email ) {
	$email = sanitize_email( $email );
	if ( ! is_email( $email ) ) {
		return false;
	}
	$subs = get_option( 'bs_subscribers', array() );
	if ( ! is_array( $subs ) ) {
		$subs = array();
	}
	$subs[ strtolower( $email ) ] = gmdate( 'c' );
	update_option( 'bs_subscribers', $subs, false );
	return true;
}

$bs_newsletter_handler = function () {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'bs_nl', $back );
	if ( ! isset( $_POST['_bsnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_bsnonce'] ) ), 'bs_newsletter' ) ) {
		wp_safe_redirect( add_query_arg( 'bs_nl', 'err', $back ) . '#newsletter' );
		exit;
	}
	$email = isset( $_POST['bs_email'] ) ? wp_unslash( $_POST['bs_email'] ) : '';
	if ( ! bs_save_newsletter_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'bs_nl', 'err', $back ) . '#newsletter' );
		exit;
	}
	wp_safe_redirect( add_query_arg( 'bs_nl', 'ok', $back ) . '#newsletter' );
	exit;
};
add_action( 'admin_post_nopriv_bs_newsletter', $bs_newsletter_handler );
add_action( 'admin_post_bs_newsletter', $bs_newsletter_handler );

$bs_newsletter_ajax = function () {
	if ( ! isset( $_POST['_bsnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_bsnonce'] ) ), 'bs_newsletter' ) ) {
		wp_send_json_error( array( 'message' => 'Session expired. Please refresh and try again.' ) );
	}
	$email = isset( $_POST['bs_email'] ) ? wp_unslash( $_POST['bs_email'] ) : '';
	if ( ! bs_save_newsletter_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
	}
	wp_send_json_success( array( 'message' => 'Thank you — welcome to the Bin Shafi Inner Circle.' ) );
};
add_action( 'wp_ajax_bs_newsletter', $bs_newsletter_ajax );
add_action( 'wp_ajax_nopriv_bs_newsletter', $bs_newsletter_ajax );

/** Subscribers list under Tools in wp-admin. */
add_action( 'admin_menu', function () {
	add_management_page( 'Newsletter Subscribers', 'Newsletter Subscribers', 'manage_options', 'bs-subscribers', function () {
		$subs = get_option( 'bs_subscribers', array() );
		echo '<div class="wrap"><h1>Newsletter Subscribers (' . count( $subs ) . ')</h1><table class="widefat striped"><thead><tr><th>Email</th><th>Subscribed (UTC)</th></tr></thead><tbody>';
		foreach ( $subs as $e => $d ) {
			echo '<tr><td>' . esc_html( $e ) . '</td><td>' . esc_html( $d ) . '</td></tr>';
		}
		echo '</tbody></table></div>';
	} );
} );

/** Category bento grid: [bs_categories slugs="oud,floral,woody,fresh,gift-sets"] */
add_shortcode( 'bs_categories', function ( $atts ) {
	$atts = shortcode_atts( array( 'slugs' => 'oud,floral,woody,fresh,gift-sets' ), $atts );
	$out  = '<div class="bs-bento">';
	foreach ( array_map( 'trim', explode( ',', $atts['slugs'] ) ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || ! $term->count ) {
			continue;
		}
		$img = wp_get_attachment_image_url( (int) get_term_meta( $term->term_id, 'thumbnail_id', true ), 'woocommerce_thumbnail' );
		$out .= sprintf(
			'<a class="bs-bento-tile bs-reveal" href="%s"><span class="bs-bento-name">%s</span><span class="bs-bento-meta">%d %s</span>%s</a>',
			esc_url( get_term_link( $term ) ),
			esc_html( $term->name ),
			(int) $term->count,
			esc_html( _n( 'fragrance', 'fragrances', (int) $term->count, 'binshafi' ) ),
			$img ? '<img class="bs-bento-img" src="' . esc_url( $img ) . '" alt="" loading="lazy" decoding="async">' : ''
		);
	}
	return $out . '</div>';
} );

/**
 * Light / dark theme.
 * Runs first in <head> so the saved or system theme applies before paint (no flash).
 */
add_action( 'wp_head', function () {
	$assets = get_option( 'bs_brand_assets', array() );
	$marble = ! empty( $assets['marble'] ) ? esc_url( $assets['marble'] ) : '';
	?>
	<script>
	(function(){try{var t=localStorage.getItem('bs-theme');if(t==='light'||t==='dark'){document.documentElement.setAttribute('data-theme',t);}else{document.documentElement.setAttribute('data-theme','light');}}catch(e){}})();
	</script>
	<meta name="theme-color" content="#0b0a09">
	<style>:root{--bs-marble:url("<?php echo $marble; // phpcs:ignore ?>");--bs-crest:url("<?php echo ! empty( $assets['crest'] ) ? esc_url( $assets['crest'] ) : ''; // phpcs:ignore ?>");}</style>
	<?php
}, 1 );

/** Per-fragrance campaign mood class on single product pages (Option Book Vol. 2). */
add_filter( 'body_class', function ( $classes ) {
	if ( function_exists( 'is_product' ) && is_product() ) {
		global $post;
		if ( $post ) {
			$slug = $post->post_name;
			$map  = array(
				'velora'        => 'bs-mood-rose',
				'silver-edge'   => 'bs-mood-silver',
				'noble-empire'  => 'bs-mood-sand',
				'black-monarch' => 'bs-mood-sand',
				'zevaro'        => 'bs-mood-gold',
				'discovery-set' => 'bs-mood-gold',
			);
			if ( isset( $map[ $slug ] ) ) {
				$classes[] = $map[ $slug ];
			}
		}
	}
	return $classes;
} );

add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
	if ( isset( $args->theme_location ) && 'primary-menu' === $args->theme_location ) {
		$items .= '<li class="menu-item bs-theme-li"><button type="button" class="bs-theme-toggle" aria-label="Switch to dark theme" title="Light / dark theme">'
			. '<svg class="bs-ico-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>'
			. '<svg class="bs-ico-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8"/></svg>'
			. '</button></li>';
	}
	return $items;
}, 10, 2 );

add_action( 'wp_footer', function () {
	?>
	<script>
	(function(){
		var root=document.documentElement;
		function sync(){var d=root.getAttribute('data-theme')==='dark';document.querySelectorAll('.bs-theme-toggle').forEach(function(b){b.setAttribute('aria-label',d?'Switch to light theme':'Switch to dark theme');b.setAttribute('aria-pressed',d?'true':'false');});}
		document.addEventListener('click',function(e){var b=e.target.closest('.bs-theme-toggle');if(!b)return;e.preventDefault();var n=root.getAttribute('data-theme')==='dark'?'light':'dark';root.setAttribute('data-theme',n);try{localStorage.setItem('bs-theme',n);}catch(err){}sync();});
		sync();
	})();
	</script>
	<?php
}, 98 );

/** Scroll-reveal for .bs-reveal elements (respects reduced motion; content visible without JS). */
add_action( 'wp_footer', function () {
	?>
	<script>
	(function(){
		var els=document.querySelectorAll('.bs-reveal');
		if(!('IntersectionObserver' in window)||matchMedia('(prefers-reduced-motion: reduce)').matches){els.forEach(function(e){e.classList.add('is-visible')});return;}
		var io=new IntersectionObserver(function(en){en.forEach(function(e){if(e.isIntersecting){e.target.classList.add('is-visible');io.unobserve(e.target);}})},{threshold:.04,rootMargin:'0px 0px -2% 0px'});
		els.forEach(function(e){io.observe(e)});
	})();
	</script>
	<?php
}, 99 );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/**
 * Olfactory Pyramid notes block on single product pages.
 * Reads product meta: _bs_top_notes, _bs_heart_notes, _bs_base_notes.
 */
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! $product ) {
		return;
	}
	$notes = array(
		array( 'label' => 'Top Notes', 'sub' => 'First impression', 'val' => get_post_meta( $product->get_id(), '_bs_top_notes', true ) ),
		array( 'label' => 'Heart Notes', 'sub' => 'Signature core', 'val' => get_post_meta( $product->get_id(), '_bs_heart_notes', true ) ),
		array( 'label' => 'Base Notes', 'sub' => 'Lingering trail', 'val' => get_post_meta( $product->get_id(), '_bs_base_notes', true ) ),
	);
	$has_any = false;
	foreach ( $notes as $n ) {
		if ( $n['val'] ) {
			$has_any = true;
			break;
		}
	}
	if ( ! $has_any ) {
		return;
	}
	echo '<div class="bs-notes bs-pyramid" aria-label="Olfactory pyramid">';
	foreach ( $notes as $n ) {
		if ( $n['val'] ) {
			printf(
				'<div class="bs-note-tier"><span class="bs-note-sub">%s</span><h3>%s</h3><p>%s</p></div>',
				esc_html( $n['sub'] ),
				esc_html( $n['label'] ),
				esc_html( $n['val'] )
			);
		}
	}
	echo '</div>';
}, 25 );

/**
 * Quantity - / + stepper buttons on product page & cart.
 */
add_action( 'woocommerce_before_quantity_input_field', function () {
	echo '<button type="button" class="bs-qty-btn bs-qty-dec" aria-label="Decrease quantity">&minus;</button>';
} );
add_action( 'woocommerce_after_quantity_input_field', function () {
	echo '<button type="button" class="bs-qty-btn bs-qty-inc" aria-label="Increase quantity">+</button>';
} );
add_action( 'wp_footer', function () {
	?>
	<script>
	(function(){
		document.addEventListener('click',function(e){
			var btn=e.target.closest('.bs-qty-btn');
			if(!btn)return;
			var wrap=btn.closest('.quantity');
			if(!wrap)return;
			var inp=wrap.querySelector('input.qty');
			if(!inp||inp.disabled)return;
			var step=parseFloat(inp.step)||1;
			var min=inp.min!==''?parseFloat(inp.min):1;
			var max=inp.max!==''?parseFloat(inp.max):9999;
			var val=parseFloat(inp.value);if(isNaN(val))val=min;
			val=btn.classList.contains('bs-qty-inc')?Math.min(max,val+step):Math.max(min,val-step);
			inp.value=val;
			inp.dispatchEvent(new Event('change',{bubbles:true}));
		});
	})();
	</script>
	<?php
}, 95 );

/**
 * "Buy Now" button next to Add to Cart: reliably adds the item (and quantity) and goes straight to checkout.
 */
add_action( 'wp_loaded', function () {
	if ( ! empty( $_REQUEST['bs_buy_now'] ) && empty( $_REQUEST['add-to-cart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$pid = absint( $_REQUEST['bs_buy_now'] ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( $pid ) {
			$_REQUEST['add-to-cart'] = $pid;
			$_POST['add-to-cart']    = $pid;
		}
	}
}, 15 );

add_action( 'woocommerce_after_add_to_cart_button', function () {
	global $product;
	if ( ! $product || ! $product->is_purchasable() ) {
		return;
	}
	echo '<button type="submit" name="bs_buy_now" value="' . esc_attr( $product->get_id() ) . '" class="single_add_to_cart_button button alt bs-buy-now">' . esc_html__( 'Buy Now', 'binshafi' ) . '</button>';
} );

add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
	if ( ! empty( $_REQUEST['bs_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return wc_get_checkout_url();
	}
	return $url;
} );

/* =========================================================
   Pakistan storefront essentials
   ========================================================= */

function bs_whatsapp_number() {
	return get_option( 'bs_whatsapp', '923280328481' );
}

/** Product cards: swap to a secondary photo on hover (use dark portrait/pro-2 for Velora consistency if pro-1 is light). */
add_filter( 'woocommerce_product_get_image', function ( $html, $product, $size ) {
	if ( is_admin() || 'woocommerce_thumbnail' !== $size ) {
		return $html;
	}
	$gallery = $product->get_gallery_image_ids();
	if ( ! $gallery ) {
		return $html;
	}
	$hover_id = $gallery[0];
	// Pick a cohesive dark studio shot when available in gallery for consistent cards.
	foreach ( $gallery as $gid ) {
		$file = basename( (string) get_attached_file( $gid ) );
		if ( false !== strpos( $file, 'pro-2' ) || false !== strpos( $file, '30ml-portrait' ) ) {
			if ( 'velora' === $product->get_slug() ) {
				$hover_id = $gid;
				break;
			}
		}
	}
	$alt = $product->get_name() . ' — bottle';
	return $html . wp_get_attachment_image( $hover_id, 'woocommerce_thumbnail', false, array( 'class' => 'bs-hover-img', 'alt' => $alt, 'loading' => 'lazy' ) );
}, 10, 3 );

/** Product cards: show an Add to cart button (Divi hides it by default). */
add_action( 'woocommerce_after_shop_loop_item', function () {
	if ( function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
		woocommerce_template_loop_add_to_cart( array( 'class' => 'button bs-card-cart add_to_cart_button ajax_add_to_cart' ) );
	}
}, 12 );

/** Top offer bar: one slim sliding bar that replaces Divi's secondary header. Messages editable in WooCommerce > Bin Shafi Settings. */
add_action( 'wp_footer', function () {
	$defaults = array(
		'Free delivery on every prepaid (bank transfer) order',
		'Delivery within 4–5 working days across Pakistan',
		'Cash on Delivery available',
		'Every bottle gift-boxed in black & gold',
	);
	$custom = function_exists( 'bs_opt' ) ? trim( (string) bs_opt( 'announcement', '' ) ) : '';
	$msgs   = $custom !== '' ? array_values( array_filter( array_map( 'trim', explode( '|', $custom ) ) ) ) : $defaults;
	if ( ! $msgs ) {
		$msgs = $defaults;
	}
	$items = '';
	foreach ( $msgs as $i => $m ) {
		$items .= '<span class="bs-ann-item' . ( 0 === $i ? ' is-on' : '' ) . '">' . esc_html( $m ) . '</span>';
	}
	$link = '';
	?>
	<template id="bs-ann-tpl"><div class="bs-ann" role="note"><div class="bs-ann-in"><div class="bs-ann-slides"><?php echo $items; // phpcs:ignore ?></div><?php echo $link; // phpcs:ignore ?></div></div></template>
	<script>
	(function(){
	  var t=document.getElementById('bs-ann-tpl'); if(!t) return;
	  var bar=t.content.firstElementChild.cloneNode(true);
	  var top=document.getElementById('top-header');
	  if(top){ top.innerHTML=''; top.appendChild(bar); } else { document.body.insertBefore(bar, document.body.firstChild); }
	  var its=bar.querySelectorAll('.bs-ann-item'), n=0;
	  if(its.length>1 && !(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)){
	    setInterval(function(){ its[n].classList.remove('is-on'); n=(n+1)%its.length; its[n].classList.add('is-on'); }, 3800);
	  }
	})();
	</script>
	<?php
}, 5 );

/** Floating WhatsApp concierge button. */
add_action( 'wp_footer', function () {
	$num = preg_replace( '/\D/', '', bs_whatsapp_number() );
	if ( ! $num ) {
		return;
	}
	$msg = rawurlencode( 'Assalam o Alaikum Bin Shafi Perfumes, I would like fragrance guidance or to place an order.' );
	printf(
		'<a class="bs-wa" href="https://wa.me/%1$s?text=%2$s" target="_blank" rel="noopener" aria-label="Chat with Bin Shafi Perfumes on WhatsApp"><svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6c-2 0-4-.5-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2l-1 1.2c-.2.2-.4.2-.7.1a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.8s1.2 3.2 1.4 3.5c.2.2 2.4 3.6 5.8 5 2.1.9 3 1 4 .8.7-.1 1.9-.8 2.2-1.5.3-.8.3-1.4.2-1.5-.1-.2-.3-.3-.6-.4z"/></svg><span>WhatsApp Concierge</span></a>',
		esc_attr( $num ),
		esc_attr( $msg )
	);
}, 50 );

/* =========================================================
   Card meta, family pills, specs, related products & motion
   ========================================================= */

/** Card meta under the product name: family · key notes · rating · 50 ml. */
add_action( 'woocommerce_after_shop_loop_item_title', function () {
	global $product;
	if ( ! $product ) {
		return;
	}
	$family = get_post_meta( $product->get_id(), '_bs_family', true );
	$notes  = array_filter( array_map( 'trim', array(
		explode( ',', (string) get_post_meta( $product->get_id(), '_bs_top_notes', true ) )[0] ?? '',
		explode( ',', (string) get_post_meta( $product->get_id(), '_bs_heart_notes', true ) )[0] ?? '',
		explode( ',', (string) get_post_meta( $product->get_id(), '_bs_base_notes', true ) )[0] ?? '',
	) ) );
	$size = $product->get_attribute( 'size' );
	if ( $family || $notes ) {
		echo '<p class="bs-card-meta">';
		if ( $family ) {
			echo '<span class="bs-card-family">' . esc_html( $family ) . '</span>';
		}
		if ( $notes ) {
			echo '<span class="bs-card-notes">' . esc_html( implode( ' · ', $notes ) ) . '</span>';
		}
		echo '</p>';
	} elseif ( $product->get_short_description() ) {
		echo '<p class="bs-card-meta"><span class="bs-card-notes">' . esc_html( wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 9 ) ) . '</span></p>';
	}
	echo '<div class="bs-card-badges">';
	if ( $size ) {
		echo '<span class="bs-card-size">' . esc_html( $size ) . '</span>';
	} else {
		echo '<span class="bs-card-size">5 × Testers</span>';
	}
	$avg   = (float) $product->get_average_rating();
	$count = (int) $product->get_rating_count();
	if ( $count > 0 ) {
		printf(
			'<span class="bs-card-rating" aria-label="Rated %1$s out of 5"><span aria-hidden="true">&#9733;</span> %1$s <small>(%2$d)</small></span>',
			esc_html( number_format( $avg, 1 ) ),
			$count
		);
	} else {
		echo '<span class="bs-card-conc">Eau de Parfum</span>';
	}
	echo '</div>';
}, 4 );

/** Family filter pills: [bs_cat_pills slugs="oud,floral,woody,fresh,gift-sets"] */
add_shortcode( 'bs_cat_pills', function ( $atts ) {
	$atts    = shortcode_atts( array( 'slugs' => 'men,women,unisex,oud,floral,woody,fresh,gift-sets' ), $atts );
	$current = is_product_category() ? get_queried_object_id() : 0;
	$out     = '<nav class="bs-pills" aria-label="Fragrance families"><a class="bs-pill-link' . ( $current ? '' : ' is-active' ) . '" href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">All</a>';
	foreach ( array_map( 'trim', explode( ',', $atts['slugs'] ) ) as $slug ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $t && $t->count ) {
			$out .= sprintf( '<a class="bs-pill-link%s" href="%s">%s</a>', $current === $t->term_id ? ' is-active' : '', esc_url( get_term_link( $t ) ), esc_html( $t->name ) );
		}
	}
	return $out . '</nav>';
} );

/** Shop + category archives: pills above the grid. */
add_action( 'woocommerce_before_shop_loop', function () {
	echo do_shortcode( '[bs_cat_pills]' );
}, 5 );

/** Product page: 6-item symmetrical spec list inside the summary. */
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! $product || 'BS-DISCOVERY-SET' === $product->get_sku() ) {
		return;
	}
	$rows = array(
		'Brand'         => 'Bin Shafi Perfumes',
		'Concentration' => $product->get_attribute( 'fragrance-type' ) ?: 'Eau de Parfum',
		'Volume'        => $product->get_attribute( 'size' ) ?: '50 ml',
		'Family'        => get_post_meta( $product->get_id(), '_bs_family', true ),
		'Ideal for'     => $product->get_attribute( 'gender' ),
		'Presentation'  => 'Black & Gold Gift Box',
	);
	echo '<dl class="bs-specs">';
	foreach ( array_filter( $rows ) as $k => $v ) {
		printf( '<div><dt>%s</dt><dd>%s</dd></div>', esc_html( $k ), esc_html( $v ) );
	}
	echo '</dl>';
}, 26 );

/** Product page: guarantee 3 balanced related products. */
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;
	return $args;
} );
add_filter( 'woocommerce_related_products', function ( $related_posts, $product_id, $args ) {
	$limit = ! empty( $args['limit'] ) ? (int) $args['limit'] : 3;
	if ( count( $related_posts ) < $limit ) {
		$exclude = array_merge( array( (int) $product_id ), array_map( 'intval', $related_posts ) );
		$extra   = get_posts( array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit - count( $related_posts ),
			'post__not_in'   => $exclude,
			'fields'         => 'ids',
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
		) );
		$related_posts = array_merge( $related_posts, $extra );
	}
	return array_slice( $related_posts, 0, $limit );
}, 10, 3 );

/** Product page: trust rows under the buttons. */
add_action( 'woocommerce_after_add_to_cart_form', function () {
	$ico = array(
		'cod'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 9.5v5M18 9.5v5"/></svg>',
		'truck' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2.5 6h11v9h-11zM13.5 9.5h4l3 3V15h-7z"/><circle cx="6.5" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/></svg>',
		'gift'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="9" width="18" height="12" rx="1.5"/><path d="M3 13h18M12 9v12M12 9C10 5 6.5 5.5 7.5 8c.6 1 2.5 1 4.5 1M12 9c2-4 5.5-3.5 4.5-1-.6 1-2.5 1-4.5 1"/></svg>',
	);
	echo '<ul class="bs-trust-rows">'
		. '<li>' . $ico['cod'] . '<span><strong>Cash on Delivery</strong>Pay when your order arrives</span></li>'
		. '<li>' . $ico['truck'] . '<span><strong>Free delivery with bank transfer</strong>Delivered across Pakistan</span></li>'
		. '<li>' . $ico['gift'] . '<span><strong>Gift-boxed presentation</strong>Black &amp; gold crest box included</span></li>'
		. '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
}, 20 );

/** Only one floating WhatsApp button: hide the store plugin's circle, keep the branded pill. */
add_action( 'wp_head', function () {
	echo '<style>.bs-wa-float{display:none!important}</style>';
}, 99 );

/**
 * Motion layer: scroll progress bar, staggered scroll-reveal, clean hero headline reveal, gentle card tilt,
 * plus instant AJAX newsletter handler.
 */
add_action( 'wp_footer', function () {
	if ( is_admin() || is_customize_preview() ) {
		return;
	}
	?>
	<div class="bs-progress" aria-hidden="true"><span></span></div>
	<script>
	(function(){
		var d=document,root=d.documentElement;

		/* AJAX newsletter submission */
		d.addEventListener('submit',function(e){
			var f=e.target.closest('form[data-bs-nl]');
			if(!f)return;
			e.preventDefault();
			var btn=f.querySelector('button[type="submit"]');
			var msg=f.nextElementSibling&&f.nextElementSibling.classList.contains('bs-nl-msg')?f.nextElementSibling:null;
			if(!msg){msg=d.createElement('p');msg.className='bs-nl-msg';msg.setAttribute('role','status');f.parentNode.insertBefore(msg,f.nextSibling);}
			if(btn){btn.disabled=true;btn.dataset.orig=btn.textContent;btn.textContent='Joining…';}
			var fd=new FormData(f);fd.set('action','bs_newsletter');
			fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',{method:'POST',body:fd})
				.then(function(r){return r.json();})
				.then(function(res){
					msg.classList.toggle('bs-nl-err',!res.success);
					msg.textContent=(res.data&&res.data.message)||'Thank you — welcome to the Bin Shafi Inner Circle.';
					if(res.success)f.reset();
				})
				.catch(function(){msg.classList.add('bs-nl-err');msg.textContent='Could not subscribe right now. Please try again.';})
				.finally(function(){if(btn){btn.disabled=false;btn.textContent=btn.dataset.orig||'Subscribe';}});
		});

		if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;
		root.classList.add('bs-js');

		/* Scroll progress */
		var bar=d.querySelector('.bs-progress span'),tick=false;
		function prog(){var h=root.scrollHeight-innerHeight;bar.style.transform='scaleX('+(h>0?Math.min(1,scrollY/h):0)+')';tick=false;}
		addEventListener('scroll',function(){if(!tick){tick=true;requestAnimationFrame(prog);}},{passive:true});prog();

		/* Hero headline: words rise in without detaching trailing punctuation */
		var h1=d.querySelector('.bs-hero h1, .bs-page-hero h1');
		if(h1&&!h1.dataset.split){h1.dataset.split=1;var i=0;
			(function walk(n){[].slice.call(n.childNodes).forEach(function(c){
				if(c.nodeType===3){
					var f=d.createDocumentFragment();
					c.textContent.split(/(\s+)/).forEach(function(w){
						if(!w)return;
						if(/^\s+$/.test(w)){f.appendChild(d.createTextNode(w));}
						else if(/^[,.;:!?]+$/.test(w)){f.appendChild(d.createTextNode('⁠'+w));}
						else{var s=d.createElement('span');s.className='bs-word';s.style.setProperty('--w',i++);s.textContent=w;f.appendChild(s);}
					});
					c.parentNode.replaceChild(f,c);
				} else if(c.nodeType===1){
					walk(c);
				}
			});})(h1);
		}

		/* Staggered reveal (triggers early so visible cards never look half-faded) */
		var sel='.woocommerce ul.products li.product,.bs-bento-tile,.bs-quotes>*,.bs-features>*,.bs-feature,.bs-banner,.bs-offer,.bs-colls>*';
		var els=[].slice.call(d.querySelectorAll(sel)).filter(function(e){return !e.closest('.bs-hero')&&!e.closest('#main-header');});
		if(!('IntersectionObserver' in window)){return;}
		var io=new IntersectionObserver(function(en){en.forEach(function(x){if(x.isIntersecting){x.target.classList.add('bs-in');io.unobserve(x.target);}});},{threshold:.02,rootMargin:'0px 0px 4% 0px'});
		els.forEach(function(e){
			var r=e.getBoundingClientRect();
			if(r.top<innerHeight*0.98){e.classList.add('bs-in');return;}
			var sib=e.parentElement?[].slice.call(e.parentElement.children).indexOf(e):0;
			e.style.setProperty('--d',Math.min(sib,5)*70+'ms');e.classList.add('bs-pre');io.observe(e);
		});

		/* Gentle 3D tilt on product cards (mouse only) */
		if(matchMedia('(hover:hover) and (pointer:fine)').matches){
			d.addEventListener('pointermove',function(ev){
				var c=ev.target.closest&&ev.target.closest('.woocommerce ul.products li.product');
				d.querySelectorAll('.bs-tilt').forEach(function(t){if(t!==c){t.classList.remove('bs-tilt');t.style.removeProperty('--rx');t.style.removeProperty('--ry');}});
				if(!c)return;var r=c.getBoundingClientRect(),x=(ev.clientX-r.left)/r.width-.5,y=(ev.clientY-r.top)/r.height-.5;
				c.classList.add('bs-tilt');c.style.setProperty('--ry',(x*4).toFixed(2)+'deg');c.style.setProperty('--rx',(-y*4).toFixed(2)+'deg');
			},{passive:true});
		}
	})();
	</script>
	<?php
}, 100 );

/** SEO / HTML5 hygiene: allow zoom (accessibility), main landmark, preconnect hints. */
add_action( 'after_setup_theme', function () {
	remove_action( 'wp_head', 'et_add_viewport_meta' );
}, 20 );
add_action( 'wp_head', function () {
	echo '<meta name="viewport" content="width=device-width, initial-scale=1" />' . "\n";
}, 1 );
add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || is_feed() ) {
		return;
	}
	ob_start( function ( $html ) {
		// Divi's content wrapper is a div; expose it as the page's main landmark.
		$html = preg_replace( '/<div id="main-content"(?![^>]*role=)/', '<div id="main-content" role="main"', $html, 1 ); return bs_img_attrs( $html );
	} );
}, 1 );

/** Heading order: sections use h2, so cards, footer columns and note labels are h3 (no skipped level). */
add_action( 'init', function () {
	remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
	add_action( 'woocommerce_shop_loop_item_title', function () {
		echo '<h3 class="' . esc_attr( apply_filters( 'woocommerce_product_loop_title_classes', 'woocommerce-loop-product__title' ) ) . '">' . get_the_title() . '</h3>';
	}, 10 );
}, 20 );
add_filter( 'dynamic_sidebar_params', function ( $params ) {
	if ( isset( $params[0]['before_title'] ) && false !== strpos( $params[0]['before_title'], '<h4' ) ) {
		$params[0]['before_title'] = str_replace( '<h4', '<h3', $params[0]['before_title'] );
		$params[0]['after_title']  = str_replace( '</h4>', '</h3>', $params[0]['after_title'] );
	}
	return $params;
} );

/** Give every <img> in the page output an alt and a title (alt derived from the filename when missing). */
function bs_img_attrs( $html ) {
	return preg_replace_callback( '/<img\b[^>]*>/i', function ( $m ) {
		$tag = $m[0];
		$alt = '';
		if ( preg_match( '/\salt=(["\'])(.*?)\1/is', $tag, $a ) ) {
			$alt = trim( $a[2] );
		}
		if ( '' === $alt ) {
			$src  = preg_match( '/\ssrc=(["\'])(.*?)\1/i', $tag, $s ) ? $s[2] : '';
			$name = pathinfo( (string) wp_parse_url( $src, PHP_URL_PATH ), PATHINFO_FILENAME );
			$name = preg_replace( '/-\d+x\d+$/', '', $name );
			$name = trim( preg_replace( '/[-_]+/', ' ', preg_replace( '/^bin-shafi-?/i', '', $name ) ) );
			$alt  = 'Bin Shafi Perfumes' . ( $name ? ' ' . ucwords( $name ) : '' );
			if ( preg_match( '/\salt=/i', $tag ) ) {
				$tag = preg_replace( '/\salt=(["\']).*?\1/is', ' alt="' . esc_attr( $alt ) . '"', $tag, 1 );
			} else {
				$tag = preg_replace( '/<img\b/i', '<img alt="' . esc_attr( $alt ) . '"', $tag, 1 );
			}
		}
		if ( ! preg_match( '/\stitle=/i', $tag ) ) {
			$tag = preg_replace( '/<img\b/i', '<img title="' . esc_attr( html_entity_decode( $alt, ENT_QUOTES ) ) . '"', $tag, 1 );
		}
		return $tag;
	}, $html );
}

/** Shop page: the five-bottle lineup banner sits above the product grid (first page only). */
add_action( 'woocommerce_before_main_content', function () {
	if ( ! is_shop() || is_paged() || ! empty( $_GET ) ) {
		return;
	}
	if ( function_exists( 'bs_content' ) && bs_content( 'banner_hide' ) ) {
		return;
	}
	$custom = function_exists( 'bs_content' ) ? (int) bs_content( 'banner_id' ) : 0;
	$ids    = $custom && wp_attachment_is_image( $custom ) ? array( $custom ) : get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'title' => 'bin-shafi-client-lineup', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return;
	}
	echo '<div class="bs-shop-banner"><img src="' . esc_url( wp_get_attachment_image_url( $ids[0], 'full' ) ) . '" alt="Bin Shafi fragrances: Zevaro, Velora, Silver Edge, Black Monarch and Noble Empire" width="1536" height="1024" loading="eager"></div>';
}, 5 );

/** Hero rotation controls + header behaviour (offer bar hides on scroll-down, search suggestions). */
add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	$shop = esc_url( wc_get_page_permalink( 'shop' ) );
	?>
	<script>
	(function(){
		var d=document;
		/* hero */
		var st=d.querySelector('.bs-hero-stage');
		if(st){
			var sl=[].slice.call(st.querySelectorAll('.bs-slide')),dots=[].slice.call(st.querySelectorAll('.bs-stage-dots button')),i=0,t=null,paused=false,
			rm=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
			st.classList.add('bs-js');
			var go=function(n){i=(n+sl.length)%sl.length;sl.forEach(function(s,k){s.classList.toggle('is-on',k===i);});dots.forEach(function(b,k){b.classList.remove('is-on');if(k===i){void b.offsetWidth;b.classList.add('is-on');}b.setAttribute('aria-current',k===i?'true':'false');});};
			var play=function(){clearInterval(t);if(rm)return;t=setInterval(function(){if(!paused)go(i+1);},5200);};
			dots.forEach(function(b,k){b.addEventListener('click',function(){go(k);play();});});
			var pv=st.querySelector('.bs-prev'),nx=st.querySelector('.bs-next');
			if(pv)pv.addEventListener('click',function(){go(i-1);play();});
			if(nx)nx.addEventListener('click',function(){go(i+1);play();});
			var hold=function(v){paused=v;st.classList.toggle('is-paused',v);};
			st.addEventListener('mouseenter',function(){hold(true);});st.addEventListener('mouseleave',function(){hold(false);});
			st.addEventListener('focusin',function(){hold(true);});st.addEventListener('focusout',function(){hold(false);});
			go(0);play();
		}
		/* offer bar: hide on scroll down, back on scroll up */
		var last=window.pageYOffset;
		window.addEventListener('scroll',function(){
			var y=window.pageYOffset;
			if(Math.abs(y-last)<8)return;
			d.body.classList.toggle('bs-offer-hide',y>last&&y>140);
			last=y;
		},{passive:true});
		/* search: suggested terms under the field */
		var form=d.querySelector('.et-search-form');
		if(form&&!d.querySelector('.bs-search-suggest')){
			var terms=['Zevaro','Velora','Silver Edge','Black Monarch','Noble Empire'];
			var box=d.createElement('div');box.className='bs-search-suggest';
			box.innerHTML='<span>Popular</span>'+terms.map(function(x){return '<a href="<?php echo esc_js( home_url( '/' ) ); ?>?s='+encodeURIComponent(x)+'&post_type=product">'+x+'</a>';}).join('')+'<a href="<?php echo esc_js( $shop ); ?>">All fragrances</a>';
			(d.querySelector('.et_search_outer')||form.parentElement).appendChild(box);
		}
	})();
	</script>
	<?php
}, 30 );

/* Custom themed dropdown replacing the native sort <select> (native list can't be styled). */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_woocommerce' ) || ! ( is_shop() || is_product_taxonomy() ) ) { return; }
	?>
	<script>
	window.bsSort=function(){
		var sel=document.querySelector('.woocommerce-ordering select.orderby');
		if(!sel||sel.dataset.bs)return; sel.dataset.bs=1;
		var wrap=document.createElement('div');wrap.className='bs-dd';
		var btn=document.createElement('button');btn.type='button';btn.className='bs-dd-btn';btn.setAttribute('aria-haspopup','listbox');btn.setAttribute('aria-expanded','false');
		var list=document.createElement('ul');list.className='bs-dd-list';list.setAttribute('role','listbox');
		function label(){return sel.options[sel.selectedIndex].text;}
		btn.textContent=label();
		Array.prototype.forEach.call(sel.options,function(o,i){
			var li=document.createElement('li');li.setAttribute('role','option');li.textContent=o.text;li.tabIndex=-1;
			if(i===sel.selectedIndex){li.className='is-sel';li.setAttribute('aria-selected','true');}
			function pick(){sel.selectedIndex=i;btn.textContent=label();close();sel.dispatchEvent(new Event('change',{bubbles:true}));}
			li.addEventListener('click',pick);
			li.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();pick();}if(e.key==='ArrowDown'&&li.nextSibling)li.nextSibling.focus();if(e.key==='ArrowUp'&&li.previousSibling)li.previousSibling.focus();if(e.key==='Escape'){close();btn.focus();}});
			list.appendChild(li);
		});
		function open(){wrap.classList.add('is-open');btn.setAttribute('aria-expanded','true');var s=list.querySelector('.is-sel')||list.firstChild;s&&s.focus();}
		function close(){wrap.classList.remove('is-open');btn.setAttribute('aria-expanded','false');}
		btn.addEventListener('click',function(){wrap.classList.contains('is-open')?close():open();});
		document.addEventListener('click',function(e){if(!wrap.isConnected)return;if(!wrap.contains(e.target))close();});
		sel.style.display='none';
		sel.parentNode.insertBefore(wrap,sel);wrap.appendChild(btn);wrap.appendChild(list);wrap.appendChild(sel);
	};
	window.bsSort();

	/* Family pills: swap the product area in place (no reload, no jump to top) */
	(function(){
		var sel='.woocommerce-products-header,.bs-pills,.woocommerce-result-count,.woocommerce-ordering,ul.products,.woocommerce-info,.woocommerce-pagination';
		function swap(url,push){
			var grid=document.querySelector('ul.products');if(grid)grid.style.opacity='.35';
			fetch(url,{credentials:'same-origin'}).then(function(r){return r.text();}).then(function(h){
				var doc=new DOMParser().parseFromString(h,'text/html');
				var old=document.querySelectorAll(sel),nw=doc.querySelectorAll(sel);
				if(!nw.length){location.href=url;return;}
				var anchor=old[old.length-1],par=anchor.parentNode;
				var ref=anchor.nextSibling;
				old.forEach(function(e){e.remove();});
				var frag=document.createDocumentFragment();
				nw.forEach(function(e){frag.appendChild(document.importNode(e,true));});
				par.insertBefore(frag,ref);
				document.title=doc.title;
				if(push)history.pushState({bs:1},'',url);
				window.bsSort&&window.bsSort();
				document.querySelectorAll('ul.products li.product').forEach(function(li,i){li.style.animation='bs-feed-in .6s '+(i*60)+'ms cubic-bezier(.2,.7,.2,1) backwards';});
			}).catch(function(){location.href=url;});
		}
		document.addEventListener('click',function(e){
			var a=e.target.closest&&e.target.closest('.bs-pills a');
			if(!a||e.metaKey||e.ctrlKey||e.shiftKey||e.button)return;
			e.preventDefault();swap(a.href,true);
		});
		window.addEventListener('popstate',function(){if(document.querySelector('.bs-pills'))swap(location.href,false);});
	})();
	</script>
	<?php
}, 31 );
