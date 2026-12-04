<?php
/**
 * Upload the transparent bottle cut-outs used by the green design (hero bottle, arch cards).
 * Run: wp eval-file scripts/upload-cutouts.php   (re-runnable, no duplicates)
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
$dir = dirname( __DIR__ ) . '/branding/web/cutouts/';
$map = array();
foreach ( array( 'zevaro', 'velora', 'silver-edge', 'black-monarch', 'noble-empire' ) as $slug ) {
	$name = 'bin-shafi-cutout-' . $slug;
	$have = get_posts( array( 'post_type' => 'attachment', 'name' => $name, 'post_status' => 'inherit', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( $have ) {
		$map[ $slug ] = $have[0];
		WP_CLI::log( "exists: $name #{$have[0]}" );
		continue;
	}
	$tmp = wp_tempnam( $name . '.webp' );
	copy( $dir . $name . '.webp', $tmp );
	$id = media_handle_sideload( array( 'name' => $name . '.webp', 'tmp_name' => $tmp ), 0, ucwords( str_replace( '-', ' ', $slug ) ) . ' bottle cut-out', array( 'post_name' => $name ) );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( $id->get_error_message() );
		continue;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', ucwords( str_replace( '-', ' ', $slug ) ) . ' eau de parfum by Bin Shafi Perfumes' );
	$map[ $slug ] = $id;
	WP_CLI::log( "uploaded: $name #$id" );
}
update_option( 'bs_cutouts', $map, false );
WP_CLI::success( 'Cut-outs: ' . wp_json_encode( $map ) );
