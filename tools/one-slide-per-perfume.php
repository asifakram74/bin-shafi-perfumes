<?php
/**
 * Removes the second Velora slide (and 6th dot) from the live home hero: one picture per perfume. Re-runnable.
 * Run: wp eval-file tools/one-slide-per-perfume.php
 */
$id   = (int) get_option( 'page_on_front' );
$orig = get_post( $id )->post_content;
$esc  = function ( $html ) {
	return substr( wp_json_encode( $html, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ), 1, -1 );
};
$start = $esc( '<a class="bs-slide" style="--i:5"' );
$dot   = $esc( '<button type="button" aria-label="Show fragrance 6"></button>' );
$from  = strpos( $orig, $start );
if ( false === $from ) {
	echo "already\n";
	return;
}
$end = strpos( $orig, '</a>', $from );
if ( 1 !== substr_count( $orig, $start ) || false === $end || false === strpos( substr( $orig, $from, $end - $from ), 'Shop Velora' ) || 1 !== substr_count( $orig, $dot ) ) {
	echo "unexpected slider markup, nothing changed\n";
	return;
}
$c = substr( $orig, 0, $from ) . substr( $orig, $end + 4 );
$c = str_replace( $dot, '', $c );
if ( false === file_put_contents( dirname( __DIR__ ) . '/backups/home-before-one-slide-each.html', $orig ) ) {
	echo "backup failed\n";
	return;
}
wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $c ) ) );
echo "removed\n";
