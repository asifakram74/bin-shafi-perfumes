<?php
/**
 * Takes the box-and-bottle pictures with "30 ml" printed on the box out of the product galleries.
 * Media files are kept. Previous galleries are saved in backups/galleries-before-30ml-removal.json. Re-runnable.
 * Run: wp eval-file tools/remove-30ml-box-shots.php
 */
$map    = array( 'zevaro' => 'BS-ZEVARO-30', 'velora' => 'BS-VELORA-30', 'silver-edge' => 'BS-SILVEREDGE-30', 'black-monarch' => 'BS-BLACKMONARCH-30', 'noble-empire' => 'BS-NOBLEEMPIRE-30' );
$backup = array();
$plan   = array();
foreach ( $map as $slug => $sku ) {
	$p = wc_get_product( wc_get_product_id_by_sku( $sku ) );
	if ( ! $p ) {
		echo "SKU missing $sku\n";
		continue;
	}
	// Match on file name: these four variants per perfume show the printed size.
	$bad  = '/^bin-shafi-' . preg_quote( $slug, '/' ) . '-(render-1|render-2|30ml|30ml-scene)(-\d+)?\.jpg$/';
	$old  = $p->get_gallery_image_ids();
	$keep = array_values( array_filter( $old, function ( $id ) use ( $bad ) { return ! preg_match( $bad, basename( (string) get_attached_file( $id ) ) ); } ) );
	if ( preg_match( $bad, basename( (string) get_attached_file( $p->get_image_id() ) ) ) ) {
		echo "WARNING $slug: main image prints 30 ml, left as is\n";
	}
	if ( count( $keep ) === count( $old ) ) {
		echo "$slug: nothing to remove\n";
		continue;
	}
	$backup[ $p->get_id() ] = $old;
	$plan[]                 = array( $p, $keep, $slug, count( $old ) - count( $keep ) );
}
if ( $plan ) {
	$file = dirname( __DIR__ ) . '/backups/galleries-before-30ml-removal.json';
	if ( ! file_exists( $file ) && false === file_put_contents( $file, wp_json_encode( $backup ) ) ) {
		WP_CLI::error( 'backup failed, nothing changed' );
	}
	foreach ( $plan as list( $p, $keep, $slug, $n ) ) {
		$p->set_gallery_image_ids( $keep );
		$p->save();
		echo "$slug: removed $n, " . count( $keep ) . " left in gallery\n";
	}
}
