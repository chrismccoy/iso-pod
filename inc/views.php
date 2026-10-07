<?php
/**
 * Post view counter.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key holding a post's cumulative view count.
 */
define( 'ISO_POD_VIEWS_KEY', '_iso_pod_views' );

/**
 * Get the stored view count for a post.
 */
function iso_pod_get_views( $post_id ) {
	$post_id = absint( $post_id );

	return absint( get_post_meta( $post_id, ISO_POD_VIEWS_KEY, true ) ) + iso_pod_pending_views( $post_id );
}

/**
 * Cache group and keys used by the cached view counter.
 */
define( 'ISO_POD_VIEW_GROUP', 'iso_pod_views' );
define( 'ISO_POD_VIEW_SLOT_KEY', 'iso_pod_view_slot' );
define( 'ISO_POD_VIEW_CURSOR_KEY', 'iso_pod_view_cursor' );
define( 'ISO_POD_VIEW_SLOT_BATCH', 2000 );

/**
 * Add to an integer post meta value in the database.
 */
function iso_pod_increment_meta( $post_id, $meta_key, $by = 1 ) {
	global $wpdb;

	$post_id = absint( $post_id );
	$by      = (int) $by;

	if ( ! $post_id || $by < 1 ) {
		return;
	}

	if ( '' === get_post_meta( $post_id, $meta_key, true ) ) {
		add_post_meta( $post_id, $meta_key, 0, true );
	}

	$wpdb->query(
		$wpdb->prepare(
			"UPDATE {$wpdb->postmeta} SET meta_value = meta_value + %d WHERE post_id = %d AND meta_key = %s",
			$by,
			$post_id,
			$meta_key
		)
	);

	$cached = wp_cache_get( $post_id, 'post_meta' );

	if ( is_array( $cached ) && isset( $cached[ $meta_key ][0] ) ) {
		$cached[ $meta_key ][0] = (string) ( (int) $cached[ $meta_key ][0] + $by );

		wp_cache_set( $post_id, $cached, 'post_meta' );
	} else {
		wp_cache_delete( $post_id, 'post_meta' );
	}
}

/**
 * Whether views are counted in the object cache and written by cron.
 */
function iso_pod_buffered_views() {
	/**
	 * Filters whether view counts are cached in the object cache.
	 */
	return (bool) apply_filters( 'iso_pod_buffer_views', wp_using_ext_object_cache() );
}

/**
 * Read, and optionally extend, the pending counts already fetched this request.
 */
function iso_pod_pending_view_store( $add = null ) {
	static $store = [];

	if ( is_array( $add ) ) {
		$store = $add + $store;
	}

	return $store;
}

/**
 * Fetch the pending counts for a whole loop in one call.
 */
function iso_pod_prime_pending_views( $post_ids ) {
	if ( ! iso_pod_buffered_views() || ! function_exists( 'wp_cache_get_multiple' ) ) {
		return;
	}

	$ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $post_ids ) ) ) );
	$ids = array_values( array_diff( $ids, array_keys( iso_pod_pending_view_store() ) ) );

	if ( ! $ids ) {
		return;
	}

	$found = wp_cache_get_multiple( $ids, ISO_POD_VIEW_GROUP );
	$add   = [];

	foreach ( $ids as $post_id ) {
		$value           = isset( $found[ $post_id ] ) ? $found[ $post_id ] : false;
		$add[ $post_id ] = false === $value ? 0 : absint( $value );
	}

	iso_pod_pending_view_store( $add );
}

/**
 * Get the views counted for a post but not yet written to the database.
 */
function iso_pod_pending_views( $post_id ) {
	if ( ! iso_pod_buffered_views() ) {
		return 0;
	}

	$post_id = absint( $post_id );
	$store   = iso_pod_pending_view_store();

	if ( array_key_exists( $post_id, $store ) ) {
		return $store[ $post_id ];
	}

	$pending = wp_cache_get( $post_id, ISO_POD_VIEW_GROUP );
	$pending = false === $pending ? 0 : absint( $pending );

	iso_pod_pending_view_store( [ $post_id => $pending ] );

	return $pending;
}

/**
 * Count one view in the object cache and note the post for the next flush.
 */
function iso_pod_buffer_view( $post_id ) {
	$post_id = absint( $post_id );
	$fresh   = wp_cache_add( $post_id, 1, ISO_POD_VIEW_GROUP );
	$count   = 1;

	if ( ! $fresh ) {
		$count = wp_cache_incr( $post_id, 1, ISO_POD_VIEW_GROUP );

		if ( false === $count ) {
			return false;
		}
	}

	if ( $fresh && ! iso_pod_claim_view_slot( $post_id ) ) {
		wp_cache_delete( $post_id, ISO_POD_VIEW_GROUP );

		return false;
	}

	iso_pod_pending_view_store( [ $post_id => absint( $count ) ] );

	return true;
}

/**
 * Reserve a slot for a post that has just started caching
 */
function iso_pod_claim_view_slot( $post_id ) {
	wp_cache_add( ISO_POD_VIEW_SLOT_KEY, 0, ISO_POD_VIEW_GROUP );

	$slot = wp_cache_incr( ISO_POD_VIEW_SLOT_KEY, 1, ISO_POD_VIEW_GROUP );

	if ( false === $slot ) {
		return false;
	}

	return wp_cache_set( ISO_POD_VIEW_SLOT_KEY . '_' . absint( $slot ), absint( $post_id ), ISO_POD_VIEW_GROUP );
}

/**
 * Write every cached view count to the database.
 */
function iso_pod_flush_views() {
	if ( ! iso_pod_buffered_views() ) {
		return 0;
	}

	$max = absint( wp_cache_get( ISO_POD_VIEW_SLOT_KEY, ISO_POD_VIEW_GROUP ) );

	if ( ! $max ) {
		return 0;
	}

	$cursor = absint( wp_cache_get( ISO_POD_VIEW_CURSOR_KEY, ISO_POD_VIEW_GROUP ) );

	if ( $cursor > $max ) {
		$cursor = 0;
	}

	if ( $cursor === $max ) {
		return 0;
	}

	$last = min( $max, $cursor + ISO_POD_VIEW_SLOT_BATCH );
	$keys = [];

	for ( $slot = $cursor + 1; $slot <= $last; $slot++ ) {
		$keys[] = ISO_POD_VIEW_SLOT_KEY . '_' . $slot;
	}

	$found = function_exists( 'wp_cache_get_multiple' )
		? wp_cache_get_multiple( $keys, ISO_POD_VIEW_GROUP )
		: [];

	if ( ! $found ) {
		foreach ( $keys as $key ) {
			$found[ $key ] = wp_cache_get( $key, ISO_POD_VIEW_GROUP );
		}
	}

	wp_cache_set( ISO_POD_VIEW_CURSOR_KEY, $last, ISO_POD_VIEW_GROUP );

	if ( function_exists( 'wp_cache_delete_multiple' ) ) {
		wp_cache_delete_multiple( $keys, ISO_POD_VIEW_GROUP );
	} else {
		foreach ( $keys as $key ) {
			wp_cache_delete( $key, ISO_POD_VIEW_GROUP );
		}
	}

	$written = 0;

	foreach ( array_unique( array_map( 'absint', (array) $found ) ) as $post_id ) {
		if ( ! $post_id ) {
			continue;
		}

		$pending = wp_cache_get( $post_id, ISO_POD_VIEW_GROUP );

		wp_cache_delete( $post_id, ISO_POD_VIEW_GROUP );

		$pending = absint( $pending );

		if ( ! $pending ) {
			continue;
		}

		iso_pod_increment_meta( $post_id, ISO_POD_VIEWS_KEY, $pending );

		$written++;
	}

	return $written;
}

/**
 * Count one view of a post.
 */
function iso_pod_record_view( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id || 'post' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
		return false;
	}

	if ( current_user_can( 'edit_post', $post_id ) ) {
		return false;
	}

	if ( ! iso_pod_buffered_views() || ! iso_pod_buffer_view( $post_id ) ) {
		iso_pod_increment_meta( $post_id, ISO_POD_VIEWS_KEY );
	}

	return iso_pod_get_views( $post_id );
}

/**
 * Register the view count so it can be read through the REST API.
 */
function iso_pod_register_view_meta() {
	register_post_meta(
		'post',
		ISO_POD_VIEWS_KEY,
		[
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => 'iso_pod_can_edit_posts',
		]
	);
}
add_action( 'init', 'iso_pod_register_view_meta' );

/**
 * Whether the current user may edit posts.
 */
function iso_pod_can_edit_posts() {
	return current_user_can( 'edit_posts' );
}
