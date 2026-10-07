<?php
/**
 * Theme setup: supports, menus, image sizes and editor integration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, navigation locations and image sizes.
 */
function iso_pod_setup() {
	load_theme_textdomain( 'iso-pod', ISO_POD_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	add_theme_support(
		'custom-logo',
		[
			'height'      => 32,
			'width'       => 32,
			'flex-height' => true,
			'flex-width'  => true,
		]
	);

	register_nav_menus(
		[
			'top'             => esc_html__( 'Header - Section Menu', 'iso-pod' ),
			'pills'           => esc_html__( 'Header - Filter Pills', 'iso-pod' ),
			'sidebar_primary' => esc_html__( 'Sidebar - Primary', 'iso-pod' ),
			'friends'         => esc_html__( 'Sidebar - Friends', 'iso-pod' ),
			'bar_desktop'     => esc_html__( 'Sticky Bar - Desktop', 'iso-pod' ),
			'bar_mobile'      => esc_html__( 'Sticky Bar - Mobile', 'iso-pod' ),
			'footer'          => esc_html__( 'Footer', 'iso-pod' ),
		]
	);

	add_image_size( 'iso-pod-card-gallery', 600, 800, true );
	add_image_size( 'iso-pod-card-video', 640, 360, true );
	add_image_size( 'iso-pod-tile', 400, 533, true );
	add_image_size( 'iso-pod-poster', 1280, 720, true );
}
add_action( 'after_setup_theme', 'iso_pod_setup' );

/**
 * Expose the custom image sizes in the media picker size dropdown.
 */
function iso_pod_image_size_names( $sizes ) {
	$sizes['iso-pod-card-gallery'] = esc_html__( 'Gallery Card', 'iso-pod' );
	$sizes['iso-pod-card-video']   = esc_html__( 'Video Card', 'iso-pod' );
	$sizes['iso-pod-tile']         = esc_html__( 'Gallery Tile', 'iso-pod' );
	$sizes['iso-pod-poster']       = esc_html__( 'Video Poster', 'iso-pod' );

	return $sizes;
}
add_filter( 'image_size_names_choose', 'iso_pod_image_size_names' );

/**
 * Remove the block editor global styles that ship with no theme.json.
 */
function iso_pod_dequeue_global_styles() {
	wp_dequeue_style( 'global-styles' );
	remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
}
add_action( 'wp_enqueue_scripts', 'iso_pod_dequeue_global_styles', 20 );

/**
 * Trim the automatic excerpt to a card-friendly length.
 */
function iso_pod_excerpt_length( $length ) {
	return is_singular() ? $length : 24;
}
add_filter( 'excerpt_length', 'iso_pod_excerpt_length' );

/**
 * Replace the excerpt ellipsis with a typographic ellipsis.
 */
function iso_pod_excerpt_more( $more ) {
	unset( $more );

	return '&hellip;';
}
add_filter( 'excerpt_more', 'iso_pod_excerpt_more' );

/**
 * Add the site mode class to the body element.
 */
function iso_pod_body_classes( $classes ) {
	$classes[] = 'ip-mode-' . iso_pod_get_mode();

	return $classes;
}
add_filter( 'body_class', 'iso_pod_body_classes' );

/**
 * Keep search to posts.
 */
function iso_pod_search_post_types( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}

	/**
	 * Filters the post types the front end search covers.
	 */
	$types = apply_filters( 'iso_pod_search_post_types', [ 'post' ] );

	$query->set( 'post_type', $types );
}
add_action( 'pre_get_posts', 'iso_pod_search_post_types' );

/**
 * Check whether comments are switched on for the site.
 */
function iso_pod_comments_enabled() {
	return (bool) get_theme_mod( 'iso_pod_comments', true );
}

/**
 * Close comments everywhere on the front end when the setting is off.
 */
function iso_pod_comments_closed( $open, $post_id ) {
	unset( $post_id );

	return iso_pod_comments_enabled() ? $open : false;
}

/**
 * Report zero comments while the setting is off.
 */
function iso_pod_comments_number( $count ) {
	return iso_pod_comments_enabled() ? $count : 0;
}

/**
 * Drop the comment surfaces WordPress adds on its own.
 */
function iso_pod_comments_setup() {
	if ( iso_pod_comments_enabled() ) {
		return;
	}

	if ( is_admin() ) {
		return;
	}

	add_filter( 'comments_open', 'iso_pod_comments_closed', 20, 2 );
	add_filter( 'pings_open', 'iso_pod_comments_closed', 20, 2 );
	add_filter( 'get_comments_number', 'iso_pod_comments_number', 20 );
	add_filter( 'feed_links_show_comments_feed', '__return_false' );
}
add_action( 'init', 'iso_pod_comments_setup' );

/**
 * Disable the core comment REST routes while the setting is off.
 */
function iso_pod_comments_rest_endpoints( $endpoints ) {
	if ( iso_pod_comments_enabled() ) {
		return $endpoints;
	}

	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/comments' ) ) {
			unset( $endpoints[ $route ] );
		}
	}

	return $endpoints;
}
add_filter( 'rest_endpoints', 'iso_pod_comments_rest_endpoints' );
