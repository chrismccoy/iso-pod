<?php
/**
 * Sticky filter pill row under the masthead.
 */

defined( 'ABSPATH' ) || exit;

if ( ! has_nav_menu( 'pills' ) ) {
	return;
}

?>
<div class="sticky top-masthead z-30 border-b-2 border-dashed border-b-indigo-200 bg-paper/95 backdrop-blur-sm">
	<nav aria-label="<?php esc_attr_e( 'Filters', 'iso-pod' ); ?>">
		<ul class="ip-rail [-ms-overflow-style:none] [scrollbar-width:none] flex items-center gap-2.5 overflow-x-auto py-3 pb-4 pl-5 pr-4">
			<?php iso_pod_nav_menu( 'pills', [ 'ip_layout' => 'pill', 'items_wrap' => '%3$s' ] ); ?>
		</ul>
	</nav>
</div>
