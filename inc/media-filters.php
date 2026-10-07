<?php
/**
 * Media output filters.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether media output should be re-rendered for the current request.
 */
function iso_pod_should_shell_media() {
	return is_singular( 'post' ) && in_the_loop() && is_main_query() && ! is_feed();
}

/**
 * Replace core gallery output with the theme's gallery shell.
 */
function iso_pod_gallery_shell( $output, $attr, $instance ) {
	unset( $attr, $instance );

	if ( ! iso_pod_should_shell_media() ) {
		return $output;
	}

	$post_id = get_the_ID();
	$ids     = iso_pod_get_gallery_ids( $post_id, 0 );

	if ( ! $ids ) {
		return $output;
	}

	ob_start();

	get_template_part(
		'template-parts/gallery-shell',
		null,
		[
			'post_id' => $post_id,
			'ids'     => $ids,
		]
	);

	return (string) ob_get_clean();
}
add_filter( 'post_gallery', 'iso_pod_gallery_shell', 10, 3 );

/**
 * Wrap core video output in the theme's player shell.
 */
function iso_pod_video_shell( $output, $atts ) {
	unset( $atts );

	if ( ! iso_pod_should_shell_media() ) {
		return $output;
	}

	ob_start();

	get_template_part(
		'template-parts/video-player',
		null,
		[
			'post_id' => get_the_ID(),
			'player'  => $output,
		]
	);

	return (string) ob_get_clean();
}
add_filter( 'wp_video_shortcode', 'iso_pod_video_shell', 10, 2 );

/**
 * Render the video shortcode with the browser's own player.
 */
function iso_pod_video_library() {
	return '';
}
add_filter( 'wp_video_shortcode_library', 'iso_pod_video_library' );

/**
 * Give the core video player a poster image when the post has a thumbnail.
 */
function iso_pod_video_poster( $out ) {
	if ( ! empty( $out['poster'] ) || ! is_singular( 'post' ) ) {
		return $out;
	}

	$poster = get_the_post_thumbnail_url( get_the_ID(), 'iso-pod-poster' );

	if ( $poster ) {
		$out['poster'] = $poster;
	}

	return $out;
}
add_filter( 'shortcode_atts_video', 'iso_pod_video_poster', 10, 1 );

/**
 * Lazy-load images inside post content, except the first one.
 */
function iso_pod_attachment_image_attributes( $attr, $attachment, $size ) {
	unset( $attachment );

	if ( 'iso-pod-poster' === $size ) {
		$attr['fetchpriority'] = 'high';
		unset( $attr['loading'] );

		return $attr;
	}

	if ( empty( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}

	if ( empty( $attr['decoding'] ) ) {
		$attr['decoding'] = 'async';
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'iso_pod_attachment_image_attributes', 10, 3 );
