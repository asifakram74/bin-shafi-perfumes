<?php
/**
 * One-off (re-runnable): the client's Discovery Set tester-box photo (open box with 5 testers + closed crest box on satin).
 * - uploads branding/web/client/discovery-set-satin.jpg as media "bin-shafi-discovery-set-satin"
 * - makes it the Discovery Set product's main image (old main image moves to the front of the gallery)
 * - swaps the old studio photo for it on the Home and About pages (backups in backups/).
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
$root = dirname( __DIR__ );
$name = 'bin-shafi-discovery-set-satin';
$have = get_posts( array( 'post_type' => 'attachment', 'name' => $name, 'post_status' => 'inherit', 'posts_per_page' => 1, 'fields' => 'ids' ) );
if ( $have ) {
	$id = $have[0];
} else {
	$tmp = wp_tempnam( $name . '.jpg' );
	copy( $root . '/branding/web/client/discovery-set-satin.jpg', $tmp );
	$id = media_handle_sideload( array( 'name' => $name . '.jpg', 'tmp_name' => $tmp ), 0, 'Bin Shafi Discovery Set tester box', array( 'post_name' => $name ) );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', 'Bin Shafi Perfumes Discovery Set: five testers in the black gift box with the gold crest' );
}
WP_CLI::log( "media #$id" );

$p = wc_get_product( get_page_by_path( 'discovery-set', OBJECT, 'product' )->ID );
$old = (int) $p->get_image_id();
if ( $old !== (int) $id ) {
	$gallery = array_values( array_diff( $p->get_gallery_image_ids(), array( $id, $old ) ) );
	if ( $old ) {
		array_unshift( $gallery, $old );
	}
	$p->set_image_id( $id );
	$p->set_gallery_image_ids( $gallery );
	$p->save();
	WP_CLI::log( 'product: main image set, gallery ' . implode( ',', $gallery ) );
}

$new = wp_get_attachment_image_url( $id, 'large' );
foreach ( array( (int) get_option( 'page_on_front' ), get_page_by_path( 'about-us' ) ? get_page_by_path( 'about-us' )->ID : 0 ) as $pid ) {
	if ( ! $pid ) {
		continue;
	}
	$c = get_post( $pid )->post_content;
	$c2 = preg_replace( '#https?://[A-Za-z0-9:/._-]*discovery-set-studio[A-Za-z0-9._-]*[.](jpg|jpeg|webp|png)#i', $new, $c, -1, $n );
	if ( $n ) {
		file_put_contents( $root . "/backups/page-$pid-before-discovery-satin.html", $c );
		wp_update_post( wp_slash( array( 'ID' => $pid, 'post_content' => $c2 ) ) );
	}
	WP_CLI::log( "page #$pid: $n image(s) swapped" );
}
WP_CLI::success( 'Done' );
