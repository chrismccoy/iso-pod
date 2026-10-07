<?php
/**
 * Site footer
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_footer_text = trim( (string) get_theme_mod( 'iso_pod_footer_text', '' ) );

?>
		<footer class="mt-16 border-t-2 border-isoright bg-white px-5 py-10 pr-20 sm:pr-24">
			<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
				<div>
					<p class="flex items-center gap-2 font-bold tracking-tight">
						<span aria-hidden="true" class="h-4 w-4 rounded-[4px] border-2 border-isoright bg-isotop"></span>
						<?php bloginfo( 'name' ); ?>
					</p>
					<p class="mt-2 font-mono text-xs text-slate-500">
						<?php
						if ( '' !== $iso_pod_footer_text ) {
							echo esc_html( $iso_pod_footer_text );
						} else {
							printf(
								esc_html__( '&copy; %1$s %2$s', 'iso-pod' ),
								esc_html( wp_date( 'Y' ) ),
								esc_html( get_bloginfo( 'name' ) )
							);
						}
						?>
					</p>
				</div>

				<nav aria-label="<?php esc_attr_e( 'Footer', 'iso-pod' ); ?>" class="flex flex-wrap items-center gap-1">
					<?php if ( has_nav_menu( 'footer' ) ) : ?>
						<ul class="flex flex-wrap items-center gap-1">
							<?php iso_pod_nav_menu( 'footer', [ 'ip_layout' => 'footer', 'items_wrap' => '%3$s' ] ); ?>
						</ul>
					<?php endif; ?>

					<a href="<?php echo esc_url( get_feed_link() ); ?>"
						class="inline-flex min-h-10 items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-semibold text-accleft hover:bg-lilac md:min-h-0">
						<i class="fa-solid fa-rss text-xs" aria-hidden="true"></i><?php esc_html_e( 'RSS', 'iso-pod' ); ?>
					</a>
				</nav>
			</div>
		</footer>
	</main>
</div>

<button type="button" id="ip-to-top"
	class="pointer-events-none fixed bottom-24 right-5 z-50 inline-flex h-12 w-12 translate-y-3 items-center justify-center rounded-sharp border-2 border-isoright bg-isoleft text-white opacity-0 shadow-iso-btn transition-all duration-200 motion-reduce:transition-none md:bottom-20 md:h-11 md:w-11"
	aria-label="<?php esc_attr_e( 'Scroll back to top', 'iso-pod' ); ?>">
	<i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
</button>

<?php get_template_part( 'template-parts/footer/bars' ); ?>

<?php wp_footer(); ?>
</body>
</html>
