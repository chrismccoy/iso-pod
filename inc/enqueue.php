<?php
/**
 * Front end and admin asset loading.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get a version string for a theme asset.
 */
function iso_pod_asset_version( $relative_path ) {
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		return iso_pod_read_asset_version( $relative_path );
	}

	$map = iso_pod_asset_version_map();

	if ( isset( $map[ $relative_path ] ) ) {
		return (string) $map[ $relative_path ];
	}

	$version = iso_pod_read_asset_version( $relative_path );

	if ( iso_pod_may_store_asset_versions() ) {
		iso_pod_asset_version_map( [ $relative_path => $version ] );
	}

	return $version;
}

/**
 * Rebuild the version map from cron when it no longer matches the files.
 */
function iso_pod_maybe_prime_asset_versions() {
	$stored = get_option( ISO_POD_ASSET_VERSIONS_OPTION, [] );
	$stored = is_array( $stored ) ? $stored : [];
	$map    = [];

	foreach ( iso_pod_asset_paths() as $path ) {
		$map[ $path ] = iso_pod_read_asset_version( $path );
	}

	if ( ! array_diff_assoc( $map, $stored ) ) {
		return;
	}

	update_option( ISO_POD_ASSET_VERSIONS_OPTION, array_merge( $stored, $map ), true );
}

/**
 * Whether this request is one that may write the version map.
 */
function iso_pod_may_store_asset_versions() {
	if ( is_admin() || wp_doing_cron() ) {
		return true;
	}

	return defined( 'WP_CLI' ) && WP_CLI;
}

/**
 * The theme assets that carry a version string.
 */
function iso_pod_asset_paths() {
	/**
	 * Filters the assets the version map covers.
	 */
	return (array) apply_filters(
		'iso_pod_asset_paths',
		[
			'/assets/css/theme.css',
			'/assets/js/navigation.js',
			'/assets/js/scroll-top.js',
			'/assets/js/likes.js',
			'/assets/js/ajax-comments.js',
			'/assets/js/video-player.js',
			'/assets/js/gallery-zip.js',
			'/assets/admin/css/icon-picker.css',
			'/assets/admin/js/icon-picker.js',
			'/assets/admin/js/term-image.js',
			'/assets/admin/js/post-sponsors.js',
		]
	);
}

/**
 * Build the whole version map at once, after the files have changed.
 */
function iso_pod_prime_asset_versions() {
	$map = [];

	foreach ( iso_pod_asset_paths() as $path ) {
		$map[ $path ] = iso_pod_read_asset_version( $path );
	}

	update_option( ISO_POD_ASSET_VERSIONS_OPTION, $map, true );
}
add_action( 'after_switch_theme', 'iso_pod_prime_asset_versions', 20 );
add_action( 'upgrader_process_complete', 'iso_pod_prime_asset_versions', 20 );

/**
 * Option holding the asset version map.
 */
define( 'ISO_POD_ASSET_VERSIONS_OPTION', 'iso_pod_asset_versions' );

/**
 * Read, and optionally extend, the per request asset version map.
 */
function iso_pod_asset_version_map( $add = null ) {
	static $map   = null;
	static $dirty = false;

	if ( null === $map ) {
		$stored = get_option( ISO_POD_ASSET_VERSIONS_OPTION, [] );
		$map    = is_array( $stored ) ? $stored : [];
	}

	if ( is_array( $add ) && $add ) {
		$map = array_merge( $map, $add );

		if ( ! $dirty ) {
			$dirty = true;

			add_action( 'shutdown', 'iso_pod_persist_asset_versions', 99 );
		}
	}

	return $map;
}

/**
 * Write the asset version map once, after the response has been sent.
 */
function iso_pod_persist_asset_versions() {
	update_option( ISO_POD_ASSET_VERSIONS_OPTION, iso_pod_asset_version_map(), true );
}

/**
 * Read one asset's version
 */
function iso_pod_read_asset_version( $relative_path ) {
	$absolute = ISO_POD_DIR . $relative_path;

	if ( file_exists( $absolute ) ) {
		return (string) filemtime( $absolute );
	}

	return ISO_POD_VERSION;
}

/**
 * Drop the cached asset version map.
 */
function iso_pod_flush_asset_versions() {
	delete_option( ISO_POD_ASSET_VERSIONS_OPTION );
	delete_transient( 'iso_pod_asset_versions' );
}
add_action( 'after_switch_theme', 'iso_pod_flush_asset_versions' );

/**
 * Preconnect to the Google Fonts hosts used by the display face.
 */
function iso_pod_font_preconnect( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	if ( false === strpos( iso_pod_fonts_url(), 'fonts.googleapis.com' ) ) {
		return $urls;
	}

	$urls[] = [ 'href' => 'https://fonts.googleapis.com' ];
	$urls[] = [
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => '',
	];

	return $urls;
}
add_filter( 'wp_resource_hints', 'iso_pod_font_preconnect', 10, 2 );

add_action( 'upgrader_process_complete', 'iso_pod_flush_asset_versions' );

/**
 * Get the stylesheet URL for the display and mono typefaces.
 */
function iso_pod_fonts_url() {
	/**
	 * Filters the webfont stylesheet URL.
	 */
	return (string) apply_filters(
		'iso_pod_fonts_url',
		'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap'
	);
}

/**
 * Get the stylesheet URL for the icon set.
 */
function iso_pod_icons_url() {
	/**
	 * Filters the Font Awesome stylesheet URL.
	 */
	return (string) apply_filters(
		'iso_pod_icons_url',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/' . ISO_POD_FA_VERSION . '/css/all.min.css'
	);
}

/**
 * Enqueue front end styles and scripts.
 */
function iso_pod_scripts() {
	$iso_pod_fonts = iso_pod_fonts_url();
	$iso_pod_icons = iso_pod_icons_url();

	if ( '' !== $iso_pod_fonts ) {
		wp_enqueue_style( 'iso-pod-fonts', $iso_pod_fonts, [], null );
	}

	if ( '' !== $iso_pod_icons ) {
		wp_enqueue_style( 'iso-pod-fontawesome', $iso_pod_icons, [], ISO_POD_FA_VERSION );
	}

	wp_enqueue_style(
		'iso-pod-style',
		ISO_POD_URI . '/assets/css/theme.css',
		[],
		iso_pod_asset_version( '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'iso-pod-navigation',
		ISO_POD_URI . '/assets/js/navigation.js',
		[],
		iso_pod_asset_version( '/assets/js/navigation.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_enqueue_script(
		'iso-pod-scroll-top',
		ISO_POD_URI . '/assets/js/scroll-top.js',
		[],
		iso_pod_asset_version( '/assets/js/scroll-top.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	if ( is_singular( 'post' ) ) {
		wp_enqueue_script(
			'iso-pod-likes',
			ISO_POD_URI . '/assets/js/likes.js',
			[],
			iso_pod_asset_version( '/assets/js/likes.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'iso-pod-likes',
			'isoPodLikes',
			[
				'root'   => esc_url_raw( rest_url( ISO_POD_REST_NS ) ),
				'nonce'  => wp_create_nonce( 'wp_rest' ),
				'postId' => get_queried_object_id(),
				'error'  => esc_html__( 'Could not save your like. Please try again.', 'iso-pod' ),
			]
		);
	}

	if ( iso_pod_comments_enabled() && is_singular() && comments_open() ) {
		wp_enqueue_script(
			'iso-pod-ajax-comments',
			ISO_POD_URI . '/assets/js/ajax-comments.js',
			[],
			iso_pod_asset_version( '/assets/js/ajax-comments.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'iso-pod-ajax-comments',
			'isoPodComments',
			[
				'root'     => esc_url_raw( rest_url( ISO_POD_REST_NS ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'sending'  => esc_html__( 'Posting&hellip;', 'iso-pod' ),
				'sent'     => esc_html__( 'Comment posted.', 'iso-pod' ),
				'error'    => esc_html__( 'Comment could not be posted. Please try again.', 'iso-pod' ),
			]
		);
	}

	$iso_pod_singular = is_singular( 'post' ) ? get_post( get_queried_object_id() ) : null;

	if ( iso_pod_has_video( $iso_pod_singular ) ) {
		wp_enqueue_script(
			'iso-pod-video-player',
			ISO_POD_URI . '/assets/js/video-player.js',
			[],
			iso_pod_asset_version( '/assets/js/video-player.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'iso-pod-video-player',
			'isoPodPlayer',
			[
				'play'       => esc_html__( 'Play', 'iso-pod' ),
				'pause'      => esc_html__( 'Pause', 'iso-pod' ),
				'mute'       => esc_html__( 'Mute', 'iso-pod' ),
				'unmute'     => esc_html__( 'Unmute', 'iso-pod' ),
				'fullscreen' => esc_html__( 'Fullscreen', 'iso-pod' ),
				'exit'       => esc_html__( 'Exit fullscreen', 'iso-pod' ),
				'played'     => esc_html__( '%s% played', 'iso-pod' ),
				'progress'   => esc_html__( '%1$s of %2$s - %3$s% watched', 'iso-pod' ),
			]
		);
	}

	if ( $iso_pod_singular instanceof WP_Post && iso_pod_has_gallery( $iso_pod_singular->ID ) ) {
		wp_enqueue_script(
			'iso-pod-gallery-zip',
			ISO_POD_URI . '/assets/js/gallery-zip.js',
			[],
			iso_pod_asset_version( '/assets/js/gallery-zip.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'iso-pod-gallery-zip',
			'isoPodZip',
			[
				'root'     => esc_url_raw( rest_url( ISO_POD_REST_NS ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'building' => esc_html__( 'Building&hellip;', 'iso-pod' ),
				'ready'    => esc_html__( 'Download ZIP', 'iso-pod' ),
				'error'    => esc_html__( 'The archive could not be built.', 'iso-pod' ),
			]
		);
	}

	if ( iso_pod_comments_enabled() && is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'iso_pod_scripts' );

function iso_pod_defer_icon_style( $html, $handle ) {
	if ( 'iso-pod-fontawesome' !== $handle || is_admin() ) {
		return $html;
	}

	/**
	 * Filters whether the icon stylesheet is taken off the critical path.
	 */
	if ( ! apply_filters( 'iso_pod_defer_icons', true ) ) {
		return $html;
	}

	$deferred = str_replace(
		"media='all'",
		"media='print' onload='this.media=\"all\";this.onload=null;'",
		str_replace( 'media="all"', 'media="print" onload=\'this.media="all";this.onload=null;\'', $html )
	);

	return $deferred . '<noscript>' . $html . '</noscript>';
}
add_filter( 'style_loader_tag', 'iso_pod_defer_icon_style', 10, 2 );

/**
 * Preload the icon stylesheet
 */
function iso_pod_preload_icon_style() {
	$url = iso_pod_icons_url();

	if ( '' === $url || is_admin() || ! apply_filters( 'iso_pod_defer_icons', true ) ) {
		return;
	}

	if ( ! wp_style_is( 'iso-pod-fontawesome', 'enqueued' ) ) {
		return;
	}

	printf( '<link rel="preload" as="style" href="%s">' . "\n", esc_url( $url ) );
}
add_action( 'wp_head', 'iso_pod_preload_icon_style', 1 );

/**
 * Preload the icon host
 */
function iso_pod_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	if ( false === strpos( iso_pod_icons_url(), 'cdnjs.cloudflare.com' ) ) {
		return $urls;
	}

	$urls[] = [
		'href'        => 'https://cdnjs.cloudflare.com',
		'crossorigin' => 'anonymous',
	];

	return $urls;
}
add_filter( 'wp_resource_hints', 'iso_pod_resource_hints', 10, 2 );

/**
 * Enqueue the icon picker assets on the screens that use it.
 */
function iso_pod_admin_scripts( $hook_suffix ) {
	$screens = [ 'nav-menus.php', 'edit-tags.php', 'term.php' ];

	if ( ! in_array( $hook_suffix, $screens, true ) ) {
		return;
	}

	$iso_pod_icons = iso_pod_icons_url();
	$iso_pod_deps  = [];

	if ( '' !== $iso_pod_icons ) {
		wp_enqueue_style( 'iso-pod-fontawesome', $iso_pod_icons, [], ISO_POD_FA_VERSION );

		$iso_pod_deps[] = 'iso-pod-fontawesome';
	}

	wp_enqueue_style(
		'iso-pod-icon-picker',
		ISO_POD_URI . '/assets/admin/css/icon-picker.css',
		$iso_pod_deps,
		iso_pod_asset_version( '/assets/admin/css/icon-picker.css' )
	);

	wp_enqueue_script(
		'iso-pod-icon-picker',
		ISO_POD_URI . '/assets/admin/js/icon-picker.js',
		[],
		iso_pod_asset_version( '/assets/admin/js/icon-picker.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_localize_script(
		'iso-pod-icon-picker',
		'isoPodIcons',
		[
			'groups'      => iso_pod_get_icon_groups(),
			'title'       => esc_html__( 'Choose an icon', 'iso-pod' ),
			'searchLabel' => esc_html__( 'Search icons', 'iso-pod' ),
			'clear'       => esc_html__( 'Clear', 'iso-pod' ),
			'close'       => esc_html__( 'Close', 'iso-pod' ),
			'empty'       => esc_html__( 'No icons match that search.', 'iso-pod' ),
			'allGroup'    => esc_html__( 'All', 'iso-pod' ),
		]
	);
}
add_action( 'admin_enqueue_scripts', 'iso_pod_admin_scripts' );
