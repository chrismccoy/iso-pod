<?php
/**
 * Gallery mode post card.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_id    = get_the_ID();
$iso_pod_count = iso_pod_get_gallery_count( $iso_pod_id );
$iso_pod_tone  = iso_pod_tone_class( $iso_pod_id );

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ip-card group' ); ?>>
	<a href="<?php the_permalink(); ?>" class="group/thumb block pl-3 pb-3" tabindex="-1" aria-hidden="true">
		<div class="ip-stack-wrap">
			<div class="ip-thumb relative flex aspect-[3/4] items-center justify-center overflow-hidden rounded-panel border-2 border-isoright <?php echo esc_attr( $iso_pod_tone ); ?>">

				<?php if ( has_post_thumbnail() ) : ?>
					<?php
					the_post_thumbnail(
						'iso-pod-card-gallery',
						[
							'class'    => 'absolute inset-0 h-full w-full object-cover',
							'loading'  => 'lazy',
							'decoding' => 'async',
							'alt'      => '',
						]
					);
					?>
				<?php else : ?>
					<span class="absolute left-2 top-2 z-10 rounded bg-white px-1.5 py-0.5 font-mono text-[10px] font-bold uppercase text-isoright"><?php echo esc_html( wp_trim_words( get_the_title(), 2, '' ) ); ?></span>
					<?php echo iso_pod_iso_shape( iso_pod_tone_key( $iso_pod_id ), 'md' ); ?>
				<?php endif; ?>

				<span class="pointer-events-none absolute right-2 top-2 z-[3] hidden rounded bg-isoright px-1.5 py-0.5 font-mono text-[10px] font-bold text-white sm:block">
					<?php echo esc_html( get_the_date( "'y m d" ) ); ?>
				</span>

				<?php if ( is_sticky() ) : ?>
					<span class="absolute left-2 top-2 z-10 inline-flex items-center gap-1.5 rounded bg-accleft px-1.5 py-0.5 font-mono text-[11px] font-bold uppercase text-white">
						<span class="h-1.5 w-1.5 rotate-45 bg-white motion-safe:animate-pulse"></span>
						<?php esc_html_e( 'Featured', 'iso-pod' ); ?>
					</span>
				<?php endif; ?>

				<span class="absolute inset-x-0 bottom-0 z-[3] flex items-center justify-between gap-2 border-t-2 border-isoright bg-isoright px-2 py-1.5">
					<span class="flex gap-[3px]" aria-hidden="true">
						<i class="block h-3 w-3 rounded-[2px] border border-white/40 bg-isotop"></i>
						<i class="block h-3 w-3 rounded-[2px] border border-white/40 bg-acctop"></i>
						<i class="block h-3 w-3 rounded-[2px] border border-white/40 bg-white"></i>
					</span>
					<?php if ( $iso_pod_count ) : ?>
						<span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold text-white">
							<i class="fa-solid fa-images" aria-hidden="true"></i>
							<?php echo esc_html( number_format_i18n( $iso_pod_count ) ); ?>
						</span>
					<?php endif; ?>
				</span>

				<span class="absolute inset-x-0 top-1/2 z-[2] -translate-y-1/2 bg-codebg/90 py-2 text-center font-mono text-xs font-bold uppercase text-white opacity-0 transition-opacity group-hover/thumb:opacity-100 group-focus-visible/thumb:opacity-100" aria-hidden="true">
					<i class="fa-solid fa-expand mr-1.5"></i><?php esc_html_e( 'View', 'iso-pod' ); ?>
				</span>
			</div>
		</div>
	</a>

	<div class="mt-2 min-w-0 pl-3">
		<h2 class="text-[15px] font-bold leading-snug tracking-tight text-slate-900">
			<a href="<?php the_permalink(); ?>" class="inline-block py-[5px] md:py-0"><?php the_title(); ?></a>
		</h2>
		<?php
		iso_pod_card_meta_row( $iso_pod_id );
		iso_pod_card_taxonomy( $iso_pod_id );
		?>
	</div>
</article>
