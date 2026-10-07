<?php
/**
 * Fixed masthead: menu toggle, site identity, section menu and search.
 */

defined( 'ABSPATH' ) || exit;

?>
<header class="fixed inset-x-0 top-0 z-50 border-b-2 border-isoright bg-white/95 backdrop-blur-sm">
	<div class="flex h-masthead items-center gap-3 px-4">

		<div class="flex shrink-0 items-center gap-3 lg:w-[calc(16rem-1rem)]">
			<button type="button" id="ip-menu-toggle"
				class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-isoright text-white shadow-page-num aria-expanded:bg-accleft lg:hidden"
				aria-controls="ip-sidebar" aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Toggle sidebar', 'iso-pod' ); ?>">
				<i id="ip-menu-icon" class="fa-solid fa-bars" aria-hidden="true"></i>
			</button>

			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ip-wordmark flex min-w-0 items-center gap-3 rounded-lg" rel="home">
				<?php if ( has_custom_logo() ) : ?>
					<?php
					echo wp_get_attachment_image(
						(int) get_theme_mod( 'custom_logo' ),
						'full',
						false,
						[
							'class'   => 'h-8 w-auto max-w-[8rem] shrink-0 rounded-lg border-2 border-isoright object-contain shadow-page-num',
							'alt'     => '',
							'loading' => 'eager',
						]
					);
					?>
				<?php else : ?>
					<span aria-hidden="true" class="h-8 w-8 shrink-0 rounded-lg border-2 border-isoright bg-isotop shadow-page-num"></span>
				<?php endif; ?>
				<span class="min-w-0">
					<span class="block truncate font-bold tracking-tight leading-none text-wordmark"><?php bloginfo( 'name' ); ?></span>
					<?php $description = get_bloginfo( 'description', 'display' ); ?>
					<?php if ( $description ) : ?>
						<span class="hidden max-w-[14rem] truncate font-mono text-[11px] uppercase text-isoright sm:block">
							<?php echo esc_html( $description ); ?>
						</span>
					<?php endif; ?>
				</span>
			</a>
		</div>

		<?php if ( has_nav_menu( 'top' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Sections', 'iso-pod' ); ?>" class="hidden shrink-0 items-center gap-1 md:flex">
				<ul class="flex items-center gap-1">
					<?php iso_pod_nav_menu( 'top', [ 'ip_layout' => 'inline', 'items_wrap' => '%3$s' ] ); ?>
				</ul>
			</nav>
		<?php endif; ?>

		<div class="ml-auto hidden w-full max-w-2xl items-center gap-2 sm:flex">
			<?php get_search_form( [ 'ip_clear' => true ] ); ?>
		</div>

		<div class="ml-auto flex shrink-0 items-center sm:hidden">
			<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"
				class="inline-flex h-10 w-10 items-center justify-center rounded-lg border-2 border-isoright bg-white text-isoright shadow-page-num hover:bg-paper sm:hidden"
				aria-label="<?php esc_attr_e( 'Search', 'iso-pod' ); ?>">
				<i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
			</a>
		</div>
	</div>
</header>
