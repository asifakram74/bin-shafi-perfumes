<?php
/**
 * Adds the Noble Empire slide to the live home page hero without rebuilding the page. Re-runnable.
 * Run: wp eval-file tools/add-noble-slide.php
 */
$id = (int) get_option( 'page_on_front' );
$c  = get_post( $id )->post_content;
if ( false !== strpos( $c, 'aria-label=\"Shop Noble Empire\"' ) ) {
	echo "already\n";
	return;
}
$att = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'title' => 'bin-shafi-client-noble-empire-candle', 'posts_per_page' => 1, 'fields' => 'ids' ) );
$pid = wc_get_product_id_by_sku( 'BS-NOBLEEMPIRE-30' );
if ( ! $att || ! $pid ) {
	echo "image or product missing\n";
	return;
}
$esc   = function ( $html ) {
	return substr( wp_json_encode( $html, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ), 1, -1 );
};
$slide = sprintf(
	'<a class="bs-slide" style="--i:4" href="%s" aria-label="Shop Noble Empire"><img src="%s" alt="Noble Empire eau de parfum by Bin Shafi" width="928" height="1152" loading="lazy"><span class="bs-slide-card"><b>Noble Empire</b><small>Eau de Parfum &middot; 30 ml</small><i class="bs-slide-cta">Shop Noble Empire</i></span></a>',
	esc_url( get_permalink( $pid ) ),
	esc_url( wp_get_attachment_image_url( $att[0], 'large' ) )
);
// Noble Empire goes 5th; the second Velora slide moves to 6th, and a 6th dot is added.
$old_last = $esc( '<a class="bs-slide" style="--i:4"' );
$old_dot  = $esc( 'aria-label="Show fragrance 5"></button>' );
foreach ( array( $old_last, $old_dot ) as $anchor ) {
	if ( 1 !== substr_count( $c, $anchor ) ) {
		echo 'anchor count ' . substr_count( $c, $anchor ) . ": $anchor\n";
		return;
	}
}
$c = str_replace( $old_last, $esc( $slide . '<a class="bs-slide" style="--i:5"' ), $c );
$c = str_replace( $old_dot, $old_dot . $esc( '<button type="button" aria-label="Show fragrance 6"></button>' ), $c );

$backup = dirname( __DIR__ ) . '/backups/home-before-noble-slide.html';
if ( ! file_exists( $backup ) && false === file_put_contents( $backup, get_post( $id )->post_content ) ) {
	echo "backup failed\n";
	return;
}
wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $c ) ) );
echo "added\n";
