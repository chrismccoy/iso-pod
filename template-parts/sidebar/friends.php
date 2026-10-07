<?php
/**
 * Sidebar friends list.
 */

defined( 'ABSPATH' ) || exit;

if ( ! has_nav_menu( 'friends' ) ) {
	return;
}

?>
<h2 class="mx-3 mb-3 mt-6 border-b-2 border-dashed border-b-indigo-200 pb-2 font-mono text-xs font-bold uppercase text-isoright">
	<i class="fa-solid fa-user-group mr-2" aria-hidden="true"></i>	<?php esc_html_e( 'Friends', 'iso-pod' ); ?>
</h2>

<nav aria-label="<?php esc_attr_e( 'Friends', 'iso-pod' ); ?>">
	<ul class="space-y-1">
		<?php iso_pod_nav_menu( 'friends', [ 'ip_layout' => 'friends', 'items_wrap' => '%3$s' ] ); ?>
	</ul>
</nav>
