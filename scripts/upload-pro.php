<?php
/**
 * Uploads the premium scene images (branding/web/pro) and wires them into the store. Re-runnable.
 *  - media: bin-shafi-<slug>-pro-1..3 (alt text set)
 *  - product gallery order: pro-1, notes card, pro-2, pro-3, then the original photos
 *  - removes the earlier flat-background gallery images (<slug>-ivory-studio, -pure-white, ... uploaded by upload-backgrounds.php)
 *  - home page: hero slides use pro-1 instead of the lineup portrait crops
 * Run: wp eval-file scripts/upload-pro.php   (after python -I scripts/scenes_pro.py)
 */
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$root  = dirname( __DIR__ ) . '/branding/web/pro';
$plan  = array(
	'zevaro'        => array( 'BS-ZEVARO-30', 'Zevaro', array( 'podium-noir', 'arch-sunlit', 'spotlight-gloss' ) ),
	'velora'        => array( 'BS-VELORA-30', 'Velora', array( 'arch-sunlit', 'satin-drape', 'podium-noir' ) ),
	'silver-edge'   => array( 'BS-SILVEREDGE-30', 'Silver Edge', array( 'spotlight-gloss', 'satin-drape', 'arch-sunlit' ) ),
	'black-monarch' => array( 'BS-BLACKMONARCH-30', 'Black Monarch', array( 'podium-noir', 'gold-bokeh', 'spotlight-gloss' ) ),
	'noble-empire'  => array( 'BS-NOBLEEMPIRE-30', 'Noble Empire', array( 'satin-drape', 'podium-noir', 'gold-bokeh' ) ),
);
$flat = array( 'ivory-studio', 'pure-white', 'black-marble', 'charcoal-spot', 'gold-glow', 'blush-rose', 'midnight-emerald', 'sand-dune' );
$find = function ( $title ) {
	$x = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'title' => $title, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	return $x ? $x[0] : 0;
};
$hero = array();
foreach ( $plan as $slug => list( $sku, $name, $scenes ) ) {
	$pid = wc_get_product_id_by_sku( $sku );
	if ( ! $pid ) {
		echo "SKU missing $sku\n";
		continue;
	}
	$pro = array();
	foreach ( $scenes as $i => $scene ) {
		$title = "bin-shafi-$slug-pro-" . ( $i + 1 );
		$aid   = $find( $title );
		if ( ! $aid ) {
			$src = "$root/$slug/$slug-$scene.jpg";
			$tmp = wp_tempnam( $src );
			copy( $src, $tmp );
			$aid = media_handle_sideload( array( 'name' => "$title.jpg", 'tmp_name' => $tmp ), $pid, $title );
			if ( is_wp_error( $aid ) ) {
				echo "FAIL $title " . $aid->get_error_message() . "\n";
				continue;
			}
			update_post_meta( $aid, '_wp_attachment_image_alt', "$name Eau de Parfum 50 ml by Bin Shafi Perfumes, luxury studio shot" );
			echo "uploaded $title\n";
		}
		$pro[] = $aid;
	}
	$product = wc_get_product( $pid );
	$old     = $product->get_gallery_image_ids();
	$notes   = $find( "$slug-notes-card" );
	$drop    = array();
	foreach ( $flat as $f ) {
		if ( $x = $find( "$slug-$f" ) ) {
			$drop[] = $x;
		}
	}
	$keep    = array_values( array_diff( $old, $drop, $pro, array( $notes ) ) );
	$new     = array_values( array_filter( array_merge( array( $pro[0] ?? 0, $notes, $pro[1] ?? 0, $pro[2] ?? 0 ), $keep ) ) );
	$product->set_gallery_image_ids( $new );
	$product->save();
	foreach ( $drop as $d ) {
		wp_delete_attachment( $d, true );
	}
	$hero[ $slug ] = $pro[0] ?? 0;
	echo "$name gallery: " . count( $new ) . " images, removed " . count( $drop ) . " flat backgrounds\n";
}

// Home page hero slides: swap the lineup portrait crops for the premium scenes.
$home = get_page_by_path( 'home' );
if ( $home ) {
	$c = $home->post_content;
	foreach ( $hero as $slug => $aid ) {
		if ( ! $aid ) {
			continue;
		}
		$url = wp_get_attachment_image_url( $aid, 'large' );
		$c   = preg_replace( '#(<img src=")[^"]*bin-shafi-' . preg_quote( $slug, '#' ) . '-30ml-portrait[^"]*(")#', '${1}' . $url . '${2}', $c, -1, $n );
		echo "home hero $slug: $n replaced\n";
	}
	wp_update_post( array( 'ID' => $home->ID, 'post_content' => wp_slash( $c ) ) );
}
