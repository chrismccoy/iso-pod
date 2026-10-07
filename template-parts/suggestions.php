<?php
/**
 * A row of recent posts for no search resultss
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_heading = isset( $args['heading'] ) ? (string) $args['heading'] : __( 'Try these instead', 'iso-pod' );

$iso_pod_picks = iso_pod_recent_query();

if ( ! $iso_pod_picks || ! $iso_pod_picks->have_posts() ) {
	wp_reset_postdata();

	return;
}

$iso_pod_card = iso_pod_is_gallery_mode()
	? 'template-parts/content-card-gallery'
	: 'template-parts/content-card-video';

?>
<section class="mt-2" aria-label="<?php echo esc_attr( $iso_pod_heading ); ?>">
	<h2 class="ip-eyebrow mb-6 text-lg font-bold tracking-tight text-slate-900">
		<?php echo esc_html( $iso_pod_heading ); ?>
	</h2>

	<div class="<?php echo esc_attr( iso_pod_card_grid_class() ); ?>">
		<?php
		iso_pod_prime_card_terms( $iso_pod_picks->posts );

		while ( $iso_pod_picks->have_posts() ) :
			$iso_pod_picks->the_post();

			get_template_part( $iso_pod_card );
		endwhile;
		?>
	</div>
</section>
<?php

wp_reset_postdata();
