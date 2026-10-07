<?php
/**
 * One tile on the categories directory page.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_term = isset( $args['term'] ) ? $args['term'] : null;

if ( ! $iso_pod_term instanceof WP_Term ) {
	return;
}

$iso_pod_is_gallery = iso_pod_is_gallery_mode();
$iso_pod_image_id   = iso_pod_get_term_image_id( $iso_pod_term->term_id );
$iso_pod_icon       = iso_pod_get_term_icon( $iso_pod_term->term_id );
$iso_pod_tone       = iso_pod_tone_class( $iso_pod_term->term_id );
$iso_pod_aspect     = $iso_pod_is_gallery ? 'aspect-[3/4]' : 'aspect-video';
$iso_pod_wrapper    = $iso_pod_is_gallery ? 'group/thumb block pb-3 pl-3' : 'group/thumb block';
$iso_pod_stack      = $iso_pod_is_gallery ? 'ip-stack-wrap' : '';
$iso_pod_tint       = iso_pod_term_tint( $iso_pod_term->term_id, 'chip' );

?>
<article class="ip-card group">
	<a href="<?php echo esc_url( (string) get_category_link( $iso_pod_term->term_id ) ); ?>"
		class="<?php echo esc_attr( $iso_pod_wrapper ); ?>"
		aria-label="<?php echo esc_attr( sprintf(  __( '%s category', 'iso-pod' ), $iso_pod_term->name ) ); ?>">
		<div class="<?php echo esc_attr( $iso_pod_stack ); ?>">
		<div class="ip-thumb relative flex items-center justify-center overflow-hidden rounded-panel border-2 border-isoright <?php echo esc_attr( $iso_pod_is_gallery ? '' : 'shadow-page-num ' ); ?><?php echo esc_attr( $iso_pod_aspect . ' ' . $iso_pod_tone ); ?>">

			<?php if ( $iso_pod_image_id ) : ?>
				<?php
				echo wp_get_attachment_image(
					$iso_pod_image_id,
					$iso_pod_is_gallery ? 'iso-pod-card-gallery' : 'iso-pod-card-video',
					false,
					[
						'class'    => 'absolute inset-0 h-full w-full object-cover',
						'loading'  => 'lazy',
						'decoding' => 'async',
						'alt'      => '',
					]
				);
				?>
			<?php else : ?>
				<?php echo iso_pod_iso_shape( iso_pod_tone_key( $iso_pod_term->term_id ), 'md' ); ?>
			<?php endif; ?>

			<?php if ( '' !== $iso_pod_icon ) : ?>
				<span class="absolute right-2 top-2 z-[3] inline-flex h-10 w-10 items-center justify-center rounded-[8px] border-2 border-isoright bg-white text-isoleft shadow-page-num" aria-hidden="true">
					<?php echo wp_kses_post( iso_pod_get_icon( $iso_pod_icon, '' ) ); ?>
				</span>
			<?php endif; ?>

			<span class="absolute inset-x-0 top-1/2 z-[2] -translate-y-1/2 bg-codebg/90 py-2 text-center font-mono text-xs font-bold uppercase text-white opacity-0 transition-opacity group-hover/thumb:opacity-100 group-focus-visible/thumb:opacity-100" aria-hidden="true">
				<i class="fa-solid fa-expand mr-1.5"></i><?php esc_html_e( 'View', 'iso-pod' ); ?>
			</span>
		</div>
		</div>
		<div class="mt-3 flex items-center gap-2">
			<span class="inline-flex h-[26px] w-[26px] shrink-0 items-center justify-center rounded-[7px] border text-[12px] <?php echo esc_attr( $iso_pod_tint ); ?>" aria-hidden="true">
				<?php echo wp_kses_post( iso_pod_get_icon( '' !== $iso_pod_icon ? $iso_pod_icon : 'fa-folder', '' ) ); ?>
			</span>
			<span class="min-w-0 truncate font-bold tracking-tight text-slate-900 group-hover/thumb:text-isoleft"><?php echo esc_html( $iso_pod_term->name ); ?></span>
			<span class="ml-auto shrink-0 rounded bg-white px-2 font-mono text-xs text-isoright">
				<?php
				printf(
					esc_html(
						$iso_pod_is_gallery
							? _n( '%s set', '%s sets', (int) $iso_pod_term->count, 'iso-pod' )
							: _n( '%s video', '%s videos', (int) $iso_pod_term->count, 'iso-pod' )
					),
					esc_html( number_format_i18n( $iso_pod_term->count ) )
				);
				?>
			</span>
		</div>
	</a>
</article>
