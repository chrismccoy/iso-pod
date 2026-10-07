<?php
/**
 * Background maintenance for saved post values.
 */

defined( 'ABSPATH' ) || exit;

define( 'ISO_POD_DRAIN_HOOK', 'iso_pod_drain' );
define( 'ISO_POD_QUEUE_OPTION', 'iso_pod_queue' );
define( 'ISO_POD_CURSOR_OPTION', 'iso_pod_backfill_cursor' );
define( 'ISO_POD_DRAIN_BATCH', 20 );

define( 'ISO_POD_TERM_STATE_OPTION', 'iso_pod_term_state' );

/**
 * Posts named per term per drain, related refreshes per drain, and the size the
 * waiting list stops at.
 */
define( 'ISO_POD_TERM_BATCH', 100 );
define( 'ISO_POD_RELATED_BATCH', 50 );
define( 'ISO_POD_QUEUE_CEILING', 2000 );

/**
 * Posts one admin request takes on, after its response has been sent.
 */
define( 'ISO_POD_ADMIN_BATCH', 5 );

/**
 * Get the size of an attachment without touching the filesystem when possible.
 */
function iso_pod_attachment_bytes( $attachment_id ) {
	$meta = wp_get_attachment_metadata( $attachment_id );

	if ( is_array( $meta ) && ! empty( $meta['filesize'] ) ) {
		return (int) $meta['filesize'];
	}

	$path = get_attached_file( $attachment_id );

	if ( $path && file_exists( $path ) ) {
		return (int) filesize( $path );
	}

	return 0;
}

/**
 * Rebuild the saved values for one post.
 */
function iso_pod_rebuild_post( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id || 'post' !== get_post_type( $post_id ) ) {
		return [];
	}

	$ids   = iso_pod_compute_gallery_ids( $post_id, false, true );
	$bytes = 0;

	if ( $ids ) {
		_prime_post_caches( $ids, false, true );
	}

	foreach ( $ids as $attachment_id ) {
		$bytes += iso_pod_attachment_bytes( $attachment_id );
	}

	update_post_meta( $post_id, ISO_POD_GALLERY_COUNT_KEY, count( $ids ) );
	update_post_meta( $post_id, ISO_POD_GALLERY_BYTES_KEY, $bytes );

	$duration   = '';
	$attachment = iso_pod_find_video_attachment( $post_id );

	if ( $attachment instanceof WP_Post ) {
		$meta = wp_get_attachment_metadata( $attachment->ID );

		if ( is_array( $meta ) && ! empty( $meta['length_formatted'] ) ) {
			$duration = (string) $meta['length_formatted'];
		}
	}

	update_post_meta( $post_id, '_iso_pod_duration_auto', $duration );
	update_post_meta( $post_id, ISO_POD_VIDEO_ID_KEY, $attachment instanceof WP_Post ? (int) $attachment->ID : 0 );

	update_post_meta(
		$post_id,
		ISO_POD_HAS_VIDEO_KEY,
		$attachment instanceof WP_Post || has_shortcode( (string) get_post_field( 'post_content', $post_id ), 'video' ) ? 1 : 0
	);

	$previous_pair = get_post_meta( $post_id, ISO_POD_ADJACENT_KEY, true );
	$adjacent      = iso_pod_build_adjacent( $post_id );

	update_post_meta( $post_id, ISO_POD_ADJACENT_KEY, $adjacent );

	iso_pod_forget_adjacent( $post_id );

	if ( ! is_array( $previous_pair ) || $previous_pair !== $adjacent ) {
		iso_pod_repair_adjacent_links( $post_id, $adjacent );
	}

	if ( function_exists( 'iso_pod_get_related_ids' ) ) {
		iso_pod_get_related_ids( $post_id, iso_pod_related_limit() );
	}

	clean_post_cache( $post_id );

	return $ids;
}

/**
 * Queue the adjecent links whose stored pair points somewhere other than this post.
 */
function iso_pod_repair_adjacent_links( $post_id, $adjacent ) {
	$post_id = absint( $post_id );
	$expects = [
		'previous' => 'next',
		'next'     => 'previous',
	];

	foreach ( $expects as $side => $mirror ) {
		$neighbour = isset( $adjacent[ $side ] ) ? absint( $adjacent[ $side ] ) : 0;

		if ( ! $neighbour ) {
			continue;
		}

		$stored = get_post_meta( $neighbour, ISO_POD_ADJACENT_KEY, true );

		if ( ! is_array( $stored ) || ! isset( $stored[ $mirror ] ) ) {
			continue;
		}

		if ( absint( $stored[ $mirror ] ) === $post_id ) {
			continue;
		}

		iso_pod_forget_adjacent( $neighbour );

		iso_pod_queue_rebuild( $neighbour );
	}
}

/**
 * Drop the objects one rebuilt post pulled into memory.
 */
function iso_pod_release_caches( $ids ) {
	iso_pod_compute_gallery_ids( 0, true );
	iso_pod_get_video_attachment( 0, true );

	if ( wp_using_ext_object_cache() ) {
		return;
	}

	$ids = array_values( array_filter( array_map( 'absint', (array) $ids ) ) );

	if ( ! $ids ) {
		return;
	}

	if ( function_exists( 'wp_cache_delete_multiple' ) ) {
		wp_cache_delete_multiple( $ids, 'posts' );
		wp_cache_delete_multiple( $ids, 'post_meta' );

		return;
	}

	foreach ( $ids as $id ) {
		wp_cache_delete( $id, 'posts' );
		wp_cache_delete( $id, 'post_meta' );
	}
}

/**
 * Make sure the drain event is scheduled.
 */
function iso_pod_ensure_drain() {
	if ( ! wp_next_scheduled( ISO_POD_DRAIN_HOOK ) ) {
		wp_schedule_event( time() + MINUTE_IN_SECONDS, 'iso_pod_five_minutes', ISO_POD_DRAIN_HOOK );
	}
}

add_action( 'admin_init', 'iso_pod_ensure_drain' );

/**
 * Register the five-minute interval the drain event uses.
 */
function iso_pod_cron_schedule( $schedules ) {
	$schedules['iso_pod_five_minutes'] = [
		'interval' => 5 * MINUTE_IN_SECONDS,
		'display'  => __( 'Every five minutes (Iso Pod)', 'iso-pod' ),
	];

	return $schedules;
}
add_filter( 'cron_schedules', 'iso_pod_cron_schedule' );

/**
 * Add a post to the rebuild queue.
 */
function iso_pod_queue_rebuild( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id || 'post' !== get_post_type( $post_id ) ) {
		return;
	}

	iso_pod_pending_rebuilds( [ $post_id ] );
}

/**
 * Add several posts to the queue in one write.
 */
function iso_pod_queue_rebuild_many( $post_ids ) {
	$post_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $post_ids ) ) ) );

	if ( ! $post_ids ) {
		return;
	}

	$queue  = get_option( ISO_POD_QUEUE_OPTION, [] );
	$queue  = is_array( $queue ) ? array_map( 'absint', $queue ) : [];
	$merged = array_values( array_unique( array_merge( $queue, $post_ids ) ) );

	if ( $merged === $queue ) {
		return;
	}

	update_option( ISO_POD_QUEUE_OPTION, $merged, false );

	iso_pod_ensure_drain();
}

/**
 * Read the term state.
 */
function iso_pod_term_state() {
	$state = get_option( ISO_POD_TERM_STATE_OPTION, [] );
	$state = is_array( $state ) ? $state : [];

	return [
		'terms'   => isset( $state['terms'] ) && is_array( $state['terms'] ) ? $state['terms'] : [],
		'related' => isset( $state['related'] ) && is_array( $state['related'] ) ? array_map( 'absint', $state['related'] ) : [],
		'tt'      => isset( $state['tt'] ) && is_array( $state['tt'] ) ? $state['tt'] : [],
	];
}

/**
 * Write the term walk state, or drop the row when there is nothing left to do.
 */
function iso_pod_store_term_state( $state ) {
	if ( ! empty( $state['tt'] ) ) {
		$state['tt'] = array_intersect_key( $state['tt'], (array) $state['terms'] );
	}

	if ( empty( $state['terms'] ) && empty( $state['related'] ) ) {
		delete_option( ISO_POD_TERM_STATE_OPTION );

		return;
	}

	update_option( ISO_POD_TERM_STATE_OPTION, $state, false );

	iso_pod_ensure_drain();
}

/**
 * Note the terms whose posts now hold a stale related list.
 */
function iso_pod_queue_terms( $term_ids ) {
	$term_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $term_ids ) ) ) );

	if ( ! $term_ids ) {
		return;
	}

	$state   = iso_pod_term_state();
	$changed = false;

	foreach ( $term_ids as $term_id ) {
		if ( ! array_key_exists( $term_id, $state['terms'] ) ) {
			$state['terms'][ $term_id ] = 0;
			$changed                    = true;
		}
	}

	if ( ! $changed ) {
		return;
	}

	iso_pod_store_term_state( $state );
}

/**
 * Get the next slice of posts carrying one term, newest first.
 */
function iso_pod_term_post_slice( $term_id, $cursor, $limit, $taxonomy_ids = null ) {
	global $wpdb;

	$term_id = absint( $term_id );
	$cursor  = absint( $cursor );
	$limit   = max( 1, absint( $limit ) );

	if ( ! $term_id ) {
		return [];
	}

	if ( null === $taxonomy_ids ) {
		$taxonomy_ids = $wpdb->get_col(
			$wpdb->prepare( "SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy} WHERE term_id = %d", $term_id )
		);
	}

	$taxonomy_ids = array_values( array_filter( array_map( 'absint', (array) $taxonomy_ids ) ) );

	if ( ! $taxonomy_ids ) {
		return [];
	}

	$slots  = implode( ',', array_fill( 0, count( $taxonomy_ids ), '%d' ) );
	$select = "SELECT object_id FROM {$wpdb->term_relationships} WHERE term_taxonomy_id IN ({$slots})";

	if ( $cursor ) {
		$objects = $wpdb->get_col(
			$wpdb->prepare(
				$select . ' AND object_id < %d ORDER BY object_id DESC LIMIT %d',
				array_merge( $taxonomy_ids, [ $cursor, $limit ] )
			)
		);
	} else {
		$objects = $wpdb->get_col(
			$wpdb->prepare(
				$select . ' ORDER BY object_id DESC LIMIT %d',
				array_merge( $taxonomy_ids, [ $limit ] )
			)
		);
	}

	$objects = array_values( array_unique( array_filter( array_map( 'absint', (array) $objects ) ) ) );

	if ( ! $objects ) {
		return [];
	}

	$slots = implode( ',', array_fill( 0, count( $objects ), '%d' ) );

	$posts = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts}
				WHERE ID IN ({$slots})
					AND post_type = 'post'
					AND post_status IN ('publish','future','private')",
			$objects
		)
	);

	return [
		'cursor' => min( $objects ),
		'posts'  => array_map( 'absint', (array) $posts ),
		'tt'     => $taxonomy_ids,
	];
}

/**
 * Move one term's posts onto the related-refresh list.
 */
function iso_pod_drain_terms( $limit ) {
	$state = iso_pod_term_state();

	if ( ! $state['terms'] ) {
		return 0;
	}

	if ( count( $state['related'] ) >= ISO_POD_QUEUE_CEILING ) {
		return 0;
	}

	$ids = [];

	for ( $attempt = 0; $attempt < 3 && $state['terms']; $attempt++ ) {
		$terms   = array_keys( $state['terms'] );
		$term_id = absint( reset( $terms ) );
		$cursor  = absint( $state['terms'][ $term_id ] );
		$known   = isset( $state['tt'][ $term_id ] ) ? (array) $state['tt'][ $term_id ] : null;
		$slice   = iso_pod_term_post_slice( $term_id, $cursor, $limit, $known );
		$ids     = isset( $slice['posts'] ) ? $slice['posts'] : [];

		if ( empty( $slice['cursor'] ) ) {
			unset( $state['terms'][ $term_id ], $state['tt'][ $term_id ] );

			continue;
		}

		$state['terms'][ $term_id ] = absint( $slice['cursor'] );

		if ( ! empty( $slice['tt'] ) ) {
			$state['tt'][ $term_id ] = array_map( 'absint', (array) $slice['tt'] );
		}

		break;
	}

	if ( $ids ) {
		$state['related'] = array_values( array_unique( array_merge( $state['related'], $ids ) ) );
	}

	iso_pod_store_term_state( $state );

	return count( $ids );
}

/**
 * Refresh the related lists the term named.
 */
function iso_pod_drain_related( $limit, $deadline = 0 ) {
	$state = iso_pod_term_state();

	if ( ! $state['related'] ) {
		return 0;
	}

	$taken            = array_slice( $state['related'], 0, max( 1, absint( $limit ) ) );
	$state['related'] = array_values( array_slice( $state['related'], count( $taken ) ) );

	iso_pod_store_term_state( $state );

	iso_pod_related_in_flight( $taken );

	iso_pod_prime_related_batch( $taken );

	$done = 0;

	foreach ( $taken as $index => $post_id ) {
		if ( $deadline && time() > $deadline ) {
			iso_pod_related_in_flight( array_slice( $taken, $index ) );

			break;
		}

		iso_pod_get_related_ids( absint( $post_id ), iso_pod_related_limit() );

		$done++;
	}

	if ( $done === count( $taken ) ) {
		iso_pod_related_in_flight( [] );
	}

	return $done;
}

/**
 * Hold the posts this took off the related list but has not refreshed yet.
 */
function iso_pod_related_in_flight( $post_ids = null ) {
	static $held   = [];
	static $hooked = false;

	if ( null === $post_ids ) {
		return $held;
	}

	$held = array_values( array_unique( array_filter( array_map( 'absint', (array) $post_ids ) ) ) );

	if ( $held && ! $hooked ) {
		$hooked = true;

		add_action( 'shutdown', 'iso_pod_return_related_in_flight', 0 );
	}

	return $held;
}

/**
 * Put anything the run did not finish back on the related list.
 */
function iso_pod_return_related_in_flight() {
	$held = iso_pod_related_in_flight();

	if ( ! $held ) {
		return;
	}

	iso_pod_related_in_flight( [] );

	iso_pod_queue_related( $held );
}

/**
 * Load the posts, meta and terms a whole related batch is about to read.
 */
function iso_pod_prime_related_batch( $post_ids ) {
	$post_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $post_ids ) ) ) );

	if ( ! $post_ids ) {
		return;
	}

	_prime_post_caches( $post_ids, false, true );

	update_object_term_cache( $post_ids, 'post' );

	$term_ids = [];

	foreach ( $post_ids as $post_id ) {
		foreach ( [ 'category', 'post_tag' ] as $taxonomy ) {
			$terms = get_object_term_cache( $post_id, $taxonomy );

			if ( ! is_array( $terms ) ) {
				continue;
			}

			foreach ( $terms as $term ) {
				$term_ids[] = (int) $term->term_id;
			}
		}
	}

	if ( $term_ids ) {
		update_termmeta_cache( array_values( array_unique( $term_ids ) ) );
	}
}

/**
 * Put posts back on the related-refresh list.
 */
function iso_pod_queue_related( $post_ids ) {
	$post_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $post_ids ) ) ) );

	if ( ! $post_ids ) {
		return;
	}

	$state            = iso_pod_term_state();
	$state['related'] = array_values( array_unique( array_merge( $state['related'], $post_ids ) ) );

	iso_pod_store_term_state( $state );
}

/**
 * Hold post IDs waiting to be added to the queue.
 */
function iso_pod_pending_rebuilds( $add = null, $reset = false ) {
	static $pending = [];
	static $hooked  = false;

	if ( $reset ) {
		$pending = [];

		return [];
	}

	if ( is_array( $add ) ) {
		foreach ( $add as $id ) {
			$id = absint( $id );

			if ( $id ) {
				$pending[ $id ] = true;
			}
		}

		if ( $pending && ! $hooked ) {
			$hooked = true;

			add_action( 'shutdown', 'iso_pod_flush_pending_rebuilds', 1 );
		}

		if ( count( $pending ) >= ISO_POD_DRAIN_BATCH ) {
			iso_pod_flush_pending_rebuilds();
		}
	}

	return array_map( 'absint', array_keys( $pending ) );
}

/**
 * Merge the buffered IDs into the queue in one write.
 */
function iso_pod_flush_pending_rebuilds() {
	$pending = iso_pod_pending_rebuilds();

	if ( ! $pending ) {
		return;
	}

	iso_pod_pending_rebuilds( null, true );

	$queue  = get_option( ISO_POD_QUEUE_OPTION, [] );
	$queue  = is_array( $queue ) ? array_map( 'absint', $queue ) : [];
	$merged = array_values( array_unique( array_merge( $queue, $pending ) ) );

	if ( $merged === $queue ) {
		return;
	}

	update_option( ISO_POD_QUEUE_OPTION, $merged, false );

	iso_pod_ensure_drain();
}

/**
 * Take up to a batch of IDs off the queue.
 */
function iso_pod_take_from_queue( $limit ) {
	$queue = get_option( ISO_POD_QUEUE_OPTION, [] );
	$queue = is_array( $queue ) ? array_map( 'absint', $queue ) : [];

	if ( ! $queue ) {
		return [];
	}

	$taken     = array_slice( $queue, 0, absint( $limit ) );
	$remaining = array_slice( $queue, count( $taken ) );

	if ( $remaining ) {
		update_option( ISO_POD_QUEUE_OPTION, array_values( $remaining ), false );
	} else {
		delete_option( ISO_POD_QUEUE_OPTION );
	}

	return $taken;
}

/**
 * Get the next slice of posts the backfill has not reached.
 */
function iso_pod_backfill_slice( $limit ) {
	global $wpdb;

	$limit  = max( 1, absint( $limit ) );
	$cursor = absint( get_option( ISO_POD_CURSOR_OPTION, 0 ) );

	if ( $cursor ) {
		$ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status IN ('publish','future','private') AND ID < %d ORDER BY ID DESC LIMIT %d",
				$cursor,
				$limit
			)
		);
	} else {
		$ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status IN ('publish','future','private') ORDER BY ID DESC LIMIT %d",
				$limit
			)
		);
	}

	return array_map( 'absint', (array) $ids );
}

/**
 * Drain the queue, then advance the backfill.
 */
function iso_pod_run_drain() {
	$deadline = time() + max( 5, (int) apply_filters( 'iso_pod_drain_seconds', 20 ) );

	iso_pod_sweep_zips();

	iso_pod_refresh_shared_caches();

	iso_pod_maybe_prime_asset_versions();

	iso_pod_flush_views();

	$queued = iso_pod_take_from_queue( ISO_POD_DRAIN_BATCH );

	$done = 0;

	foreach ( $queued as $index => $post_id ) {
		if ( time() > $deadline ) {
			iso_pod_queue_rebuild_many( array_slice( $queued, $index ) );

			return;
		}

		iso_pod_release_caches( iso_pod_rebuild_post( $post_id ) );

		$done++;
	}

	if ( $done >= ISO_POD_DRAIN_BATCH || time() > $deadline ) {
		return;
	}

	if ( iso_pod_drain_related( ISO_POD_RELATED_BATCH, $deadline ) ) {
		return;
	}

	if ( iso_pod_drain_terms( ISO_POD_TERM_BATCH ) ) {
		return;
	}

	if ( get_option( 'iso_pod_backfill_done' ) ) {
		return;
	}

	$slice = iso_pod_backfill_slice( ISO_POD_DRAIN_BATCH - $done );

	if ( ! $slice ) {
		update_option( 'iso_pod_backfill_done', 1, false );

		return;
	}

	$rebuilt = [];

	foreach ( $slice as $post_id ) {
		if ( time() > $deadline ) {
			break;
		}

		iso_pod_release_caches( iso_pod_rebuild_post( $post_id ) );

		$rebuilt[] = (int) $post_id;
	}

	if ( ! $rebuilt ) {
		return;
	}

	update_option( ISO_POD_CURSOR_OPTION, (int) min( $rebuilt ), false );
}
add_action( ISO_POD_DRAIN_HOOK, 'iso_pod_run_drain' );

/**
 * Rebuild the values the sidebar and the categories page read.
 */
function iso_pod_refresh_shared_caches() {
	if ( false === get_transient( ISO_POD_TAG_CLOUD_KEY ) ) {
		iso_pod_store_tag_cloud();
	}

	if ( false === get_transient( ISO_POD_CATEGORY_COUNT_KEY ) ) {
		iso_pod_store_category_count();
	}

	if ( false === get_transient( ISO_POD_SIDEBAR_TERMS_KEY ) ) {
		iso_pod_store_sidebar_categories();
	}
}

/**
 * Start a fresh backfill when the theme is activated.
 */
function iso_pod_start_backfill() {
	delete_option( 'iso_pod_backfill_done' );
	delete_option( ISO_POD_CURSOR_OPTION );

	iso_pod_ensure_drain();
}
add_action( 'after_switch_theme', 'iso_pod_start_backfill' );

/**
 * Advance the work from the admin when cron is not delivering.
 */
function iso_pod_admin_drain() {
	if ( wp_doing_ajax() || wp_doing_cron() || ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return;
	}

	$next = wp_next_scheduled( ISO_POD_DRAIN_HOOK );

	if ( $next && $next > time() ) {
		return;
	}

	if ( get_transient( 'iso_pod_admin_drain' ) ) {
		return;
	}

	if ( ! get_option( ISO_POD_QUEUE_OPTION )
		&& ! get_option( ISO_POD_TERM_STATE_OPTION )
		&& get_option( 'iso_pod_backfill_done' ) ) {
		return;
	}

	set_transient( 'iso_pod_admin_drain', 1, 5 * MINUTE_IN_SECONDS );

	add_action( 'shutdown', 'iso_pod_admin_drain_work', 20 );
}
add_action( 'admin_init', 'iso_pod_admin_drain' );

/**
 * Advance one post's worth of work after the admin response has been sent.
 */
function iso_pod_admin_drain_work() {
	iso_pod_flush_views();

	$queued = iso_pod_take_from_queue( ISO_POD_ADMIN_BATCH );

	$deadline = time() + max( 2, (int) apply_filters( 'iso_pod_admin_drain_seconds', 10 ) );

	if ( $queued ) {
		foreach ( $queued as $index => $iso_pod_queued_id ) {
			if ( time() > $deadline ) {
				iso_pod_queue_rebuild_many( array_slice( $queued, $index ) );

				return;
			}

			iso_pod_release_caches( iso_pod_rebuild_post( $iso_pod_queued_id ) );
		}

		return;
	}

	if ( iso_pod_drain_related( ISO_POD_ADMIN_BATCH, $deadline ) ) {
		return;
	}

	if ( iso_pod_drain_terms( ISO_POD_ADMIN_BATCH ) ) {
		return;
	}

	$slice = iso_pod_backfill_slice( 1 );

	if ( ! $slice ) {
		update_option( 'iso_pod_backfill_done', 1, false );

		return;
	}

	iso_pod_rebuild_post( $slice[0] );

	update_option( ISO_POD_CURSOR_OPTION, (int) min( $slice ), false );
}

/**
 * Remove scheduled work and its state when the theme is switched away.
 */
function iso_pod_clear_schedules() {
	iso_pod_flush_views();

	wp_clear_scheduled_hook( ISO_POD_DRAIN_HOOK );

	delete_option( ISO_POD_QUEUE_OPTION );
	delete_option( ISO_POD_TERM_STATE_OPTION );
	delete_option( ISO_POD_CURSOR_OPTION );
	delete_option( 'iso_pod_backfill_done' );

	delete_transient( 'iso_pod_zip_sweep' );
	delete_transient( 'iso_pod_shared_refresh' );
	delete_transient( ISO_POD_SIDEBAR_TERMS_KEY );
	delete_option( 'iso_pod_zip_last_sweep' );
	iso_pod_flush_asset_versions();
	iso_pod_delete_all_zips();
}
add_action( 'switch_theme', 'iso_pod_clear_schedules' );
