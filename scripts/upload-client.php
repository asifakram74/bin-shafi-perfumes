<?php
/**
 * Uploads the client-supplied scene images (branding/web/client) and wires them into products. Re-runnable.
 * Media titles: bin-shafi-client-<key>. Gallery per product: client shots first (first = featured), then the rest.
 * Run: wp eval-file scripts/upload-client.php
 */
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$root  = dirname( __DIR__ ) . '/branding/web/client';
$files = array(
	'black-monarch-rose'  => array( 'black-monarch-rose-velvet.jpg', 'Black Monarch Eau de Parfum by Bin Shafi Perfumes on black velvet with a dark red rose' ),
	'silver-edge-ice'     => array( 'silver-edge-ice.jpg', 'Silver Edge Eau de Parfum by Bin Shafi Perfumes surrounded by ice cubes' ),
	'velora-peony'        => array( 'velora-peony-silk.jpg', 'Velora Eau de Parfum by Bin Shafi Perfumes on pink silk with a peony' ),
	'zevaro-desert'       => array( 'zevaro-desert-oud.jpg', 'Zevaro Eau de Parfum by Bin Shafi Perfumes in golden desert sand with oud wood' ),
	'zevaro-table'        => array( 'zevaro-oud-table.jpg', 'Zevaro Eau de Parfum by Bin Shafi Perfumes on a wooden table with oud chips' ),
	'velora-marble'       => array( 'velora-marble-petals.jpg', 'Velora Eau de Parfum by Bin Shafi Perfumes on marble with rose petals' ),
	'noble-empire-candle' => array( 'noble-empire-candlelight.jpg', 'Noble Empire Eau de Parfum by Bin Shafi Perfumes on a gold mirror tray with purple velvet, candles and eucalyptus' ),
	'lineup'              => array( 'lineup-five.webp', 'Five Bin Shafi fragrances: Zevaro, Velora, Silver Edge, Black Monarch and Noble Empire' ),
	'zevaro-box-smoke'    => array( 'zevaro-box-gold-smoke.webp', 'Zevaro by Bin Shafi Perfumes with its gift box, gold smoke and black marble' ),
	'zevaro-box-marble'   => array( 'zevaro-box-marble.webp', 'Zevaro by Bin Shafi Perfumes with its gift box on a black marble podium' ),
);
$ids = array();
foreach ( $files as $key => list( $file, $alt ) ) {
	$title = "bin-shafi-client-$key";
	$x     = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'title' => $title, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( $x ) {
		$ids[ $key ] = $x[0];
		continue;
	}
	$tmp = wp_tempnam( $file );
	copy( "$root/$file", $tmp );
	$aid = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $title );
	if ( is_wp_error( $aid ) ) {
		echo "FAIL $key " . $aid->get_error_message() . "\n";
		continue;
	}
	wp_update_post( array( 'ID' => $aid, 'post_title' => $title ) );
	update_post_meta( $aid, '_wp_attachment_image_alt', $alt );
	$ids[ $key ] = $aid;
	echo "uploaded $key #$aid\n";
}

// product SKU => ordered client shots (first becomes the featured image)
$plan = array(
	'BS-ZEVARO-30'       => array( 'zevaro-desert', 'zevaro-table', 'zevaro-box-smoke', 'zevaro-box-marble' ),
	'BS-VELORA-30'       => array( 'velora-peony', 'velora-marble' ),
	'BS-SILVEREDGE-30'   => array( 'silver-edge-ice' ),
	'BS-BLACKMONARCH-30' => array( 'black-monarch-rose' ),
	'BS-NOBLEEMPIRE-30'  => array( 'noble-empire-candle' ),
);
foreach ( $plan as $sku => $keys ) {
	$pid = wc_get_product_id_by_sku( $sku );
	if ( ! $pid ) {
		echo "SKU missing $sku\n";
		continue;
	}
	$p     = wc_get_product( $pid );
	$new   = array();
	foreach ( $keys as $k ) {
		if ( ! empty( $ids[ $k ] ) ) {
			$new[] = $ids[ $k ];
		}
	}
	$rest  = array_merge( array( $p->get_image_id() ), $p->get_gallery_image_ids() );
	$all   = array_values( array_unique( array_filter( array_merge( $new, $rest ) ) ) );
	$p->set_image_id( $all[0] );
	$p->set_gallery_image_ids( array_slice( $all, 1 ) );
	$p->save();
	echo "$sku: featured #{$all[0]}, gallery " . ( count( $all ) - 1 ) . "\n";
}
