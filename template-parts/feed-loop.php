<?php
/**
 * The card grid shared by every listing view.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_heading  = isset( $args['heading'] ) ? (string) $args['heading'] : '';
$iso_pod_gallery  = iso_pod_is_gallery_mode();
$iso_pod_card     = $iso_pod_gallery ? 'template-parts/content-card-gallery' : 'template-parts/content-card-video';
$iso_pod_grid     = iso_pod_card_grid_class();
$iso_pod_interval = iso_pod_sponsor_interval();
$iso_pod_place    = iso_pod_sponsor_position();
$iso_pod_part     = iso_pod_sponsor_part( iso_pod_sponsor_size() );
$iso_pod_slot     = [
	'context' => 'archive',
	'space'   => 'feed',
];
$iso_pod_index    = 0;

if ( ! have_posts() ) {
	get_template_part( 'template-parts/content-none' );

	return;
}

if ( iso_pod_sponsor_scope_allows( 'iso_pod_sponsor_top_scope' )
	&& iso_pod_sponsor_paged_allows( 'iso_pod_sponsor_top_' ) ) {
	get_template_part(
		iso_pod_sponsor_part( iso_pod_sponsor_top_size() ),
		null,
		[
			'context' => 'top',
			'lead'    => true,
			'space'   => 'feed',
		]
	);
}

if ( '' !== $iso_pod_heading ) :
	?>
	<h2 class="ip-eyebrow mb-6 text-lg font-bold tracking-tight text-slate-900">
		<?php echo esc_html( $iso_pod_heading ); ?>
	</h2>
	<?php
endif;
?>

<div class="<?php echo esc_attr( $iso_pod_grid ); ?>">
	<?php
	iso_pod_prime_card_terms( $GLOBALS['wp_query']->posts );

	while ( have_posts() ) :
		the_post();

		get_template_part( $iso_pod_card );

		$iso_pod_index++;

		$iso_pod_break = $iso_pod_interval
			&& 0 === $iso_pod_index % $iso_pod_interval
			&& $iso_pod_index < (int) $GLOBALS['wp_query']->post_count;

		if ( $iso_pod_break ) {
			echo '</div>';

			get_template_part( $iso_pod_part, null, $iso_pod_slot );

			printf( '<div class="%s">', esc_attr( $iso_pod_grid ) );
		}
	endwhile;
	?>
</div>

<?php
if ( 'end' === $iso_pod_place ) {
	get_template_part( $iso_pod_part, null, $iso_pod_slot );
}

get_template_part( 'template-parts/pagination' );

if ( 'after' === $iso_pod_place ) {
	get_template_part( $iso_pod_part, null, $iso_pod_slot );
}
