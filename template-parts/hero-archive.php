<?php
/**
 * Hero for date archives.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_is_gallery = iso_pod_is_gallery_mode();
$iso_pod_year       = (int) get_query_var( 'year' );
$iso_pod_month      = (int) get_query_var( 'monthnum' );

?>
<section class="mb-10 grid overflow-hidden rounded-panel border-2 border-isoright bg-white shadow-iso-card md:grid-cols-[1fr_auto]">
	<div class="p-5 sm:p-8">
		<?php iso_pod_breadcrumbs(); ?>

		<p class="inline-flex items-center gap-2 rounded bg-isoleft px-2 py-1 font-mono text-xs font-bold uppercase text-white">
			<i class="fa-solid <?php echo esc_attr( $iso_pod_is_gallery ? 'fa-images' : 'fa-video' ); ?>" aria-hidden="true"></i>
			<?php echo esc_html( $iso_pod_is_gallery ? __( 'Gallery archive', 'iso-pod' ) : __( 'Video archive', 'iso-pod' ) ); ?>
		</p>

		<h1 class="mt-3 text-hero font-bold text-slate-900"><?php the_archive_title(); ?></h1>

		<?php the_archive_description( '<div class="ip-copy mt-3 max-w-2xl">', '</div>' ); ?>
	</div>
	<?php if ( is_month() && $iso_pod_year && $iso_pod_month ) : ?>
		<div class="hidden border-l-2 border-isoright bg-isoleft p-6 text-white sm:block md:p-8">
			<?php iso_pod_month_calendar( $iso_pod_year, $iso_pod_month ); ?>
		</div>
	<?php endif; ?>
</section>
