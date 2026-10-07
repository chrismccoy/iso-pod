<?php
/**
 * The document head
 */

defined( 'ABSPATH' ) || exit;

?>
<!DOCTYPE html>
<html class="scroll-smooth motion-reduce:scroll-auto" <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class( "relative min-h-screen overflow-x-hidden bg-paper font-sans text-slate-900 antialiased before:pointer-events-none before:fixed before:inset-0 before:bg-iso-grid before:bg-[length:40px_40px] before:opacity-[.25] before:content-['']" ); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:h-auto focus:w-auto focus:rounded-sharp focus:bg-isoleft focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:shadow-iso-btn focus:![clip:auto] focus:[clip-path:none] focus:m-0 focus:overflow-visible focus:border-0" href="#primary">
	<?php esc_html_e( 'Skip to main content', 'iso-pod' ); ?>
</a>

<?php get_template_part( 'template-parts/header/masthead' ); ?>

<div class="relative z-10 flex pt-masthead">

	<div id="ip-backdrop" hidden class="fixed inset-0 top-masthead z-40 bg-[rgba(16,26,63,.5)] backdrop-blur-sm lg:hidden"></div>

	<aside id="ip-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'iso-pod' ); ?>"
		class="fixed bottom-16 left-0 top-masthead z-40 w-sidebar shrink-0 -translate-x-full overflow-y-auto border-r-2 border-isoright bg-white px-3 py-5 transition-transform duration-200 motion-reduce:transition-none lg:translate-x-0">
		<?php
		get_template_part( 'template-parts/sidebar/primary' );
		get_template_part( 'template-parts/sidebar/categories' );
		get_template_part( 'template-parts/sidebar/friends' );
		get_template_part( 'template-parts/sidebar/tagcloud' );
		?>
	</aside>

	<main id="primary" class="w-full min-w-0 pb-16 lg:pl-sidebar">
		<?php get_template_part( 'template-parts/header/pills' ); ?>
