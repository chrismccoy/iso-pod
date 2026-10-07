<?php
/**
 * Static page body.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_id = get_the_ID();

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'max-w-reading overflow-hidden rounded-panel border-2 border-isoright bg-white shadow-iso-card' ); ?>>

	<div class="flex h-3" aria-hidden="true"><span class="flex-1 bg-isotop"></span><span class="flex-1 bg-isoleft"></span><span class="flex-1 bg-isoright"></span></div>

	<div class="border-t-2 border-isoright p-6 sm:p-8 md:p-10">

	<h1 class="text-3xl font-bold leading-[1.1] tracking-tight text-slate-900 sm:text-4xl lg:text-5xl"><?php the_title(); ?></h1>

	<div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-3 border-b-2 border-dashed border-b-indigo-200 pb-5 font-mono text-xs uppercase">
		<span class="inline-flex items-center gap-2 text-slate-600">
			<i class="fa-solid fa-calendar text-isoleft" aria-hidden="true"></i>
			<?php
			printf(
				esc_html__( 'Published %s', 'iso-pod' ),
				'<time datetime="' . esc_attr( get_the_date( DATE_W3C, $iso_pod_id ) ) . '">' . esc_html( get_the_date( '', $iso_pod_id ) ) . '</time>'
			);
			?>
		</span>

		<?php if ( get_the_modified_time( 'U', $iso_pod_id ) - get_the_time( 'U', $iso_pod_id ) > DAY_IN_SECONDS ) : ?>
			<span class="inline-flex items-center gap-2 text-slate-600">
				<i class="fa-solid fa-rotate text-isoleft" aria-hidden="true"></i>
				<?php
				printf(
					esc_html__( 'Updated %s', 'iso-pod' ),
					'<time datetime="' . esc_attr( get_the_modified_date( DATE_W3C, $iso_pod_id ) ) . '">' . esc_html( get_the_modified_date( '', $iso_pod_id ) ) . '</time>'
				);
				?>
			</span>
		<?php endif; ?>
	</div>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="mt-6">
			<?php
			the_post_thumbnail(
				'large',
				[
					'class'         => 'w-full rounded-panel border-2 border-isoright shadow-page-num',
					'fetchpriority' => 'high',
				]
			);
			?>
		</figure>
	<?php endif; ?>

	<div class="ip-copy mt-6">
		<?php the_content(); ?>
	</div>

	<?php
	wp_link_pages(
		[
			'before' => '<nav class="mt-6 flex flex-wrap items-center gap-2 font-mono text-sm font-bold text-isoright [&_a]:underline" aria-label="' . esc_attr__( 'Page sections', 'iso-pod' ) . '"><span class="text-xs uppercase text-slate-500">' . esc_html__( 'Pages', 'iso-pod' ) . '</span>',
			'after'  => '</nav>',
		]
	);
	?>

	<div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t-2 border-dashed border-t-indigo-200 pt-6">
		<p class="font-mono text-xs uppercase text-slate-500">
			<?php
			printf(
				esc_html__( 'Last updated %s', 'iso-pod' ),
				esc_html( get_the_modified_date( '', $iso_pod_id ) )
			);
			?>
		</p>

		<div class="flex flex-wrap items-center gap-3">
			<button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-sharp border-2 border-isoright bg-white px-4 text-sm font-semibold text-isoright shadow-page-num hover:[transform:translate(1px,-1px)] active:[transform:translate(-2px,2px)] active:shadow-none motion-reduce:hover:[transform:none] md:min-h-10 ip-copy-link" data-url="<?php the_permalink(); ?>">
				<i class="fa-solid fa-link" aria-hidden="true"></i>
				<?php esc_html_e( 'Copy link', 'iso-pod' ); ?>
			</button>
			<button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-sharp border-2 border-isoright bg-white px-4 text-sm font-semibold text-isoright shadow-page-num hover:[transform:translate(1px,-1px)] active:[transform:translate(-2px,2px)] active:shadow-none motion-reduce:hover:[transform:none] md:min-h-10 ip-print">
				<i class="fa-solid fa-print" aria-hidden="true"></i>
				<?php esc_html_e( 'Print', 'iso-pod' ); ?>
			</button>
		</div>
	</div>
	</div>
</article>
