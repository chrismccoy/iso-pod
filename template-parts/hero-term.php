<?php
/**
 * Hero for category and tag archives.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_term = get_queried_object();

if ( ! $iso_pod_term instanceof WP_Term ) {
	return;
}

$iso_pod_is_category = 'category' === $iso_pod_term->taxonomy;
$iso_pod_icon        = $iso_pod_is_category
	? iso_pod_get_term_icon( $iso_pod_term->term_id )
	: 'fa-hashtag';
$iso_pod_iso         = '[transform:rotateX(60deg)_rotateZ(-45deg)] [transform-style:preserve-3d]';

?>
<?php if ( $iso_pod_is_category ) : ?>
	<section class="mb-10 grid overflow-hidden rounded-panel border-2 border-isoright bg-white shadow-iso-card md:grid-cols-[1fr_auto]">
		<div class="p-5 sm:p-8">
			<?php iso_pod_breadcrumbs(); ?>

			<div class="flex items-start gap-4">
				<span class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border-2 border-isoright bg-white text-2xl text-isoleft shadow-iso-btn sm:h-16 sm:w-16" aria-hidden="true">
					<?php echo wp_kses_post( iso_pod_get_icon( $iso_pod_icon, '' ) ); ?>
				</span>
				<div class="min-w-0">
					<p class="font-mono text-xs font-bold uppercase text-isoright"><?php esc_html_e( 'Category', 'iso-pod' ); ?></p>
					<h1 class="mt-1 break-words text-hero font-bold text-slate-900"><?php echo esc_html( $iso_pod_term->name ); ?></h1>
				</div>
			</div>

			<?php if ( '' !== $iso_pod_term->description ) : ?>
				<div class="ip-copy mt-4 max-w-2xl"><?php echo wp_kses_post( wpautop( $iso_pod_term->description ) ); ?></div>
			<?php endif; ?>
		</div>
		<div class="hidden w-[280px] items-center justify-center border-l-2 border-isoright bg-gradient-to-br from-isotop to-accleft md:flex" aria-hidden="true">
			<div class="flex items-end gap-1.5 <?php echo esc_attr( $iso_pod_iso ); ?>">
				<div class="h-20 w-12 bg-acctop"></div>
				<div class="h-28 w-12 bg-isotop"></div>
				<div class="h-36 w-12 bg-isoright"></div>
			</div>
		</div>
	</section>
<?php else : ?>
	<section class="mb-10 overflow-hidden rounded-panel border-2 border-dashed border-isoright bg-paper bg-iso-grid bg-[length:32px_32px] p-5 shadow-iso-card sm:p-8">
		<?php iso_pod_breadcrumbs(); ?>

		<div class="flex flex-col items-start gap-4 sm:items-center sm:text-center">
			<p class="inline-flex items-center gap-2 rounded bg-accleft px-2 py-1 font-mono text-xs font-bold uppercase text-white">
				<i class="fa-solid fa-tags" aria-hidden="true"></i> <?php esc_html_e( 'Tag', 'iso-pod' ); ?>
			</p>
			<h1 class="max-w-full break-words rounded-2xl border-2 border-isoright bg-acctop px-5 py-2 font-mono text-4xl font-bold text-white shadow-iso-tag md:text-6xl"><span aria-hidden="true" class="opacity-70">#</span><?php echo esc_html( $iso_pod_term->name ); ?></h1>
			<?php if ( '' !== $iso_pod_term->description ) : ?>
				<div class="ip-copy mt-2 max-w-2xl sm:mx-auto"><?php echo wp_kses_post( wpautop( $iso_pod_term->description ) ); ?></div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
