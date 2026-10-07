<?php
/**
 * Roomy sponsor block, used in listing views and on single posts.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_context = isset( $args['context'] ) ? (string) $args['context'] : 'archive';
$iso_pod_sponsor = iso_pod_get_sponsor( $iso_pod_context );

if ( null === $iso_pod_sponsor ) {
	return;
}

$iso_pod_lead = ! empty( $args['lead'] );
$iso_pod_feed = isset( $args['space'] ) && 'feed' === $args['space'];

if ( $iso_pod_lead ) {
	$iso_pod_gap = $iso_pod_feed ? 'mb-10' : 'mb-6';
} else {
	$iso_pod_gap = $iso_pod_feed ? 'my-10' : 'mt-6';
}

$iso_pod_outer = 'relative ' . $iso_pod_gap . ' overflow-hidden rounded-panel border-2 border-accright bg-white shadow-iso-violet';

?>
<aside aria-label="<?php esc_attr_e( 'Sponsor', 'iso-pod' ); ?>"
	class="<?php echo esc_attr( $iso_pod_outer ); ?>">
	<div class="relative flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:p-8">
		<div class="min-w-0">
			<p class="inline-flex items-center gap-2 rounded border border-lilac-line bg-lilac px-2 py-1 font-mono text-xs font-bold uppercase text-accright">
				<i class="fa-solid fa-bullhorn" aria-hidden="true"></i>
				<?php echo esc_html( $iso_pod_sponsor['badge'] ); ?>
			</p>

			<h2 class="mt-3 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
				<?php echo esc_html( $iso_pod_sponsor['title'] ); ?>
			</h2>

			<?php if ( '' !== $iso_pod_sponsor['text'] ) : ?>
				<p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
					<?php echo esc_html( $iso_pod_sponsor['text'] ); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( '' !== $iso_pod_sponsor['url'] ) : ?>
			<a href="<?php echo esc_url( $iso_pod_sponsor['url'] ); ?>" rel="noopener sponsored external"
				class="inline-flex min-h-11 w-full shrink-0 items-center justify-center gap-2 self-start rounded-sharp bg-accleft px-5 text-sm font-semibold text-white shadow-iso-violet-sm hover:shadow-iso-violet hover:[transform:translate(2px,-2px)] motion-reduce:hover:[transform:none] sm:w-auto sm:self-auto md:min-h-10">
				<i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
				<?php echo esc_html( $iso_pod_sponsor['label'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</aside>
