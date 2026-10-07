<?php
/**
 * Shown when a query returns no posts.
 */

defined( 'ABSPATH' ) || exit;

?>
<?php if ( ! is_search() ) : ?>
	<section class="rounded-panel border-2 border-isoright bg-white px-6 py-10 text-center shadow-iso-card sm:px-8">
		<p class="inline-flex items-center gap-2 rounded border border-lilac-line bg-lilac px-2 py-1 font-mono text-xs font-bold uppercase text-accright">
			<i class="fa-solid fa-circle-info" aria-hidden="true"></i>
			<?php esc_html_e( 'Nothing here', 'iso-pod' ); ?>
		</p>

		<h2 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">
			<?php esc_html_e( 'No posts found', 'iso-pod' ); ?>
		</h2>

		<p class="mx-auto mt-3 max-w-xl text-slate-600">
			<?php esc_html_e( 'There is nothing to show in this view yet.', 'iso-pod' ); ?>
		</p>

		<p class="mt-6">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-sharp bg-isoleft px-5 text-sm font-semibold text-white shadow-iso-btn hover:shadow-iso-btn-hover hover:[transform:translate(2px,-2px)] motion-reduce:hover:[transform:none] md:min-h-10">
				<i class="fa-solid fa-house" aria-hidden="true"></i>
				<?php esc_html_e( 'Back home', 'iso-pod' ); ?>
			</a>
		</p>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/suggestions',
	null,
	[
		'heading' => is_search()
			? __( 'Try these instead', 'iso-pod' )
			: __( 'Latest posts', 'iso-pod' ),
	]
);
