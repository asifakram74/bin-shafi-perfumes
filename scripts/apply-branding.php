<?php
/**
 * Apply official Bin Shafi branding: logo, site icon, brand assets, product bottle renders, hero.
 * Run after: python -I scripts/brand_assets.py branding/web/products.json
 *   wp eval-file scripts/apply-branding.php
 */
require_once ABSPATH . 'wp-admin/includes/image.php';

$src_dir = 'E:/Work/Apps/Bin_Shafi_Perfumes/branding/web/';

function bs_import( $src, $name, $alt, $replace_id = 0 ) {
	$up   = wp_upload_dir();
	$ext  = pathinfo( $src, PATHINFO_EXTENSION );
	$dest = trailingslashit( $up['path'] ) . $name . '.' . $ext;
	copy( $src, $dest );
	$mime = array( 'png' => 'image/png', 'webp' => 'image/webp' )[ $ext ] ?? 'image/jpeg';
	$ex   = get_posts( array( 'post_type' => 'attachment', 'name' => $name, 'post_status' => 'inherit', 'posts_per_page' => 1 ) );
	if ( $ex ) {
		$aid = $ex[0]->ID;
		update_attached_file( $aid, $dest );
	} else {
		$aid = wp_insert_attachment( array( 'post_mime_type' => $mime, 'post_title' => $alt, 'post_name' => $name, 'post_status' => 'inherit' ), $dest );
	}
	wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $dest ) );
	update_post_meta( $aid, '_wp_attachment_image_alt', $alt );
	return $aid;
}

/* ---- brand assets ---- */
$logo   = bs_import( $src_dir . 'logo-header.png', 'bin-shafi-logo-header', 'Bin Shafi Perfumes' );
$stack  = bs_import( $src_dir . 'logo-stacked.png', 'bin-shafi-logo-stacked', 'Bin Shafi Perfumes crest and wordmark' );
$crest  = bs_import( $src_dir . 'crest.png', 'bin-shafi-crest', 'Bin Shafi crown and BS monogram' );
$icon   = bs_import( $src_dir . 'site-icon.png', 'bin-shafi-site-icon', 'Bin Shafi icon' );
$marble = bs_import( $src_dir . 'marble.jpg', 'bin-shafi-marble', '' );
$hero   = bs_import( $src_dir . 'hero-bottle.png', 'bin-shafi-hero-noble-empire', 'Noble Empire eau de parfum by Bin Shafi — crystal cap, gold collar and black-and-gold crest label' );
update_option( 'site_icon', $icon );
update_option( 'bs_brand_assets', array(
	'logo'   => wp_get_attachment_url( $logo ),
	'stack'  => wp_get_attachment_url( $stack ),
	'crest'  => wp_get_attachment_url( $crest ),
	'marble' => wp_get_attachment_url( $marble ),
	'hero'   => wp_get_attachment_url( $hero ),
) );

/* ---- product images ---- */
$products = json_decode( file_get_contents( $src_dir . 'products.json' ), true );
foreach ( $products as $p ) {
	$file = $src_dir . 'products/' . $p['slug'] . '.webp';
	if ( ! file_exists( $file ) ) {
		$file = $src_dir . 'products/' . $p['slug'] . '.jpg';
	}
	$prod = wc_get_product( $p['id'] );
	if ( ! $prod || ! file_exists( $file ) ) {
		continue;
	}
	$old = $prod->get_image_id();
	$aid = bs_import( $file, 'bin-shafi-' . $p['slug'] . '-' . pathinfo( $file, PATHINFO_EXTENSION ), $p['name'] . ' ' . strtolower( $p['sub'] ) . ' by Bin Shafi Perfumes — bottle with crest label' );
	$prod->set_image_id( $aid );
	$prod->save();
	// remove the earlier generated placeholder (only our own bs-<slug>.jpg files)
	$old_file = $old ? (string) get_attached_file( $old ) : '';
	if ( $old && $old !== $aid && $old_file !== get_attached_file( $aid ) && preg_match( '/^(bs-|bin-shafi-)/', basename( $old_file ) ) ) {
		wp_delete_attachment( $old, true );
	}
	WP_CLI::log( 'image: ' . $p['name'] );
}
// category thumbnails -> branded bottles
$cat_img = array( 'oud' => 'noble-empire', 'floral' => 'rose-al-taif', 'woody' => 'sandal-saffron', 'amber' => 'amber-majlis', 'fresh' => 'neroli-breeze', 'musk' => 'white-musk-silk', 'gift-sets' => 'royal-oud' );
foreach ( $cat_img as $cat => $slug ) {
	$t = get_term_by( 'slug', $cat, 'product_cat' );
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $t && $p ) {
		update_term_meta( $t->term_id, 'thumbnail_id', get_post_thumbnail_id( $p ) );
	}
}

/* ---- Divi logo ---- */
$et              = get_option( 'et_divi', array() );
$et['divi_logo'] = wp_get_attachment_url( $logo );
$et['logo_height'] = 70;
$et['menu_height'] = 96;
$et['header_style'] = 'left';
update_option( 'et_divi', $et );

WP_CLI::success( 'Branding applied.' );
