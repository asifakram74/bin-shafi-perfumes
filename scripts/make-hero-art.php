<?php
/**
 * Render the homepage hero bottle (transparent PNG, supersampled) and swap it into the Home page.
 * Run: wp eval-file scripts/make-hero-art.php
 * Placeholder art until professional product photography is supplied.
 */
require_once ABSPATH . 'wp-admin/includes/image.php';

$S  = 3;                       // supersample factor
$W  = 900 * $S; $H = 1200 * $S;
$im = imagecreatetruecolor( $W, $H );
imagealphablending( $im, false );
imagesavealpha( $im, true );
imagefill( $im, 0, 0, imagecolorallocatealpha( $im, 0, 0, 0, 127 ) );
imagealphablending( $im, true );

$cx = $W / 2;
$lerp = fn( $a, $b, $t ) => (int) round( $a + ( $b - $a ) * $t );
$col  = fn( $c, $alpha = 0 ) => imagecolorallocatealpha( $im, $c[0], $c[1], $c[2], $alpha );

// Body geometry.
$bx1 = $cx - 300 * $S; $bx2 = $cx + 300 * $S; $by1 = 470 * $S; $by2 = 1100 * $S; $r = 46 * $S;

// Glass body: horizontal amber gradient with darker edges.
for ( $x = $bx1; $x <= $bx2; $x++ ) {
	$t    = ( $x - $bx1 ) / ( $bx2 - $bx1 );
	$edge = pow( abs( $t - 0.42 ) / 0.58, 1.6 );
	$c    = array( $lerp( 214, 92, $edge ), $lerp( 140, 48, $edge ), $lerp( 62, 18, $edge ) );
	$top  = $by1; $bot = $by2;
	if ( $x < $bx1 + $r ) { $dx = $bx1 + $r - $x; $off = $r - sqrt( max( 0, $r * $r - $dx * $dx ) ); $top += $off; $bot -= $off; }
	if ( $x > $bx2 - $r ) { $dx = $x - ( $bx2 - $r ); $off = $r - sqrt( max( 0, $r * $r - $dx * $dx ) ); $top += $off; $bot -= $off; }
	imageline( $im, $x, (int) $top, $x, (int) $bot, $col( $c, 8 ) );
}
// Liquid line (slightly darker lower 85%).
imagefilledrectangle( $im, $bx1 + 6 * $S, (int) ( $by1 + 90 * $S ), $bx2 - 6 * $S, (int) ( $by1 + 92 * $S ), $col( array( 255, 220, 160 ), 70 ) );
// Highlights.
imagefilledrectangle( $im, $bx1 + 38 * $S, $by1 + 40 * $S, $bx1 + 62 * $S, $by2 - 40 * $S, $col( array( 255, 236, 200 ), 78 ) );
imagefilledrectangle( $im, $bx1 + 76 * $S, $by1 + 60 * $S, $bx1 + 84 * $S, $by2 - 60 * $S, $col( array( 255, 236, 200 ), 100 ) );
imagefilledrectangle( $im, $bx2 - 46 * $S, $by1 + 50 * $S, $bx2 - 40 * $S, $by2 - 50 * $S, $col( array( 255, 220, 170 ), 96 ) );
// Thick glass base.
imagefilledrectangle( $im, $bx1 + 20 * $S, $by2 - 46 * $S, $bx2 - 20 * $S, $by2 - 40 * $S, $col( array( 255, 226, 170 ), 88 ) );

// Neck.
imagefilledrectangle( $im, $cx - 62 * $S, 418 * $S, $cx + 62 * $S, $by1 + 4 * $S, $col( array( 150, 92, 38 ), 10 ) );
imagefilledrectangle( $im, $cx - 82 * $S, 400 * $S, $cx + 82 * $S, 424 * $S, $col( array( 196, 160, 98 ) ) );

// Gold cap: vertical-stripe gradient for a metallic look.
$cx1 = $cx - 150 * $S; $cx2 = $cx + 150 * $S; $cy1 = 150 * $S; $cy2 = 400 * $S;
for ( $x = $cx1; $x <= $cx2; $x++ ) {
	$t = ( $x - $cx1 ) / ( $cx2 - $cx1 );
	$k = 0.5 + 0.5 * sin( $t * M_PI * 2.2 - 0.6 );
	$c = array( $lerp( 120, 238, $k ), $lerp( 90, 206, $k ), $lerp( 44, 140, $k ) );
	imageline( $im, $x, $cy1, $x, $cy2, $col( $c ) );
}
imagefilledrectangle( $im, $cx1, $cy1, $cx2, $cy1 + 4 * $S, $col( array( 250, 228, 170 ) ) );

// Label.
$lx1 = $cx - 190 * $S; $lx2 = $cx + 190 * $S; $ly1 = 690 * $S; $ly2 = 900 * $S;
imagefilledrectangle( $im, $lx1, $ly1, $lx2, $ly2, $col( array( 16, 14, 12 ), 4 ) );
imagerectangle( $im, $lx1 + 12 * $S, $ly1 + 12 * $S, $lx2 - 12 * $S, $ly2 - 12 * $S, $col( array( 184, 149, 90 ) ) );
$f    = 'C:/Windows/Fonts/georgia.ttf';
$gold = $col( array( 216, 191, 143 ) );
$ctr  = function ( $txt, $size, $y ) use ( $im, $f, $cx, $gold ) {
	$b = imagettfbbox( $size, 0, $f, $txt );
	imagettftext( $im, $size, 0, (int) ( $cx - ( $b[2] - $b[0] ) / 2 ), $y, $gold, $f, $txt );
};
$ctr( 'B I N   S H A F I', 15 * $S, (int) ( $ly1 + 62 * $S ) );
$ctr( 'Royal Oud', 34 * $S, (int) ( $ly1 + 128 * $S ) );
$ctr( 'E X T R A I T   D E   P A R F U M', 9 * $S, (int) ( $ly1 + 170 * $S ) );

// Downsample for smooth edges.
$out = imagecreatetruecolor( 900, 1200 );
imagealphablending( $out, false );
imagesavealpha( $out, true );
imagecopyresampled( $out, $im, 0, 0, 0, 0, 900, 1200, $W, $H );

$upload = wp_upload_dir();
$file   = trailingslashit( $upload['path'] ) . 'bs-hero-bottle.png';
imagepng( $out, $file, 6 );
imagedestroy( $im );
imagedestroy( $out );

$existing = get_posts( array( 'post_type' => 'attachment', 'name' => 'bs-hero-bottle', 'post_status' => 'inherit', 'posts_per_page' => 1 ) );
if ( $existing ) {
	$aid = $existing[0]->ID;
	update_attached_file( $aid, $file );
} else {
	$aid = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => 'Royal Oud hero bottle', 'post_name' => 'bs-hero-bottle', 'post_status' => 'inherit' ), $file );
}
wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $file ) );
update_post_meta( $aid, '_wp_attachment_image_alt', 'Royal Oud extrait de parfum by Bin Shafi — amber glass bottle with gold cap' );
$url = wp_get_attachment_url( $aid );

// Swap into Home page hero image block.
$home = get_page_by_path( 'home' );
$c    = preg_replace_callback(
	'#(<!-- wp:divi/image )(\{.*?\})( --><!-- /wp:divi/image -->)#',
	function ( $m ) use ( $url ) {
		$a = json_decode( $m[2], true );
		if ( false === strpos( wp_json_encode( $a ), 'bs-hero-img' ) ) {
			return $m[0];
		}
		$a['image']['innerContent']['desktop']['value']['src'] = $url;
		$a['image']['innerContent']['desktop']['value']['alt'] = 'Royal Oud extrait de parfum by Bin Shafi — amber glass bottle with gold cap';
		return $m[1] . wp_json_encode( $a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . $m[3];
	},
	$home->post_content,
	1
);
wp_update_post( wp_slash( array( 'ID' => $home->ID, 'post_content' => $c ) ) );
WP_CLI::success( "Hero art: $url" );
