<?php
/**
 * Sidebar primary navigation.
 */

defined( 'ABSPATH' ) || exit;

if ( ! has_nav_menu( 'sidebar_primary' ) ) {
	return;
}

?>
<nav aria-label="<?php esc_attr_e( 'Primary', 'iso-pod' ); ?>">
	<ul class="space-y-1">
		<?php iso_pod_nav_menu( 'sidebar_primary', [ 'ip_layout' => 'sidebar', 'items_wrap' => '%3$s' ] ); ?>
	</ul>
</nav>
