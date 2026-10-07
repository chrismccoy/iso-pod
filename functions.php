<?php
/**
 * Iso Pod theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'ISO_POD_VERSION', wp_get_theme( 'iso-pod' )->get( 'Version' ) );

define( 'ISO_POD_DIR', get_template_directory() );
define( 'ISO_POD_URI', get_template_directory_uri() );
define( 'ISO_POD_FA_VERSION', '6.5.1' );

if ( ! isset( $content_width ) ) {
	$content_width = 1280;
}

// Foundation
require ISO_POD_DIR . '/inc/setup.php';
require ISO_POD_DIR . '/inc/enqueue.php';
require ISO_POD_DIR . '/inc/icons.php';
require ISO_POD_DIR . '/inc/icon-picker.php';

// Helpers and markup
require ISO_POD_DIR . '/inc/template-functions.php';
require ISO_POD_DIR . '/inc/template-tags.php';
require ISO_POD_DIR . '/inc/sponsors.php';
require ISO_POD_DIR . '/inc/customizer.php';
require ISO_POD_DIR . '/inc/navigation.php';
require ISO_POD_DIR . '/inc/term-meta.php';

// Data layer
require ISO_POD_DIR . '/inc/sticky-posts.php';
require ISO_POD_DIR . '/inc/views.php';
require ISO_POD_DIR . '/inc/likes.php';
require ISO_POD_DIR . '/inc/related.php';
require ISO_POD_DIR . '/inc/maintenance.php';
require ISO_POD_DIR . '/inc/schema.php';

// Request handling and media output.
require ISO_POD_DIR . '/inc/rest.php';
require ISO_POD_DIR . '/inc/gallery-zip.php';
require ISO_POD_DIR . '/inc/media-filters.php';
