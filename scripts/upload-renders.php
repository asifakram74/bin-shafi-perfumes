<?php
/**
 * Adds the render-based photos (branding/web/renders) to each product gallery. Re-runnable, additive only
 * (nothing deleted): order becomes render-2 portrait, render-1 portrait, render-2 bottle close-up, then existing images.
 * Run: wp eval-file scripts/upload-renders.php   (after python -I scripts/render_variants.py)
 */
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$root = dirname( __DIR__ ) . '/branding/web/renders';
$plan = array(
	'zevaro'        => array( 'BS-ZEVARO-30', 'Zevaro', 'gold' ),
	'velora'        => array( 'BS-VELORA-30', 'Velora', 'accent' ),
	'silver-edge'   => array( 'BS-SILVEREDGE-30', 'Silver Edge', 'accent' ),
	'black-monarch' => array( 'BS-BLACKMONARCH-30', 'Black Monarch', 'accent' ),
	'noble-empire'  => array( 'BS-NOBLEEMPIRE-30', 'Noble Empire', 'accent' ),
);
$files = array( 'render-1' => 's2-%s-portrait', 'render-2' => 's1-%s-portrait', 'render-3' => 's2-%s-bottle' );
$find  = function ( $title ) {
	$x = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'title' => $title, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	return $x ? $x[0] : 0;
};
foreach ( $plan as $slug => list( $sku, $name, $tone ) ) {
	$pid = wc_get_product_id_by_sku( $sku );
	if ( ! $pid ) { echo "SKU missing $sku\n"; continue; }
	$ids = array();
	foreach ( $files as $key => $pat ) {
		$title = "bin-shafi-$slug-$key";
		$aid   = $find( $title );
		if ( ! $aid ) {
			$src = "$root/$slug/$slug-" . sprintf( $pat, $tone ) . '.jpg';
			if ( ! file_exists( $src ) ) { echo "missing $src\n"; continue; }
			$tmp = wp_tempnam( $src );
			copy( $src, $tmp );
			$aid = media_handle_sideload( array( 'name' => "$title.jpg", 'tmp_name' => $tmp ), $pid, $title );
			if ( is_wp_error( $aid ) ) { echo "FAIL $title " . $aid->get_error_message() . "\n"; continue; }
			update_post_meta( $aid, '_wp_attachment_image_alt', "$name Eau de Parfum 50 ml by Bin Shafi Perfumes, box and bottle" );
			echo "uploaded $title\n";
		}
		$ids[] = $aid;
	}
	$product = wc_get_product( $pid );
	$old     = $product->get_gallery_image_ids();
	$product->set_gallery_image_ids( array_values( array_unique( array_merge( $ids, $old ) ) ) );
	$product->save();
	echo "$name gallery: " . count( $product->get_gallery_image_ids() ) . " images\n";
}
