<?php
/**
 * The main template file.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$iso_pod_paged  = max( 1, (int) get_query_var( 'paged' ) );
$iso_pod_pages  = max( 1, (int) $GLOBALS['wp_query']->max_num_pages );
$iso_pod_title  = ( is_home() && ! is_front_page() )
	? single_post_title( '', false )
	: get_bloginfo( 'name', 'display' );

$iso_pod_lead   = trim( (string) get_theme_mod( 'iso_pod_hero_title_lead', '' ) );
$iso_pod_accent = trim( (string) get_theme_mod( 'iso_pod_hero_title_accent', '' ) );

if ( '' === $iso_pod_lead && '' === $iso_pod_accent ) {
	$iso_pod_bits   = preg_split( '/\s+/', trim( (string) $iso_pod_title ), 2 );
	$iso_pod_lead   = isset( $iso_pod_bits[0] ) ? $iso_pod_bits[0] : (string) $iso_pod_title;
	$iso_pod_accent = isset( $iso_pod_bits[1] ) ? $iso_pod_bits[1] : '';
}

$iso_pod_status = trim( (string) get_theme_mod( 'iso_pod_hero_status', __( 'Live index', 'iso-pod' ) ) );
$iso_pod_counts = (bool) get_theme_mod( 'iso_pod_hero_pages', true ) && $iso_pod_pages > 1;
$iso_pod_blurb  = trim( (string) get_theme_mod( 'iso_pod_hero_blurb', '' ) );

if ( '' === $iso_pod_blurb ) {
	$iso_pod_blurb = get_bloginfo( 'description', 'display' );
}

$iso_pod_hero   = (bool) get_theme_mod( 'iso_pod_home_hero', true );

if ( $iso_pod_hero && $iso_pod_paged > 1 && ! get_theme_mod( 'iso_pod_hero_paged', true ) ) {
	$iso_pod_hero = false;
}
?>

<div class="px-4 py-6">
	<?php if ( $iso_pod_hero ) : ?>
	<div class="mb-10 grid overflow-hidden rounded-panel border-2 border-isoright bg-white shadow-iso-card md:grid-cols-[1fr_auto]">
		<div class="p-6 sm:p-8">
		<?php if ( '' !== $iso_pod_status || $iso_pod_counts ) : ?>
			<?php
			$iso_pod_bits = [];

			if ( '' !== $iso_pod_status ) {
				$iso_pod_bits[] = $iso_pod_status;
			}

			if ( $iso_pod_counts ) {
				$iso_pod_bits[] = sprintf(
					__( 'Page %1$s of %2$s', 'iso-pod' ),
					number_format_i18n( $iso_pod_paged ),
					number_format_i18n( $iso_pod_pages )
				);
			}
			?>
			<p class="mb-4 inline-flex items-center gap-2 rounded border border-isotop bg-paper px-2 py-1 font-mono text-xs font-bold uppercase text-isoright">
				<i class="fa-solid fa-signal" aria-hidden="true"></i>
				<?php echo esc_html( implode( ' · ', $iso_pod_bits ) ); ?>
			</p>
		<?php endif; ?>

		<h1 class="max-w-[18ch] text-hero font-bold text-slate-900">
			<?php echo esc_html( $iso_pod_lead ); ?><?php if ( '' !== $iso_pod_accent ) : ?> <?php echo esc_html( $iso_pod_accent ); ?><?php endif; ?>
		</h1>

		<?php if ( $iso_pod_blurb ) : ?>
			<p class="mt-4 max-w-xl text-slate-600"><?php echo esc_html( $iso_pod_blurb ); ?></p>
		<?php endif; ?>
		</div>
		<div class="hidden w-[300px] items-center justify-center border-l-2 border-isoright bg-gradient-to-br from-isotop to-accleft md:flex">
			<?php echo iso_pod_iso_shape( iso_pod_is_gallery_mode() ? 'pink' : 'cyan', 'lg' ); ?>
		</div>
	</div>
	<?php else : ?>
		<h1 class="screen-reader-text"><?php echo esc_html( $iso_pod_title ); ?></h1>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/feed-loop',
		null,
		[ 'heading' => iso_pod_home_heading() ]
	);
	?>
</div>

<?php
get_footer();
