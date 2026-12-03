<?php
/**
 * Plugin Name: Bin Shafi SEO extras
 * Description: Works with Yoast SEO (free): robots.txt rules, noindex for utility pages, FAQ + brand + organisation schema, Pakistan locale.
 */
defined( 'ABSPATH' ) || exit;

/** robots.txt (virtual, served at the site root). Keeps carts, checkout, account and filter URLs out of search. */
add_filter( 'robots_txt', function ( $output ) {
	$rules  = "User-agent: *\n";
	$rules .= "Disallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n";
	$rules .= "Disallow: /cart/\nDisallow: /checkout/\nDisallow: /my-account/\nDisallow: /wishlist/\n";
	$rules .= "Disallow: /*?add-to-cart=\nDisallow: /*?orderby=\nDisallow: /*?min_price=\nDisallow: /*?max_price=\nDisallow: /*?filter_\nDisallow: /*?s=\nDisallow: /?s=\n\n";
	$rules .= "Sitemap: " . home_url( '/sitemap_index.xml' ) . "\n";
	return $rules;
}, 99 );

/** Utility pages are useful to people but not to search results. */
add_filter( 'wpseo_robots', function ( $robots ) {
	if ( is_page( array( 'wishlist', 'checkout', 'cart', 'my-account' ) ) || is_search() || is_404() || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) ) {
		return 'noindex, follow';
	}
	if ( is_shop() || is_product_category() ) {
		// Sorted / filtered / paginated variants should not compete with the main listing.
		if ( isset( $_GET['orderby'] ) || isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) || get_query_var( 'paged' ) > 1 ) {
			return 'noindex, follow';
		}
	}
	return $robots;
} );

/** Locale: Pakistan English. */
add_filter( 'wpseo_locale', function () { return 'en_PK'; } );
add_filter( 'wpseo_og_locale', function () { return 'en_PK'; } );
add_filter( 'wpseo_opengraph_locale', function () { return 'en_PK'; } );
add_filter( 'language_attributes', function ( $out ) { return preg_replace( '/lang="[^"]*"/', 'lang="en-PK"', $out ); } );

/** Brand on every Product schema block (Woo outputs the rest: price, availability, SKU). */
add_filter( 'woocommerce_structured_data_product', function ( $markup, $product ) {
	$markup['brand'] = array( '@type' => 'Brand', 'name' => 'Bin Shafi Perfumes' );
	if ( empty( $markup['itemCondition'] ) && isset( $markup['offers'][0] ) ) {
		$markup['offers'][0]['itemCondition'] = 'https://schema.org/NewCondition';
	}
	return $markup;
}, 20, 2 );

/** Organisation: contact point, country served and social profiles from Bin Shafi Settings. */
add_filter( 'wpseo_schema_organization', function ( $data ) {
	$o     = (array) get_option( 'bs_settings', array() );
	$phone = preg_replace( '/\D/', '', $o['whatsapp'] ?? '' );
	if ( $phone ) {
		$data['contactPoint'] = array( array(
			'@type'             => 'ContactPoint',
			'telephone'         => '+' . $phone,
			'contactType'       => 'customer service',
			'areaServed'        => 'PK',
			'availableLanguage' => array( 'English', 'Urdu' ),
		) );
	}
	$same = array_values( array_filter( array_map( function ( $k ) use ( $o ) {
		return ! empty( $o[ $k ] ) && 0 === strpos( $o[ $k ], 'http' ) ? esc_url_raw( $o[ $k ] ) : '';
	}, array( 'instagram', 'facebook', 'tiktok', 'youtube' ) ) ) );
	if ( $same ) {
		$data['sameAs'] = $same;
	}
	$data['areaServed'] = 'PK';
	return $data;
} );

/** FAQPage schema from the <details class="bs-faq-item"> blocks on the FAQs page. */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'page' ) ) {
		return;
	}
	$c = get_post_field( 'post_content', get_the_ID() );
	if ( false === strpos( $c, 'bs-faq-item' ) || ! preg_match_all( '#<summary>(.*?)</summary>\s*<p>(.*?)</p>#s', $c, $m, PREG_SET_ORDER ) ) {
		return;
	}
	$items = array();
	foreach ( $m as $q ) {
		$items[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $q[1] ),
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $q[2] ) ),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
}, 30 );

/** Old combined policy page now lives at two clearer URLs. */
add_action( 'template_redirect', function () {
	$path = trim( wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	if ( 'shipping-returns' === basename( $path ) ) {
		wp_safe_redirect( home_url( '/shipping-delivery/' ), 301 );
		exit;
	}
}, 0 );

/** The Collections page was retired: Shop is the single browsing page. */
add_action( 'template_redirect', function () {
	$path = trim( wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	if ( 'collections' === basename( $path ) ) {
		wp_safe_redirect( wc_get_page_permalink( 'shop' ), 301 );
		exit;
	}
}, 0 );
