<?php
/**
 * Client prices (PKR), 2026-12-04.
 * 'sale'    = the price the client charges (client's list).
 * 'regular' = the "before discount" price shown crossed out (client's choice: -15% Noble Empire, Velora, Silver Edge; -20% Black Monarch, Zevaro, tester kit).
 * Run: wp eval-file tools/set-prices.php   (re-runnable)
 * Before each run the current values are saved to backups/prices-<timestamp>.json.
 */
$prices = array(
	//                       before   after       badge
	'noble-empire'  => array( '3499', '2999' ), // -14% (client wanted a round 3499, not 3529)
	'black-monarch' => array( '2999', '2399' ), // -20%
	'velora'        => array( '2599', '2199' ), // -15%
	'zevaro'        => array( '3099', '2499' ), // -19% (client wanted a round 3099, not 3124)
	'silver-edge'   => array( '3199', '2699' ), // -16% (client wanted a round 3199, not 3175)
	'discovery-set' => array( '1499', '1199' ), // -20%, 5 ml tester kit
);

$old = array();
foreach ( $prices as $slug => $pr ) {
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $post ) {
		WP_CLI::warning( "not found: $slug" );
		continue;
	}
	$p            = wc_get_product( $post->ID );
	$old[ $slug ] = array( 'regular' => $p->get_regular_price(), 'sale' => $p->get_sale_price() );
	$p->set_regular_price( $pr[0] );
	$p->set_sale_price( $pr[1] );
	$p->save();
	WP_CLI::log( sprintf( '%-14s regular %s  sale %s  (%d%% off)', $slug, $pr[0], $p->get_price(), round( ( 1 - $pr[1] / $pr[0] ) * 100 ) ) );
}
file_put_contents( dirname( __DIR__ ) . '/backups/prices-' . gmdate( 'Ymd-His' ) . '.json', wp_json_encode( $old, JSON_PRETTY_PRINT ) );
wc_delete_product_transients();
