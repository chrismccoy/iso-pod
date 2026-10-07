<?php
/**
 * Static page.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="px-4 py-6">
	<?php
	while ( have_posts() ) :
		the_post();

		iso_pod_breadcrumbs();

		get_template_part( 'template-parts/content-page' );

		if ( iso_pod_comments_enabled() && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
	endwhile;
	?>
</div>

<?php
get_footer();
