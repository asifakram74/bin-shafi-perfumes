<?php
/**
 * SEO setup for Bin Shafi Perfumes (Yoast SEO + WooCommerce).
 * Run: wp eval-file scripts/seo-setup.php   (re-runnable)
 */

$assets = get_option( 'bs_brand_assets', array() );
$logo_id = attachment_url_to_postid( $assets['stack'] ?? '' );
$og_id   = attachment_url_to_postid( $assets['hero'] ?? '' );

/* ---- Yoast: site representation, titles, breadcrumbs ---- */
$t = get_option( 'wpseo_titles', array() );
$t = array_merge( $t, array(
	'separator'                  => 'sc-pipe',
	'company_or_person'          => 'company',
	'company_name'               => 'Bin Shafi Perfumes',
	'company_alternate_name'     => 'Bin Shafi',
	'company_logo'               => $assets['stack'] ?? '',
	'company_logo_id'            => $logo_id,
	'website_name'               => 'Bin Shafi Perfumes',
	'alternate_website_name'     => 'Bin Shafi',
	'breadcrumbs-enable'         => true,
	'breadcrumbs-home'           => 'Home',
	'breadcrumbs-sep'            => '›',
	'title-product'              => '%%title%% %%sep%% Luxury Perfume %%sep%% %%sitename%%',
	'metadesc-product'           => '%%excerpt%%',
	'title-tax-product_cat'      => '%%term_title%% Perfumes %%sep%% %%sitename%%',
	'metadesc-tax-product_cat'   => '%%term_description%%',
	'noindex-tax-product_tag'    => true,
	'noindex-author-wpseo'       => true,
	'disable-author'             => true,
	'disable-date'               => true,
	'disable-attachment'         => true,
) );
update_option( 'wpseo_titles', $t );

$social = get_option( 'wpseo_social', array() );
$social = array_merge( $social, array(
	'opengraph'            => true,
	'og_default_image'     => $assets['hero'] ?? '',
	'og_default_image_id'  => $og_id,
	'twitter'              => true,
	'twitter_card_type'    => 'summary_large_image',
) );
update_option( 'wpseo_social', $social );

$wpseo = get_option( 'wpseo', array() );
$wpseo['enable_xml_sitemap'] = true;
update_option( 'wpseo', $wpseo );

/* ---- Products: SEO title, meta description, focus keyphrase, image alt ---- */
foreach ( wc_get_products( array( 'limit' => -1, 'status' => 'publish' ) ) as $p ) {
	$id    = $p->get_id();
	$name  = $p->get_name();
	$type  = $p->get_attribute( 'pa_fragrance-type' ) ?: 'Eau de Parfum';
	$cats  = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'names' ) );
	$fam   = $cats ? $cats[0] : 'Luxury';
	$short = wp_strip_all_tags( $p->get_short_description() );
	$desc  = sprintf( '%s by Bin Shafi — %s %s. %s', $name, strtolower( $fam ), strtolower( $type ), $short );
	if ( mb_strlen( $desc ) > 155 ) {
		$desc = rtrim( mb_substr( $desc, 0, 152 ), " ,.;—-" ) . '…';
	}
	update_post_meta( $id, '_yoast_wpseo_title', sprintf( '%s %s %%%%sep%%%% %s Perfume %%%%sep%%%% %%%%sitename%%%%', $name, $type, $fam ) );
	update_post_meta( $id, '_yoast_wpseo_metadesc', $desc );
	update_post_meta( $id, '_yoast_wpseo_focuskw', $name . ' perfume' );
	$img = $p->get_image_id();
	if ( $img ) {
		update_post_meta( $img, '_wp_attachment_image_alt', sprintf( '%s %s 50 ml bottle by Bin Shafi Perfumes', $name, $type ) );
	}
}

/* ---- Product categories: meta descriptions (Yoast term meta) ---- */
$tax_meta = get_option( 'wpseo_taxonomy_meta', array() );
foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $term ) {
	if ( 'uncategorized' === $term->slug ) {
		continue;
	}
	$tax_meta['product_cat'][ $term->term_id ] = array_merge(
		$tax_meta['product_cat'][ $term->term_id ] ?? array(),
		array(
			'wpseo_title'    => $term->name . ' Perfumes for Men & Women %%sep%% %%sitename%%',
			'wpseo_desc'     => wp_strip_all_tags( $term->description ) . ' Shop ' . strtolower( $term->name ) . ' fragrances by Bin Shafi, crafted in the UAE.',
			'wpseo_focuskw'  => strtolower( $term->name ) . ' perfume',
		)
	);
}
update_option( 'wpseo_taxonomy_meta', $tax_meta );

/* ---- Hide the empty "Other" category from indexing ---- */
$other = get_term_by( 'slug', 'uncategorized', 'product_cat' );
if ( $other ) {
	$tax_meta['product_cat'][ $other->term_id ]['wpseo_noindex'] = 'noindex';
	update_option( 'wpseo_taxonomy_meta', $tax_meta );
}

WP_CLI::success( 'SEO configured.' );
