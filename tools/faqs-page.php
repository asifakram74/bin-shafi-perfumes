<?php
/**
 * FAQs page (#171): keep the page header section, show [bs_faq_page] in the second section,
 * drop the third section (the "Scent Concierge" whose button had no script behind it).
 * Backup of the previous content: backups/page-171-faqs-before-rebuild.html
 * Run: wp eval-file tools/faqs-page.php
 */
$page = get_page_by_path( 'faqs' );
$c    = $page->post_content;
preg_match_all( '#<!-- wp:divi/section .*?<!-- /wp:divi/section -->#s', $c, $m );
if ( count( $m[0] ) < 2 ) {
	WP_CLI::error( 'unexpected layout' );
}
$list = preg_replace( '#(<!-- wp:divi/text \{"content":\{"innerContent":\{"desktop":\{"value":")(.*?)("\}\}\},"builderVersion)#s', '${1}[bs_faq_page]${3}', $m[0][1], 1, $n );
if ( 1 !== $n ) {
	WP_CLI::error( 'text module not found' );
}
$new = '<!-- wp:divi/placeholder -->' . $m[0][0] . $list . '<!-- /wp:divi/placeholder -->';
wp_update_post( array( 'ID' => $page->ID, 'post_content' => wp_slash( $new ) ) );
WP_CLI::success( 'FAQs page updated, ' . strlen( $new ) . ' bytes' );
