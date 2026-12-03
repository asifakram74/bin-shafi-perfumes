<?php
/**
 * Replace media files with the studio-graded versions from branding/web/enhanced/ (same attachment IDs).
 * Run: wp eval-file scripts/apply-enhanced.php   (after python -I scripts/enhance.py)
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
$dir = 'E:/Work/Apps/Bin_Shafi_Perfumes/branding/web/enhanced/';

function bs_replace_media( $file, $slug, $alt ) {
	if ( ! file_exists( $file ) ) {
		WP_CLI::warning( "missing $file" );
		return 0;
	}
	$up   = wp_upload_dir();
	$ex   = get_posts( array( 'post_type' => 'attachment', 'name' => $slug, 'post_status' => 'inherit', 'posts_per_page' => 1 ) );
	$dest = $ex ? get_attached_file( $ex[0]->ID ) : trailingslashit( $up['path'] ) . $slug . '.jpg';
	if ( $ex ) {
		// remove old generated sizes before regenerating
		$meta = wp_get_attachment_metadata( $ex[0]->ID );
		foreach ( (array) ( $meta['sizes'] ?? array() ) as $s ) {
			@unlink( trailingslashit( dirname( $dest ) ) . $s['file'] ); // phpcs:ignore
		}
	}
	copy( $file, $dest );
	$aid = $ex ? $ex[0]->ID : wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $alt, 'post_name' => $slug, 'post_status' => 'inherit' ), $dest );
	wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $dest ) );
	if ( $alt ) {
		update_post_meta( $aid, '_wp_attachment_image_alt', $alt );
	}
	return $aid;
}

$names = array( 'zevaro' => 'Zevaro', 'velora' => 'Velora', 'silver-edge' => 'Silver Edge', 'black-monarch' => 'Black Monarch', 'noble-empire' => 'Noble Empire' );
foreach ( $names as $slug => $name ) {
	bs_replace_media( $dir . "$slug-square.jpg", "bin-shafi-$slug-30ml", '' );
	bs_replace_media( $dir . "$slug-scene.jpg", "bin-shafi-$slug-30ml-scene", '' );
	bs_replace_media( $dir . "$slug-single.jpg", "bin-shafi-$slug-30ml-single", '' );
	bs_replace_media( $dir . "$slug-lineup.jpg", "bin-shafi-$slug-30ml-portrait", '' );
	WP_CLI::log( "enhanced: $name" );
}
bs_replace_media( $dir . 'banner-collection.jpg', 'bin-shafi-collection-banner', '' );
bs_replace_media( $dir . 'banner-zevaro.jpg', 'bin-shafi-zevaro-banner', '' );
bs_replace_media( $dir . 'zevaro-feature.jpg', 'bin-shafi-zevaro-feature', '' );
bs_replace_media( $dir . 'discovery-set-open.jpg', 'bin-shafi-discovery-set-open', '' );
bs_replace_media( $dir . 'discovery-set-lid.jpg', 'bin-shafi-discovery-set-lid', '' );
$square = bs_replace_media( $dir . 'discovery-set-square.jpg', 'bin-shafi-discovery-set-testers', 'Bin Shafi Discovery Set: five perfume testers in the black presentation box' );
$studio = bs_replace_media( $dir . 'discovery-set-studio.jpg', 'bin-shafi-discovery-set-studio', 'The Bin Shafi Discovery Set gift box, open, with five testers and the message A Scent to Remember inside the lid' );

// Discovery Set: studio shot first in the gallery; keep the other real photos
$set = wc_get_product( wc_get_product_id_by_sku( 'BS-DISCOVERY-SET' ) );
if ( $set ) {
	$gallery = array_values( array_diff( $set->get_gallery_image_ids(), array( $studio ) ) );
	$set->set_image_id( $square );
	$set->set_gallery_image_ids( array_merge( array( $studio ), $gallery ) );
	$set->save();
}
$a = get_option( 'bs_brand_assets', array() );
$a['discovery_studio'] = wp_get_attachment_url( $studio );
update_option( 'bs_brand_assets', $a );
WP_CLI::success( 'Enhanced images applied.' );
