<?php
/**
 * Fixed bottom navigation bars.
 */

defined( 'ABSPATH' ) || exit;

?>
<?php if ( has_nav_menu( 'bar_desktop' ) ) : ?>
	<nav aria-label="<?php esc_attr_e( 'Quick links', 'iso-pod' ); ?>"
		class="fixed inset-x-0 bottom-0 z-50 hidden grid-cols-7 border-t-2 border-isoright bg-white/95 backdrop-blur-sm md:grid">
		<?php iso_pod_nav_menu( 'bar_desktop', [ 'ip_layout' => 'stacked', 'items_wrap' => '%3$s' ] ); ?>
	</nav>
<?php endif; ?>

<?php if ( has_nav_menu( 'bar_mobile' ) ) : ?>
	<nav aria-label="<?php esc_attr_e( 'Mobile', 'iso-pod' ); ?>"
		class="fixed inset-x-0 bottom-0 z-50 grid grid-cols-4 border-t-2 border-isoright bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-sm md:hidden">
		<?php iso_pod_nav_menu( 'bar_mobile', [ 'ip_layout' => 'stacked', 'items_wrap' => '%3$s' ] ); ?>
	</nav>
<?php endif; ?>
