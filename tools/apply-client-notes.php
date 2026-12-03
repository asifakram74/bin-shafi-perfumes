<?php
/**
 * Applies the client's confirmed details: all five fragrances are 50 ml, with new families and notes.
 * Writes a backup of everything it changes to backups/before-50ml.json. Re-runnable.
 * Run: wp eval-file tools/apply-client-notes.php
 */
global $wpdb;
$data = json_decode( file_get_contents( dirname( __DIR__ ) . '/branding/web/notes.json' ), true );
$sku  = array( 'zevaro' => 'BS-ZEVARO-30', 'velora' => 'BS-VELORA-30', 'silver-edge' => 'BS-SILVEREDGE-30', 'black-monarch' => 'BS-BLACKMONARCH-30', 'noble-empire' => 'BS-NOBLEEMPIRE-30' ); // SKUs keep their old suffix: code looks products up by them.
$short = array(
	'zevaro'        => 'Bold fragrance. Lasting impression. Fresh, marine and woody: citrus and marine notes with rosemary and sea notes over musk and dry woods.',
	'velora'        => 'Fruity, floral and sweet: purple passion fruit and peony wrapped in vanilla orchid.',
	'silver-edge'   => 'Fresh, aromatic and woody: fresh sage and crisp geranium over sensual woods and tonka bean.',
	'black-monarch' => 'Warm, sweet and woody: green cardamom over a toffee accord and amber woods.',
	'noble-empire'  => 'The house signature. Amber, woody and spicy: bergamot, pink pepper and davana over oud and white amber, settling into leather, musk and vetiver.',
);

$backup = array();
$resize = function ( $text ) {
	$text = str_replace( '30 ml (1.0 FL.OZ.)', '50 ml (1.7 FL.OZ.)', $text );
	// Only "30 ml" written with a space: "30ml" appears in file names and media keys.
	return preg_replace_callback( '/\b30( |&nbsp;)(ml)\b/i', function ( $m ) { return '50' . $m[1] . $m[2]; }, $text );
};

/* 1. Products */
foreach ( $sku as $slug => $code ) {
	$pid = wc_get_product_id_by_sku( $code );
	if ( ! $pid ) {
		echo "SKU missing $code\n";
		continue;
	}
	$p = wc_get_product( $pid );
	$n = $data[ $slug ];
	$old = array( 'short' => $p->get_short_description(), 'desc' => $p->get_description(), 'cats' => wp_get_object_terms( $pid, 'product_cat', array( 'fields' => 'slugs' ) ), 'size' => $p->get_attribute( 'size' ) );
	foreach ( array( '_bs_family', '_bs_top_notes', '_bs_heart_notes', '_bs_base_notes', '_yoast_wpseo_metadesc', '_yoast_wpseo_title' ) as $k ) {
		$old[ $k ] = get_post_meta( $pid, $k, true );
	}
	$backup['products'][ $pid ] = $old;

	$desc = str_replace( $p->get_short_description(), $short[ $slug ], $p->get_description() );
	$notes_html = '<h3>Fragrance Notes</h3><p><strong>Top:</strong> ' . $n['top'] . '<br><strong>Heart:</strong> ' . $n['heart'] . '<br><strong>Base:</strong> ' . $n['base'] . '</p>';
	$desc = preg_replace( '#<h3>Fragrance Notes</h3><p>.*?</p>#s', $notes_html, $desc, 1 );

	$p->set_short_description( $short[ $slug ] );
	$p->set_description( $resize( $desc ) );
	$attrs = $p->get_attributes();
	if ( isset( $attrs['pa_size'] ) ) {
		$term = term_exists( '50 ml', 'pa_size' ) ?: wp_insert_term( '50 ml', 'pa_size' );
		$a    = clone $attrs['pa_size'];
		$a->set_options( array( (int) $term['term_id'] ) );
		$attrs['pa_size'] = $a;
		$p->set_attributes( $attrs );
	}
	$p->save();
	update_post_meta( $pid, '_bs_family', $n['family'] );
	update_post_meta( $pid, '_bs_top_notes', $n['top'] );
	update_post_meta( $pid, '_bs_heart_notes', $n['heart'] );
	update_post_meta( $pid, '_bs_base_notes', $n['base'] );
	update_post_meta( $pid, '_yoast_wpseo_metadesc', "{$n['name']} by Bin Shafi, 50 ml eau de parfum. " . $short[ $slug ] );
	if ( 'black-monarch' === $slug ) { // no oud in the confirmed notes
		wp_remove_object_terms( $pid, 'oud', 'product_cat' );
		wp_add_object_terms( $pid, 'woody', 'product_cat' );
		update_post_meta( $pid, '_yoast_wpseo_title', str_replace( 'Oud Perfume', 'Woody Perfume', $old['_yoast_wpseo_title'] ) );
	}
	echo "{$n['name']} updated\n";
}

/* 2. Page text */
$swap = array(
	'Home'     => array(
		'A confident woody-amber signature with a spiced, magnetic trail.' => 'Fresh, marine and woody: citrus and marine notes with rosemary and sea notes over musk and dry woods.',
		'confident woody-amber' => 'fresh marine-woody',
		'Bergamot, Black Pepper' => $data['zevaro']['top'],
		'Lavender, Cedarwood'    => $data['zevaro']['heart'],
		'Amber, Vetiver, Musk'   => $data['zevaro']['base'],
	),
	'About Us' => array(
		'from the bold woody warmth of Zevaro to the soft floral grace of Velora, the clean edge of Silver Edge and the regal oud of Black Monarch and Noble Empire' => 'from the fresh marine woods of Zevaro to the fruity floral sweetness of Velora, the fresh sage of Silver Edge, the warm toffee sweetness of Black Monarch and the spiced oud of Noble Empire',
	),
);
$rows = $wpdb->get_results( "SELECT ID, post_title, post_type, post_content, post_excerpt FROM {$wpdb->posts} WHERE (post_type IN ('page','product') AND post_status IN ('publish','draft')) OR post_type='attachment'" );
foreach ( $rows as $r ) {
	$content = $r->post_content;
	if ( 'page' === $r->post_type && isset( $swap[ $r->post_title ] ) ) {
		$content = strtr( $content, $swap[ $r->post_title ] );
	}
	$content = $resize( $content );
	$excerpt = $resize( $r->post_excerpt );
	if ( $content === $r->post_content && $excerpt === $r->post_excerpt ) {
		continue;
	}
	$backup['posts'][ $r->ID ] = array( 'content' => $r->post_content, 'excerpt' => $r->post_excerpt );
	$wpdb->update( $wpdb->posts, array( 'post_content' => $content, 'post_excerpt' => $excerpt ), array( 'ID' => $r->ID ) );
	clean_post_cache( $r->ID );
	echo "text updated: {$r->ID} {$r->post_type}\n";
}

/* 3. Alt text, SEO descriptions, footer widgets */
foreach ( $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key IN ('_wp_attachment_image_alt','_yoast_wpseo_metadesc')" ) as $m ) {
	$new = $resize( $m->meta_value );
	if ( $new !== $m->meta_value ) {
		$backup['meta'][] = (array) $m;
		update_post_meta( $m->post_id, $m->meta_key, wp_slash( $new ) );
	}
}
$widgets = get_option( 'widget_text' );
$new     = map_deep( $widgets, function ( $v ) use ( $resize ) { return is_string( $v ) ? $resize( $v ) : $v; } );
if ( $new !== $widgets ) {
	$backup['widget_text'] = $widgets;
	update_option( 'widget_text', $new );
	echo "footer widget updated\n";
}

$file = dirname( __DIR__ ) . '/backups/before-50ml.json';
if ( ! empty( $backup['posts'] ) && ! file_exists( $file ) ) {
	file_put_contents( $file, wp_json_encode( $backup, JSON_PRETTY_PRINT ) );
	echo "backup written\n";
}
wp_cache_flush();
