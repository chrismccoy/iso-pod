<?php
/**
 * Single post body.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_id   = get_the_ID();
$iso_pod_tags = get_the_tags( $iso_pod_id );

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php
	get_template_part(
		iso_pod_sponsor_part( iso_pod_sponsor_single_top_size() ),
		null,
		[
			'context' => 'single-top',
			'lead'    => true,
		]
	);
	?>

	<h1 class="text-3xl font-bold leading-[1.1] tracking-tight text-slate-900 sm:text-4xl lg:text-5xl"><?php the_title(); ?></h1>

	<?php iso_pod_single_meta( $iso_pod_id ); ?>

	<div class="ip-copy mt-5">
		<?php the_content(); ?>
	</div>

	<?php
	get_template_part(
		iso_pod_sponsor_part( iso_pod_sponsor_single_size() ),
		null,
		[ 'context' => 'single' ]
	);
	?>

	<?php
	wp_link_pages(
		[
			'before' => '<nav class="mt-6 flex flex-wrap items-center gap-2 font-mono text-sm font-bold text-isoright [&_a]:underline" aria-label="' . esc_attr__( 'Post pages', 'iso-pod' ) . '"><span class="text-xs uppercase text-slate-500">' . esc_html__( 'Pages', 'iso-pod' ) . '</span>',
			'after'  => '</nav>',
		]
	);
	?>

	<div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t-2 border-dashed border-t-indigo-200 pt-6">
		<div class="flex flex-wrap items-center gap-1.5">
			<?php if ( $iso_pod_tags && ! is_wp_error( $iso_pod_tags ) ) : ?>
				<span class="mr-1 font-mono text-xs font-bold uppercase text-isoright"><?php esc_html_e( 'Tagged', 'iso-pod' ); ?></span>
				<?php foreach ( $iso_pod_tags as $iso_pod_tag ) : ?>
					<a href="<?php echo esc_url( (string) get_tag_link( $iso_pod_tag->term_id ) ); ?>" class="inline-flex min-h-10 items-center gap-1 rounded-[6px] border-2 border-indigo-200 bg-white px-2.5 font-mono text-xs font-bold text-slate-700 hover:border-isoright hover:text-isoright md:min-h-8">
						<i class="fa-solid fa-hashtag text-[10px]" aria-hidden="true"></i> <?php echo esc_html( $iso_pod_tag->name ); ?>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<div class="flex flex-wrap items-center gap-3">
			<?php iso_pod_like_button( $iso_pod_id ); ?>
			<button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-sharp border-2 border-isoright bg-white px-4 text-sm font-semibold text-isoright shadow-page-num hover:[transform:translate(1px,-1px)] active:[transform:translate(-2px,2px)] active:shadow-none motion-reduce:hover:[transform:none] md:min-h-10 ip-copy-link" data-url="<?php the_permalink(); ?>">
				<i class="fa-solid fa-link" aria-hidden="true"></i>
				<?php esc_html_e( 'Copy link', 'iso-pod' ); ?>
			</button>
			<button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-sharp border-2 border-isoright bg-white px-4 text-sm font-semibold text-isoright shadow-page-num hover:[transform:translate(1px,-1px)] active:[transform:translate(-2px,2px)] active:shadow-none motion-reduce:hover:[transform:none] md:min-h-10 ip-share" data-url="<?php the_permalink(); ?>" data-title="<?php the_title_attribute(); ?>">
				<i class="fa-solid fa-share-nodes" aria-hidden="true"></i>
				<?php esc_html_e( 'Share', 'iso-pod' ); ?>
			</button>
		</div>
	</div>

	<?php
	$iso_pod_previous = iso_pod_get_adjacent( $iso_pod_id, 'previous' );
	$iso_pod_next     = iso_pod_get_adjacent( $iso_pod_id, 'next' );

	if ( $iso_pod_previous || $iso_pod_next ) :
		?>
		<nav aria-label="<?php esc_attr_e( 'Post navigation', 'iso-pod' ); ?>" class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
			<?php if ( $iso_pod_previous ) : ?>
				<a href="<?php echo esc_url( (string) get_permalink( $iso_pod_previous ) ); ?>" class="group rounded-panel border-2 border-isoright bg-white p-4 shadow-page-num [transition:transform_.15s,box-shadow_.15s] hover:[transform:translate(2px,-2px)] hover:shadow-iso-btn-hover motion-reduce:[transition:none] motion-reduce:hover:[transform:none]">
					<p class="font-mono text-xs font-bold uppercase text-isoleft">
						<i class="fa-solid fa-chevron-left" aria-hidden="true"></i> <?php esc_html_e( 'Previous', 'iso-pod' ); ?>
					</p>
					<p class="mt-1 font-bold tracking-tight text-slate-900 group-hover:text-isoleft"><?php echo esc_html( get_the_title( $iso_pod_previous ) ); ?></p>
				</a>
			<?php endif; ?>

			<?php if ( $iso_pod_next ) : ?>
				<a href="<?php echo esc_url( (string) get_permalink( $iso_pod_next ) ); ?>" class="group rounded-panel border-2 border-isoright bg-white p-4 shadow-page-num [transition:transform_.15s,box-shadow_.15s] hover:[transform:translate(2px,-2px)] hover:shadow-iso-btn-hover motion-reduce:[transition:none] motion-reduce:hover:[transform:none] text-right sm:col-start-2">
					<p class="font-mono text-xs font-bold uppercase text-isoleft">
						<?php esc_html_e( 'Next', 'iso-pod' ); ?> <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
					</p>
					<p class="mt-1 font-bold tracking-tight text-slate-900 group-hover:text-isoleft"><?php echo esc_html( get_the_title( $iso_pod_next ) ); ?></p>
				</a>
			<?php endif; ?>
		</nav>
	<?php endif; ?>
</article>
