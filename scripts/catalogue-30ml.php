<?php
// SUPERSEDED: the client confirmed 50 ml and new notes (tools/apply-client-notes.php). Do not run.
return;
/**
 * Real Bin Shafi catalogue: five fragrances (30 ml only) + the Discovery Set (5 testers).
 * - Moves the earlier SAMPLE products to the trash (recoverable from Products > Trash).
 * - Creates/updates simple products with the edited campaign photos.
 * Run: wp eval-file scripts/catalogue-30ml.php   (re-runnable, matched by SKU)
 *
 * PLACEHOLDERS to confirm with the client: prices, notes, families, gender, descriptions.
 */
require_once ABSPATH . 'wp-admin/includes/image.php';

const BS_PRICE_PLACEHOLDER = '199';
$dir = 'E:/Work/Apps/Bin_Shafi_Perfumes/branding/web/scenes/';

function bs_media( $file, $slug, $alt ) {
	$up   = wp_upload_dir();
	$dest = trailingslashit( $up['path'] ) . $slug . '.' . pathinfo( $file, PATHINFO_EXTENSION );
	copy( $file, $dest );
	$ex = get_posts( array( 'post_type' => 'attachment', 'name' => $slug, 'post_status' => 'inherit', 'posts_per_page' => 1 ) );
	if ( $ex ) {
		$aid = $ex[0]->ID;
		update_attached_file( $aid, $dest );
	} else {
		$aid = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $alt, 'post_name' => $slug, 'post_status' => 'inherit' ), $dest );
	}
	wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $dest ) );
	update_post_meta( $aid, '_wp_attachment_image_alt', $alt );
	return $aid;
}

function bs_term_ids( $tax, $names ) {
	$ids = array();
	foreach ( (array) $names as $n ) {
		$t = get_term_by( 'name', $n, $tax );
		if ( ! $t ) {
			$r = wp_insert_term( $n, $tax );
			$t = get_term( $r['term_id'], $tax );
		}
		$ids[] = $t->term_id;
	}
	return $ids;
}

/* ---- 1. Trash the old sample catalogue (not the new SKUs) ---- */
$keep = array( 'BS-ZEVARO-30', 'BS-VELORA-30', 'BS-SILVEREDGE-30', 'BS-BLACKMONARCH-30', 'BS-NOBLEEMPIRE-30', 'BS-DISCOVERY-SET' );
foreach ( wc_get_products( array( 'limit' => -1, 'status' => array( 'publish', 'draft', 'private' ) ) ) as $old ) {
	if ( ! in_array( $old->get_sku(), $keep, true ) ) {
		wp_trash_post( $old->get_id() );
		WP_CLI::log( 'trashed sample: ' . $old->get_name() );
	}
}

/* ---- 2. Attributes: single brand, 30 ml ---- */
$brand_tax = wc_attribute_taxonomy_name( 'brand' );
$size_tax  = wc_attribute_taxonomy_name( 'size' );
bs_term_ids( $size_tax, array( '30 ml' ) );
bs_term_ids( $brand_tax, array( 'Bin Shafi' ) );

/* ---- 3. Products ---- */
$products = array(
	array( 'Zevaro', 'zevaro', 'BS-ZEVARO-30', 'woody', 'Men', 'Bold fragrance. Lasting impression. A confident woody-amber signature with a spiced, magnetic trail.', 'Bergamot, Black Pepper', 'Lavender, Cedarwood', 'Amber, Vetiver, Musk', true ),
	array( 'Velora', 'velora', 'BS-VELORA-30', 'floral', 'Women', 'Graceful and radiant — a soft floral of rose and jasmine wrapped in warm vanilla musk.', 'Pear, Pink Pepper', 'Rose, Jasmine', 'Vanilla, White Musk', true ),
	array( 'Silver Edge', 'silver-edge', 'BS-SILVEREDGE-30', 'fresh', 'Men', 'Clean, sharp and modern — a fresh aromatic with a cool mineral edge for everyday wear.', 'Bergamot, Mint', 'Lavender, Sea Notes', 'Ambroxan, Cedar', true ),
	array( 'Black Monarch', 'black-monarch', 'BS-BLACKMONARCH-30', 'oud', 'Men', 'Dark, regal and commanding — saffron and oud over smooth leather and amber.', 'Saffron, Cardamom', 'Oud, Leather', 'Patchouli, Amber', true ),
	array( 'Noble Empire', 'noble-empire', 'BS-NOBLEEMPIRE-30', 'oud', 'Unisex', 'The house signature. A regal, long-lasting blend of oud and rose crowned with saffron.', 'Bergamot, Saffron', 'Oud, Rose', 'Amber, Sandalwood, Musk', true ),
);

foreach ( $products as $i => $p ) {
	list( $name, $slug, $sku, $cat, $gender, $short, $top, $heart, $base, $featured ) = $p;
	$id      = wc_get_product_id_by_sku( $sku );
	$product = $id ? wc_get_product( $id ) : new WC_Product_Simple();
	$product->set_name( $name );
	$product->set_slug( $slug );
	$product->set_sku( $sku );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_featured( $featured );
	$product->set_menu_order( $i );
	$product->set_regular_price( BS_PRICE_PLACEHOLDER );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( 50 );
	$product->set_weight( '0.25' );
	$product->set_short_description( $short );
	$product->set_description(
		"<p>{$short}</p>" .
		"<h3>Fragrance Notes</h3><p><strong>Top:</strong> {$top}<br><strong>Heart:</strong> {$heart}<br><strong>Base:</strong> {$base}</p>" .
		'<h3>Details</h3><ul><li>Eau de Parfum · 30 ml (1.0 FL.OZ.)</li><li>Crystal-cut cap, gold collar, Bin Shafi crest label</li><li>Presented in a black-and-gold gift box</li></ul>' .
		'<h3>How to Wear</h3><p>Spray onto pulse points — wrists, neck and behind the ears — from 15 cm. Layer on moisturised skin for longer wear.</p>'
	);
	$product->set_category_ids( array( get_term_by( 'slug', $cat, 'product_cat' )->term_id ) );

	$atts = array();
	foreach ( array( 'brand' => 'Bin Shafi', 'gender' => $gender, 'fragrance-type' => 'Eau de Parfum', 'size' => '30 ml' ) as $aslug => $val ) {
		$tax = wc_attribute_taxonomy_name( $aslug );
		$a   = new WC_Product_Attribute();
		$a->set_id( wc_attribute_taxonomy_id_by_name( $aslug ) );
		$a->set_name( $tax );
		$a->set_options( bs_term_ids( $tax, array( $val ) ) );
		$a->set_visible( true );
		$a->set_variation( false );
		$atts[] = $a;
	}
	$product->set_attributes( $atts );

	$alt_sq = "{$name} eau de parfum 30 ml by Bin Shafi Perfumes — bottle and gift box";
	$img    = bs_media( $dir . "{$slug}-square.jpg", "bin-shafi-{$slug}-30ml", $alt_sq );
	$scene  = bs_media( $dir . "{$slug}-scene.jpg", "bin-shafi-{$slug}-30ml-scene", "{$name} by Bin Shafi Perfumes on black marble with its gift box" );
	$product->set_image_id( $img );
	$product->set_gallery_image_ids( array( $scene ) );
	$pid = $product->save();

	update_post_meta( $pid, '_bs_top_notes', $top );
	update_post_meta( $pid, '_bs_heart_notes', $heart );
	update_post_meta( $pid, '_bs_base_notes', $base );
	update_post_meta( $pid, '_et_pb_page_layout', 'et_full_width_page' );
	WP_CLI::log( "product: {$name} (#{$pid})" );
}

/* ---- 4. Discovery Set (the real tester box) ---- */
$id  = wc_get_product_id_by_sku( 'BS-DISCOVERY-SET' );
$set = $id ? wc_get_product( $id ) : new WC_Product_Simple();
$set->set_name( 'Discovery Set — 5 Testers' );
$set->set_slug( 'discovery-set' );
$set->set_sku( 'BS-DISCOVERY-SET' );
$set->set_status( 'publish' );
$set->set_featured( false );
$set->set_menu_order( 10 );
$set->set_regular_price( BS_PRICE_PLACEHOLDER );
$set->set_manage_stock( true );
$set->set_stock_quantity( 30 );
$set->set_short_description( 'Can’t choose? Discover the Bin Shafi fragrances — Zevaro, Velora, Silver Edge, Black Monarch and Noble Empire — in our black-and-gold presentation box.' );
$set->set_description(
	'<p>Our Discovery Set holds a tester of every Bin Shafi fragrance, presented in a rigid black box with the gold-foil crest. Inside the lid: <em>“A Scent to Remember — The Art of Fragrance.”</em></p>' .
	'<h3>Inside the box</h3><ul><li>Zevaro</li><li>Velora</li><li>Silver Edge</li><li>Black Monarch</li><li>Noble Empire</li></ul>' .
	'<p>The perfect way to find your signature — or a ready-made gift.</p>'
);
$set->set_category_ids( array( get_term_by( 'slug', 'gift-sets', 'product_cat' )->term_id ) );
$sa = new WC_Product_Attribute();
$sa->set_id( wc_attribute_taxonomy_id_by_name( 'brand' ) );
$sa->set_name( $brand_tax );
$sa->set_options( bs_term_ids( $brand_tax, array( 'Bin Shafi' ) ) );
$sa->set_visible( true );
$set->set_attributes( array( $sa ) );
$set->set_image_id( bs_media( $dir . 'discovery-set-square.jpg', 'bin-shafi-discovery-set-testers', 'Bin Shafi Discovery Set — five perfume testers in a black presentation box' ) );
$set->set_gallery_image_ids( array(
	bs_media( $dir . 'discovery-set-open.jpg', 'bin-shafi-discovery-set-open', 'Open Bin Shafi Discovery Set box with the message “A Scent to Remember” inside the lid' ),
	bs_media( $dir . 'discovery-set-lid.jpg', 'bin-shafi-discovery-set-lid', 'Black Bin Shafi gift box lid with gold-foil crest logo' ),
) );
$sid = $set->save();
update_post_meta( $sid, '_et_pb_page_layout', 'et_full_width_page' );
WP_CLI::log( "product: Discovery Set (#{$sid})" );

/* ---- 5. Category images + square thumbnails ---- */
$cat_img = array( 'oud' => 'black-monarch', 'floral' => 'velora', 'woody' => 'zevaro', 'fresh' => 'silver-edge', 'gift-sets' => 'discovery-set' );
foreach ( $cat_img as $cat => $slug ) {
	$t = get_term_by( 'slug', $cat, 'product_cat' );
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $t && $p ) {
		update_term_meta( $t->term_id, 'thumbnail_id', get_post_thumbnail_id( $p ) );
	}
}
update_option( 'woocommerce_thumbnail_cropping', '1:1' );
wc_update_product_lookup_tables();
WP_CLI::success( 'Catalogue: 5 fragrances (30 ml) + Discovery Set.' );
