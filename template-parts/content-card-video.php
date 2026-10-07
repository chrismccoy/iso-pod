<?php
/**
 * Video mode post card.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_id       = get_the_ID();
$iso_pod_duration = iso_pod_get_video_duration( $iso_pod_id );
$iso_pod_tone     = iso_pod_tone_class( $iso_pod_id );

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ip-card group' ); ?>>
	<a href="<?php the_permalink(); ?>" class="group/thumb block rounded-panel" tabindex="-1" aria-hidden="true">
		<div class="ip-thumb relative flex aspect-video items-center justify-center overflow-hidden rounded-panel border-2 border-isoright shadow-page-num <?php echo esc_attr( $iso_pod_tone ); ?>">

			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'iso-pod-card-video',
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
				<?php echo iso_pod_iso_shape( iso_pod_tone_key( $iso_pod_id ), 'lg' ); ?>
			<?php endif; ?>

			<?php if ( is_sticky() ) : ?>
				<span class="absolute right-2 top-2 z-10 inline-flex items-center gap-1.5 rounded bg-accleft px-1.5 py-0.5 font-mono text-[11px] font-bold uppercase text-white">
					<span class="h-1.5 w-1.5 rotate-45 bg-white motion-safe:animate-pulse"></span>
					<?php esc_html_e( 'Featured', 'iso-pod' ); ?>
				</span>
			<?php endif; ?>

			<?php if ( '' !== $iso_pod_duration ) : ?>
				<span class="absolute bottom-2 right-2 z-10 rounded bg-isoright px-1.5 py-0.5 font-mono text-[11px] font-bold text-white">
					<?php echo esc_html( $iso_pod_duration ); ?>
				</span>
			<?php endif; ?>

			<span class="absolute inset-0 z-[2] flex items-center justify-center opacity-0 transition-opacity group-hover/thumb:opacity-100 group-focus-visible/thumb:opacity-100" aria-hidden="true">
				<span class="inline-flex h-12 w-12 items-center justify-center rounded-[12px] border-2 border-isoright bg-white text-isoright shadow-iso-btn">
					<i class="fa-solid fa-play"></i>
				</span>
			</span>
		</div>
	</a>

	<div class="mt-4 min-w-0">
		<h2 class="text-[15px] font-bold leading-snug tracking-tight text-slate-900">
			<a href="<?php the_permalink(); ?>" class="inline-block py-[5px] md:py-0"><?php the_title(); ?></a>
		</h2>
		<?php
		iso_pod_card_meta_row( $iso_pod_id );
		iso_pod_card_taxonomy( $iso_pod_id );
		?>
	</div>
</article>
