<?php
/**
 * Seed Bin Shafi Perfumes catalogue. Run: wp eval-file scripts/seed-products.php
 * Idempotent: skips products whose SKU already exists.
 * Images are generated locally (GD) as elegant placeholders until real photography is supplied.
 */

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

/* ---------- Categories ---------- */
$categories = array(
	'oud'      => array( 'Oud', 'Rare agarwood, smoky and resinous — the soul of Arabian perfumery.' ),
	'floral'   => array( 'Floral', 'Rose, jasmine and white blossoms, composed with restraint.' ),
	'woody'    => array( 'Woody', 'Sandalwood, cedar and vetiver for quiet confidence.' ),
	'amber'    => array( 'Amber & Oriental', 'Warm resins, vanilla and spice — evening in a bottle.' ),
	'fresh'    => array( 'Fresh & Citrus', 'Bergamot, neroli and sea air for daylight hours.' ),
	'musk'     => array( 'Musk', 'Soft, skin-close musks that linger beautifully.' ),
	'gift-sets' => array( 'Gift Sets', 'Curated discovery boxes and gifting collections.' ),
);
$cat_ids = array();
foreach ( $categories as $slug => $c ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $t ) {
		$r = wp_insert_term( $c[0], 'product_cat', array( 'slug' => $slug, 'description' => $c[1] ) );
		$cat_ids[ $slug ] = $r['term_id'];
	} else {
		$cat_ids[ $slug ] = $t->term_id;
	}
}
// Remove default "Uncategorized" from front-facing use by renaming it.
$unc = get_term_by( 'slug', 'uncategorized', 'product_cat' );
if ( $unc ) {
	wp_update_term( $unc->term_id, 'product_cat', array( 'name' => 'Other' ) );
}

/* ---------- Global attributes (filterable) ---------- */
$attributes = array(
	'brand'          => array( 'Brand', array( 'Bin Shafi Signature', 'Bin Shafi Oud Reserve', 'Maison Shafi' ) ),
	'gender'         => array( 'Gender', array( 'Men', 'Women', 'Unisex' ) ),
	'fragrance-type' => array( 'Fragrance Type', array( 'Eau de Parfum', 'Extrait de Parfum', 'Perfume Oil' ) ),
	'size'           => array( 'Size', array( '50 ml', '100 ml' ) ),
);
foreach ( $attributes as $slug => $a ) {
	if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
		wc_create_attribute( array( 'name' => $a[0], 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => false ) );
	}
	$tax = wc_attribute_taxonomy_name( $slug );
	if ( ! taxonomy_exists( $tax ) ) {
		register_taxonomy( $tax, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false ) );
	}
	foreach ( $a[1] as $term ) {
		if ( ! term_exists( $term, $tax ) ) {
			wp_insert_term( $term, $tax );
		}
	}
}

/* ---------- Image generator ---------- */
function bs_make_bottle_image( $name, $palette, $slug ) {
	$w = 1200; $h = 1500;
	$im = imagecreatetruecolor( $w, $h );
	imageantialias( $im, true );
	list( $bg1, $bg2, $glass, $cap, $label ) = $palette;
	// vertical gradient background
	for ( $y = 0; $y < $h; $y++ ) {
		$t = $y / $h;
		$c = imagecolorallocate( $im,
			(int) ( $bg1[0] + ( $bg2[0] - $bg1[0] ) * $t ),
			(int) ( $bg1[1] + ( $bg2[1] - $bg1[1] ) * $t ),
			(int) ( $bg1[2] + ( $bg2[2] - $bg1[2] ) * $t ) );
		imageline( $im, 0, $y, $w, $y, $c );
	}
	$cx = $w / 2;
	// soft floor shadow
	$sh = imagecolorallocatealpha( $im, 0, 0, 0, 105 );
	imagefilledellipse( $im, $cx, 1235, 640, 70, $sh );
	// bottle body
	$g  = imagecolorallocate( $im, $glass[0], $glass[1], $glass[2] );
	$gl = imagecolorallocatealpha( $im, 255, 255, 255, 95 );
	imagefilledrectangle( $im, $cx - 260, 560, $cx + 260, 1220, $g );
	imagefilledellipse( $im, $cx - 230, 590, 60, 60, $g );
	imagefilledellipse( $im, $cx + 230, 590, 60, 60, $g );
	imagefilledrectangle( $im, $cx - 230, 560, $cx + 230, 620, $g );
	// highlight
	imagefilledrectangle( $im, $cx - 215, 610, $cx - 185, 1180, $gl );
	// neck + cap
	$cp = imagecolorallocate( $im, $cap[0], $cap[1], $cap[2] );
	imagefilledrectangle( $im, $cx - 55, 500, $cx + 55, 560, $g );
	imagefilledrectangle( $im, $cx - 120, 300, $cx + 120, 500, $cp );
	$cph = imagecolorallocatealpha( $im, 255, 255, 255, 100 );
	imagefilledrectangle( $im, $cx - 100, 310, $cx - 80, 490, $cph );
	// label
	$lb = imagecolorallocate( $im, $label[0], $label[1], $label[2] );
	imagefilledrectangle( $im, $cx - 170, 790, $cx + 170, 990, $lb );
	$line = imagecolorallocate( $im, $cap[0], $cap[1], $cap[2] );
	imagerectangle( $im, $cx - 160, 800, $cx + 160, 980, $line );
	// label text
	$font = 'C:/Windows/Fonts/georgia.ttf';
	$ink  = imagecolorallocate( $im, 28, 26, 23 );
	if ( file_exists( $font ) ) {
		$txt  = 'BIN SHAFI';
		$box  = imagettfbbox( 18, 0, $font, $txt );
		imagettftext( $im, 18, 0, (int) ( $cx - ( $box[2] - $box[0] ) / 2 ), 850, $ink, $font, $txt );
		$size = 30;
		do {
			$box = imagettfbbox( $size, 0, $font, $name );
			$size--;
		} while ( ( $box[2] - $box[0] ) > 300 && $size > 12 );
		imagettftext( $im, $size + 1, 0, (int) ( $cx - ( $box[2] - $box[0] ) / 2 ), 915, $ink, $font, $name );
		$sub = 'EAU DE PARFUM';
		$box = imagettfbbox( 12, 0, $font, $sub );
		imagettftext( $im, 12, 0, (int) ( $cx - ( $box[2] - $box[0] ) / 2 ), 958, $ink, $font, $sub );
	}
	$upload = wp_upload_dir();
	$file   = trailingslashit( $upload['path'] ) . 'bs-' . $slug . '.jpg';
	imagejpeg( $im, $file, 86 );
	imagedestroy( $im );
	$attach_id = wp_insert_attachment( array(
		'post_mime_type' => 'image/jpeg',
		'post_title'     => $name . ' perfume bottle',
		'post_status'    => 'inherit',
	), $file );
	wp_update_attachment_metadata( $attach_id, wp_generate_attachment_metadata( $attach_id, $file ) );
	update_post_meta( $attach_id, '_wp_attachment_image_alt', $name . ' by Bin Shafi Perfumes — bottle' );
	return $attach_id;
}

/* ---------- Products ---------- */
$gold   = array( 184, 149, 90 );
$black  = array( 22, 20, 18 );
$ivory  = array( 250, 247, 241 );
$beige  = array( 237, 228, 211 );
$sand   = array( 217, 204, 180 );

$products = array(
	array( 'Royal Oud', 'oud', 'Bin Shafi Oud Reserve', 'Men', 'Extrait de Parfum', 680, 1150, null, true, 'Saffron, Pink Pepper', 'Cambodian Oud, Rose Taifi', 'Leather, Amber, Musk',
		'A regal composition built around aged Cambodian oud, lifted by saffron and softened with Taif rose.',
		array( array( 34, 30, 26 ), array( 12, 11, 10 ), array( 60, 38, 22 ), $gold, $beige ) ),
	array( 'Amber Majlis', 'amber', 'Bin Shafi Signature', 'Unisex', 'Eau de Parfum', 420, 690, null, true, 'Cardamom, Bergamot', 'Labdanum, Cinnamon', 'Vanilla, Benzoin, Sandalwood',
		'The warmth of an evening majlis: glowing amber, spiced cardamom and a slow vanilla trail.',
		array( $beige, $sand, array( 176, 104, 40 ), $black, $ivory ) ),
	array( 'Rose Al Taif', 'floral', 'Maison Shafi', 'Women', 'Eau de Parfum', 390, 640, 349, true, 'Lychee, Mandarin', 'Taif Rose, Peony', 'White Musk, Cashmere Wood',
		'Dew-kissed Taif roses gathered at dawn, wrapped in soft musk and cashmere woods.',
		array( array( 248, 238, 234 ), array( 236, 214, 206 ), array( 214, 160, 160 ), $gold, $ivory ) ),
	array( 'Desert Vetiver', 'woody', 'Bin Shafi Signature', 'Men', 'Eau de Parfum', 360, 590, null, false, 'Grapefruit, Juniper', 'Vetiver, Cedarwood', 'Ambergris, Oakmoss',
		'Sun-dried vetiver and Atlas cedar — an elegant, dry woody fragrance for everyday distinction.',
		array( $ivory, $beige, array( 120, 112, 74 ), $black, $ivory ) ),
	array( 'Neroli Breeze', 'fresh', 'Maison Shafi', 'Unisex', 'Eau de Parfum', 320, 520, null, false, 'Neroli, Bergamot, Lemon', 'Orange Blossom, Sea Salt', 'White Musk, Driftwood',
		'A luminous citrus that captures the coastal breeze — bright neroli over clean, salty musk.',
		array( array( 244, 246, 242 ), array( 222, 230, 226 ), array( 200, 214, 196 ), $gold, $ivory ) ),
	array( 'White Musk Silk', 'musk', 'Maison Shafi', 'Women', 'Perfume Oil', 240, 400, null, false, 'Pear, Aldehydes', 'Iris, Lily of the Valley', 'White Musk, Ambrette',
		'A second-skin musk as smooth as silk — intimate, clean and impossibly soft.',
		array( $ivory, array( 240, 236, 230 ), array( 230, 226, 218 ), $gold, $ivory ) ),
	array( 'Oud Noir', 'oud', 'Bin Shafi Oud Reserve', 'Unisex', 'Extrait de Parfum', 750, 1290, null, true, 'Black Pepper, Elemi', 'Indian Oud, Patchouli', 'Incense, Vetiver, Leather',
		'Dark, smoky and magnetic. Indian oud and incense meet black pepper in a nocturnal signature.',
		array( array( 26, 24, 22 ), array( 8, 8, 8 ), array( 28, 26, 24 ), $gold, array( 30, 28, 26 ) ) ),
	array( 'Jasmine Sambac Nights', 'floral', 'Bin Shafi Signature', 'Women', 'Eau de Parfum', 410, 670, null, false, 'Bergamot, Green Tea', 'Jasmine Sambac, Tuberose', 'Vanilla, Sandalwood',
		'Intoxicating night-blooming jasmine and tuberose, grounded with creamy sandalwood.',
		array( $beige, array( 226, 214, 190 ), array( 240, 232, 214 ), $gold, $ivory ) ),
	array( 'Sandal & Saffron', 'woody', 'Bin Shafi Oud Reserve', 'Men', 'Eau de Parfum', 450, 740, 399, false, 'Saffron, Nutmeg', 'Mysore Sandalwood, Rose', 'Amber, Tonka Bean',
		'Mysore-style sandalwood glazed with golden saffron — creamy, rich and quietly opulent.',
		array( array( 242, 234, 220 ), array( 222, 204, 172 ), array( 196, 150, 90 ), $black, $ivory ) ),
	array( 'Noble Empire', 'oud', 'Bin Shafi Signature', 'Unisex', 'Eau de Parfum', 450, 750, null, true, 'Bergamot, Saffron, Pink Pepper', 'Oud, Rose, Leather', 'Amber, Sandalwood, Musk',
		'The house signature. A regal, long-lasting blend of oud and rose crowned with saffron — made for those who command the room.',
		array( array( 26, 24, 22 ), array( 8, 8, 8 ), array( 40, 36, 30 ), $gold, $beige ) ),
	array( 'Velvet Amber', 'amber', 'Maison Shafi', 'Women', 'Eau de Parfum', 380, 620, null, false, 'Plum, Pink Pepper', 'Amber, Orris', 'Vanilla, Musk, Benzoin',
		'Velvet-smooth amber with a whisper of plum — a sensual, enveloping evening scent.',
		array( array( 74, 34, 38 ), array( 40, 18, 20 ), array( 120, 50, 54 ), $gold, $beige ) ),
);

$size_tax = wc_attribute_taxonomy_name( 'size' );
$i = 0;
foreach ( $products as $p ) {
	list( $name, $cat, $brand, $gender, $type, $p50, $p100, $sale50, $featured, $top, $heart, $base, $desc, $pal ) = $p;
	$i++;
	$sku = 'BS-' . strtoupper( substr( preg_replace( '/[^a-z]/i', '', $name ), 0, 6 ) ) . '-' . str_pad( $i, 2, '0', STR_PAD_LEFT );
	if ( wc_get_product_id_by_sku( $sku ) ) {
		WP_CLI::log( "skip $name (exists)" );
		continue;
	}
	$slug = sanitize_title( $name );
	$img  = bs_make_bottle_image( $name, $pal, $slug );

	$product = new WC_Product_Variable();
	$product->set_name( $name );
	$product->set_slug( $slug );
	$product->set_sku( $sku );
	$product->set_status( 'publish' );
	$product->set_featured( $featured );
	$product->set_short_description( $desc );
	$product->set_description(
		"<p>$desc</p>" .
		'<h3>The Composition</h3>' .
		"<p><strong>Top:</strong> $top<br><strong>Heart:</strong> $heart<br><strong>Base:</strong> $base</p>" .
		'<h3>How to Wear</h3><p>Apply to pulse points — wrists, neck and behind the ears. Layer with a Bin Shafi perfume oil for extended longevity.</p>' .
		'<p><em>Concentration:</em> ' . esc_html( $type ) . '. Crafted in the UAE.</p>'
	);
	$product->set_category_ids( array( $cat_ids[ $cat ] ) );
	$product->set_image_id( $img );
	$product->set_reviews_allowed( true );

	$atts = array();
	foreach ( array( 'brand' => $brand, 'gender' => $gender, 'fragrance-type' => $type ) as $aslug => $val ) {
		$tax  = wc_attribute_taxonomy_name( $aslug );
		$term = get_term_by( 'name', $val, $tax );
		$a    = new WC_Product_Attribute();
		$a->set_id( wc_attribute_taxonomy_id_by_name( $aslug ) );
		$a->set_name( $tax );
		$a->set_options( array( $term->term_id ) );
		$a->set_visible( true );
		$a->set_variation( false );
		$atts[] = $a;
	}
	$sa = new WC_Product_Attribute();
	$sa->set_id( wc_attribute_taxonomy_id_by_name( 'size' ) );
	$sa->set_name( $size_tax );
	$sa->set_options( array( get_term_by( 'slug', '50-ml', $size_tax )->term_id, get_term_by( 'slug', '100-ml', $size_tax )->term_id ) );
	$sa->set_visible( true );
	$sa->set_variation( true );
	$atts[] = $sa;
	$product->set_attributes( $atts );
	$product->set_default_attributes( array( $size_tax => '100-ml' ) );
	$pid = $product->save();

	update_post_meta( $pid, '_bs_top_notes', $top );
	update_post_meta( $pid, '_bs_heart_notes', $heart );
	update_post_meta( $pid, '_bs_base_notes', $base );

	foreach ( array( '50-ml' => array( $p50, $sale50 ), '100-ml' => array( $p100, null ) ) as $sz => $pr ) {
		$v = new WC_Product_Variation();
		$v->set_parent_id( $pid );
		$v->set_attributes( array( $size_tax => $sz ) );
		$v->set_sku( $sku . '-' . strtoupper( str_replace( '-', '', $sz ) ) );
		$v->set_regular_price( (string) $pr[0] );
		if ( $pr[1] ) {
			$v->set_sale_price( (string) $pr[1] );
		}
		$v->set_manage_stock( true );
		$v->set_stock_quantity( 25 );
		$v->set_weight( '50-ml' === $sz ? '0.35' : '0.6' );
		$v->save();
	}
	WC_Product_Variable::sync( $pid );
	WP_CLI::log( "created $name ($sku)" );
}
WP_CLI::success( 'Catalogue seeded.' );
