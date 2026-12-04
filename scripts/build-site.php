<?php
/**
 * Build Bin Shafi Perfumes pages (native Divi 5 blocks), menus, widgets and theme options.
 * Run: wp eval-file scripts/build-site.php
 * Re-runnable: pages are matched by slug and their content replaced.
 */

const BS_V = '5.19.0';

/* ================= Divi 5 block helpers ================= */
function bs_json( $a ) {
	return wp_json_encode( $a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
}
function bs_block( $name, $attrs, $inner = '' ) {
	$attrs['builderVersion'] = BS_V;
	return '<!-- wp:divi/' . $name . ' ' . bs_json( $attrs ) . ' -->' . $inner . '<!-- /wp:divi/' . $name . ' -->';
}
function bs_cls( $class ) {
	return $class ? array( 'advanced' => array( 'htmlAttributes' => array( 'desktop' => array( 'value' => array( 'class' => $class ) ) ) ) ) : array();
}
function bs_section( $inner, $class = '' ) {
	$m = bs_cls( $class );
	return bs_block( 'section', $m ? array( 'module' => $m ) : array(), $inner );
}
/** $cols: array of [ type, inner, class ] where type in 4_4, 1_2, 1_3, 2_3, 1_4 */
function bs_row( array $cols, $class = '' ) {
	$flex   = array( '4_4' => '24_24', '1_2' => '12_24', '1_3' => '8_24', '2_3' => '16_24', '1_4' => '6_24' );
	$types  = array_map( fn( $c ) => $c[0], $cols );
	$module = array(
		'advanced'   => array(
			'columnStructure'     => array( 'desktop' => array( 'value' => implode( ',', $types ) ) ),
			'flexColumnStructure' => array( 'desktop' => array( 'value' => 'equal-columns_' . count( $cols ) ) ),
		),
		'decoration' => array(
			'layout' => array(
				'desktop'   => array( 'value' => array( 'flexWrap' => 'nowrap' ) ),
				'phoneWide' => array( 'value' => array( 'flexWrap' => 'wrap' ) ),
				'phone'     => array( 'value' => array( 'flexWrap' => 'wrap' ) ),
			),
		),
	);
	if ( $class ) {
		$module['advanced']['htmlAttributes'] = array( 'desktop' => array( 'value' => array( 'class' => $class ) ) );
	}
	$html = '';
	foreach ( $cols as $c ) {
		$cm = array(
			'advanced'   => array( 'type' => array( 'desktop' => array( 'value' => $c[0] ) ) ),
			'decoration' => array( 'sizing' => array(
				'desktop'   => array( 'value' => array( 'flexType' => $flex[ $c[0] ] ) ),
				'tablet'    => array( 'value' => array( 'flexType' => count( $cols ) > 2 ? $flex[ $c[0] ] : '24_24' ) ),
				'phoneWide' => array( 'value' => array( 'flexType' => '24_24' ) ),
				'phone'     => array( 'value' => array( 'flexType' => '24_24' ) ),
			) ),
		);
		if ( ! empty( $c[2] ) ) {
			$cm['advanced']['htmlAttributes'] = array( 'desktop' => array( 'value' => array( 'class' => $c[2] ) ) );
		}
		$html .= bs_block( 'column', array( 'module' => $cm ), $c[1] );
	}
	return bs_block( 'row', array( 'module' => $module ), $html );
}
function bs_text( $html, $class = '' ) {
	$a = array( 'content' => array( 'innerContent' => array( 'desktop' => array( 'value' => $html ) ) ) );
	if ( $class ) {
		$a['module'] = bs_cls( $class );
	}
	return bs_block( 'text', $a );
}
function bs_image( $url, $alt, $class = '' ) {
	$a = array( 'image' => array( 'innerContent' => array( 'desktop' => array( 'value' => array( 'src' => $url, 'alt' => $alt ) ) ) ) );
	if ( $class ) {
		$a['module'] = bs_cls( $class );
	}
	return bs_block( 'image', $a );
}
function bs_shop( $type, $num = 4, $cols = 4, $class = '' ) {
	$a = array( 'content' => array( 'advanced' => array(
		'type'          => array( 'desktop' => array( 'value' => $type ) ),
		'postsNumber'   => array( 'desktop' => array( 'value' => (string) $num ) ),
		'columnsNumber' => array( 'desktop' => array( 'value' => (string) $cols ) ),
	) ) );
	if ( $class ) {
		$a['module'] = bs_cls( $class );
	}
	return bs_block( 'shop', $a );
}
function bs_field( $id, $label, $type = 'input', $half = false, $required = true ) {
	$a = array( 'fieldItem' => array(
		'advanced'     => array(
			'id'       => array( 'desktop' => array( 'value' => $id ) ),
			'type'     => array( 'desktop' => array( 'value' => $type ) ),
			'required' => array( 'desktop' => array( 'value' => $required ? 'on' : 'off' ) ),
		),
		'innerContent' => array( 'desktop' => array( 'value' => $label ) ),
	) );
	if ( $half ) {
		$a['module'] = array( 'decoration' => array( 'sizing' => array(
			'desktop' => array( 'value' => array( 'flexType' => '12_24' ) ),
			'phone'   => array( 'value' => array( 'flexType' => '24_24' ) ),
		) ) );
	}
	return bs_block( 'contact-field', $a );
}
function bs_wrap( $sections ) {
	return '<!-- wp:divi/placeholder -->' . implode( '', $sections ) . '<!-- /wp:divi/placeholder -->';
}

/* ================= Page save helper ================= */
function bs_page( $slug, $title, $content, $seo_title, $meta_desc, $divi = true ) {
	$existing = get_page_by_path( $slug );
	$data     = array(
		'post_type'    => 'page',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_status'  => 'publish',
		'post_content' => $content,
	);
	if ( $existing ) {
		$data['ID'] = $existing->ID;
		$id         = wp_update_post( wp_slash( $data ) );
	} else {
		$id = wp_insert_post( wp_slash( $data ) );
	}
	if ( $divi ) {
		update_post_meta( $id, '_et_pb_use_builder', 'on' );
		update_post_meta( $id, '_et_pb_use_divi_5', 'on' );
		update_post_meta( $id, '_et_pb_built_for_post_type', 'page' );
	}
	update_post_meta( $id, '_et_pb_page_layout', 'et_full_width_page' );
	update_post_meta( $id, '_et_pb_side_nav', 'off' );
	update_post_meta( $id, '_yoast_wpseo_title', $seo_title );
	update_post_meta( $id, '_yoast_wpseo_metadesc', $meta_desc );
	WP_CLI::log( "page: $title (#$id)" );
	return $id;
}

/* ================= Assets ================= */
require_once ABSPATH . 'wp-admin/includes/image.php';

function bs_img_url( $product_slug, $size = 'large' ) {
	$p = get_page_by_path( $product_slug, OBJECT, 'product' );
	return $p ? wp_get_attachment_image_url( get_post_thumbnail_id( $p ), $size ) : '';
}

// Category thumbnails from a representative product.
$cat_img = array( 'oud' => 'noble-empire', 'floral' => 'rose-al-taif', 'woody' => 'sandal-saffron', 'amber' => 'velvet-amber', 'fresh' => 'neroli-breeze', 'musk' => 'white-musk-silk', 'gift-sets' => 'amber-majlis' );
foreach ( $cat_img as $cat => $prod ) {
	$t = get_term_by( 'slug', $cat, 'product_cat' );
	$p = get_page_by_path( $prod, OBJECT, 'product' );
	if ( $t && $p ) {
		update_term_meta( $t->term_id, 'thumbnail_id', get_post_thumbnail_id( $p ) );
	}
}

// Wordmark logo (PNG, generated) — replace with the official logo when available.
$upload = wp_upload_dir();
$logo_f = trailingslashit( $upload['path'] ) . 'bin-shafi-logo.png';
$logo_q = get_posts( array( 'post_type' => 'attachment', 'name' => 'bin-shafi-logo', 'posts_per_page' => 1, 'post_status' => 'inherit' ) );
if ( $logo_q ) {
	$logo_url = wp_get_attachment_url( $logo_q[0]->ID );
} else {
	$w  = 720; $h = 180;
	$im = imagecreatetruecolor( $w, $h );
	imagesavealpha( $im, true );
	imagefill( $im, 0, 0, imagecolorallocatealpha( $im, 0, 0, 0, 127 ) );
	$ink  = imagecolorallocate( $im, 14, 13, 11 );
	$gold = imagecolorallocate( $im, 148, 115, 61 );
	$f    = 'C:/Windows/Fonts/georgia.ttf';
	$t1   = 'B I N   S H A F I';
	$b    = imagettfbbox( 46, 0, $f, $t1 );
	imagettftext( $im, 46, 0, (int) ( ( $w - ( $b[2] - $b[0] ) ) / 2 ), 92, $ink, $f, $t1 );
	imageline( $im, 250, 118, 470, 118, $gold );
	$t2 = 'P E R F U M E S';
	$b  = imagettfbbox( 16, 0, $f, $t2 );
	imagettftext( $im, 16, 0, (int) ( ( $w - ( $b[2] - $b[0] ) ) / 2 ), 156, $gold, $f, $t2 );
	imagepng( $im, $logo_f );
	imagedestroy( $im );
	$aid = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => 'Bin Shafi Logo', 'post_name' => 'bin-shafi-logo', 'post_status' => 'inherit' ), $logo_f );
	wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $logo_f ) );
	update_post_meta( $aid, '_wp_attachment_image_alt', 'Bin Shafi Perfumes' );
	$logo_url = wp_get_attachment_url( $aid );
}

$shop      = get_permalink( wc_get_page_id( 'shop' ) );
$cat_link  = fn( $s ) => get_term_link( $s, 'product_cat' );
$brand     = get_option( 'bs_brand_assets', array() );
$hero_img  = $brand['hero'] ?? bs_img_url( 'noble-empire' );
$crest_img = $brand['crest'] ?? '';
$promo_img = bs_img_url( 'noble-empire' );
$noble     = get_permalink( get_page_by_path( 'noble-empire', OBJECT, 'product' ) );
$rose_img  = bs_img_url( 'rose-al-taif' );

/* ================= HOME ================= */
$att = function ( $name, $size = 'large' ) {
	$ids = get_posts( array( 'post_type' => 'attachment', 'name' => $name, 'post_status' => 'inherit', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	return $ids ? wp_get_attachment_image_url( $ids[0], $size ) : '';
};
$plink = fn( $slug ) => get_permalink( get_page_by_path( $slug, OBJECT, 'product' ) );
$zevaro     = $plink( 'zevaro' );
$discovery  = $plink( 'discovery-set' );
$banner_col = $att( 'bin-shafi-collection-banner', 'full' );
$zev_feat   = $att( 'bin-shafi-zevaro-feature', 'large' );
$disc_studio = $att( 'bin-shafi-discovery-set-satin', 'large' ) ?: $att( 'bin-shafi-discovery-set-studio', 'large' );
$coll_tile = function ( $slug, $label, $img_name ) use ( $att, $cat_link ) {
	return '<a class="bs-coll-tile bs-reveal" href="' . esc_url( $cat_link( $slug ) ) . '"><img src="' . esc_url( $att( $img_name, 'large' ) ) . '" alt="' . esc_attr( $label ) . ' fragrances by Bin Shafi Perfumes" loading="lazy"><span class="bs-coll-label"><small>Shop the</small><strong>' . esc_html( $label ) . '</strong><em>Explore &rarr;</em></span></a>';
};
$collections_html = '<div class="bs-head"><div><p class="bs-eyebrow">Shop by collection</p><h2>Made for <em>every</em> signature</h2></div></div><div class="bs-colls">'
	. $coll_tile( 'men', "Men\u{2019}s Collection", 'bin-shafi-black-monarch-pro-1' )
	. $coll_tile( 'women', "Women\u{2019}s Collection", 'bin-shafi-velora-pro-3' )
	. $coll_tile( 'unisex', 'Unisex Fragrances', 'bin-shafi-noble-empire-pro-2' )
	. '</div>';
$world_tile = function ( $key, $slug, $name, $note ) use ( $att, $plink ) {
	return '<a class="bs-world-tile bs-reveal" href="' . esc_url( $plink( $slug ) ) . '"><img src="' . esc_url( $att( 'bin-shafi-client-' . $key, 'large' ) ) . '" alt="' . esc_attr( $name . ' by Bin Shafi Perfumes, ' . $note ) . '" width="928" height="1152" loading="lazy"><span class="bs-world-cap"><strong>' . esc_html( $name ) . '</strong><em>' . esc_html( $note ) . '</em></span></a>';
};
$world_html = '<div class="bs-head"><div><p class="bs-eyebrow">In their element</p><h2>Every scent has its <em>own world</em></h2></div></div><div class="bs-world">'
	. $world_tile( 'zevaro-desert', 'zevaro', 'Zevaro', 'golden desert & oud' )
	. $world_tile( 'velora-peony', 'velora', 'Velora', 'silk & peony' )
	. $world_tile( 'silver-edge-ice', 'silver-edge', 'Silver Edge', 'ice & water' )
	. $world_tile( 'black-monarch-rose', 'black-monarch', 'Black Monarch', 'velvet & dark rose' )
	. $world_tile( 'zevaro-table', 'zevaro', 'Zevaro', 'warm oud wood' )
	. $world_tile( 'velora-marble', 'velora', 'Velora', 'marble & petals' )
	. '</div>';
$collections_page_url = home_url( '/collections/' );
$collections_home_html = $collections_html;
$wa_url     = 'https://wa.me/923280328481?text=' . rawurlencode( 'Assalam o Alaikum, I would like to order from Bin Shafi Perfumes.' );

$icons = array(
	'drop'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 3s6 6.4 6 11a6 6 0 0 1-12 0c0-4.6 6-11 6-11z"/><path d="M9.5 15a2.5 2.5 0 0 0 2.5 2.5"/></svg>',
	'gift'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="9" width="18" height="12" rx="1.5"/><path d="M3 13h18M12 9v12M12 9C10 5 6.5 5.5 7.5 8c.6 1 2.5 1 4.5 1M12 9c2-4 5.5-3.5 4.5-1-.6 1-2.5 1-4.5 1"/></svg>',
	'cod'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 9.5v5M18 9.5v5"/></svg>',
	'chat'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M20 12a8 8 0 0 1-11.8 7L4 20l1.1-4A8 8 0 1 1 20 12z"/><path d="M9 10.5h6M9 13.5h4"/></svg>',
);
$benefits = '<div class="bs-benefits">'
	. '<div>' . $icons['drop'] . '<p><strong>Long-lasting</strong><span>Eau de parfum concentration</span></p></div>'
	. '<div>' . $icons['gift'] . '<p><strong>Gift-boxed</strong><span>Black &amp; gold presentation</span></p></div>'
	. '<div>' . $icons['cod'] . '<p><strong>Cash on Delivery</strong><span>Delivered across Pakistan</span></p></div>'
	. '<div>' . $icons['chat'] . '<p><strong>WhatsApp support</strong><span>0328 0328481</span></p></div>'
	. '</div>';

// Hero stage: crossfading single-bottle portraits, one per fragrance
$slides = '';
$k      = 0;
foreach ( array(
	array( 'zevaro', 'Zevaro', 'bin-shafi-client-zevaro-desert' ),
	array( 'velora', 'Velora', 'bin-shafi-client-velora-peony' ),
	array( 'silver-edge', 'Silver Edge', 'bin-shafi-client-silver-edge-ice' ),
	array( 'black-monarch', 'Black Monarch', 'bin-shafi-client-black-monarch-rose' ),
	array( 'noble-empire', 'Noble Empire', 'bin-shafi-client-noble-empire-candle' ),
) as list( $i, $n, $img ) ) {
	$slides .= sprintf(
		'<a class="bs-slide%7$s" style="--i:%1$d" href="%2$s" aria-label="Shop %6$s"><img src="%3$s" alt="%4$s eau de parfum by Bin Shafi" width="928" height="1152"%5$s><span class="bs-slide-card"><b>%6$s</b><small>Eau de Parfum &middot; 50 ml</small><i class="bs-slide-cta">Shop %6$s</i></span></a>',
		$k,
		esc_url( $plink( $i ) ),
		esc_url( $att( $img, 'large' ) ?: $att( "bin-shafi-$i-pro-1", 'large' ) ),
		esc_attr( $n ),
		0 === $k ? ' fetchpriority="high"' : ' loading="lazy"',
		esc_html( $n ),
		0 === $k ? ' is-on' : ''
	);
	$k++;
}

/* ================= HOME ================= */
$home = bs_wrap( array(
	// Hero (always dark)
	bs_section( bs_row( array(
		array( '1_2', bs_text(
			'<span class="bs-pill">Luxury Eau de Parfum</span>' .
			'<h1>The scent of <em>royalty</em>, bottled.</h1>' .
			'<p class="bs-sub">Luxury eau de parfum in a crystal-capped 50 ml flacon, gift-boxed in black and gold. Discover Zevaro, Velora, Silver Edge, Black Monarch and Noble Empire.</p>' .
			'<div class="bs-btn-row"><a href="' . esc_url( $shop ) . '">Shop the collection</a><a class="bs-ghost bs-arrow" href="' . esc_url( $discovery ) . '">Try the Discovery Set</a></div>' .
			'<ul class="bs-hero-points"><li>' . $icons['cod'] . 'Cash on Delivery</li><li>' . $icons['gift'] . 'Free delivery with bank transfer</li><li>' . $icons['chat'] . 'Order on WhatsApp</li></ul>'
		) ),
		array( '1_2', bs_text( '<div class="bs-hero-stage" aria-label="The Bin Shafi collection">' . $slides . '<button type="button" class="bs-stage-nav bs-prev" aria-label="Previous fragrance">&#8592;</button><button type="button" class="bs-stage-nav bs-next" aria-label="Next fragrance">&#8594;</button><span class="bs-stage-dots"><button type="button" class="is-on" aria-label="Show fragrance 1"></button><button type="button" aria-label="Show fragrance 2"></button><button type="button" aria-label="Show fragrance 3"></button><button type="button" aria-label="Show fragrance 4"></button><button type="button" aria-label="Show fragrance 5"></button></span></div>' ) ),
	) ), 'bs-hero bs-hero-dark' ),
	// Benefits
	bs_section( bs_row( array( array( '4_4', bs_text( $benefits ) ) ) ), 'bs-benefits-sec' ),
	// Collections: Men / Women / Unisex
	bs_section( bs_row( array( array( '4_4', bs_text( $collections_home_html ) ) ) ), 'bs-sec bs-sec-tight' ),
	// Collection
	bs_section(
		bs_row( array( array( '4_4', bs_text( '<div class="bs-head"><div><p class="bs-eyebrow">Our fragrances</p><h2>Find your <em>signature</em></h2></div></div>' ) ) ) ) .
		bs_row( array( array( '4_4', bs_text( '[bs_product_feed per_page="4"]' ) ) ) ) .
		bs_row( array( array( '4_4', bs_text( '<div class="bs-more-row"><a class="bs-link-more" href="' . esc_url( $shop ) . '">Shop all</a></div>' ) ) ) ),
		'bs-sec bs-sec-ivory'
	),
	// Zevaro feature (client pic 2, cropped)
	bs_section( bs_row( array( array( '4_4', bs_text(
		'<div class="bs-feature bs-reveal"><div class="bs-feature-media bs-feature-photo"><img src="' . esc_url( $zev_feat ) . '" alt="Zevaro 50 ml eau de parfum by Bin Shafi with its gift box, oud wood and golden smoke" loading="lazy"></div>' .
		'<div class="bs-feature-copy"><p class="bs-eyebrow">Featured fragrance</p><h2>Zevaro, <em>bold</em> by nature</h2>' .
		'<p>Bold fragrance. Lasting impression. A confident fresh marine-woody signature.</p>' .
		'<div class="bs-notes"><div><h3>Top</h3><p>Citrus, Fresh Marine Notes</p></div><div><h3>Heart</h3><p>Rosemary, Sea Notes</p></div><div><h3>Base</h3><p>Musk, Dry Woods</p></div></div>' .
		'<a class="bs-btn bs-arrow" href="' . esc_url( $zevaro ) . '">Shop Zevaro</a></div></div>'
	) ) ) ), 'bs-sec' ),
	// Discovery Set feature (real box, studio shot) — reversed layout
	bs_section( bs_row( array( array( '4_4', bs_text(
		'<div class="bs-feature bs-feature-rev bs-reveal"><div class="bs-feature-media bs-feature-photo"><img src="' . esc_url( $disc_studio ) . '" alt="The Bin Shafi Discovery Set: testers in the black gift box" loading="lazy"></div>' .
		'<div class="bs-feature-copy"><p class="bs-eyebrow">Can&rsquo;t choose?</p><h2>The Discovery <em>Set</em></h2>' .
		'<p>Our fragrances as testers, presented in our black box with the gold-foil crest. Find your signature, or gift the whole collection.</p>' .
		'<div class="bs-notes"><div><h3>Inside</h3><p>5 testers</p></div><div><h3>Scents</h3><p>Full collection</p></div><div><h3>Box</h3><p>Gold-foil crest</p></div></div>' .
		'<a class="bs-btn bs-arrow" href="' . esc_url( $discovery ) . '">Shop the Discovery Set</a></div></div>'
	) ) ) ), 'bs-sec bs-sec-ivory' ),
	// Exclusive offer (real: free delivery on advance payment by bank transfer)
	bs_section( bs_row( array( array( '4_4', bs_text(
		'<div class="bs-offer bs-reveal"><div><p class="bs-eyebrow">Exclusive offer</p><h2>Free delivery when you <em>pay in advance</em></h2><p>Choose Bank Transfer at checkout and we deliver your order free anywhere in Pakistan. Prefer to pay at the door? Cash on Delivery is always available.</p></div><a class="bs-btn bs-arrow" href="' . esc_url( $shop ) . '">Shop now</a></div>'
	) ) ) ), 'bs-sec bs-sec-tight' ),
	// Reviews (PLACEHOLDER copy: replace with real customer reviews before launch)
	bs_section(
		bs_row( array( array( '4_4', bs_text( '<div class="bs-head"><div><p class="bs-eyebrow">Kind words</p><h2>Loved by our <em>clients</em></h2></div></div>' ) ) ) ) .
		bs_row( array( array( '4_4', bs_text(
			'<div class="bs-quotes">' .
			'<figure class="bs-quote"><div class="bs-stars" aria-label="5 out of 5 stars">★★★★★</div><blockquote>&ldquo;Zevaro lasts all day and the compliments never stop.&rdquo;</blockquote><cite>Customer review<span>Placeholder</span></cite></figure>' .
			'<figure class="bs-quote"><div class="bs-stars" aria-label="5 out of 5 stars">★★★★★</div><blockquote>&ldquo;Velora is soft, elegant and so refined. My everyday signature.&rdquo;</blockquote><cite>Customer review<span>Placeholder</span></cite></figure>' .
			'<figure class="bs-quote"><div class="bs-stars" aria-label="5 out of 5 stars">★★★★★</div><blockquote>&ldquo;The Discovery Set box felt like a luxury gift.&rdquo;</blockquote><cite>Customer review<span>Placeholder</span></cite></figure>' .
			'</div>'
		) ) ) ),
		'bs-sec bs-sec-ivory'
	),
	// WhatsApp + newsletter CTA
	bs_section( bs_row( array(
		array( '1_2', bs_text( '<div class="bs-cta-card bs-cta-dark"><p class="bs-eyebrow">Order in a minute</p><h2>Order on <em>WhatsApp</em></h2><p>Tell us the fragrance and your city. We confirm and dispatch, with Cash on Delivery across Pakistan.</p><a class="bs-btn bs-wa-cta" href="' . esc_url( $wa_url ) . '" target="_blank" rel="noopener">Chat on WhatsApp</a></div>' ) ),
		array( '1_2', bs_text( '<div id="newsletter" class="bs-cta-card"><p class="bs-eyebrow">The inner circle</p><h2>New releases &amp; <em>offers</em></h2><p>Be first to know about new fragrances and members-only offers.</p>[bs_newsletter]</div>' ) ),
	) ), 'bs-sec bs-sec-tight' ),
) );
$home_id = bs_page( 'home', 'Home', $home, 'Bin Shafi Perfumes | Luxury Eau de Parfum: Zevaro, Velora & More', 'Zevaro, Velora, Silver Edge, Black Monarch & Noble Empire: luxury 50 ml eau de parfums, gift-boxed in black and gold. Delivered across Pakistan.' );

/* ================= ABOUT ================= */
$about = bs_wrap( array(
	bs_section( bs_row( array( array( '4_4', bs_text( '<p class="bs-eyebrow">Our story</p><h1>One <em>royal identity.</em></h1>' ) ) ) ), 'bs-page-hero' ),
	bs_section( bs_row( array( array( '4_4', bs_text( '<div class="bs-banner"><img src="' . esc_url( $banner_col ) . '" alt="The Bin Shafi fragrances on black marble" loading="lazy"></div>' ) ) ) ), 'bs-sec bs-sec-tight' ),
	bs_section( bs_row( array(
		array( '1_2', bs_text( '<p class="bs-eyebrow">The house</p><h2 class="bs-h2">Crafted with care, <em>worn with confidence</em></h2>' ) ),
		array( '1_2', bs_text(
			'<p class="bs-lead">Bin Shafi Perfumes is a Pakistani fragrance house built around one idea: that a great perfume should feel like a crown you wear every day.</p>' .
			'<p>Our collection is small on purpose. Each eau de parfum has its own character, from the fresh marine woods of Zevaro to the fruity floral sweetness of Velora, the fresh sage of Silver Edge, the warm toffee sweetness of Black Monarch and the spiced oud of Noble Empire. Every bottle wears our crest, and every order arrives in its black-and-gold gift box.</p>'
		) ),
	) ), 'bs-sec' ),
	bs_section(
		bs_row( array( array( '4_4', bs_text( '<div class="bs-head"><div><p class="bs-eyebrow">What we stand for</p><h2>Our <em>values</em></h2></div></div>' ) ) ) ) .
		bs_row( array( array( '4_4', bs_text(
			'<div class="bs-features">' .
			'<div><div class="bs-ico">' . $icons['drop'] . '</div><h3>Lasting quality</h3><p>Eau de parfum concentration, made to stay with you through the day.</p></div>' .
			'<div><div class="bs-ico">' . $icons['gift'] . '</div><h3>Beautiful presentation</h3><p>Crystal-cut cap, gold collar and a black-and-gold gift box.</p></div>' .
			'<div><div class="bs-ico">' . $icons['cod'] . '</div><h3>Easy ordering</h3><p>Cash on Delivery across Pakistan, or free delivery with bank transfer.</p></div>' .
			'<div><div class="bs-ico">' . $icons['chat'] . '</div><h3>Personal service</h3><p>Real people on WhatsApp to help you choose and track your order.</p></div>' .
			'</div>'
		) ) ) ),
		'bs-sec bs-sec-ivory'
	),
	bs_section( bs_row( array( array( '4_4', bs_text(
		'<div class="bs-feature bs-reveal"><div class="bs-feature-media bs-feature-photo"><img src="' . esc_url( $disc_studio ) . '" alt="The Bin Shafi Discovery Set" loading="lazy"></div>' .
		'<div class="bs-feature-copy"><p class="bs-eyebrow">A scent to remember</p><h2>Start with the <em>Discovery Set</em></h2><p>Not sure which one is you? Try our fragrances as testers in our presentation box, then choose your signature.</p><a class="bs-btn bs-arrow" href="' . esc_url( $discovery ) . '">Shop the Discovery Set</a></div></div>'
	) ) ) ), 'bs-sec' ),
) );
bs_page( 'about-us', 'About Us', $about, 'About Us | Bin Shafi Perfumes', 'Bin Shafi Perfumes is a Pakistani fragrance house: luxury eau de parfum, one royal identity. Crafted with care, worn with confidence.' );

/* ================= CONTACT ================= */
$form = bs_block( 'contact-form', array(
	'module' => array( 'advanced' => array(
		'showLabels'     => array( 'desktop' => array( 'value' => 'on' ) ),
		'successMessage' => array( 'desktop' => array( 'value' => 'Thank you. We will reply within one business day.' ) ),
		'spamProtection' => array( 'desktop' => array( 'value' => array( 'enabled' => 'off', 'useBasicCaptcha' => 'on' ) ) ),
	) ),
	'title'  => array( 'innerContent' => array( 'desktop' => array( 'value' => 'Send us a message' ) ), 'decoration' => array( 'font' => array( 'font' => array( 'desktop' => array( 'value' => array( 'headingLevel' => 'h2' ) ) ) ) ) ),
	'email'  => array( 'advanced' => array( 'receiver' => array( 'desktop' => array( 'value' => get_option( 'admin_email' ) ) ) ) ),
	'button' => array( 'innerContent' => array( 'desktop' => array( 'value' => array( 'text' => 'Send message' ) ) ) ),
), bs_field( 'name', 'Name', 'input', true ) . bs_field( 'phone', 'Phone / WhatsApp', 'input', true, false ) . bs_field( 'email', 'Email address', 'email', false ) . bs_field( 'message', 'Message', 'text' ) );

$contact = bs_wrap( array(
	bs_section( bs_row( array( array( '4_4', bs_text( '<p class="bs-eyebrow">We&rsquo;re here to help</p><h1>Contact <em>us</em></h1>' ) ) ) ), 'bs-page-hero' ),
	bs_section( bs_row( array( array( '4_4', bs_text(
		'<div class="bs-contact-cards">' .
		'<a class="bs-contact-card bs-cc-wa" href="' . esc_url( $wa_url ) . '" target="_blank" rel="noopener">' . $icons['chat'] . '<strong>WhatsApp</strong><span>0328 0328481</span><em>Fastest reply · Order &amp; support</em></a>' .
		'<a class="bs-contact-card" href="tel:+923280328481">' . $icons['cod'] . '<strong>Call us</strong><span>0328 0328481</span><em>Orders &amp; delivery questions</em></a>' .
		'<div class="bs-contact-card">' . $icons['gift'] . '<strong>Delivery</strong><span>Across Pakistan</span><em>Cash on Delivery available</em></div>' .
		'</div>'
	) ) ) ), 'bs-sec bs-sec-tight' ),
	bs_section( bs_row( array(
		array( '1_3', bs_text( '<p class="bs-eyebrow">Write to us</p><h2 class="bs-h2">Questions, orders <em>&amp; gifting</em></h2><p class="bs-lead">Need help choosing a fragrance, tracking an order or sending a gift? Leave a message and we&rsquo;ll get back to you.</p>' ) ),
		array( '2_3', $form ),
	) ), 'bs-sec' ),
) );
bs_page( 'contact-us', 'Contact Us', $contact, 'Contact Us | Bin Shafi Perfumes', 'Contact Bin Shafi Perfumes on WhatsApp or phone (0328 0328481) for orders, fragrance advice and gifting. Delivery across Pakistan.' );

/* ================= POLICY PAGES ================= */
/* The standalone Collections page was retired (2026-12-03): Shop is the single browsing page. */
$collections_old = get_page_by_path( 'collections' );
if ( $collections_old ) {
	wp_trash_post( $collections_old->ID );
}

function bs_policy( $slug, $title, $eyebrow, $body, $meta ) {
	$c = bs_wrap( array(
		bs_section( bs_row( array( array( '4_4', bs_text( '<p class="bs-eyebrow">' . $eyebrow . '</p><h1>' . esc_html( $title ) . '</h1>' ) ) ) ), 'bs-page-hero' ),
		bs_section( bs_row( array( array( '4_4', bs_text( $body, 'bs-prose' ) ) ) ), 'bs-sec' ),
	) );
	return bs_page( $slug, $title, $c, $title . ' | Bin Shafi Perfumes', $meta );
}
$bs_cfg   = (array) get_option( 'bs_settings', array() );
$wa_digits = preg_replace( '/\D/', '', $bs_cfg['whatsapp'] ?? '923280328481' );
$wa_local  = $wa_digits && 0 === strpos( $wa_digits, '92' ) ? '0' . substr( $wa_digits, 2, 3 ) . ' ' . substr( $wa_digits, 5 ) : '0328 0328481';
$contact_line = '<p>Questions about this policy? Message us on WhatsApp at <strong>' . esc_html( $wa_local ) . '</strong> or use the <a href="' . esc_url( home_url( '/contact-us/' ) ) . '">contact form</a>.</p>';
$updated = '<p class="bs-muted"><em>Last updated: ' . gmdate( 'j F Y' ) . '</em></p>';

$privacy_id = bs_policy( 'privacy-policy', 'Privacy Policy', 'Legal', $updated .
	'<p>Bin Shafi Perfumes ("we", "us", "our") respects your privacy. This policy explains what personal information we collect when you use this website or place an order, how we use it and the choices you have.</p>' .
	'<h2>Information we collect</h2><ul><li><strong>Order details:</strong> your name, delivery address, phone number and email address.</li><li><strong>Account details:</strong> if you create an account, your login email and order history.</li><li><strong>Messages:</strong> anything you send through our contact form or WhatsApp.</li><li><strong>Newsletter:</strong> your email address, only if you subscribe.</li><li><strong>Technical data:</strong> cookies and basic device information needed to run the cart, checkout and site security.</li></ul>' .
	'<h2>How we use your information</h2><ul><li>To confirm, pack, deliver and support your order.</li><li>To contact you about your order, including by phone or WhatsApp.</li><li>To send offers and news, only with your consent. You can unsubscribe at any time.</li><li>To prevent fraud, keep the site secure and meet legal obligations.</li></ul>' .
	'<h2>Payments</h2><p>We accept Cash on Delivery and Bank Transfer. We never ask for card numbers or online-banking passwords on this site or over WhatsApp. For bank transfers we only use the proof of payment you send us to match your order.</p>' .
	'<h2>Who we share it with</h2><p>We share only what is needed with delivery and courier partners, and with the hosting, email and analytics providers that run the store. We do not sell your personal information.</p>' .
	'<h2>How long we keep it</h2><p>We keep order records for as long as needed for accounting, tax and legal purposes, and keep other data until you ask us to delete it.</p>' .
	'<h2>Your choices</h2><p>You may ask to see, correct or delete the personal information we hold about you, or withdraw marketing consent, at any time.</p>' .
	'<h2>Cookies</h2><p>See our <a href="' . esc_url( home_url( '/cookie-policy/' ) ) . '">Cookie Policy</a>.</p>' .
	'<h2>Contact</h2>' . $contact_line,
	'How Bin Shafi Perfumes collects, uses and protects your personal information when you shop with us in Pakistan.' );

bs_policy( 'terms-and-conditions', 'Terms and Conditions', 'Legal', $updated .
	'<p>By browsing this website or placing an order with Bin Shafi Perfumes you agree to these terms. Please read them with our Privacy, Shipping &amp; Delivery, Returns &amp; Refunds and Payment policies.</p>' .
	'<h2>Who can order</h2><p>Our store delivers within Pakistan only. You must be 18 or older, or have a parent or guardian\'s permission, to place an order.</p>' .
	'<h2>Products and pricing</h2><p>All prices are in Pakistani Rupees (PKR). We take care to show our fragrances, bottles and gift boxes accurately, but colours on screen and packaging details may differ slightly from the product you receive. We may change prices and offers at any time; the price you see when you place your order is the price you pay.</p>' .
	'<h2>Orders</h2><p>Your order is accepted once we confirm it by phone, WhatsApp or email. We may cancel an order because of a pricing error, a stock problem or an address we cannot deliver to; if you have already paid we will refund you in full.</p>' .
	'<h2>Delivery, returns and payment</h2><p>These are explained in our <a href="' . esc_url( home_url( '/shipping-delivery/' ) ) . '">Shipping &amp; Delivery</a>, <a href="' . esc_url( home_url( '/returns-refunds/' ) ) . '">Returns &amp; Refunds</a> and <a href="' . esc_url( home_url( '/payment-policy/' ) ) . '">Payment</a> policies, which form part of these terms.</p>' .
	'<h2>Fragrance safety</h2><p>Our perfumes are for external use only. Keep away from eyes and open flame, and out of reach of children. Test on a small area of skin first if you have sensitive skin or allergies. Stop using the product if irritation occurs.</p>' .
	'<h2>Intellectual property</h2><p>The Bin Shafi name, logo, crest, photographs, text and designs on this site belong to Bin Shafi Perfumes and may not be copied or used without written permission.</p>' .
	'<h2>Limitation of liability</h2><p>To the extent allowed by law, we are not liable for indirect or consequential loss arising from the use of this site or our products. Nothing in these terms limits your rights under the laws of Pakistan.</p>' .
	'<h2>Changes and governing law</h2><p>We may update these terms from time to time; the version on this page applies. These terms are governed by the laws of Pakistan.</p>' .
	'<h2>Contact</h2>' . $contact_line,
	'Terms and conditions for shopping at Bin Shafi Perfumes: orders, pricing, delivery, safety and governing law.' );

bs_policy( 'shipping-delivery', 'Shipping & Delivery Policy', 'Customer Care', $updated .
	'<h2>Where we deliver</h2><p>We deliver to addresses across Pakistan. We do not ship internationally at this time.</p>' .
	'<h2>Delivery time</h2><p>Orders are usually delivered within <strong>4&ndash;5 working days</strong> of confirmation. Remote areas may take longer. Delivery times are estimates, not guarantees, and can be affected by courier delays, public holidays or weather.</p>' .
	'<h2>Delivery charges</h2><ul><li><strong>Bank Transfer in advance:</strong> delivery is free anywhere in Pakistan.</li><li><strong>Cash on Delivery:</strong> standard delivery charges apply and are shown at checkout before you confirm your order.</li></ul>' .
	'<h2>Order confirmation and tracking</h2><p>We confirm each order by phone, WhatsApp or email before dispatch. Once your parcel is handed to the courier we share the tracking details with you.</p>' .
	'<h2>Receiving your parcel</h2><p>Please check that the parcel is sealed and undamaged before accepting it. Contact us straight away if it looks tampered with or damaged.</p>' .
	'<h2>Wrong address or failed delivery</h2><p>Please give a complete address and a phone number that is reachable. If the courier cannot reach you after several attempts the parcel may be returned, and we may ask you to pay the delivery charges again to send it a second time.</p>' .
	'<h2>Contact</h2>' . $contact_line,
	'Delivery areas, delivery times and charges for Bin Shafi Perfumes orders across Pakistan, including free delivery on advance bank transfer.' );

bs_policy( 'returns-refunds', 'Returns & Refunds Policy', 'Customer Care', $updated .
	'<p>We want you to love your Bin Shafi fragrance. Because perfume is a personal-care product, the following rules apply.</p>' .
	'<h2>When you can return</h2><ul><li>The product is <strong>unopened</strong>, unused and in its original sealed packaging, and you contact us within <strong>14 days</strong> of delivery.</li><li>The product arrived <strong>damaged, leaking or incorrect</strong>. Contact us within <strong>48 hours</strong> of delivery with clear photos of the parcel and the product.</li></ul>' .
	'<h2>What we cannot accept back</h2><ul><li>Opened or used fragrances, unless they are faulty, for hygiene and safety reasons.</li><li>Testers, Discovery Sets once opened, and items damaged after delivery.</li><li>Products returned without contacting us first.</li></ul>' .
	'<h2>How to return</h2><p>Message us on WhatsApp or use the contact form with your order number. We will confirm if the return is accepted and tell you how to send the parcel back.</p>' .
	'<h2>Refunds and replacements</h2><p>For an approved return we offer a replacement or a refund, as you prefer. Refunds are sent to you by bank transfer within <strong>5&ndash;10 working days</strong> of us receiving and checking the parcel. Delivery charges are refunded only if the return is due to our error.</p>' .
	'<h2>Cancelling an order</h2><p>You may cancel before your order is dispatched. If you have already paid by bank transfer we will refund you in full.</p>' .
	'<h2>Contact</h2>' . $contact_line,
	'Returns and refunds at Bin Shafi Perfumes: eligibility, how to return, replacements and refund times.' );

bs_policy( 'payment-policy', 'Payment Policy', 'Customer Care', $updated .
	'<h2>Accepted payment methods</h2><ul><li><strong>Cash on Delivery (COD):</strong> pay the courier in cash when your parcel arrives. Standard delivery charges apply.</li><li><strong>Bank Transfer in advance:</strong> transfer the order total to our bank account and send us the proof of payment. Delivery is free.</li></ul>' .
	'<h2>Paying by bank transfer</h2><p>After you place your order you will see our bank account details. Send us the transfer receipt on WhatsApp or through the contact form with your order number. We dispatch your order once the payment is confirmed. Orders not paid within 3 days may be cancelled.</p>' .
	'<h2>Staying safe</h2><p>We will never ask for card numbers, PINs, passwords or one-time codes. Only pay into the account details shown on this website or confirmed by us on our official WhatsApp number.</p>' .
	'<h2>Prices and currency</h2><p>All prices are in Pakistani Rupees (PKR).</p>' .
	'<h2>Contact</h2>' . $contact_line,
	'Payment options at Bin Shafi Perfumes: Cash on Delivery and Bank Transfer in advance with free delivery.' );

bs_policy( 'cookie-policy', 'Cookie Policy', 'Legal', $updated .
	'<p>Cookies are small text files stored on your device when you visit a website.</p>' .
	'<h2>Cookies we use</h2><ul><li><strong>Essential:</strong> keep items in your cart, remember your login and keep checkout secure. The site cannot work without these.</li><li><strong>Preferences:</strong> remember choices such as light or dark theme and the items in your wishlist.</li><li><strong>Analytics and advertising:</strong> if we switch on tools such as Google Analytics or the Meta Pixel, they use cookies to count visits and measure our adverts. They are used only in aggregate.</li></ul>' .
	'<h2>Your choices</h2><p>You can block or delete cookies in your browser settings. Blocking essential cookies may stop the cart and checkout from working.</p>' .
	'<h2>Contact</h2>' . $contact_line,
	'How Bin Shafi Perfumes uses cookies for the cart, preferences and analytics.' );

// The old combined page is replaced by the two pages above (a redirect is served by binshafi-seo.php).
$old_sr = get_page_by_path( 'shipping-returns' );
if ( $old_sr ) {
	wp_trash_post( $old_sr->ID );
}

update_option( 'wp_page_for_privacy_policy', $privacy_id );

/* ================= Reading settings ================= */
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );

// SEO for WooCommerce pages.
foreach ( array(
	'shop'      => array( 'Shop Luxury Perfumes | Bin Shafi Perfumes', 'Shop luxury oud, floral, woody and amber perfumes by Bin Shafi. Filter by fragrance family, brand, gender and price.' ),
	'cart'      => array( 'Your Bag | Bin Shafi Perfumes', 'Review the fragrances in your shopping bag.' ),
	'checkout'  => array( 'Checkout | Bin Shafi Perfumes', 'Secure checkout for Bin Shafi Perfumes.' ),
	'myaccount' => array( 'My Account | Bin Shafi Perfumes', 'Manage your orders, addresses and account details.' ),
) as $key => $seo ) {
	$pid = wc_get_page_id( $key );
	if ( $pid > 0 ) {
		update_post_meta( $pid, '_yoast_wpseo_title', $seo[0] );
		update_post_meta( $pid, '_yoast_wpseo_metadesc', $seo[1] );
		update_post_meta( $pid, '_et_pb_page_layout', 'et_full_width_page' );
	}
}
// The shop archive uses a sidebar for filters.
update_post_meta( wc_get_page_id( 'shop' ), '_et_pb_page_layout', 'et_left_sidebar' );
// Remove WP sample page.
$sample = get_page_by_path( 'sample-page' );
if ( $sample ) {
	wp_trash_post( $sample->ID );
}

/* ================= Menus ================= */
function bs_menu( $name, $location, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		foreach ( wp_get_nav_menu_items( $menu->term_id ) ?: array() as $it ) {
			wp_delete_post( $it->ID, true );
		}
		$mid = $menu->term_id;
	} else {
		$mid = wp_create_nav_menu( $name );
	}
	foreach ( $items as $it ) {
		$parent = wp_update_nav_menu_item( $mid, 0, $it[0] );
		foreach ( $it[1] ?? array() as $child ) {
			$child['menu-item-parent-id'] = $parent;
			wp_update_nav_menu_item( $mid, 0, $child );
		}
	}
	$locs              = get_theme_mod( 'nav_menu_locations', array() );
	$locs[ $location ] = $mid;
	set_theme_mod( 'nav_menu_locations', $locs );
	return $mid;
}
$pg  = fn( $slug, $title = null ) => array( 'menu-item-title' => $title ?? get_the_title( get_page_by_path( $slug ) ), 'menu-item-object' => 'page', 'menu-item-object-id' => get_page_by_path( $slug )->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' );
$cat = function ( $slug ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	return array( 'menu-item-title' => $t->name, 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $t->term_id, 'menu-item-type' => 'taxonomy', 'menu-item-status' => 'publish' );
};
$shop_item = array( 'menu-item-title' => 'Shop', 'menu-item-object' => 'page', 'menu-item-object-id' => wc_get_page_id( 'shop' ), 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' );

bs_menu( 'Primary', 'primary-menu', array(
	array( $pg( 'home', 'Home' ) ),
	array( $shop_item, array( $cat( 'men' ), $cat( 'women' ), $cat( 'unisex' ) ) ),
	array( array( 'menu-item-title' => 'Discovery Set', 'menu-item-object' => 'product', 'menu-item-object-id' => get_page_by_path( 'discovery-set', OBJECT, 'product' )->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) ),
) );
bs_menu( 'Secondary', 'secondary-menu', array(
	array( array( 'menu-item-title' => 'My Account', 'menu-item-object' => 'page', 'menu-item-object-id' => wc_get_page_id( 'myaccount' ), 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) ),
	array( $pg( 'shipping-delivery' ) ),
) );
bs_menu( 'Footer Legal', 'footer-legal-col', array(
	array( $pg( 'privacy-policy' ) ),
	array( $pg( 'terms-and-conditions' ) ),
	array( $pg( 'cookie-policy' ) ),
) );
// The bottom bar no longer repeats the footer columns.
$locs_fix = get_theme_mod( 'nav_menu_locations', array() );
unset( $locs_fix['footer-menu'] );
set_theme_mod( 'nav_menu_locations', $locs_fix );
// Footer columns: each link appears once across the footer (legal links live in the bottom bar above).
$disc_item = array( 'menu-item-title' => 'Discovery Set', 'menu-item-object' => 'product', 'menu-item-object-id' => get_page_by_path( 'discovery-set', OBJECT, 'product' )->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' );
bs_menu( 'Footer Shop', 'footer-shop-col', array(
	array( array_merge( $shop_item, array( 'menu-item-title' => 'All fragrances' ) ) ),
	array( $cat( 'men' ) ), array( $cat( 'women' ) ), array( $cat( 'unisex' ) ),
	array( $disc_item ),
) );
$faq_pg = get_page_by_path( 'faqs' );
bs_menu( 'Footer Care', 'footer-care-col', array_values( array_filter( array(
	array( $pg( 'about-us' ) ),
	$faq_pg ? array( $pg( 'faqs' ) ) : null,
	array( $pg( 'shipping-delivery' ) ),
	array( $pg( 'returns-refunds' ) ),
	array( $pg( 'payment-policy' ) ),
	array( $pg( 'contact-us' ) ),
) ) ) );

/* ================= Widgets (shop filters + footer) ================= */
$sidebars = array(
	'sidebar-1' => array(
		array( 'woocommerce_product_search', array( 'title' => 'Search' ) ),
		array( 'woocommerce_product_categories', array( 'title' => 'Fragrance Family', 'count' => 1, 'hide_empty' => 1 ) ),
		array( 'woocommerce_price_filter', array( 'title' => 'Price' ) ),
		array( 'woocommerce_layered_nav', array( 'title' => 'Gender', 'attribute' => 'gender', 'display_type' => 'list', 'query_type' => 'or' ) ),
		array( 'woocommerce_layered_nav_filters', array( 'title' => 'Active Filters' ) ),
	),
	'sidebar-2' => array( array( 'text', array( 'title' => '', 'text' => '<img class="bs-footer-logo" src="' . esc_url( get_option( 'bs_brand_assets' )['stack'] ?? '' ) . '" alt="Bin Shafi Perfumes" width="230" height="200">', 'filter' => true ) ) ),
	'sidebar-3' => array( array( 'nav_menu', array( 'title' => 'Shop', 'nav_menu' => wp_get_nav_menu_object( 'Footer Shop' )->term_id ) ) ),
	'sidebar-4' => array( array( 'nav_menu', array( 'title' => 'Customer Care', 'nav_menu' => wp_get_nav_menu_object( 'Footer Care' )->term_id ) ) ),
	'sidebar-5' => array( array( 'nav_menu', array( 'title' => 'Legal', 'nav_menu' => wp_get_nav_menu_object( 'Footer Legal' )->term_id ) ) ),
	'sidebar-6' => array( array( 'text', array( 'title' => 'Contact', 'text' => '<p>WhatsApp &amp; calls:<br><a href="tel:+' . $wa_digits . '">' . $wa_local . '</a></p>[bs_social]', 'filter' => true ) ) ),
);
$sb_opt = array( 'wp_inactive_widgets' => array() );
foreach ( $sidebars as $sb => $widgets ) {
	$sb_opt[ $sb ] = array();
	foreach ( $widgets as $w ) {
		list( $base, $settings ) = $w;
		$opt  = get_option( 'widget_' . $base, array() );
		$opt  = is_array( $opt ) ? $opt : array();
		$next = max( array_merge( array( 1 ), array_filter( array_keys( $opt ), 'is_int' ) ) ) + 1;
		$opt[ $next ]         = $settings;
		$opt['_multiwidget']  = 1;
		update_option( 'widget_' . $base, $opt );
		$sb_opt[ $sb ][]      = $base . '-' . $next;
	}
}
$sb_opt['array_version'] = 3;
update_option( 'sidebars_widgets', $sb_opt );
update_option( 'widget_block', array( '_multiwidget' => 1 ) ); // drop default block widgets

/* ================= Divi theme options ================= */
$et = get_option( 'et_divi', array() );
$et = array_merge( $et, array(
	'divi_logo'                => get_option( 'bs_brand_assets' )['logo'] ?? $logo_url,
	'logo_height'              => 70,
	'menu_height'              => 96,
	'header_style'             => 'left',
	'accent_color'             => '#b8955a',
	'link_color'               => '#94733d',
	'font_color'               => '#1c1a17',
	'header_color'             => '#0e0d0b',
	'primary_nav_bg'           => '#fbf8f1',
	'primary_nav_font_spacing' => 2,
	'secondary_nav_bg'         => '#0e0d0b',
	'show_search_icon'         => 'on',
	'divi_disable_toptier'     => 'off',
	'divi_shop_page_sidebar'   => 'et_left_sidebar',
	'footer_columns'           => '5',
	'footer_bg'                => '#0e0d0b',
	'bottom_bar_background_color' => '#000000',
	'custom_footer_credits'    => '© ' . gmdate( 'Y' ) . ' Bin Shafi Perfumes. All rights reserved.',
	'disable_custom_footer_credits' => false,
	'show_facebook_icon'       => 'off',
	'show_twitter_icon'        => 'off',
	'show_rss_icon'            => 'off',
	'show_instagram_icon'      => 'off',
	'divi_back_to_top'         => 'on',
	'divi_smooth_scroll'       => 'off',
	'et_pb_static_css_file'    => 'on',
) );
update_option( 'et_divi', $et );
// Divi reads several header/footer settings from the Customizer theme mods too.
foreach ( array( 'header_style' => 'left', 'accent_color' => '#b8955a', 'link_color' => '#94733d', 'font_color' => '#1c1a17', 'header_color' => '#0e0d0b', 'primary_nav_font_spacing' => 2, 'secondary_nav_bg' => '#0e0d0b', 'footer_columns' => '5', 'footer_bg' => '#0e0d0b', 'bottom_bar_background_color' => '#000000', 'logo_height' => 70, 'menu_height' => 96, 'show_search_icon' => true ) as $k => $v ) {
	set_theme_mod( $k, $v );
}

flush_rewrite_rules();
WP_CLI::success( 'Site built. Front page #' . $home_id );
