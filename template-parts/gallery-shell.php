<?php
/**
 * Gallery shell.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$iso_pod_ids     = isset( $args['ids'] ) ? (array) $args['ids'] : iso_pod_get_gallery_ids( $iso_pod_post_id, 0 );

if ( ! $iso_pod_ids ) {
	return;
}

$iso_pod_total = count( $iso_pod_ids );

$iso_pod_limit = max( 1, (int) apply_filters( 'iso_pod_gallery_render_limit', 36 ) );
$iso_pod_shown = array_slice( $iso_pod_ids, 0, $iso_pod_limit );

iso_pod_prime_gallery_ids( $iso_pod_shown );

$iso_pod_bytes = iso_pod_get_gallery_bytes( $iso_pod_post_id );

?>
<section aria-label="<?php esc_attr_e( 'Gallery', 'iso-pod' ); ?>" class="my-6 overflow-hidden rounded-panel border-2 border-isoright bg-white shadow-iso-card">

	<header class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-dashed border-b-indigo-200 bg-paper px-4 py-3">
		<h2 class="m-0 inline-flex flex-wrap items-center gap-2 border-0 p-0 font-mono text-xs font-bold uppercase text-isoright">
			<i class="fa-solid fa-images text-isoleft" aria-hidden="true"></i>
			<?php esc_html_e( 'Gallery', 'iso-pod' ); ?>
			<span class="font-medium text-slate-500">
				<?php
				printf(
					esc_html__( '%1$s photos &middot; %2$s', 'iso-pod' ),
					esc_html( number_format_i18n( $iso_pod_total ) ),
					esc_html( size_format( $iso_pod_bytes ) )
				);
				?>
			</span>
		</h2>

		<?php if ( iso_pod_zip_supported() ) : ?>
			<button type="button" class="inline-flex min-h-10 items-center gap-2 rounded-sharp border-2 border-isoright bg-isoright px-4 text-sm font-semibold text-white shadow-iso-press hover:[transform:translate(1px,-1px)] active:[transform:translate(-2px,2px)] active:shadow-none disabled:opacity-60 motion-reduce:hover:[transform:none] md:min-h-9 ip-zip" data-post="<?php echo esc_attr( (string) $iso_pod_post_id ); ?>">
				<i class="fa-solid fa-file-zipper" aria-hidden="true"></i>
				<span class="ip-zip-label"><?php esc_html_e( 'Download ZIP', 'iso-pod' ); ?></span>
			</button>
		<?php endif; ?>
	</header>

	<div class="p-4">
		<div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6">
			<?php foreach ( $iso_pod_shown as $iso_pod_index => $iso_pod_attachment_id ) : ?>
				<?php
				$iso_pod_full = wp_get_attachment_image_url( $iso_pod_attachment_id, 'full' );
				$iso_pod_alt  = get_post_meta( $iso_pod_attachment_id, '_wp_attachment_image_alt', true );
				?>
				<a href="<?php echo esc_url( (string) $iso_pod_full ); ?>"
					class="ip-card group/thumb block"
					aria-label="<?php echo esc_attr( sprintf(  __( 'Open image %1$s of %2$s', 'iso-pod' ), number_format_i18n( $iso_pod_index + 1 ), number_format_i18n( $iso_pod_total ) ) ); ?>">
					<div class="ip-thumb relative flex aspect-[3/4] items-center justify-center overflow-hidden rounded-[10px] border-2 border-isoright shadow-page-num <?php echo esc_attr( iso_pod_tone_class( $iso_pod_attachment_id ) ); ?>">
						<?php
						echo wp_get_attachment_image(
							$iso_pod_attachment_id,
							'iso-pod-tile',
							false,
							[
								'class'    => 'absolute inset-0 h-full w-full object-cover',
								'loading'  => $iso_pod_index < 6 ? 'eager' : 'lazy',
								'decoding' => 'async',
								'alt'      => is_string( $iso_pod_alt ) ? $iso_pod_alt : '',
							]
						);
						?>

												<span class="absolute bottom-2 left-2 z-10 rounded bg-isoright px-1.5 py-0.5 font-mono text-[11px] font-bold text-white">
							<?php echo esc_html( number_format_i18n( $iso_pod_index + 1 ) ); ?>
						</span>

						<span class="pointer-events-none absolute inset-x-1.5 top-1.5 z-[3] flex justify-between opacity-0 transition-opacity group-hover/thumb:opacity-100" aria-hidden="true">
							<span class="h-3.5 w-3.5 border-l-2 border-t-2 border-white"></span>
							<span class="h-3.5 w-3.5 border-r-2 border-t-2 border-white"></span>
						</span>
						<span class="pointer-events-none absolute inset-x-1.5 bottom-1.5 z-[3] flex justify-between opacity-0 transition-opacity group-hover/thumb:opacity-100" aria-hidden="true">
							<span class="h-3.5 w-3.5 border-b-2 border-l-2 border-white"></span>
							<span class="h-3.5 w-3.5 border-b-2 border-r-2 border-white"></span>
						</span>

						<span class="absolute inset-x-0 top-1/2 z-[2] flex -translate-y-1/2 items-center justify-center bg-codebg/90 py-2 opacity-0 transition-opacity group-hover/thumb:opacity-100 group-focus-visible/thumb:opacity-100" aria-hidden="true">
							<span class="inline-flex items-center gap-1.5 font-mono text-xs font-bold uppercase text-white">
								<i class="fa-solid fa-expand"></i> <?php esc_html_e( 'View', 'iso-pod' ); ?>
							</span>
						</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<footer class="flex flex-wrap items-center justify-between gap-3 border-t-2 border-dashed border-t-indigo-200 bg-paper px-4 py-3">
		<p class="font-mono text-xs uppercase text-slate-500">
			<?php
			if ( count( $iso_pod_shown ) < $iso_pod_total ) {
				printf(
					esc_html__( 'showing %1$s of %2$s photos', 'iso-pod' ),
					esc_html( number_format_i18n( count( $iso_pod_shown ) ) ),
					esc_html( number_format_i18n( $iso_pod_total ) )
				);
			} else {
				printf(
					esc_html( _n( 'showing %s photo', 'showing %s photos', $iso_pod_total, 'iso-pod' ) ),
					esc_html( number_format_i18n( $iso_pod_total ) )
				);
			}
			?>
		</p>
		<p class="ip-zip-status font-mono text-xs font-bold uppercase text-accleft" role="status" aria-live="polite"></p>
	</footer>
</section>
