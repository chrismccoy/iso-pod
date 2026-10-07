<?php
/**
 * Related posts shown at the end of a single post.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_gallery = iso_pod_is_gallery_mode();
$iso_pod_ids     = iso_pod_get_related_ids( get_the_ID(), iso_pod_related_limit() );

if ( ! $iso_pod_ids ) {
	return;
}

$iso_pod_query = new WP_Query(
	[
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => $iso_pod_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $iso_pod_ids ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	]
);

if ( ! $iso_pod_query->have_posts() ) {
	wp_reset_postdata();

	return;
}

iso_pod_prime_card_terms( $iso_pod_query->posts );

$iso_pod_card = $iso_pod_gallery ? 'template-parts/content-card-gallery' : 'template-parts/content-card-video';
$iso_pod_grid = $iso_pod_gallery
	? 'grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 xl:grid-cols-5'
	: 'grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 xl:grid-cols-4';

?>
<section aria-labelledby="ip-related-heading" class="mt-12">
	<h2 id="ip-related-heading" class="ip-eyebrow mb-6 text-lg font-bold tracking-tight text-slate-900">
		<?php echo esc_html( $iso_pod_gallery ? __( 'Related galleries', 'iso-pod' ) : __( 'Related videos', 'iso-pod' ) ); ?>
	</h2>

	<div class="<?php echo esc_attr( $iso_pod_grid ); ?>">
		<?php
		while ( $iso_pod_query->have_posts() ) :
			$iso_pod_query->the_post();

			get_template_part( $iso_pod_card );
		endwhile;

		wp_reset_postdata();
		?>
	</div>
</section>
