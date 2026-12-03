<?php
/**
 * Uploads the client's second scene shots used on product cards (see binshafi-luxe.php). Re-runnable.
 * Only adds media; product galleries are not changed.
 * Run: wp eval-file scripts/upload-card-shots.php
 */
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$root  = dirname( __DIR__ ) . '/branding/web/client';
$files = array(
	'silver-edge-tray-crest'     => array( 'silver-edge-silver-tray-crest.jpg', 'Silver Edge Eau de Parfum by Bin Shafi Perfumes on a silver tray with eucalyptus and juniper berries' ),
	'black-monarch-petals-crest' => array( 'black-monarch-leather-petals-crest.jpg', 'Black Monarch Eau de Parfum by Bin Shafi Perfumes on black leather with dark red rose petals' ),
	'noble-empire-garden-crest'  => array( 'noble-empire-garden-lantern-crest.jpg', 'Noble Empire Eau de Parfum by Bin Shafi Perfumes on a wooden ledge in an evening garden with a lantern' ),
);
foreach ( $files as $key => list( $file, $alt ) ) {
	$title = "bin-shafi-client-$key";
	if ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'title' => $title, 'posts_per_page' => 1, 'fields' => 'ids' ) ) ) {
		echo "already $key\n";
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
	echo "uploaded $key #$aid\n";
}
