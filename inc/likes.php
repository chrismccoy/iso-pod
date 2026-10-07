<?php
/**
 * Post likes.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key holding a post's like count.
 */
define( 'ISO_POD_LIKES_KEY', '_iso_pod_likes' );

/**
 * User meta key holding the posts a signed-in visitor has liked.
 */
define( 'ISO_POD_USER_LIKES_KEY', '_iso_pod_liked_posts' );

/**
 * Get the stored like count for a post.
 */
function iso_pod_get_likes( $post_id ) {
	return absint( get_post_meta( absint( $post_id ), ISO_POD_LIKES_KEY, true ) );
}

/**
 * Get the post IDs the current user has liked.
 */
function iso_pod_liked_posts() {
	$user_id = get_current_user_id();

	if ( ! $user_id ) {
		return [];
	}

	$stored = get_user_meta( $user_id, ISO_POD_USER_LIKES_KEY );
	$ids    = [];

	foreach ( (array) $stored as $value ) {
		if ( is_array( $value ) ) {
			$ids = array_merge( $ids, array_map( 'absint', $value ) );

			continue;
		}

		$ids[] = absint( $value );
	}

	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * Whether the current visitor has already liked a post.
 */
function iso_pod_has_liked( $post_id ) {
	return in_array( absint( $post_id ), iso_pod_liked_posts(), true );
}

/**
 * Record a like for a post.
 */
function iso_pod_add_like( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id || 'publish' !== get_post_status( $post_id ) ) {
		return false;
	}

	$user_id = get_current_user_id();

	if ( $user_id ) {
		if ( iso_pod_has_liked( $post_id ) ) {
			return false;
		}

		add_user_meta( $user_id, ISO_POD_USER_LIKES_KEY, $post_id );
	}

	iso_pod_increment_meta( $post_id, ISO_POD_LIKES_KEY );

	return iso_pod_get_likes( $post_id );
}

/**
 * Register the like count so it can be read through the REST API.
 */
function iso_pod_register_like_meta() {
	register_post_meta(
		'post',
		ISO_POD_LIKES_KEY,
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
add_action( 'init', 'iso_pod_register_like_meta' );
