<?php
/**
 * Plugin Name: Bin Shafi — MCP Content Abilities
 * Description: Exposes page/post/media/site-setting management as Abilities so AI agents can manage content through the MCP Adapter. Every ability checks WordPress capabilities of the acting user.
 * Version: 0.1.0
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_abilities_api_categories_init', function () {
	if ( function_exists( 'wp_register_ability_category' ) ) {
		wp_register_ability_category( 'binshafi-content', array(
			'label'       => 'Site Content',
			'description' => 'Pages, posts, media and site settings for Bin Shafi Perfumes.',
		) );
	}
} );

add_action( 'wp_abilities_api_init', function () {
	if ( ! function_exists( 'wp_register_ability' ) ) {
		return;
	}

	$public = array( 'mcp' => array( 'public' => true ) );

	$post_out = function ( WP_Post $p ) {
		return array(
			'id'       => $p->ID,
			'type'     => $p->post_type,
			'title'    => get_the_title( $p ),
			'slug'     => $p->post_name,
			'status'   => $p->post_status,
			'link'     => get_permalink( $p ),
			'modified' => $p->post_modified_gmt,
			'parent'   => $p->post_parent,
			'template' => get_page_template_slug( $p ),
		);
	};

	/* ---- List content ---- */
	wp_register_ability( 'binshafi/list-content', array(
		'label'               => 'List pages or posts',
		'description'         => 'List pages, posts (or another public post type) with optional search and status filter.',
		'category'            => 'binshafi-content',
		'input_schema'        => array(
			'type'       => 'object',
			'properties' => array(
				'post_type' => array( 'type' => 'string', 'default' => 'page' ),
				'status'    => array( 'type' => 'string', 'default' => 'any' ),
				'search'    => array( 'type' => 'string' ),
				'per_page'  => array( 'type' => 'integer', 'default' => 50, 'maximum' => 100 ),
			),
		),
		'output_schema'       => array( 'type' => 'array' ),
		'permission_callback' => fn() => current_user_can( 'edit_pages' ),
		'execute_callback'    => function ( $in ) use ( $post_out ) {
			$q = get_posts( array(
				'post_type'      => sanitize_key( $in['post_type'] ?? 'page' ),
				'post_status'    => sanitize_key( $in['status'] ?? 'any' ),
				's'              => $in['search'] ?? '',
				'posts_per_page' => min( 100, (int) ( $in['per_page'] ?? 50 ) ),
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
			) );
			return array_map( $post_out, $q );
		},
		'meta'                => $public + array( 'annotations' => array( 'readonly' => true ) ),
	) );

	/* ---- Get content ---- */
	wp_register_ability( 'binshafi/get-content', array(
		'label'               => 'Get a page or post',
		'description'         => 'Return a page/post including raw content (Divi shortcodes or blocks), excerpt and SEO meta.',
		'category'            => 'binshafi-content',
		'input_schema'        => array(
			'type'       => 'object',
			'required'   => array( 'id' ),
			'properties' => array( 'id' => array( 'type' => 'integer' ) ),
		),
		'output_schema'       => array( 'type' => 'object' ),
		'permission_callback' => fn( $in ) => current_user_can( 'edit_post', (int) ( $in['id'] ?? 0 ) ),
		'execute_callback'    => function ( $in ) use ( $post_out ) {
			$p = get_post( (int) $in['id'] );
			if ( ! $p ) {
				return new WP_Error( 'not_found', 'Content not found.' );
			}
			return $post_out( $p ) + array(
				'content'          => $p->post_content,
				'excerpt'          => $p->post_excerpt,
				'divi_builder'     => get_post_meta( $p->ID, '_et_pb_use_builder', true ) === 'on',
				'seo_title'        => get_post_meta( $p->ID, '_yoast_wpseo_title', true ),
				'meta_description' => get_post_meta( $p->ID, '_yoast_wpseo_metadesc', true ),
			);
		},
		'meta'                => $public + array( 'annotations' => array( 'readonly' => true ) ),
	) );

	/* ---- Create / update content ---- */
	wp_register_ability( 'binshafi/save-content', array(
		'label'               => 'Create or update a page or post',
		'description'         => 'Create (omit id) or update (pass id) a page/post. Set use_divi=true when content is Divi Builder shortcode markup. Optional seo_title and meta_description (Yoast).',
		'category'            => 'binshafi-content',
		'input_schema'        => array(
			'type'       => 'object',
			'properties' => array(
				'id'               => array( 'type' => 'integer' ),
				'post_type'        => array( 'type' => 'string', 'default' => 'page' ),
				'title'            => array( 'type' => 'string' ),
				'slug'             => array( 'type' => 'string' ),
				'content'          => array( 'type' => 'string' ),
				'excerpt'          => array( 'type' => 'string' ),
				'status'           => array( 'type' => 'string', 'enum' => array( 'draft', 'publish', 'pending', 'private' ) ),
				'parent'           => array( 'type' => 'integer' ),
				'menu_order'       => array( 'type' => 'integer' ),
				'featured_media'   => array( 'type' => 'integer' ),
				'use_divi'         => array( 'type' => 'boolean' ),
				'seo_title'        => array( 'type' => 'string' ),
				'meta_description' => array( 'type' => 'string' ),
			),
		),
		'output_schema'       => array( 'type' => 'object' ),
		'permission_callback' => function ( $in ) {
			if ( ! empty( $in['id'] ) ) {
				return current_user_can( 'edit_post', (int) $in['id'] );
			}
			$pto = get_post_type_object( sanitize_key( $in['post_type'] ?? 'page' ) );
			return $pto && current_user_can( $pto->cap->create_posts );
		},
		'execute_callback'    => function ( $in ) use ( $post_out ) {
			$data = array();
			$map  = array( 'title' => 'post_title', 'slug' => 'post_name', 'content' => 'post_content', 'excerpt' => 'post_excerpt', 'status' => 'post_status', 'parent' => 'post_parent', 'menu_order' => 'menu_order' );
			foreach ( $map as $k => $col ) {
				if ( array_key_exists( $k, $in ) ) {
					$data[ $col ] = $in[ $k ];
				}
			}
			if ( ! empty( $in['id'] ) ) {
				$data['ID'] = (int) $in['id'];
				$id         = wp_update_post( wp_slash( $data ), true );
			} else {
				$data['post_type'] = sanitize_key( $in['post_type'] ?? 'page' );
				$data += array( 'post_status' => 'draft' );
				$id    = wp_insert_post( wp_slash( $data ), true );
			}
			if ( is_wp_error( $id ) ) {
				return $id;
			}
			if ( isset( $in['featured_media'] ) ) {
				set_post_thumbnail( $id, (int) $in['featured_media'] );
			}
			if ( isset( $in['use_divi'] ) ) {
				update_post_meta( $id, '_et_pb_use_builder', $in['use_divi'] ? 'on' : 'off' );
				if ( $in['use_divi'] ) {
					update_post_meta( $id, '_et_pb_page_layout', 'et_full_width_page' );
					update_post_meta( $id, '_et_pb_side_nav', 'off' );
				}
			}
			if ( isset( $in['seo_title'] ) ) {
				update_post_meta( $id, '_yoast_wpseo_title', sanitize_text_field( $in['seo_title'] ) );
			}
			if ( isset( $in['meta_description'] ) ) {
				update_post_meta( $id, '_yoast_wpseo_metadesc', sanitize_text_field( $in['meta_description'] ) );
			}
			return $post_out( get_post( $id ) );
		},
		'meta'                => $public,
	) );

	/* ---- Trash content ---- */
	wp_register_ability( 'binshafi/trash-content', array(
		'label'               => 'Move a page or post to trash',
		'description'         => 'Moves content to the trash (recoverable). Does not permanently delete.',
		'category'            => 'binshafi-content',
		'input_schema'        => array(
			'type'       => 'object',
			'required'   => array( 'id' ),
			'properties' => array( 'id' => array( 'type' => 'integer' ) ),
		),
		'output_schema'       => array( 'type' => 'object' ),
		'permission_callback' => fn( $in ) => current_user_can( 'delete_post', (int) ( $in['id'] ?? 0 ) ),
		'execute_callback'    => function ( $in ) {
			$p = wp_trash_post( (int) $in['id'] );
			return $p ? array( 'trashed' => (int) $in['id'] ) : new WP_Error( 'trash_failed', 'Could not trash.' );
		},
		'meta'                => $public + array( 'annotations' => array( 'destructive' => true ) ),
	) );

	/* ---- Media ---- */
	wp_register_ability( 'binshafi/list-media', array(
		'label'               => 'List media',
		'description'         => 'List media library items with URLs and alt text.',
		'category'            => 'binshafi-content',
		'input_schema'        => array(
			'type'       => 'object',
			'properties' => array(
				'search'   => array( 'type' => 'string' ),
				'per_page' => array( 'type' => 'integer', 'default' => 40, 'maximum' => 100 ),
			),
		),
		'output_schema'       => array( 'type' => 'array' ),
		'permission_callback' => fn() => current_user_can( 'upload_files' ),
		'execute_callback'    => function ( $in ) {
			$items = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 's' => $in['search'] ?? '', 'posts_per_page' => min( 100, (int) ( $in['per_page'] ?? 40 ) ) ) );
			return array_map( fn( $a ) => array(
				'id'    => $a->ID,
				'title' => $a->post_title,
				'url'   => wp_get_attachment_url( $a->ID ),
				'alt'   => get_post_meta( $a->ID, '_wp_attachment_image_alt', true ),
				'mime'  => $a->post_mime_type,
			), $items );
		},
		'meta'                => $public + array( 'annotations' => array( 'readonly' => true ) ),
	) );

	wp_register_ability( 'binshafi/upload-media-from-url', array(
		'label'               => 'Import media from URL',
		'description'         => 'Sideload an image from a public https URL into the media library, with alt text.',
		'category'            => 'binshafi-content',
		'input_schema'        => array(
			'type'       => 'object',
			'required'   => array( 'url', 'alt' ),
			'properties' => array(
				'url'   => array( 'type' => 'string', 'format' => 'uri' ),
				'alt'   => array( 'type' => 'string' ),
				'title' => array( 'type' => 'string' ),
			),
		),
		'output_schema'       => array( 'type' => 'object' ),
		'permission_callback' => fn() => current_user_can( 'upload_files' ),
		'execute_callback'    => function ( $in ) {
			if ( 0 !== strpos( $in['url'], 'https://' ) ) {
				return new WP_Error( 'bad_url', 'Only https URLs are allowed.' );
			}
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$id = media_sideload_image( esc_url_raw( $in['url'] ), 0, $in['title'] ?? null, 'id' );
			if ( is_wp_error( $id ) ) {
				return $id;
			}
			update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $in['alt'] ) );
			return array( 'id' => $id, 'url' => wp_get_attachment_url( $id ) );
		},
		'meta'                => $public,
	) );

	/* ---- Site settings (allow-listed) ---- */
	$allowed_options = array( 'blogname', 'blogdescription', 'show_on_front', 'page_on_front', 'page_for_posts', 'woocommerce_currency', 'woocommerce_store_address', 'woocommerce_store_city', 'woocommerce_default_country' );
	wp_register_ability( 'binshafi/update-site-settings', array(
		'label'               => 'Update site settings',
		'description'         => 'Update allow-listed site settings: ' . implode( ', ', $allowed_options ) . '.',
		'category'            => 'binshafi-content',
		'input_schema'        => array(
			'type'                 => 'object',
			'properties'           => array_fill_keys( $allowed_options, array( 'type' => array( 'string', 'integer' ) ) ),
			'additionalProperties' => false,
		),
		'output_schema'       => array( 'type' => 'object' ),
		'permission_callback' => fn() => current_user_can( 'manage_options' ),
		'execute_callback'    => function ( $in ) use ( $allowed_options ) {
			$done = array();
			foreach ( $in as $k => $v ) {
				if ( in_array( $k, $allowed_options, true ) ) {
					update_option( $k, is_string( $v ) ? sanitize_text_field( $v ) : (int) $v );
					$done[ $k ] = get_option( $k );
				}
			}
			return $done;
		},
		'meta'                => $public,
	) );
} );
