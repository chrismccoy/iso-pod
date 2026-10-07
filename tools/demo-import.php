<?php
/**
 * Iso Pod demo content importer.
 *
 * Usage:
 *
 *   php demo-import.php --posts=20 --images=4 --mode=gallery
 *   php demo-import.php --reset --yes
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 403 );
	exit( "This importer runs from the command line only.\n" );
}

define( 'ISO_POD_DEMO', '1' );
define( 'ISO_POD_DEMO_FLAG', '_iso_pod_demo' );

/**
 * Print a line to stdout.
 */
function iso_pod_demo_say( $message ) {
	fwrite( STDOUT, $message . "\n" );
}

/**
 * Print a line to stderr and stop.
 */
function iso_pod_demo_fail( $message ) {
	fwrite( STDERR, 'Error: ' . $message . "\n" );
	exit( 1 );
}

/**
 * Parse key=value and flag arguments into an options array.
 */
function iso_pod_demo_parse_args( $arguments ) {
	$options = [];

	foreach ( $arguments as $argument ) {
		$argument = (string) $argument;

		if ( 0 === strpos( $argument, '--' ) ) {
			$argument = substr( $argument, 2 );
		}

		if ( '' === $argument ) {
			continue;
		}

		$position = strpos( $argument, '=' );

		if ( false === $position ) {
			$options[ $argument ] = true;

			continue;
		}

		$options[ substr( $argument, 0, $position ) ] = substr( $argument, $position + 1 );
	}

	return $options;
}

/**
 * Read one option, falling back to a default.
 */
function iso_pod_demo_option( $options, $key, $default = null ) {
	return array_key_exists( $key, $options ) ? $options[ $key ] : $default;
}

/**
 * Read one option as a boolean, accepting --flag, --flag=0 and --flag=no.
 */
function iso_pod_demo_flag( $options, $key, $default = false ) {
	if ( ! array_key_exists( $key, $options ) ) {
		return $default;
	}

	$value = $options[ $key ];

	if ( true === $value ) {
		return true;
	}

	return ! in_array( strtolower( (string) $value ), [ '0', 'no', 'false', 'off', '' ], true );
}

/**
 * Print the usage text.
 */
function iso_pod_demo_usage() {
	iso_pod_demo_say(
		"Iso Pod demo importer\n"
		. "\n"
		. "  Run directly with php, or through wp eval-file. Under wp eval-file drop\n"
		. "  the leading dashes, since WP-CLI claims anything starting with one:\n"
		. "    wp eval-file .../demo-import.php posts=12 images=2 videos=0\n"
		. "\n"
		. "  --wp=PATH          Directory holding wp-load.php, when auto-detection fails.\n"
		. "                     Ignored under wp eval-file, which has already loaded it.\n"
		. "  --posts=N          Number of posts to create. Default 35, maximum 35.\n"
		. "  --images=N         Gallery images attached to each post. Default 6, 0 disables.\n"
		. "  --mode=MODE        video (default) or gallery. Sets the Customizer mode and\n"
		. "                     decides whether the player or the gallery leads each post.\n"
		. "  --videos=0         Skip the video downloads. Posts keep a written duration so\n"
		. "                     the card badges still render.\n"
		. "  --video-url=URL    Source clip copied onto every post. By default a short\n"
		. "                     list of public sample files is tried in turn.\n"
		. "  --video-file=PATH  Use a local clip instead of downloading one.\n"
		. "  --comments=0       Skip the generated comment threads.\n"
		. "  --logo=0           Skip the generated site logo.\n"
		. "  --skip-options     Leave blog name, permalinks and reading options alone.\n"
		. "  --clean-defaults   Delete the stock Hello World post and Sample Page.\n"
		. "  --activate-theme   Switch to Iso Pod before importing.\n"
		. "  --reset            Delete previously imported demo content first.\n"
		. "  --reset-only       Delete previously imported demo content and stop.\n"
		. "  --yes              Do not ask for confirmation before deleting.\n"
		. "  --delay=MS         Pause between media downloads. Default 0.\n"
		. "  --help             Show this text.\n"
	);
}

$iso_pod_demo_argv = isset( $args ) && is_array( $args )
	? $args
	: array_slice( isset( $GLOBALS['argv'] ) ? (array) $GLOBALS['argv'] : [], 1 );

$iso_pod_demo_options = iso_pod_demo_parse_args( $iso_pod_demo_argv );

if ( iso_pod_demo_flag( $iso_pod_demo_options, 'help' ) ) {
	iso_pod_demo_usage();
	exit( 0 );
}

function iso_pod_demo_find_wp_load( $directory ) {
	$directory = rtrim( $directory, '/' );

	for ( $depth = 0; $depth < 12; $depth++ ) {
		if ( file_exists( $directory . '/wp-load.php' ) ) {
			return $directory . '/wp-load.php';
		}

		$parent = dirname( $directory );

		if ( $parent === $directory ) {
			break;
		}

		$directory = $parent;
	}

	return '';
}

if ( ! defined( 'ABSPATH' ) ) {
	$iso_pod_demo_wp = (string) iso_pod_demo_option( $iso_pod_demo_options, 'wp', '' );

	if ( '' !== $iso_pod_demo_wp ) {
		$iso_pod_demo_load = rtrim( $iso_pod_demo_wp, '/' ) . '/wp-load.php';
	} else {
		$iso_pod_demo_load = iso_pod_demo_find_wp_load( __DIR__ );
	}

	if ( '' === $iso_pod_demo_load || ! file_exists( $iso_pod_demo_load ) ) {
		iso_pod_demo_fail( 'Could not find wp-load.php. Pass --wp=/path/to/wordpress.' );
	}

	define( 'WP_USE_THEMES', false );

	require_once $iso_pod_demo_load;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once __DIR__ . '/demo-content.php';

/**
 * Get the administrator the imported content is attributed to.
 */
function iso_pod_demo_author() {
	$administrators = get_users(
		[
			'role'    => 'administrator',
			'orderby' => 'ID',
			'order'   => 'ASC',
			'number'  => 1,
			'fields'  => 'ID',
		]
	);

	if ( $administrators ) {
		return (int) $administrators[0];
	}

	$any = get_users(
		[
			'orderby' => 'ID',
			'order'   => 'ASC',
			'number'  => 1,
			'fields'  => 'ID',
		]
	);

	return $any ? (int) $any[0] : 0;
}

/**
 * Ask for confirmation on the terminal.
 */
function iso_pod_demo_confirm( $question ) {
	fwrite( STDOUT, $question . ' [y/N] ' );

	$answer = trim( (string) fgets( STDIN ) );

	return in_array( strtolower( $answer ), [ 'y', 'yes' ], true );
}

/**
 * Download a URL to a temporary file, retrying on failure.
 */
function iso_pod_demo_download( $url, $attempts = 3 ) {
	$error = null;

	for ( $attempt = 1; $attempt <= $attempts; $attempt++ ) {
		$path = download_url( $url, 120 );

		if ( ! is_wp_error( $path ) ) {
			return $path;
		}

		$error = new WP_Error(
			$path->get_error_code(),
			sprintf( '%s (%s)', $path->get_error_message(), $url )
		);

		if ( $attempt < $attempts ) {
			sleep( $attempt );
		}
	}

	return $error;
}

/**
 * Sideload one remote file and attach it to a post.
 */
function iso_pod_demo_sideload( $url, $parent_id, $fields = [] ) {
	$temporary = iso_pod_demo_download( $url );

	if ( is_wp_error( $temporary ) ) {
		iso_pod_demo_say( '  ! download failed: ' . $url . ' (' . $temporary->get_error_message() . ')' );

		return 0;
	}

	return iso_pod_demo_attach_file( $temporary, $url, $parent_id, $fields );
}

/**
 * Turn a local file into an attachment, consuming the file.
 */
function iso_pod_demo_attach_file( $path, $source, $parent_id, $fields = [] ) {
	$name = (string) basename( (string) wp_parse_url( $source, PHP_URL_PATH ) );

	if ( ! empty( $fields['filename'] ) ) {
		$extension = pathinfo( $name, PATHINFO_EXTENSION );
		$name      = $fields['filename'] . ( '' !== $extension ? '.' . $extension : '' );
	}

	if ( '' === $name || false === strpos( $name, '.' ) ) {
		$name = 'iso-pod-demo.jpg';
	}

	$file = [
		'name'     => $name,
		'tmp_name' => $path,
	];

	$post_data = [ 'menu_order' => isset( $fields['order'] ) ? (int) $fields['order'] : 0 ];

	if ( ! empty( $fields['title'] ) ) {
		$post_data['post_title'] = $fields['title'];
	}

	if ( ! empty( $fields['caption'] ) ) {
		$post_data['post_excerpt'] = $fields['caption'];
	}

	if ( ! empty( $fields['description'] ) ) {
		$post_data['post_content'] = $fields['description'];
	}

	$attachment_id = media_handle_sideload( $file, absint( $parent_id ), null, $post_data );

	if ( is_wp_error( $attachment_id ) ) {
		if ( file_exists( $path ) ) {
			wp_delete_file( $path );
		}

		iso_pod_demo_say( '  ! attachment failed: ' . $attachment_id->get_error_message() );

		return 0;
	}

	if ( isset( $fields['alt'] ) ) {
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $fields['alt'] );
	}

	update_post_meta( $attachment_id, ISO_POD_DEMO_FLAG, 1 );

	return (int) $attachment_id;
}

/**
 * Drop the scheme from a URL, keeping the host.
 */
function iso_pod_demo_scheme_free( $url ) {
	$url = (string) $url;

	if ( 0 === strpos( $url, 'https://' ) ) {
		return substr( $url, 6 );
	}

	if ( 0 === strpos( $url, 'http://' ) ) {
		return substr( $url, 5 );
	}

	return $url;
}

/**
 * Build a picsum.photos URL for a deterministic seed.
 */
function iso_pod_demo_photo_url( $seed, $width, $height ) {
	return sprintf(
		'https://picsum.photos/seed/%s/%d/%d.jpg',
		rawurlencode( $seed ),
		absint( $width ),
		absint( $height )
	);
}

/**
 * Delete everything a previous run of this importer created.
 */
function iso_pod_demo_reset() {
	$counts = [
		'posts'       => 0,
		'attachments' => 0,
		'terms'       => 0,
		'menus'       => 0,
	];

	$marker = [
		[
			'key'     => ISO_POD_DEMO_FLAG,
			'compare' => 'EXISTS',
		],
	];

	$ids  = [];
	$page = 1;

	do {
		$batch = get_posts(
			[
				'post_type'              => [ 'post', 'page', 'attachment', ISO_POD_SPONSOR_TYPE ],
				'post_status'            => 'any',
				'posts_per_page'         => 500,
				'paged'                  => $page,
				'fields'                 => 'ids',
				'meta_query'             => $marker,
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		$ids = array_merge( $ids, array_map( 'absint', (array) $batch ) );

		$page++;
	} while ( count( $batch ) === 500 );

	$logo = absint( get_theme_mod( 'custom_logo', 0 ) );

	$types = [];
	$files = [];
	$rest  = [];

	foreach ( array_chunk( $ids, 200 ) as $chunk ) {
		_prime_post_caches( $chunk, false, false );

		foreach ( $chunk as $id ) {
			$type = get_post_type( $id );

			if ( ! $type ) {
				continue;
			}

			$types[ $id ] = $type;

			if ( 'attachment' === $type ) {
				$files[] = $id;

				continue;
			}

			$rest[] = $id;
		}
	}

	$ids = array_merge( $files, $rest );

	foreach ( $ids as $id ) {
		$type = isset( $types[ $id ] ) ? $types[ $id ] : get_post_type( $id );

		if ( ! $type || ! wp_delete_post( $id, true ) ) {
			continue;
		}

		if ( 'attachment' === $type ) {
			$counts['attachments']++;

			continue;
		}

		$counts['posts']++;
	}

	foreach ( [ 'category', 'post_tag', 'nav_menu' ] as $taxonomy ) {
		$terms = get_terms(
			[
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
				'meta_query' => $marker,
				'fields'     => 'ids',
			]
		);

		if ( is_wp_error( $terms ) ) {
			continue;
		}

		foreach ( $terms as $term_id ) {
			if ( 'nav_menu' === $taxonomy ) {
				wp_delete_nav_menu( $term_id );

				$counts['menus']++;

				continue;
			}

			wp_delete_term( $term_id, $taxonomy );

			$counts['terms']++;
		}
	}

	foreach ( array_keys( iso_pod_demo_theme_mods() ) as $mod ) {
		remove_theme_mod( $mod );
	}

	foreach ( array_keys( iso_pod_demo_sponsors() ) as $prefix ) {
		remove_theme_mod( $prefix . 'id' );
	}

	if ( $logo && ! get_post( $logo ) ) {
		remove_theme_mod( 'custom_logo' );
	}

	$locations = (array) get_theme_mod( 'nav_menu_locations', [] );

	foreach ( array_keys( iso_pod_demo_locations() ) as $location ) {
		unset( $locations[ $location ] );
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'sticky_posts', [] );

	return $counts;
}

/**
 * Create or update one category, with its icon, artwork and description.
 */
function iso_pod_demo_category( $data, $with_art ) {
	$existing = get_term_by( 'slug', $data['slug'], 'category' );

	if ( $existing instanceof WP_Term ) {
		$term_id = (int) $existing->term_id;

		wp_update_term( $term_id, 'category', [ 'description' => $data['description'] ] );
	} else {
		$created = wp_insert_term(
			$data['name'],
			'category',
			[
				'slug'        => $data['slug'],
				'description' => $data['description'],
			]
		);

		if ( is_wp_error( $created ) ) {
			iso_pod_demo_say( '  ! category failed: ' . $data['name'] . ' (' . $created->get_error_message() . ')' );

			return 0;
		}

		$term_id = (int) $created['term_id'];
	}

	update_term_meta( $term_id, ISO_POD_DEMO_FLAG, 1 );
	update_term_meta( $term_id, ISO_POD_TERM_ICON_KEY, $data['icon'] );

	if ( ! $with_art || iso_pod_get_term_image_id( $term_id ) ) {
		return $term_id;
	}

	$attachment_id = iso_pod_demo_sideload(
		iso_pod_demo_photo_url( $data['seed'], 800, 1066 ),
		0,
		[
			'title'    => $data['name'] . ' category artwork',
			'alt'      => $data['name'],
			'filename' => 'category-' . $data['slug'],
		]
	);

	if ( $attachment_id ) {
		update_term_meta( $term_id, ISO_POD_TERM_IMAGE_KEY, $attachment_id );
	}

	return $term_id;
}

/**
 * Create or update one tag with its description.
 */
function iso_pod_demo_tag( $slug, $description ) {
	$name     = ucwords( str_replace( '-', ' ', $slug ) );
	$existing = get_term_by( 'slug', $slug, 'post_tag' );

	if ( $existing instanceof WP_Term ) {
		$term_id = (int) $existing->term_id;

		wp_update_term( $term_id, 'post_tag', [ 'description' => $description ] );
	} else {
		$created = wp_insert_term(
			$name,
			'post_tag',
			[
				'slug'        => $slug,
				'description' => $description,
			]
		);

		if ( is_wp_error( $created ) ) {
			return 0;
		}

		$term_id = (int) $created['term_id'];
	}

	update_term_meta( $term_id, ISO_POD_DEMO_FLAG, 1 );

	return $term_id;
}

/**
 * Create one of the supporting pages.
 */
function iso_pod_demo_page( $data, $author ) {
	$page_id = wp_insert_post(
		[
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $data['title'],
			'post_name'    => $data['slug'],
			'post_content' => $data['content'],
			'post_author'  => $author,
		],
		true
	);

	if ( is_wp_error( $page_id ) ) {
		iso_pod_demo_say( '  ! page failed: ' . $data['title'] . ' (' . $page_id->get_error_message() . ')' );

		return 0;
	}

	update_post_meta( $page_id, ISO_POD_DEMO_FLAG, 1 );

	if ( ! empty( $data['template'] ) ) {
		update_post_meta( $page_id, '_wp_page_template', $data['template'] );
	}

	return (int) $page_id;
}

/**
 * Assemble the body copy for one post.
 */
function iso_pod_demo_body( $index, $media ) {
	$paragraphs = iso_pod_demo_paragraphs();
	$headings   = iso_pod_demo_headings();
	$quotes     = iso_pod_demo_quotes();
	$lists      = iso_pod_demo_lists();
	$steps      = iso_pod_demo_steps();
	$table      = iso_pod_demo_table();

	$pick = static function ( $set, $offset ) use ( $index ) {
		return $set[ ( $index + $offset ) % count( $set ) ];
	};

	$parts = [];

	$parts[] = '<p>' . $pick( $paragraphs, 0 ) . '</p>';

	if ( '' !== $media ) {
		$parts[] = $media;
	}

	$parts[] = '<p>' . $pick( $paragraphs, 1 ) . '</p>';
	$parts[] = '<h2>' . $pick( $headings, 0 ) . '</h2>';
	$parts[] = '<p>' . $pick( $paragraphs, 2 ) . '</p>';

	$bullets = '';

	foreach ( $pick( $lists, 0 ) as $item ) {
		$bullets .= '<li>' . $item . '</li>';
	}

	$parts[] = '<ul>' . $bullets . '</ul>';

	$parts[] = '<blockquote><p>' . $pick( $quotes, 0 ) . '</p></blockquote>';

	$parts[] = '<h3>' . $pick( $headings, 2 ) . '</h3>';
	$parts[] = '<p>' . $pick( $paragraphs, 3 ) . ' The full rundown lives on the <a href="' . esc_url( wp_make_link_relative( home_url( '/about/' ) ) ) . '">about page</a>, including the gear we no longer recommend.</p>';

	$ordered = '';

	foreach ( $pick( $steps, 0 ) as $item ) {
		$ordered .= '<li>' . $item . '</li>';
	}

	$parts[] = '<ol>' . $ordered . '</ol>';

	if ( 0 === $index % 3 ) {
		$rows = '';

		foreach ( $table['rows'] as $row ) {
			$rows .= '<tr><td>' . implode( '</td><td>', $row ) . '</td></tr>';
		}

		$parts[] = '<figure><table><thead><tr><th>'
			. implode( '</th><th>', $table['head'] )
			. '</th></tr></thead><tbody>' . $rows . '</tbody></table>'
			. '<figcaption>Setup sheet as it was written on the day, before anything moved.</figcaption></figure>';
	}

	if ( 0 === $index % 4 ) {
		$parts[] = '<p>The transcode command, for anyone who wants it verbatim: <code>ffmpeg -i master.mov -c:v dnxhd -b:v 36M proxy.mov</code>. It is not clever, it is just consistent.</p>';
		$parts[] = '<pre>card_01/  ingest  verify  proxy  backup
card_02/  ingest  verify  proxy  backup
card_03/  ingest  verify  --     --</pre>';
	}

	$parts[] = '<p><strong>One last thing.</strong> ' . $pick( $paragraphs, 5 ) . '</p>';
	$parts[] = '<p>' . $pick( $paragraphs, 7 ) . '</p>';

	return implode( "\n\n", $parts );
}

/**
 * Add a generated comment thread to one post.
 */
function iso_pod_demo_comments( $post_id, $index, $date ) {
	$authors = iso_pod_demo_comment_authors();
	$bodies  = iso_pod_demo_comment_bodies();
	$total   = $index % 4;

	if ( 0 === $total ) {
		return 0;
	}

	$created = 0;
	$parent  = 0;

	for ( $number = 0; $number < $total; $number++ ) {
		$author = $authors[ ( $index + $number ) % count( $authors ) ];
		$body   = $bodies[ ( $index * 2 + $number ) % count( $bodies ) ];
		$offset = ( $number + 1 ) * 7 * HOUR_IN_SECONDS;

		$comment_id = wp_insert_comment(
			[
				'comment_post_ID'      => $post_id,
				'comment_author'       => $author['name'],
				'comment_author_email' => $author['email'],
				'comment_author_url'   => $author['url'],
				'comment_content'      => $body,
				'comment_parent'       => 1 === $number ? $parent : 0,
				'comment_approved'     => 1,
				'comment_date'         => gmdate( 'Y-m-d H:i:s', strtotime( $date ) + $offset ),
				'comment_date_gmt'     => gmdate( 'Y-m-d H:i:s', strtotime( $date ) + $offset ),
			]
		);

		if ( ! $comment_id ) {
			continue;
		}

		if ( 0 === $number ) {
			$parent = (int) $comment_id;
		}

		add_comment_meta( $comment_id, ISO_POD_DEMO_FLAG, 1 );

		$created++;
	}

	return $created;
}

/**
 * Create one navigation menu and assign it to a theme location.
 */
function iso_pod_demo_menu( $location, $name, $items, $pages, $terms ) {
	$existing = wp_get_nav_menu_object( $name );

	if ( $existing ) {
		wp_delete_nav_menu( $existing->term_id );
	}

	$menu_id = wp_create_nav_menu( $name );

	if ( is_wp_error( $menu_id ) ) {
		iso_pod_demo_say( '  ! menu failed: ' . $name . ' (' . $menu_id->get_error_message() . ')' );

		return 0;
	}

	update_term_meta( $menu_id, ISO_POD_DEMO_FLAG, 1 );

	$created = 0;

	foreach ( $items as $position => $item ) {
		$args = [
			'menu-item-title'    => $item['title'],
			'menu-item-status'   => 'publish',
			'menu-item-type'     => 'custom',
			'menu-item-url'      => '',
			'menu-item-position' => $position + 1,
		];

		if ( ! empty( $item['home'] ) ) {
			$args['menu-item-url'] = home_url( '/' );
		} elseif ( ! empty( $item['search'] ) ) {
			$args['menu-item-url'] = home_url( '/?s=' );
		} elseif ( ! empty( $item['url'] ) ) {
			$args['menu-item-url']    = $item['url'];
			$args['menu-item-target'] = '_blank';
		} elseif ( ! empty( $item['page'] ) && ! empty( $pages[ $item['page'] ] ) ) {
			$args['menu-item-type']      = 'post_type';
			$args['menu-item-object']    = 'page';
			$args['menu-item-object-id'] = $pages[ $item['page'] ];
		} elseif ( ! empty( $item['category'] ) && ! empty( $terms[ $item['category'] ] ) ) {
			$args['menu-item-type']      = 'taxonomy';
			$args['menu-item-object']    = 'category';
			$args['menu-item-object-id'] = $terms[ $item['category'] ];
		} else {
			$args['menu-item-url'] = home_url( '/' );
		}

		$item_id = wp_update_nav_menu_item( $menu_id, 0, $args );

		if ( is_wp_error( $item_id ) || ! $item_id ) {
			continue;
		}

		if ( ! empty( $item['icon'] ) ) {
			update_post_meta( $item_id, ISO_POD_MENU_ICON_KEY, iso_pod_sanitize_icon( $item['icon'] ) );
		}

		if ( ! empty( $item['pill'] ) ) {
			update_post_meta( $item_id, ISO_POD_MENU_PILL_KEY, sanitize_key( $item['pill'] ) );
		}

		$created++;
	}

	$locations              = (array) get_theme_mod( 'nav_menu_locations', [] );
	$locations[ $location ] = (int) $menu_id;

	set_theme_mod( 'nav_menu_locations', $locations );

	return $created;
}

/**
 * Generate a square logo with GD and attach it to the site.
 */
function iso_pod_demo_logo() {
	if ( ! function_exists( 'imagecreatetruecolor' ) || ! function_exists( 'imagepng' ) ) {
		return 0;
	}

	$size  = 128;
	$image = imagecreatetruecolor( $size, $size );

	$paper   = imagecolorallocate( $image, 240, 244, 255 );
	$top     = imagecolorallocate( $image, 124, 157, 255 );
	$left    = imagecolorallocate( $image, 74, 111, 232 );
	$right   = imagecolorallocate( $image, 42, 77, 181 );
	$outline = imagecolorallocate( $image, 27, 50, 133 );

	imagefilledrectangle( $image, 0, 0, $size, $size, $paper );

	$faces = [
		[ $top, [ 64, 18, 106, 42, 64, 66, 22, 42 ] ],
		[ $left, [ 22, 42, 64, 66, 64, 112, 22, 88 ] ],
		[ $right, [ 64, 66, 106, 42, 106, 88, 64, 112 ] ],
	];

	imagesetthickness( $image, 3 );

	foreach ( $faces as $face ) {
		imagefilledpolygon( $image, $face[1], $face[0] );
		imagepolygon( $image, $face[1], $outline );
	}

	$path = wp_tempnam( 'iso-pod-logo.png' );

	imagepng( $image, $path );
	imagedestroy( $image );

	return iso_pod_demo_attach_file(
		$path,
		'iso-pod-logo.png',
		0,
		[
			'title' => 'Iso Pod logo',
			'alt'   => 'Iso Pod',
		]
	);
}

/**
 * Delete the stock post, page and comment a fresh install ships with.
 */
function iso_pod_demo_clean_defaults() {
	$deleted = 0;

	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );

	if ( $hello instanceof WP_Post && 'Hello world!' === $hello->post_title ) {
		wp_delete_post( $hello->ID, true );

		$deleted++;
	}

	$sample = get_page_by_path( 'sample-page', OBJECT, 'page' );

	if ( $sample instanceof WP_Post && 'Sample Page' === $sample->post_title ) {
		wp_delete_post( $sample->ID, true );

		$deleted++;
	}

	$draft = get_page_by_path( 'privacy-policy-2', OBJECT, 'page' );

	if ( $draft instanceof WP_Post && 'draft' === $draft->post_status ) {
		wp_delete_post( $draft->ID, true );

		$deleted++;
	}

	return $deleted;
}

/**
 * Apply the site options the demo depends on.
 */
function iso_pod_demo_options_apply() {
	update_option( 'blogname', 'Iso Pod' );
	update_option( 'blogdescription', 'Video archive' );
	update_option( 'posts_per_page', 12 );
	update_option( 'show_on_front', 'posts' );
	update_option( 'default_ping_status', 'closed' );
	update_option( 'default_comment_status', 'open' );
	update_option( 'comment_registration', 0 );
	update_option( 'thread_comments', 1 );
	update_option( 'thread_comments_depth', 3 );
	update_option( 'page_comments', 1 );
	update_option( 'comments_per_page', 20 );

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
}

$iso_pod_demo_author = iso_pod_demo_author();

if ( ! $iso_pod_demo_author ) {
	iso_pod_demo_fail( 'No user found to attribute the imported content to.' );
}

wp_set_current_user( $iso_pod_demo_author );

kses_remove_filters();

if ( iso_pod_demo_flag( $iso_pod_demo_options, 'activate-theme' ) ) {
	switch_theme( 'iso-pod' );

	iso_pod_demo_say( 'Activated the Iso Pod theme.' );
}

if ( ! function_exists( 'iso_pod_rebuild_post' ) ) {
	iso_pod_demo_fail( 'Iso Pod is not the active theme. Re-run with --activate-theme.' );
}

remove_action( 'wp_update_nav_menu_item', 'iso_pod_save_menu_item_icon', 10 );
remove_action( 'wp_update_nav_menu_item', 'iso_pod_save_menu_item_pill_color', 10 );

$iso_pod_demo_reset_only = iso_pod_demo_flag( $iso_pod_demo_options, 'reset-only' );
$iso_pod_demo_do_reset   = $iso_pod_demo_reset_only || iso_pod_demo_flag( $iso_pod_demo_options, 'reset' );

if ( $iso_pod_demo_do_reset ) {
	$iso_pod_demo_confirmed = iso_pod_demo_flag( $iso_pod_demo_options, 'yes' )
		|| iso_pod_demo_confirm( 'Permanently delete every post, page, attachment, term and menu created by a previous run of this importer?' );

	if ( ! $iso_pod_demo_confirmed ) {
		iso_pod_demo_fail( 'Cancelled.' );
	}

	$iso_pod_demo_removed = iso_pod_demo_reset();

	iso_pod_demo_say(
		sprintf(
			'Removed %d posts and pages, %d attachments, %d terms and %d menus.',
			$iso_pod_demo_removed['posts'],
			$iso_pod_demo_removed['attachments'],
			$iso_pod_demo_removed['terms'],
			$iso_pod_demo_removed['menus']
		)
	);

	if ( $iso_pod_demo_reset_only ) {
		exit( 0 );
	}
}

$iso_pod_demo_mode   = 'gallery' === iso_pod_demo_option( $iso_pod_demo_options, 'mode', 'video' ) ? 'gallery' : 'video';
$iso_pod_demo_images = max( 0, (int) iso_pod_demo_option( $iso_pod_demo_options, 'images', 6 ) );
$iso_pod_demo_delay  = max( 0, (int) iso_pod_demo_option( $iso_pod_demo_options, 'delay', 0 ) );
$iso_pod_demo_wants  = iso_pod_demo_flag( $iso_pod_demo_options, 'videos', true );
$iso_pod_demo_source = (string) iso_pod_demo_option( $iso_pod_demo_options, 'video-url', '' );
$iso_pod_demo_local  = (string) iso_pod_demo_option( $iso_pod_demo_options, 'video-file', '' );

$iso_pod_demo_all    = iso_pod_demo_posts();
$iso_pod_demo_wanted = (int) iso_pod_demo_option( $iso_pod_demo_options, 'posts', count( $iso_pod_demo_all ) );
$iso_pod_demo_wanted = max( 1, min( $iso_pod_demo_wanted, count( $iso_pod_demo_all ) ) );
$iso_pod_demo_all    = array_slice( $iso_pod_demo_all, 0, $iso_pod_demo_wanted );

if ( ! iso_pod_demo_flag( $iso_pod_demo_options, 'skip-options' ) ) {
	iso_pod_demo_options_apply();

	iso_pod_demo_say( 'Applied the site options.' );
}

if ( iso_pod_demo_flag( $iso_pod_demo_options, 'clean-defaults' ) ) {
	iso_pod_demo_say( sprintf( 'Removed %d stock WordPress objects.', iso_pod_demo_clean_defaults() ) );
}

foreach ( iso_pod_demo_theme_mods() as $iso_pod_demo_mod => $iso_pod_demo_value ) {
	set_theme_mod( $iso_pod_demo_mod, $iso_pod_demo_value );
}

set_theme_mod( 'iso_pod_mode', $iso_pod_demo_mode );

set_theme_mod( 'iso_pod_sponsor_interval', 'gallery' === $iso_pod_demo_mode ? 5 : 4 );
set_theme_mod( 'iso_pod_archive_heading', 'gallery' === $iso_pod_demo_mode ? 'Galleries' : 'Videos' );

iso_pod_demo_say( 'Applied the Customizer settings in ' . $iso_pod_demo_mode . ' mode.' );

$iso_pod_demo_sponsor_count = 0;

foreach ( iso_pod_demo_sponsors() as $iso_pod_demo_prefix => $iso_pod_demo_sponsor ) {
	$iso_pod_demo_sponsor_id = wp_insert_post(
		[
			'post_type'   => ISO_POD_SPONSOR_TYPE,
			'post_status' => 'publish',
			'post_title'  => $iso_pod_demo_sponsor['title'],
		],
		true
	);

	if ( is_wp_error( $iso_pod_demo_sponsor_id ) || ! $iso_pod_demo_sponsor_id ) {
		iso_pod_demo_say( '  ! sponsor failed: ' . $iso_pod_demo_sponsor['title'] );

		continue;
	}

	update_post_meta( $iso_pod_demo_sponsor_id, ISO_POD_SPONSOR_BADGE_KEY, $iso_pod_demo_sponsor['badge'] );
	update_post_meta( $iso_pod_demo_sponsor_id, ISO_POD_SPONSOR_TEXT_KEY, $iso_pod_demo_sponsor['text'] );
	update_post_meta( $iso_pod_demo_sponsor_id, ISO_POD_SPONSOR_CTA_KEY, $iso_pod_demo_sponsor['cta_label'] );
	update_post_meta( $iso_pod_demo_sponsor_id, ISO_POD_SPONSOR_URL_KEY, $iso_pod_demo_sponsor['url'] );
	update_post_meta( $iso_pod_demo_sponsor_id, ISO_POD_DEMO_FLAG, 1 );

	set_theme_mod( $iso_pod_demo_prefix . 'id', $iso_pod_demo_sponsor_id );

	$iso_pod_demo_sponsor_count++;
}

iso_pod_demo_say( sprintf( 'Created %d sponsors.', $iso_pod_demo_sponsor_count ) );

if ( iso_pod_demo_flag( $iso_pod_demo_options, 'logo', true ) ) {
	$iso_pod_demo_logo_id = iso_pod_demo_logo();

	if ( $iso_pod_demo_logo_id ) {
		set_theme_mod( 'custom_logo', $iso_pod_demo_logo_id );

		iso_pod_demo_say( 'Generated the site logo.' );
	}
}

iso_pod_demo_say( 'Creating categories.' );

$iso_pod_demo_terms = [];

foreach ( iso_pod_demo_categories() as $iso_pod_demo_category ) {
	$iso_pod_demo_term_id = iso_pod_demo_category( $iso_pod_demo_category, true );

	if ( $iso_pod_demo_term_id ) {
		$iso_pod_demo_terms[ $iso_pod_demo_category['slug'] ] = $iso_pod_demo_term_id;
	}

	if ( $iso_pod_demo_delay ) {
		usleep( $iso_pod_demo_delay * 1000 );
	}
}

iso_pod_demo_say( sprintf( '  %d categories with artwork, icons and descriptions.', count( $iso_pod_demo_terms ) ) );

iso_pod_demo_say( 'Creating tags.' );

$iso_pod_demo_tags = [];

foreach ( iso_pod_demo_tags() as $iso_pod_demo_slug => $iso_pod_demo_description ) {
	$iso_pod_demo_tag_id = iso_pod_demo_tag( $iso_pod_demo_slug, $iso_pod_demo_description );

	if ( $iso_pod_demo_tag_id ) {
		$iso_pod_demo_tags[ $iso_pod_demo_slug ] = $iso_pod_demo_tag_id;
	}
}

iso_pod_demo_say( sprintf( '  %d tags with descriptions.', count( $iso_pod_demo_tags ) ) );

iso_pod_demo_say( 'Creating pages.' );

$iso_pod_demo_pages = [];

foreach ( iso_pod_demo_pages() as $iso_pod_demo_key => $iso_pod_demo_page ) {
	$iso_pod_demo_page_id = iso_pod_demo_page( $iso_pod_demo_page, $iso_pod_demo_author );

	if ( $iso_pod_demo_page_id ) {
		$iso_pod_demo_pages[ $iso_pod_demo_key ] = $iso_pod_demo_page_id;
	}
}

if ( ! empty( $iso_pod_demo_pages['privacy'] ) ) {
	update_option( 'wp_page_for_privacy_policy', $iso_pod_demo_pages['privacy'] );
}

iso_pod_demo_say( sprintf( '  %d pages, including the categories directory template.', count( $iso_pod_demo_pages ) ) );

$iso_pod_demo_clip = '';

if ( $iso_pod_demo_wants ) {
	if ( '' !== $iso_pod_demo_local && file_exists( $iso_pod_demo_local ) ) {
		$iso_pod_demo_clip = $iso_pod_demo_local;

		iso_pod_demo_say( 'Using the local clip at ' . $iso_pod_demo_local . '.' );
	} else {
		$iso_pod_demo_sources = '' !== $iso_pod_demo_source
			? [ $iso_pod_demo_source ]
			: iso_pod_demo_clip_sources();

		foreach ( $iso_pod_demo_sources as $iso_pod_demo_candidate ) {
			iso_pod_demo_say( 'Fetching the sample clip from ' . wp_parse_url( $iso_pod_demo_candidate, PHP_URL_HOST ) . '.' );

			$iso_pod_demo_fetched = iso_pod_demo_download( $iso_pod_demo_candidate );

			if ( ! is_wp_error( $iso_pod_demo_fetched ) ) {
				$iso_pod_demo_clip = $iso_pod_demo_fetched;

				break;
			}

			iso_pod_demo_say( '  ! ' . $iso_pod_demo_fetched->get_error_message() );
		}

		if ( '' === $iso_pod_demo_clip ) {
			iso_pod_demo_say( '  ! no clip could be fetched, continuing without video files.' );
			iso_pod_demo_say( '    Pass --video-url=URL or --video-file=PATH to supply your own.' );
		}
	}
}

iso_pod_demo_say( sprintf( 'Creating %d posts.', count( $iso_pod_demo_all ) ) );

$iso_pod_demo_sticky   = [];
$iso_pod_demo_created  = [];
$iso_pod_demo_days     = 1;
$iso_pod_demo_total    = count( $iso_pod_demo_all );
$iso_pod_demo_comments = iso_pod_demo_flag( $iso_pod_demo_options, 'comments', true );

foreach ( $iso_pod_demo_all as $iso_pod_demo_index => $iso_pod_demo_post ) {
	$iso_pod_demo_age  = ( $iso_pod_demo_total - $iso_pod_demo_index ) * 3 + $iso_pod_demo_days;
	$iso_pod_demo_when = gmdate( 'Y-m-d H:i:s', strtotime( '-' . $iso_pod_demo_age . ' days +' . ( 7 + $iso_pod_demo_index % 9 ) . ' hours' ) );

	$iso_pod_demo_id = wp_insert_post(
		[
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'post_title'     => $iso_pod_demo_post['title'],
			'post_excerpt'   => $iso_pod_demo_post['excerpt'],
			'post_content'   => '',
			'post_author'    => $iso_pod_demo_author,
			'post_date'      => $iso_pod_demo_when,
			'post_date_gmt'  => $iso_pod_demo_when,
			'comment_status' => 'open',
			'ping_status'    => 'closed',
		],
		true
	);

	if ( is_wp_error( $iso_pod_demo_id ) ) {
		iso_pod_demo_say( '  ! post failed: ' . $iso_pod_demo_post['title'] );

		continue;
	}

	$iso_pod_demo_id = (int) $iso_pod_demo_id;

	update_post_meta( $iso_pod_demo_id, ISO_POD_DEMO_FLAG, 1 );

	$iso_pod_demo_category_ids = [];

	foreach ( $iso_pod_demo_post['categories'] as $iso_pod_demo_term_slug ) {
		if ( ! empty( $iso_pod_demo_terms[ $iso_pod_demo_term_slug ] ) ) {
			$iso_pod_demo_category_ids[] = $iso_pod_demo_terms[ $iso_pod_demo_term_slug ];
		}
	}

	if ( $iso_pod_demo_category_ids ) {
		wp_set_post_categories( $iso_pod_demo_id, $iso_pod_demo_category_ids );
	}

	$iso_pod_demo_tag_ids = [];

	foreach ( $iso_pod_demo_post['tags'] as $iso_pod_demo_term_slug ) {
		if ( ! empty( $iso_pod_demo_tags[ $iso_pod_demo_term_slug ] ) ) {
			$iso_pod_demo_tag_ids[] = $iso_pod_demo_tags[ $iso_pod_demo_term_slug ];
		}
	}

	if ( $iso_pod_demo_tag_ids ) {
		wp_set_post_terms( $iso_pod_demo_id, $iso_pod_demo_tag_ids, 'post_tag' );
	}

	$iso_pod_demo_seed = 'ip-post-' . ( $iso_pod_demo_index + 1 );
	$iso_pod_demo_slug = sanitize_title( $iso_pod_demo_post['title'] );

	$iso_pod_demo_featured = iso_pod_demo_sideload(
		'gallery' === $iso_pod_demo_mode
			? iso_pod_demo_photo_url( $iso_pod_demo_seed . '-cover', 900, 1200 )
			: iso_pod_demo_photo_url( $iso_pod_demo_seed . '-cover', 1600, 900 ),
		$iso_pod_demo_id,
		[
			'title'    => $iso_pod_demo_post['title'],
			'alt'      => $iso_pod_demo_post['title'],
			'caption'  => 'Frame from ' . $iso_pod_demo_post['title'] . '.',
			'order'    => 0,
			'filename' => $iso_pod_demo_slug . '-cover',
		]
	);

	if ( $iso_pod_demo_featured ) {
		set_post_thumbnail( $iso_pod_demo_id, $iso_pod_demo_featured );
	}

	$iso_pod_demo_gallery_ids = [];

	for ( $iso_pod_demo_shot = 1; $iso_pod_demo_shot <= $iso_pod_demo_images; $iso_pod_demo_shot++ ) {
		$iso_pod_demo_shot_id = iso_pod_demo_sideload(
			iso_pod_demo_photo_url( $iso_pod_demo_seed . '-' . $iso_pod_demo_shot, 900, 1200 ),
			$iso_pod_demo_id,
			[
				'title'    => $iso_pod_demo_post['title'] . ' — still ' . $iso_pod_demo_shot,
				'alt'      => $iso_pod_demo_post['title'] . ', still ' . $iso_pod_demo_shot,
				'caption'  => 'Setup ' . $iso_pod_demo_shot . ', shot on the second day.',
				'order'    => $iso_pod_demo_shot,
				'filename' => $iso_pod_demo_slug . '-still-' . $iso_pod_demo_shot,
			]
		);

		if ( $iso_pod_demo_shot_id ) {
			$iso_pod_demo_gallery_ids[] = $iso_pod_demo_shot_id;
		}

		if ( $iso_pod_demo_delay ) {
			usleep( $iso_pod_demo_delay * 1000 );
		}
	}

	$iso_pod_demo_video_id = 0;

	if ( '' !== $iso_pod_demo_clip ) {
		$iso_pod_demo_copy = wp_tempnam( 'iso-pod-clip.mp4' );

		if ( copy( $iso_pod_demo_clip, $iso_pod_demo_copy ) ) {
			$iso_pod_demo_video_id = iso_pod_demo_attach_file(
				$iso_pod_demo_copy,
				$iso_pod_demo_slug . '.mp4',
				$iso_pod_demo_id,
				[
					'title' => $iso_pod_demo_post['title'] . ' — full cut',
					'order' => 100,
				]
			);
		}
	}

	$iso_pod_demo_media = [];

	if ( $iso_pod_demo_video_id ) {
		$iso_pod_demo_media[] = '[video src="'
			. esc_url( iso_pod_demo_scheme_free( wp_get_attachment_url( $iso_pod_demo_video_id ) ) )
			. '"]';
	}

	if ( $iso_pod_demo_gallery_ids ) {
		$iso_pod_demo_media[] = '[gallery ids="'
			. implode( ',', $iso_pod_demo_gallery_ids )
			. '" columns="3" size="iso-pod-tile" link="file"]';
	}

	if ( 'gallery' === $iso_pod_demo_mode ) {
		$iso_pod_demo_media = array_reverse( $iso_pod_demo_media );
	}

	wp_update_post(
		[
			'ID'           => $iso_pod_demo_id,
			'post_content' => iso_pod_demo_body( $iso_pod_demo_index, implode( "\n\n", $iso_pod_demo_media ) ),
		]
	);

	update_post_meta( $iso_pod_demo_id, ISO_POD_VIEWS_KEY, 400 + ( $iso_pod_demo_index * 2137 ) % 88000 );
	update_post_meta( $iso_pod_demo_id, ISO_POD_LIKES_KEY, 12 + ( $iso_pod_demo_index * 331 ) % 2400 );

	update_post_meta(
		$iso_pod_demo_id,
		'_iso_pod_duration',
		sprintf( '%d:%02d', 2 + $iso_pod_demo_index % 47, ( $iso_pod_demo_index * 17 ) % 60 )
	);

	if ( $iso_pod_demo_comments ) {
		iso_pod_demo_comments( $iso_pod_demo_id, $iso_pod_demo_index, $iso_pod_demo_when );
	}

	if ( in_array( $iso_pod_demo_index, [ 0, 4, 9 ], true ) ) {
		$iso_pod_demo_sticky[] = $iso_pod_demo_id;
	}

	$iso_pod_demo_created[] = $iso_pod_demo_id;

	iso_pod_demo_say(
		sprintf(
			'  [%2d/%2d] %s',
			$iso_pod_demo_index + 1,
			$iso_pod_demo_total,
			$iso_pod_demo_post['title']
		)
	);
}

if ( '' !== $iso_pod_demo_clip && '' === $iso_pod_demo_local && file_exists( $iso_pod_demo_clip ) ) {
	wp_delete_file( $iso_pod_demo_clip );
}

if ( $iso_pod_demo_sticky ) {
	update_option( 'sticky_posts', $iso_pod_demo_sticky );
}

iso_pod_demo_say( 'Creating navigation menus.' );

foreach ( iso_pod_demo_locations() as $iso_pod_demo_location => $iso_pod_demo_menu ) {
	$iso_pod_demo_count = iso_pod_demo_menu(
		$iso_pod_demo_location,
		$iso_pod_demo_menu[0],
		$iso_pod_demo_menu[1],
		$iso_pod_demo_pages,
		$iso_pod_demo_terms
	);

	iso_pod_demo_say( sprintf( '  %s: %d items.', $iso_pod_demo_menu[0], $iso_pod_demo_count ) );
}

iso_pod_demo_say( 'Rebuilding the saved post values.' );

foreach ( $iso_pod_demo_created as $iso_pod_demo_id ) {
	iso_pod_release_caches( iso_pod_rebuild_post( $iso_pod_demo_id ) );
}

delete_transient( ISO_POD_CATEGORY_COUNT_KEY );
delete_transient( ISO_POD_TAG_CLOUD_KEY );
delete_transient( ISO_POD_SIDEBAR_TERMS_KEY );

iso_pod_store_category_count();
iso_pod_store_tag_cloud();

flush_rewrite_rules( false );

iso_pod_demo_say( '' );
iso_pod_demo_say(
	sprintf(
		'Done: %d posts, %d categories, %d tags, %d pages and %d menus.',
		count( $iso_pod_demo_created ),
		count( $iso_pod_demo_terms ),
		count( $iso_pod_demo_tags ),
		count( $iso_pod_demo_pages ),
		count( iso_pod_demo_locations() )
	)
);
iso_pod_demo_say( 'Site: ' . home_url( '/' ) );
iso_pod_demo_say( 'Categories directory: ' . ( empty( $iso_pod_demo_pages['categories'] ) ? 'not created' : get_permalink( $iso_pod_demo_pages['categories'] ) ) );
iso_pod_demo_say( 'Switch between gallery and video under Appearance -> Customize -> Site Mode.' );
