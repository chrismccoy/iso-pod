<?php
/**
 * Hero for search results.
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$iso_pod_found = (int) $wp_query->found_posts;

?>
<section class="mb-10 grid overflow-hidden rounded-panel border-2 border-isoright bg-white shadow-iso-card md:grid-cols-[1fr_1fr]">
	<div class="p-5 sm:p-8">
		<?php iso_pod_breadcrumbs(); ?>

		<p class="inline-flex items-center gap-2 rounded bg-isoright px-2 py-1 font-mono text-xs font-bold uppercase text-white">
			<i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
			<?php esc_html_e( 'Search', 'iso-pod' ); ?>
		</p>

		<h1 class="mt-3 text-hero font-bold text-slate-900">
			<?php esc_html_e( 'Search results', 'iso-pod' ); ?>
		</h1>
	</div>
	<div class="flex flex-col justify-center gap-4 border-t-2 border-isoright bg-isoright p-5 text-white sm:p-8 md:border-l-2 md:border-t-0">
		<div class="[&_input]:bg-white [&_input]:!border-white [&_button]:bg-white [&_button]:!text-isoright [&_button]:shadow-iso-deep"><?php get_search_form(); ?></div>
		<p class="font-mono text-xs uppercase text-mist">
			<?php
			printf(
				esc_html( _n( '%1$s result for &ldquo;%2$s&rdquo;', '%1$s results for &ldquo;%2$s&rdquo;', $iso_pod_found, 'iso-pod' ) ),
				'<strong class="text-white">' . esc_html( number_format_i18n( $iso_pod_found ) ) . '</strong>',
				esc_html( get_search_query() )
			);
			?>
		</p>
	</div>
</section>
