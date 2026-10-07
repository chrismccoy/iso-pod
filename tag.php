<?php
/**
 * Tag archive.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$iso_pod_term = get_queried_object();
?>

<div class="px-4 py-6">
	<?php
	get_template_part( 'template-parts/hero-term' );

	get_template_part(
		'template-parts/feed-loop',
		null,
		[
			'heading' => $iso_pod_term instanceof WP_Term
				? sprintf(
					__( 'Tagged #%s', 'iso-pod' ),
					$iso_pod_term->name
				)
				: __( 'Posts', 'iso-pod' ),
		]
	);
	?>
</div>

<?php
get_footer();
