<?php
/**
 * Template Name: Categories Directory
 */

defined( 'ABSPATH' ) || exit;

get_header();

$iso_pod_per_page = max( 1, (int) apply_filters( 'iso_pod_categories_per_page', 60 ) );
$iso_pod_page     = max( 1, (int) get_query_var( 'paged' ) );
$iso_pod_total    = iso_pod_category_count();
$iso_pod_pages    = (int) ceil( $iso_pod_total / $iso_pod_per_page );

$iso_pod_terms = get_categories(
	[
		'orderby'    => 'name',
		'order'      => 'ASC',
		'hide_empty' => true,
		'number'     => $iso_pod_per_page,
		'offset'     => ( $iso_pod_page - 1 ) * $iso_pod_per_page,
	]
);

$iso_pod_image_ids = [];

foreach ( (array) $iso_pod_terms as $iso_pod_term ) {
	$iso_pod_image_id = iso_pod_get_term_image_id( $iso_pod_term->term_id );

	if ( $iso_pod_image_id ) {
		$iso_pod_image_ids[] = $iso_pod_image_id;
	}
}

if ( $iso_pod_image_ids ) {
	_prime_post_caches( $iso_pod_image_ids, false, true );
}

$iso_pod_gallery = iso_pod_is_gallery_mode();
$iso_pod_grid    = $iso_pod_gallery
	? 'grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 xl:grid-cols-4'
	: 'grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 xl:grid-cols-3';
?>

<div class="px-4 py-6">

	<section class="mb-10 grid overflow-hidden rounded-panel border-2 border-isoright bg-white shadow-iso-card md:grid-cols-[1fr_auto]">
		<div class="p-5 sm:p-8">
			<?php iso_pod_breadcrumbs(); ?>
			<p class="font-mono text-xs font-bold uppercase text-isoright"><i class="fa-solid fa-folder-tree mr-1.5" aria-hidden="true"></i><?php esc_html_e( 'Directory', 'iso-pod' ); ?></p>
			<h1 class="mt-2 text-hero font-bold text-slate-900"><?php the_title(); ?></h1>
		</div>
		<div class="hidden w-[280px] items-center justify-center border-l-2 border-isoright bg-gradient-to-br from-isotop to-accleft md:flex">
			<?php echo iso_pod_iso_shape( 'zinc', 'md' ); ?>
		</div>
	</section>

	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
			<div class="ip-copy mb-8 max-w-reading"><?php the_content(); ?></div>
		<?php endif; ?>
	<?php endwhile; ?>

	<?php if ( $iso_pod_terms && ! is_wp_error( $iso_pod_terms ) ) : ?>
		<h2 class="ip-eyebrow mb-6 text-lg font-bold tracking-tight text-slate-900">
			<?php esc_html_e( 'Browse categories', 'iso-pod' ); ?>
		</h2>

		<div class="<?php echo esc_attr( $iso_pod_grid ); ?>">
			<?php
			$iso_pod_tile = locate_template( 'template-parts/category-tile.php', false, false );

			foreach ( $iso_pod_terms as $iso_pod_term ) :
				if ( ! $iso_pod_tile ) {
					break;
				}

				$args = [ 'term' => $iso_pod_term ];

				include $iso_pod_tile;
			endforeach;
			?>
		</div>

		<?php
		iso_pod_term_pagination( $iso_pod_page, $iso_pod_pages );
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content-none' ); ?>
	<?php endif; ?>

	<?php
	if ( iso_pod_sponsor_scope_allows( 'iso_pod_sponsor_scope' ) ) {
		get_template_part(
			iso_pod_sponsor_part( iso_pod_sponsor_size() ),
			null,
			[
				'context' => 'archive',
				'space'   => 'feed',
			]
		);
	}
	?>
</div>

<?php
get_footer();
