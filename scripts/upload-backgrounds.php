<?php
/**
 * Adds the alternative-background images (branding/web/backgrounds-web) to each product's gallery.
 * Idempotent: an image already uploaded for a product (matched by file title) is not added twice.
 * Run: wp eval-file scripts/upload-backgrounds.php
 */
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$root = dirname( __DIR__ ) . '/branding/web/backgrounds-web';
$map  = array(
	'zevaro'        => array( 'BS-ZEVARO-30', 'Zevaro' ),
	'velora'        => array( 'BS-VELORA-30', 'Velora' ),
	'silver-edge'   => array( 'BS-SILVEREDGE-30', 'Silver Edge' ),
	'black-monarch' => array( 'BS-BLACKMONARCH-30', 'Black Monarch' ),
	'noble-empire'  => array( 'BS-NOBLEEMPIRE-30', 'Noble Empire' ),
);
$labels = array(
	'ivory-studio' => 'on ivory studio background', 'pure-white' => 'on white background', 'black-marble' => 'on black marble background',
	'charcoal-spot' => 'on charcoal spotlight background', 'gold-glow' => 'on gold glow background', 'blush-rose' => 'on blush rose background',
	'midnight-emerald' => 'on midnight emerald background', 'sand-dune' => 'on sand dune background',
	'notes-card' => 'fragrance notes: top, heart and base',
);
foreach ( $map as $slug => $info ) {
	$pid = wc_get_product_id_by_sku( $info[0] );
	if ( ! $pid ) {
		echo "SKU not found: {$info[0]}\n";
		continue;
	}
	$product = wc_get_product( $pid );
	$gallery = $product->get_gallery_image_ids();
	foreach ( $labels as $key => $label ) {
		$file  = "$root/$slug/$slug-$key.jpg";
		$title = "$slug-$key";
		if ( ! file_exists( $file ) ) {
			continue;
		}
		$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'title' => $title, 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( $existing ) {
			$aid = $existing[0];
		} else {
			$tmp = wp_tempnam( $file );
			copy( $file, $tmp );
			$aid = media_handle_sideload( array( 'name' => "bin-shafi-$slug-$key.jpg", 'tmp_name' => $tmp ), $pid, $title );
			if ( is_wp_error( $aid ) ) {
				echo "FAIL $title: " . $aid->get_error_message() . "\n";
				continue;
			}
			update_post_meta( $aid, '_wp_attachment_image_alt', "{$info[1]} Eau de Parfum 50 ml by Bin Shafi Perfumes $label" );
			echo "uploaded $title\n";
		}
		if ( ! in_array( $aid, $gallery, true ) ) {
			$gallery[] = $aid;
		}
	}
	$product->set_gallery_image_ids( $gallery );
	$product->save();
	echo "{$info[1]}: gallery now " . count( $gallery ) . " images\n";
}
