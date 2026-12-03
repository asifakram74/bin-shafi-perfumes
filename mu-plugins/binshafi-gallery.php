<?php
/**
 * Plugin Name: Bin Shafi Product Gallery
 * Description: Large, uncropped product gallery images.
 */
defined( 'ABSPATH' ) || exit;
add_filter( 'woocommerce_gallery_image_size', function () { return 'full'; } );
add_filter( 'woocommerce_gallery_thumbnail_size', function () { return 'woocommerce_thumbnail'; } );

// Product cards: use the uncropped "large" size (the default thumbnail is a square crop).
add_filter( 'single_product_archive_thumbnail_size', function () { return 'large'; } );
add_filter( 'woocommerce_get_image_size_thumbnail', function ( $size ) {
	$size['crop'] = 0;
	return $size;
} );
