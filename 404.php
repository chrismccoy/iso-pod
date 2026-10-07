<?php
/**
 * The template for displaying 404 pages.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$iso_pod_recent = iso_pod_recent_query();

if ( $iso_pod_recent ) {
	iso_pod_prime_card_terms( $iso_pod_recent->posts );
}

$iso_pod_gallery = iso_pod_is_gallery_mode();
$iso_pod_card    = $iso_pod_gallery ? 'template-parts/content-card-gallery' : 'template-parts/content-card-video';
$iso_pod_grid    = $iso_pod_gallery
	? 'grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 xl:grid-cols-5'
	: 'grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4';
?>

<div class="px-4 py-6">

	<section class="mb-10 overflow-hidden rounded-panel border-2 border-isoright bg-gradient-to-br from-isoleft to-accleft p-5 text-white shadow-iso-card sm:p-8">
		<div class="grid gap-6 md:grid-cols-[1fr_auto] md:items-center">
			<div class="[&_nav_a]:!bg-white/15 [&_nav_a]:!text-white [&_nav_a]:!border-white/60 [&_nav_span]:!text-white">
				<?php iso_pod_breadcrumbs(); ?>

				<p class="inline-flex items-center gap-2 rounded bg-white px-2 py-1 font-mono text-xs font-bold uppercase text-accleft">
					<i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
					<?php esc_html_e( 'Error 404', 'iso-pod' ); ?>
				</p>

				<p class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">
					<?php esc_html_e( 'Page not found', 'iso-pod' ); ?>
				</p>

				<p class="mt-3 max-w-2xl text-white/85">
					<?php esc_html_e( 'Nothing lives at this address. Search below, or pick something from the recent posts.', 'iso-pod' ); ?>
				</p>

				<div class="mt-5 max-w-2xl [&_input]:!border-white [&_input]:bg-white [&_button]:bg-white [&_button]:!text-isoright [&_button]:shadow-iso-deep"><?php get_search_form(); ?></div>
			</div>
			<h1 class="order-first font-mono text-8xl font-bold leading-none text-white [text-shadow:-6px_6px_0_#2a4db5,-10px_10px_0_#1e3a8a] md:order-last md:text-9xl">404</h1>
		</div>
	</section>

	<?php if ( $iso_pod_recent && $iso_pod_recent->have_posts() ) : ?>
		<h2 class="ip-eyebrow mb-6 text-lg font-bold tracking-tight text-slate-900">
			<?php esc_html_e( 'Recently published', 'iso-pod' ); ?>
		</h2>

		<div class="<?php echo esc_attr( $iso_pod_grid ); ?>">
			<?php
			while ( $iso_pod_recent->have_posts() ) :
				$iso_pod_recent->the_post();

				get_template_part( $iso_pod_card );
			endwhile;

			wp_reset_postdata();
			?>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
