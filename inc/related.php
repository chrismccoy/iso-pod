<?php
/**
 * Related posts.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Term meta key holding a term's cache version.
 */
define( 'ISO_POD_TERM_VERSION_KEY', '_iso_pod_version' );

/**
 * Post meta key holding a post's cached related list.
 */
define( 'ISO_POD_RELATED_KEY', '_iso_pod_related' );

/**
 * Get the IDs of one post's terms in a taxonomy, from the object term cache.
 */
function iso_pod_term_ids( $post_id, $taxonomy ) {
	$terms = get_the_terms( absint( $post_id ), $taxonomy );

	if ( ! is_array( $terms ) ) {
		return [];
	}

	$ids = [];

	foreach ( $terms as $term ) {
		$ids[] = (int) $term->term_id;
	}

	return $ids;
}

/**
 * Get the terms a post belongs to, once per request.
 */
function iso_pod_post_terms( $post_id ) {
	static $cache = [];

	$post_id = absint( $post_id );

	if ( isset( $cache[ $post_id ] ) ) {
		return $cache[ $post_id ];
	}

	$categories = iso_pod_term_ids( $post_id, 'category' );
	$tags       = iso_pod_term_ids( $post_id, 'post_tag' );
	$all        = array_values( array_unique( array_merge( $categories, $tags ) ) );

	sort( $all, SORT_NUMERIC );

	$cache[ $post_id ] = [
		'categories' => $categories,
		'tags'       => $tags,
		'all'        => $all,
	];

	return $cache[ $post_id ];
}

/**
 * Build the cache for one post's related list.
 */
function iso_pod_related_fingerprint( $term_ids ) {
	$parts = [];

	if ( ! $term_ids ) {
		return md5( '' );
	}

	update_termmeta_cache( $term_ids );

	foreach ( $term_ids as $term_id ) {
		$parts[] = $term_id . ':' . absint( get_term_meta( $term_id, ISO_POD_TERM_VERSION_KEY, true ) );
	}

	return md5( implode( ',', $parts ) );
}

/**
 * How many related posts the current display mode asks for.
 */
function iso_pod_related_limit() {
	return iso_pod_is_gallery_mode() ? 5 : 4;
}

/**
 * Whether this request is one that should rebuild a stale related list.
 */
function iso_pod_may_rebuild_related() {
	if ( wp_doing_cron() || is_admin() ) {
		return true;
	}

	return defined( 'WP_CLI' ) && WP_CLI;
}

/**
 * Get related post IDs for a post.
 */
function iso_pod_get_related_ids( $post_id, $limit = 5 ) {
	$post_id     = absint( $post_id );
	$limit       = max( 1, absint( $limit ) );
	$terms       = iso_pod_post_terms( $post_id );
	$categories  = $terms['categories'];
	$tags        = $terms['tags'];
	$fingerprint = iso_pod_related_fingerprint( $terms['all'] );
	$cached      = get_post_meta( $post_id, ISO_POD_RELATED_KEY, true );

	$stored = is_array( $cached ) && isset( $cached['fingerprint'], $cached['limit'], $cached['ids'] )
		? array_map( 'absint', (array) $cached['ids'] )
		: [];

	if ( $stored && $fingerprint === $cached['fingerprint'] && (int) $cached['limit'] === $limit ) {
		return $stored;
	}

	if ( $stored && ! iso_pod_may_rebuild_related() ) {
		return array_slice( $stored, 0, $limit );
	}

	$ids = [];

	if ( $categories || $tags ) {
		$tax_query = [ 'relation' => 'OR' ];

		if ( $categories ) {
			$tax_query[] = [
				'taxonomy' => 'category',
				'field'    => 'term_id',
				'terms'    => $categories,
			];
		}

		if ( $tags ) {
			$tax_query[] = [
				'taxonomy' => 'post_tag',
				'field'    => 'term_id',
				'terms'    => $tags,
			];
		}

		$query = new WP_Query(
			[
				'post_type'              => 'post',
				'post_status'            => 'publish',
				'posts_per_page'         => $limit + 1,
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'orderby'                => 'date',
				'order'                  => 'DESC',
				'fields'                 => 'ids',
				'tax_query'              => $tax_query,
			]
		);

		$ids = array_map( 'absint', (array) $query->posts );
		$ids = array_values( array_diff( $ids, [ $post_id ] ) );
		$ids = array_slice( $ids, 0, $limit );
	}

	if ( count( $ids ) < $limit ) {
		$fallback = get_posts(
			[
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $limit + 1,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'fields'              => 'ids',
			]
		);

		$fallback = array_diff( array_map( 'absint', (array) $fallback ), array_merge( [ $post_id ], $ids ) );

		$ids = array_merge( $ids, array_slice( array_values( $fallback ), 0, $limit - count( $ids ) ) );
	}

	$ids = array_slice( array_values( array_unique( $ids ) ), 0, $limit );

	update_post_meta(
		$post_id,
		ISO_POD_RELATED_KEY,
		[
			'fingerprint' => $fingerprint,
			'limit'       => $limit,
			'ids'         => $ids,
		]
	);

	return $ids;
}

/**
 * Advance the cache version of a set of terms.
 */
function iso_pod_version_terms( $term_ids ) {
	$bumped = [];

	foreach ( array_unique( array_map( 'absint', (array) $term_ids ) ) as $term_id ) {
		if ( ! $term_id ) {
			continue;
		}

		$version = absint( get_term_meta( $term_id, ISO_POD_TERM_VERSION_KEY, true ) );

		update_term_meta( $term_id, ISO_POD_TERM_VERSION_KEY, $version + 1 );

		$bumped[] = $term_id;
	}

	if ( ! $bumped ) {
		return;
	}

	if ( function_exists( 'iso_pod_queue_terms' ) ) {
		iso_pod_queue_terms( $bumped );
	}
}

/**
 * Delete the cached lists of the terms a post just joined or left.
 */
function iso_pod_version_changed_terms( $object_id, $terms, $tt_ids, $taxonomy, $append, $old_tt_ids ) {
	unset( $terms, $append );

	if ( ! in_array( $taxonomy, [ 'category', 'post_tag' ], true ) ) {
		return;
	}

	if ( 'post' !== get_post_type( $object_id ) ) {
		return;
	}

	$changed = array_merge(
		array_diff( (array) $tt_ids, (array) $old_tt_ids ),
		array_diff( (array) $old_tt_ids, (array) $tt_ids )
	);

	if ( ! $changed ) {
		return;
	}

	$term_ids = get_terms(
		[
			'taxonomy'               => $taxonomy,
			'term_taxonomy_id'       => array_map( 'intval', $changed ),
			'hide_empty'             => false,
			'fields'                 => 'ids',
			'update_term_meta_cache' => false,
		]
	);

	if ( is_wp_error( $term_ids ) ) {
		return;
	}

	iso_pod_version_terms( $term_ids );
}
add_action( 'set_object_terms', 'iso_pod_version_changed_terms', 20, 6 );

/**
 * Delete the cached lists of a deleted post's terms.
 */
function iso_pod_flush_related_cache( $post_id = 0, $post = null ) {
	$post_id = absint( $post_id );

	if ( ! $post_id ) {
		return;
	}

	$type = $post instanceof WP_Post ? $post->post_type : get_post_type( $post_id );

	if ( 'post' !== $type ) {
		return;
	}

	$stored = get_post_meta( $post_id, ISO_POD_ADJACENT_KEY, true );

	iso_pod_forget_adjacent( $post_id );

	if ( is_array( $stored ) ) {
		foreach ( $stored as $iso_pod_neighbour ) {
			if ( absint( $iso_pod_neighbour ) ) {
				iso_pod_forget_adjacent( absint( $iso_pod_neighbour ) );

				iso_pod_queue_rebuild( absint( $iso_pod_neighbour ) );
			}
		}
	}

	$terms = iso_pod_post_terms( $post_id );

	iso_pod_version_terms( $terms['all'] );
}
add_action( 'deleted_post', 'iso_pod_flush_related_cache', 20, 2 );

/**
 * Invalidate a post's values and queue a rebuild.
 */
function iso_pod_flush_post_cache( $post_id ) {
	$post_id = absint( $post_id );

	delete_transient( ISO_POD_RECENT_KEY );

	iso_pod_queue_rebuild( $post_id );

	$stored = get_post_meta( $post_id, ISO_POD_ADJACENT_KEY, true );

	iso_pod_forget_adjacent( $post_id );

	if ( is_array( $stored ) ) {
		foreach ( $stored as $iso_pod_neighbour ) {
			if ( absint( $iso_pod_neighbour ) ) {
				iso_pod_forget_adjacent( absint( $iso_pod_neighbour ) );

				iso_pod_queue_rebuild( absint( $iso_pod_neighbour ) );
			}
		}
	}
}
add_action( 'save_post_post', 'iso_pod_flush_post_cache', 20, 1 );

/**
 * Queue a rebuild of an attachment's parent post.
 */
function iso_pod_flush_attachment_parent( $attachment_id ) {
	$parent = (int) get_post_field( 'post_parent', absint( $attachment_id ) );

	if ( $parent && 'post' === get_post_type( $parent ) ) {
		iso_pod_flush_post_cache( $parent );
	}
}
add_action( 'add_attachment', 'iso_pod_flush_attachment_parent', 20, 1 );
add_action( 'edit_attachment', 'iso_pod_flush_attachment_parent', 20, 1 );
add_action( 'delete_attachment', 'iso_pod_flush_attachment_parent', 20, 1 );
