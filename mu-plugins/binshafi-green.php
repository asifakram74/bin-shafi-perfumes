<?php
/**
 * Plugin Name: Bin Shafi Green Design
 * Description: The "green" look chosen by the client (client-package/animated/BinShafi-Animated-Theme.html):
 *              deep teal + copper + pearl, Italiana / Jost, pill header, arch product cards,
 *              and an animated home hero (rotating bottle, rings, marquee, notes panel, story).
 *              Everything is added on top of the existing theme: delete this file and the
 *              binshafi-green/ folder to return to the black & gold look.
 */
defined( 'ABSPATH' ) || exit;

if ( get_option( 'bs_green_off' ) ) {
	return;
}

const BS_GREEN_DIR = __DIR__ . '/binshafi-green/';

function bs_green_url( $file ) {
	return WPMU_PLUGIN_URL . '/binshafi-green/' . $file . '?v=' . filemtime( BS_GREEN_DIR . $file );
}

/** Card / glow tint per perfume (from the design). New perfumes fall back to the default tint. */
function bs_green_tints() {
	return array(
		'noble-empire'  => '#e3c6a8',
		'black-monarch' => '#e8d3a0',
		'silver-edge'   => '#bfd3c4',
		'velora'        => '#e2c4d4',
		'zevaro'        => '#b6d0da',
		'discovery-set' => '#dfe5e0',
	);
}

/** Every published perfume that has a transparent cut-out (scripts/upload-cutouts.php), in menu order. */
function bs_green_products() {
	static $list = null;
	if ( null !== $list ) {
		return $list;
	}
	$list = array();
	$cuts = get_option( 'bs_cutouts', array() );
	if ( ! $cuts || ! function_exists( 'wc_get_products' ) ) {
		return $list;
	}
	$tints = bs_green_tints();
	foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $p ) {
		$slug = $p->get_slug();
		if ( empty( $cuts[ $slug ] ) ) {
			continue;
		}
		$id     = $p->get_id();
		$family = get_post_meta( $id, '_bs_family', true );
		$list[] = array(
			'slug' => $slug,
			'n'    => $p->get_name(),
			'f'    => $family ? preg_replace( '/\s*(,|&)\s*/', ' · ', $family ) : '',
			't'    => get_post_meta( $id, '_bs_top_notes', true ),
			'h'    => get_post_meta( $id, '_bs_heart_notes', true ),
			'b'    => get_post_meta( $id, '_bs_base_notes', true ),
			'c'    => $tints[ $slug ] ?? '#e3c6a8',
			'img'  => wp_get_attachment_image_url( $cuts[ $slug ], 'full' ),
			'url'  => get_permalink( $id ),
			'pic'  => $p->get_image_id() ? wp_get_attachment_image_url( $p->get_image_id(), 'large' ) : '',
			'pr'   => $p->get_price_html(),
		);
	}
	// The design opens on Noble Empire.
	usort( $list, function ( $a, $b ) {
		return ( 'noble-empire' === $b['slug'] ) <=> ( 'noble-empire' === $a['slug'] );
	} );
	return $list;
}

/* ---------- Fonts, stylesheet, script ---------- */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'bs-green-fonts', 'https://fonts.googleapis.com/css2?family=Italiana&family=Jost:wght@300;400;500;600&display=swap', array(), null );
	// After the child theme so these rules win.
	wp_enqueue_style( 'bs-green', bs_green_url( 'green.css' ), array( 'divi-style-child' ), null );
	wp_enqueue_script( 'bs-green', bs_green_url( 'green.js' ), array(), null, true );
	if ( is_front_page() ) {
		wp_localize_script( 'bs-green', 'BS_GREEN', array( 'p' => bs_green_products() ) );
	}
}, 30 );

add_filter( 'body_class', function ( $c ) {
	$c[] = 'bs-green';
	return $c;
} );

add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#0f2b2c">' . "\n";
}, 2 );

/* ---------- Product cards: arch frame tinted per perfume, cut-out bottle at rest, photo on hover ---------- */
add_filter( 'woocommerce_post_class', function ( $classes, $product ) {
	$tints = bs_green_tints();
	$slug  = $product->get_slug();
	$classes[] = 'bs-g-card';
	if ( isset( $tints[ $slug ] ) ) {
		$classes[] = 'bs-g-' . $slug;
	}
	return $classes;
}, 10, 2 );

add_filter( 'woocommerce_product_get_image', function ( $html, $product, $size ) {
	if ( ! doing_action( 'woocommerce_before_shop_loop_item_title' ) ) {
		return $html;
	}
	$cuts = get_option( 'bs_cutouts', array() );
	$slug = $product->get_slug();
	if ( empty( $cuts[ $slug ] ) ) {
		return $html;
	}
	$cut = wp_get_attachment_image( $cuts[ $slug ], 'full', false, array(
		'class'   => 'bs-g-cut',
		'alt'     => $product->get_name() . ' eau de parfum by Bin Shafi Perfumes',
		'loading' => 'lazy',
	) );
	$photo = $product->get_image_id() ? wp_get_attachment_image( $product->get_image_id(), 'large', false, array(
		'class'   => 'bs-hover-img',
		'alt'     => $product->get_name() . ', styled scene',
		'loading' => 'lazy',
	) ) : '';
	return $cut . $photo;
}, 30, 3 );

/* ---------- Home page: animated hero + marquee replace the old hero; notes + story before the Zevaro feature ---------- */
add_action( 'template_redirect', function () {
	if ( is_front_page() && ! is_feed() ) {
		// Priority 0 = outer buffer: runs after binshafi-admin.php has added its rows.
		ob_start( 'bs_green_home' );
	}
}, 0 );

function bs_green_points() {
	if ( function_exists( 'bs_content' ) && bs_content( 'points_hide' ) ) {
		return '';
	}
	$d   = array( 'Cash on Delivery', 'Free delivery with bank transfer', 'Order on WhatsApp' );
	$out = '';
	foreach ( $d as $i => $t ) {
		$v    = function_exists( 'bs_content' ) ? bs_content( 'point' . ( $i + 1 ), $t ) : $t;
		$out .= '<li>' . esc_html( $v ) . '</li>';
	}
	return '<ul class="bs-g-points">' . $out . '</ul>';
}

function bs_green_hero() {
	$c     = function ( $k, $d ) {
		return function_exists( 'bs_content' ) ? bs_content( $k, $d ) : $d;
	};
	$shop  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$title = esc_html( $c( 'hero_title', 'Wear the quiet kind of *luxury*' ) );
	$title = preg_replace( '/\*([^*]+)\*/', '<em>$1</em>', $title );
	$p     = bs_green_products();
	$first = $p ? $p[0] : null;
	$names = '';
	foreach ( $p as $x ) {
		$names .= '<span>' . esc_html( $x['n'] ) . '</span><i>✦</i>';
	}
	return '<section class="bs-g-hero" aria-label="Bin Shafi Perfumes">'
		. '<div class="bs-g-glow"></div>'
		. '<div class="bs-g-copy">'
		. ( bs_green_max_off() ? '<a class="bs-g-offer" href="' . esc_url( $shop ) . '">Launch offer <b>Up to ' . bs_green_max_off() . '% off</b></a>' : '' )
		. '<p class="bs-g-k">' . esc_html( $c( 'hero_pill', 'Eau de Parfum · 50 ml' ) ) . '</p>'
		. '<h1 class="bs-g-title">' . $title . '</h1>'
		. '<p class="bs-g-sub">' . esc_html( $c( 'hero_text', 'Signature fragrances, each with a character of its own.' ) ) . '</p>'
		. '<a class="bs-g-name bs-g-swap" id="bs-g-name" href="' . esc_url( $first ? $first['url'] : $shop ) . '"><small id="bs-g-fam">' . esc_html( $first ? $first['f'] : '' ) . '</small><strong id="bs-g-nm">' . esc_html( $first ? $first['n'] : '' ) . '</strong></a>'
		. '<div class="bs-g-btns"><a class="bs-g-btn" href="' . esc_url( $c( 'btn1_url', $shop ) ) . '">' . esc_html( $c( 'btn1_text', 'Shop the collection' ) ) . '</a>'
		. '<a class="bs-g-btn bs-g-line" href="#bs-notes">See the notes</a></div>'
		. bs_green_points()
		. '</div>'
		. '<div class="bs-g-stage"><div class="bs-g-ring"></div><div class="bs-g-ring bs-g-two"></div>'
		. '<a class="bs-g-float" id="bs-g-link" href="' . esc_url( $first ? $first['url'] : $shop ) . '">'
		. ( $first ? '<img id="bs-g-bottle" src="' . esc_url( $first['img'] ) . '" alt="' . esc_attr( $first['n'] ) . ' eau de parfum by Bin Shafi Perfumes" width="515" height="900" fetchpriority="high">' : '' )
		. '</a><div class="bs-g-shadow"></div></div>'
		. '<div class="bs-g-dots" id="bs-g-dots"></div>'
		. '</section>'
		. '<div class="bs-g-marquee" aria-hidden="true"><div>' . str_repeat( $names, 4 ) . '</div></div>';
}

function bs_green_lower() {
	$p = bs_green_products();
	if ( ! $p ) {
		return '';
	}
	$tabs = '';
	foreach ( $p as $i => $x ) {
		$tabs .= '<button type="button" data-i="' . $i . '"' . ( 0 === $i ? ' class="is-on"' : '' ) . '>' . esc_html( $x['n'] ) . '</button>';
	}
	$f     = $p[0];
	$notes = '';
	foreach ( array( 'Top' => $f['t'], 'Heart' => $f['h'], 'Base' => $f['b'] ) as $label => $v ) {
		$notes .= '<div class="bs-g-note"><p class="bs-g-k">' . esc_html( $f['n'] ) . '</p><h3>' . $label . ' notes</h3><p>' . esc_html( $v ) . '</p></div>';
	}
	$sizes = array( 210, 260, 330, 260, 210 );
	$pics  = '';
	foreach ( array_slice( $p, 0, 5 ) as $i => $x ) {
		$h     = $sizes[ $i ] ?? 210;
		$pics .= '<img src="' . esc_url( $x['img'] ) . '" alt="' . esc_attr( $x['n'] ) . '" loading="lazy" style="height:' . $h . 'px;z-index:' . ( 3 - abs( 2 - $i ) ) . '">';
	}
	$about = get_permalink( get_page_by_path( 'about-us' ) ) ?: home_url( '/about-us/' );
	return '<section class="bs-g-notes-sec" id="bs-notes"><div class="bs-g-in">'
		. '<div class="bs-g-notes-head"><p class="bs-g-k">The notes</p><h2>What each one <em>wears</em></h2><div class="bs-g-tabs" role="tablist">' . $tabs . '</div></div>'
		. '<div class="bs-g-notes" id="bs-g-notes">' . $notes . '</div></div></section>'
		. '<section class="bs-g-story"><div class="bs-g-in"><div class="bs-g-reveal"><p class="bs-g-k">Our story</p><h2>French grace,<br><em>Arabian</em> depth</h2>'
		. '<p>Bin Shafi Perfumes brings two fragrance traditions together, presented in our black and gold crystal-capped bottle.</p>'
		. '<a class="bs-g-btn" href="' . esc_url( $about ) . '">Discover</a></div>'
		. '<div class="bs-g-pics bs-g-reveal">' . $pics . '</div></div></section>';
}

/**
 * Film cards (like maken.store): one tall card per perfume with a looping video, name and price.
 * A perfume plays binshafi-green/video/{slug}.mp4 (+ .webm, .jpg poster) when those files exist;
 * otherwise its styled product photo drifts slowly. Add a video later by dropping the files in.
 */
function bs_green_films() {
	$p = bs_green_products();
	if ( ! $p ) {
		return '';
	}
	$cards = '';
	foreach ( $p as $x ) {
		$v     = 'video/' . $x['slug'];
		$media = '';
		if ( file_exists( BS_GREEN_DIR . $v . '.mp4' ) ) {
			$poster = file_exists( BS_GREEN_DIR . $v . '.jpg' ) ? bs_green_url( $v . '.jpg' ) : $x['pic'];
			$media  = '<video class="bs-g-film-media" muted loop playsinline preload="none" poster="' . esc_url( $poster ) . '" aria-hidden="true">'
				. ( file_exists( BS_GREEN_DIR . $v . '.webm' ) ? '<source src="' . esc_url( bs_green_url( $v . '.webm' ) ) . '" type="video/webm">' : '' )
				. '<source src="' . esc_url( bs_green_url( $v . '.mp4' ) ) . '" type="video/mp4"></video>';
		} elseif ( $x['pic'] ) {
			$media = '<img class="bs-g-film-media bs-g-film-still" src="' . esc_url( $x['pic'] ) . '" alt="" loading="lazy">';
		} else {
			continue;
		}
		$cards .= '<a class="bs-g-film" href="' . esc_url( $x['url'] ) . '" style="--c:' . esc_attr( $x['c'] ) . '">'
			. $media
			. '<span class="bs-g-film-bar"><strong>' . esc_html( $x['n'] ) . '</strong><span class="bs-g-film-price">' . wp_kses_post( $x['pr'] ) . '</span></span></a>';
	}
	if ( '' === $cards ) {
		return '';
	}
	return '<section class="bs-g-films" aria-label="The collection"><div class="bs-g-in">'
		. '<div class="bs-g-films-head"><p class="bs-g-k">The collection</p><h2>Five signatures, <em>in motion</em></h2>'
		. '<div class="bs-g-films-nav"><button type="button" data-d="-1" aria-label="Previous">&#8592;</button><button type="button" data-d="1" aria-label="Next">&#8594;</button></div></div>'
		. '<div class="bs-g-films-track">' . $cards . '</div></div></section>';
}

/** Biggest current discount across published products, in whole percent (0 when nothing is on sale). */
function bs_green_max_off() {
	static $max = null;
	if ( null !== $max ) {
		return $max;
	}
	$max = 0;
	if ( function_exists( 'wc_get_products' ) ) {
		foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1 ) ) as $p ) {
			$r = (float) $p->get_regular_price();
			$s = $p->get_sale_price();
			if ( $r > 0 && '' !== $s && $p->is_on_sale() ) {
				$max = max( $max, (int) round( ( 1 - (float) $s / $r ) * 100 ) );
			}
		}
	}
	return $max;
}

/** Top 5 customer questions on the home page (from binshafi-faqs.php); the FAQ schema stays on the FAQs page only. */
function bs_green_faq() {
	$faqs = get_permalink( get_page_by_path( 'faqs' ) ) ?: home_url( '/faqs/' );
	$items = '';
	if ( function_exists( 'bs_faq_top' ) ) { // binshafi-faqs.php: one list for the FAQs page and the home top 5
		foreach ( bs_faq_top( 5 ) as $i => $x ) {
			$items .= bs_faq_item( $x, 0 === $i );
		}
	}
	if ( '' === $items ) {
		return '';
	}
	return '<section class="bs-g-faq" id="bs-faq"><div class="bs-g-in">'
		. '<div class="bs-g-faq-head"><p class="bs-g-k">Good to know</p><h2>Frequently asked <em>questions</em></h2>'
		. '<p>Anything else? Message us on WhatsApp and we reply quickly.</p>'
		. '<a class="bs-g-btn bs-g-line" href="' . esc_url( $faqs ) . '">All questions</a></div>'
		. '<div class="bs-g-faq-list">' . $items . '</div></div></section>';
}

/** Turn the ivory background on or off on a section's opening tag. */
function bs_green_tone( $seg, $ivory ) {
	return preg_replace_callback( '#^<div class="([^"]*)"#', function ( $m ) use ( $ivory ) {
		$c = trim( preg_replace( '/\s*\bbs-sec-ivory\b/', '', $m[1] ) );
		return '<div class="' . $c . ( $ivory ? ' bs-sec-ivory' : '' ) . '"';
	}, $seg, 1 );
}

/** The offer band: launch sale (worked out from the live prices) + free delivery with bank transfer. */
function bs_green_offer( $seg ) {
	$off = bs_green_max_off();
	if ( ! $off ) {
		return $seg;
	}
	$new = '<p class="bs-eyebrow">Launch offer</p>'
		. '<h2>Up to ' . $off . '% off, <em>free delivery</em> when you pay in advance</h2>'
		. '<p>Every fragrance is on offer now. Choose Bank Transfer at checkout and we deliver free anywhere in Pakistan. Prefer to pay at the door? Cash on Delivery is always available.</p>';
	return preg_replace( '#<p class="bs-eyebrow">.*?</p>\s*<h2>.*?</h2>\s*<p>.*?</p>#s', $new, $seg, 1 );
}

/**
 * Home page order (agreed with the client 2026-12-04):
 * hero, marquee, trust strip, the collection (all products), Discovery Set, notes, shop by collection,
 * story, offer, FAQ, WhatsApp + newsletter. Removed: Best sellers / New arrivals rows (same products again),
 * the Zevaro feature (repeats hero + notes) and the placeholder reviews.
 * Works on the rendered page only: the stored page content is not changed.
 */
function bs_green_home( $html ) {
	if ( false === stripos( $html, '<body' ) ) {
		return $html;
	}
	$a = strpos( $html, '<div class="et_pb_section_0 et_pb_section' );
	$b = strpos( $html, '<div class="et_pb_section_1 et_pb_section' );
	if ( false === $a || false === $b || $b < $a ) {
		return $html;
	}
	$html = substr( $html, 0, $a ) . bs_green_hero() . substr( $html, $b );

	// Top-level sections in page order: Divi sections (et_pb_section_N) and the admin rows (bs-row-best / bs-row-new).
	preg_match_all( '#<div class="(?:et_pb_section_(\d+) et_pb_section[ "]|et_pb_section bs-sec bs-home-row bs-row-(\w+))#', $html, $m, PREG_OFFSET_CAPTURE );
	$at = array();
	foreach ( $m[0] as $i => $hit ) {
		$key        = '' !== $m[1][ $i ][0] ? $m[1][ $i ][0] : $m[2][ $i ][0];
		$at[ $key ] = $hit[1];
	}
	foreach ( array( '1', '2', '3', '5', '6', '8' ) as $need ) {
		if ( ! isset( $at[ $need ] ) ) {
			return $html; // Page layout changed: leave it as it is rather than guess.
		}
	}
	asort( $at );
	$keys = array_keys( $at );
	$seg  = array();
	foreach ( $keys as $i => $k ) {
		if ( '8' === (string) $k ) {
			break;
		}
		$seg[ $k ] = substr( $html, $at[ $k ], $at[ $keys[ $i + 1 ] ] - $at[ $k ] );
	}
	$lower = bs_green_lower(); // notes section + story section
	$cut   = strpos( $lower, '<section class="bs-g-story' );
	$notes = false === $cut ? $lower : substr( $lower, 0, $cut );
	$story = false === $cut ? '' : substr( $lower, $cut );

	$middle = $seg['1']
		. bs_green_films()
		. bs_green_tone( str_replace( 'bs-sec ', 'bs-sec bs-g-coll ', $seg['3'] ), false )
		. bs_green_tone( $seg['5'], true )
		. $notes
		. bs_green_tone( $seg['2'], false )
		. $story
		. bs_green_tone( bs_green_offer( $seg['6'] ), false )
		. bs_green_faq();

	return substr( $html, 0, $at['1'] ) . $middle . bs_green_tone( substr( $html, $at['8'] ), true );
}

/* The home "Our fragrances" row shows the whole collection (it showed 4 and loaded more on scroll). */
add_filter( 'pre_do_shortcode_tag', function ( $out, $tag, $attr ) {
	static $busy = false;
	if ( 'bs_product_feed' !== $tag || $busy || ! is_front_page() ) {
		return $out;
	}
	$busy = true;
	$out  = do_shortcode( '[bs_product_feed per_page="12"]' );
	$busy = false;
	return $out;
}, 10, 3 );

/* ---------- Product cards: name, price and "Add to bag" only (client 2026-12-04) ---------- */
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
	return ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) ? __( 'Add to bag', 'binshafi' ) : $text;
}, 99, 2 );
add_filter( 'woocommerce_product_add_to_cart_description', function ( $text, $product ) {
	return ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) )
		/* translators: %s: product name */
		? sprintf( __( 'Add to bag: “%s”', 'binshafi' ), wp_strip_all_tags( $product->get_name() ) ) : $text;
}, 99, 2 );
