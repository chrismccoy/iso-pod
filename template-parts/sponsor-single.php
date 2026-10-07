<?php
/**
 * Sponsor block, above a single post, and under the media on single posts.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_context = isset( $args['context'] ) ? (string) $args['context'] : 'single';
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
	<div class="relative flex flex-wrap items-center gap-x-6 gap-y-4 p-5">
		<p class="inline-flex shrink-0 items-center gap-2 rounded border border-lilac-line bg-lilac px-2 py-1 font-mono text-xs font-bold uppercase text-accright">
			<i class="fa-solid fa-bullhorn" aria-hidden="true"></i>
			<?php echo esc_html( $iso_pod_sponsor['badge'] ); ?>
		</p>

		<p class="min-w-0 basis-full text-sm leading-relaxed text-slate-600 sm:basis-0 sm:flex-1">
			<strong class="text-slate-900"><?php echo esc_html( $iso_pod_sponsor['title'] ); ?></strong>
			<?php if ( '' !== $iso_pod_sponsor['text'] ) : ?>
				&mdash; <?php echo esc_html( $iso_pod_sponsor['text'] ); ?>
			<?php endif; ?>
		</p>

		<?php if ( '' !== $iso_pod_sponsor['url'] ) : ?>
			<a href="<?php echo esc_url( $iso_pod_sponsor['url'] ); ?>" rel="noopener sponsored external"
				class="inline-flex min-h-11 w-full shrink-0 items-center justify-center gap-2 rounded-sharp bg-accleft px-5 text-sm font-semibold text-white shadow-iso-violet-sm hover:shadow-iso-violet hover:[transform:translate(2px,-2px)] motion-reduce:hover:[transform:none] sm:w-auto sm:self-auto md:min-h-10">
				<?php echo esc_html( $iso_pod_sponsor['label'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</aside>
