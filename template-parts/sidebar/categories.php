<?php
/**
 * Sidebar category list.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_categories = iso_pod_sidebar_categories();

if ( ! $iso_pod_categories ) {
	return;
}

?>
<h2 class="mx-3 mb-3 mt-6 border-b-2 border-dashed border-b-indigo-200 pb-2 font-mono text-xs font-bold uppercase text-isoright">
	<i class="fa-solid fa-folder-tree mr-2" aria-hidden="true"></i>	<?php esc_html_e( 'Categories', 'iso-pod' ); ?>
</h2>

<nav aria-label="<?php esc_attr_e( 'Categories', 'iso-pod' ); ?>">
	<ul class="space-y-1">
		<?php foreach ( $iso_pod_categories as $iso_pod_category ) : ?>
			<?php
			$iso_pod_is_current = is_category( $iso_pod_category['id'] );
			$iso_pod_icon       = iso_pod_get_icon(
				$iso_pod_category['icon'],
				'w-4 text-center text-[13px] ' . ( $iso_pod_is_current ? 'text-white' : 'text-isoleft' )
			);
			?>
			<li>
				<a href="<?php echo esc_url( $iso_pod_category['url'] ); ?>"
					class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold min-h-[44px] md:min-h-0 lg:py-2 <?php echo $iso_pod_is_current ? 'bg-isoleft text-white shadow-page-num' : 'text-slate-700 hover:bg-paper hover:text-isoleft'; ?>"
					<?php echo $iso_pod_is_current ? ' aria-current="page"' : ''; ?>>
					<?php echo wp_kses_post( $iso_pod_icon ); ?>
					<span><?php echo esc_html( $iso_pod_category['name'] ); ?></span>
					<span class="ml-auto rounded bg-paper px-2 font-mono text-xs text-isoright">
						<?php echo esc_html( number_format_i18n( $iso_pod_category['count'] ) ); ?>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
