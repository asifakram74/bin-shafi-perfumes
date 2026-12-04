<?php
/** One-off: repair the FAQs page's three text blocks whose JSON lost its \" escaping (page rendered empty). */
$p = get_page_by_path( 'faqs' );
file_put_contents( dirname( __DIR__ ) . '/backups/faqs-before-json-fix.html', $p->post_content );
$fixed = 0;
$c = preg_replace_callback( '#<!-- wp:divi/text \{"content":\{"innerContent":\{"desktop":\{"value":"(.*?)"\}\}\},"builderVersion":"([0-9.]+)"\} -->#s', function ( $m ) use ( &$fixed ) {
	$fixed++;
	$attrs = array( 'content' => array( 'innerContent' => array( 'desktop' => array( 'value' => $m[1] ) ) ), 'builderVersion' => $m[2] );
	return '<!-- wp:divi/text ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->';
}, $p->post_content );
preg_match_all( '#<!-- wp:divi/[a-z-]+ (\{.*?\}) (/)?-->#s', $c, $m );
$bad = count( array_filter( $m[1], function ( $j ) { return null === json_decode( $j ); } ) );
if ( $bad ) {
	WP_CLI::error( "Still $bad bad blocks; nothing saved." );
}
wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $c ) ) );
WP_CLI::success( "Repaired $fixed text blocks on FAQs (#{$p->ID})." );
