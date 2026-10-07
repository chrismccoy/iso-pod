<?php
/**
 * Video player shell.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$iso_pod_player  = isset( $args['player'] ) ? (string) $args['player'] : '';

if ( '' === $iso_pod_player ) {
	return;
}

$iso_pod_attachment = iso_pod_get_video_attachment( $iso_pod_post_id );
$iso_pod_duration   = iso_pod_get_video_duration( $iso_pod_post_id );
$iso_pod_meta       = $iso_pod_attachment instanceof WP_Post
	? wp_get_attachment_metadata( $iso_pod_attachment->ID )
	: [];

$iso_pod_facts = [];

if ( '' !== $iso_pod_duration ) {
	$iso_pod_facts[] = $iso_pod_duration;
}

if ( is_array( $iso_pod_meta ) && ! empty( $iso_pod_meta['height'] ) ) {
	$iso_pod_facts[] = absint( $iso_pod_meta['height'] ) . 'p';
}

if ( is_array( $iso_pod_meta ) && ! empty( $iso_pod_meta['filesize'] ) ) {
	$iso_pod_facts[] = size_format( (int) $iso_pod_meta['filesize'] );
}

$iso_pod_chip = 'inline-flex h-10 min-w-10 items-center justify-center gap-1.5 rounded-sharp px-2 font-mono text-xs font-bold text-white hover:bg-white/[.16] aria-pressed:bg-white aria-pressed:text-isoright md:h-9 md:min-w-9';

?>
<section aria-label="<?php esc_attr_e( 'Video player', 'iso-pod' ); ?>" class="ip-player-shell my-6 overflow-hidden rounded-panel border-2 border-isoright bg-screen shadow-iso-card">

	<header class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-isoright bg-paper px-4 py-3">
		<h2 class="m-0 inline-flex flex-wrap items-center gap-2 border-0 p-0 font-mono text-xs font-bold uppercase text-isoright">
			<i class="fa-solid fa-circle-play text-isoleft" aria-hidden="true"></i>
			<?php esc_html_e( 'Now playing', 'iso-pod' ); ?>
			<?php if ( $iso_pod_facts ) : ?>
				<span class="font-medium text-slate-500">
					<?php echo esc_html( implode( ' &middot; ', $iso_pod_facts ) ); ?>
				</span>
			<?php endif; ?>
		</h2>

		<?php if ( $iso_pod_attachment instanceof WP_Post ) : ?>
			<a href="<?php echo esc_url( (string) wp_get_attachment_url( $iso_pod_attachment->ID ) ); ?>" download class="inline-flex min-h-10 items-center gap-2 rounded-sharp border-2 border-isoright bg-white px-3 text-sm font-semibold text-isoright no-underline shadow-page-num hover:bg-paper md:min-h-0 md:py-1.5">
				<i class="fa-solid fa-download" aria-hidden="true"></i>
				<?php esc_html_e( 'Download video', 'iso-pod' ); ?>
			</a>
		<?php endif; ?>
	</header>

	<div class="ip-video-stage p-3 sm:p-4">
		<div class="ip-player relative" data-ip-player>
			<?php
			echo $iso_pod_player;
			?>

			<button type="button"
				class="ip-player-play absolute left-1/2 top-1/2 z-[3] hidden h-16 w-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-[16px] border-2 border-isoright bg-white text-xl text-isoright shadow-iso-btn-hover [&:not(.hidden)]:flex sm:h-[84px] sm:w-[84px] sm:rounded-[18px] sm:text-2xl"
				aria-label="<?php esc_attr_e( 'Play', 'iso-pod' ); ?>">
				<i class="fa-solid fa-play" aria-hidden="true"></i>
			</button>
		</div>
	</div>

	<footer class="ip-player-bar hidden flex-wrap items-center justify-between gap-3 border-t-2 border-isoright bg-isoright px-3 py-2 [&:not(.hidden)]:flex">
		<div class="ip-player-track relative hidden h-2 w-full cursor-pointer rounded-full bg-white/25 [&:not(.hidden)]:block"
			role="slider"
			tabindex="0"
			aria-label="<?php esc_attr_e( 'Seek', 'iso-pod' ); ?>"
			aria-valuemin="0"
			aria-valuemax="100"
			aria-valuenow="0"
			aria-valuetext="<?php esc_attr_e( '0% played', 'iso-pod' ); ?>">
			<span class="ip-player-fill relative block h-full w-0 rounded-full bg-gradient-to-r from-acctop to-white after:absolute after:-right-2 after:top-1/2 after:h-4 after:w-4 after:-translate-y-1/2 after:rotate-45 after:rounded-[3px] after:border-2 after:border-accleft after:bg-white after:content-['']" aria-hidden="true"></span>
		</div>

		<div class="flex flex-wrap items-center gap-1">
			<button type="button" class="ip-player-toggle <?php echo esc_attr( $iso_pod_chip ); ?>" aria-label="<?php esc_attr_e( 'Play', 'iso-pod' ); ?>">
				<i class="fa-solid fa-play" aria-hidden="true"></i>
			</button>

			<button type="button" class="ip-player-mute <?php echo esc_attr( $iso_pod_chip ); ?>" aria-label="<?php esc_attr_e( 'Mute', 'iso-pod' ); ?>" aria-pressed="false">
				<i class="fa-solid fa-volume-high" aria-hidden="true"></i>
			</button>

			<button type="button" class="ip-player-rate <?php echo esc_attr( $iso_pod_chip ); ?>" aria-label="<?php esc_attr_e( 'Playback speed', 'iso-pod' ); ?>">
				1.0&times;
			</button>

			<button type="button" class="ip-player-full <?php echo esc_attr( $iso_pod_chip ); ?>" aria-label="<?php esc_attr_e( 'Fullscreen', 'iso-pod' ); ?>" aria-pressed="false">
				<i class="fa-solid fa-expand" aria-hidden="true"></i>
			</button>
		</div>

		<p class="ip-player-time font-mono text-xs font-bold text-mist"></p>
	</footer>
</section>
