<?php
/**
 * Search form.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_field_id = 'ip-search-' . wp_unique_id();

$iso_pod_clear = ! empty( $args['ip_clear'] );

?>
<form role="search" method="get" class="flex w-full items-center gap-2" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<div class="ip-search-shell relative flex-1">
		<i class="ip-search-icon fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-isoleft transition-colors" aria-hidden="true"></i>
		<label class="screen-reader-text" for="<?php echo esc_attr( $iso_pod_field_id ); ?>">
			<?php esc_html_e( 'Search for:', 'iso-pod' ); ?>
		</label>
		<input type="search"
			id="<?php echo esc_attr( $iso_pod_field_id ); ?>"
			class="ip-search-field h-10 w-full rounded-lg border-2 border-isoright bg-paper pl-10 pr-3 text-slate-900 outline-none placeholder:text-slate-500 focus:bg-white"
			placeholder="<?php esc_attr_e( 'Search&hellip;', 'iso-pod' ); ?>"
			value="<?php echo $iso_pod_clear ? '' : get_search_query(); ?>"
			name="s">
	</div>
	<button type="submit" class="inline-flex h-10 shrink-0 items-center rounded-sharp bg-isoleft px-4 text-sm font-semibold text-white shadow-iso-btn hover:shadow-iso-btn-hover hover:[transform:translate(2px,-2px)] motion-reduce:hover:[transform:none]">
		<?php echo esc_html_x( 'Search', 'submit button', 'iso-pod' ); ?>
	</button>
</form>
