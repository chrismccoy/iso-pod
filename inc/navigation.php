<?php
/**
 * Navigation walker and menu helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Transient holding every rendered menu, keyed by location and layout.
 */
define( 'ISO_POD_MENU_STORE_KEY', 'iso_pod_menus' );

/**
 * Renders menu items with a Font Awesome icon and per location markup.
 */
class Iso_Pod_Walker_Nav_Menu extends Walker_Nav_Menu {

	/**
	 * How many pill items have been rendered by this instance.
	 */
	private $pill_index = 0;

	/**
	 * Get the filled pill colour classes, keyed by their stored value.
	 */
	public static function pill_colors() {
		return [
			'pink'   => 'border-isoright bg-isoleft text-white shadow-page-num',
			'violet' => 'border-accright bg-accleft text-white shadow-iso-violet-sm',
			'amber'  => 'border-edge bg-isoright text-white shadow-iso-press',
			'rose'   => 'border-accright bg-highlight text-accright shadow-iso-violet-sm',
			'cyan'   => 'border-isoright bg-isotop text-slate-900 shadow-page-num',
			'teal'   => 'border-isoright bg-mist text-isoright shadow-page-num',
		];
	}

	/**
	 * Get the colour applied to a pill when the editor has not chosen one.
	 */
	private function pill_rotation( $index ) {
		$rotation = [ 'pink', 'violet', 'amber', 'rose' ];

		if ( ! isset( $rotation[ $index ] ) ) {
			return '';
		}

		$colors = self::pill_colors();

		return $colors[ $rotation[ $index ] ];
	}

	/**
	 * Start the element output.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		unset( $depth, $id );

		$layout  = isset( $args->ip_layout ) ? $args->ip_layout : 'inline';
		$classes = empty( $item->classes ) ? [] : (array) $item->classes;
		$active  = in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor', $classes, true );
		$icon    = iso_pod_get_menu_icon( $item->ID );
		$title   = apply_filters( 'the_title', $item->title, $item->ID );
		$url     = ! empty( $item->url ) ? $item->url : '';

		$fill = '';

		if ( 'pill' === $layout ) {
			$colors = self::pill_colors();
			$chosen = iso_pod_get_menu_pill_color( $item->ID );

			if ( isset( $colors[ $chosen ] ) ) {
				$fill = $colors[ $chosen ];
			} elseif ( 'none' !== $chosen ) {
				$fill = $this->pill_rotation( $this->pill_index );
			}

			$this->pill_index++;
		}

		$link_class = $this->link_classes( $layout, $active, $fill );
		$icon_class = $this->icon_classes( $layout );
		$attributes = '';

		if ( ! empty( $item->target ) ) {
			$attributes .= ' target="' . esc_attr( $item->target ) . '"';
		}

		$rel = ! empty( $item->xfn ) ? $item->xfn : '';

		if ( 'friends' === $layout ) {
			$rel = trim( $rel . ' noopener external' );
		}

		if ( '' !== $rel ) {
			$attributes .= ' rel="' . esc_attr( $rel ) . '"';
		}

		if ( $active ) {
			$attributes .= ' aria-current="page"';
		}

		if ( 'stacked' !== $layout ) {
			$output .= '<li class="' . esc_attr( $this->item_classes( $layout ) ) . '">';
		}

		$output .= '<a href="' . esc_url( $url ) . '" class="' . esc_attr( $link_class ) . '"' . $attributes . '>';

		if ( '' !== $icon ) {
			$output .= iso_pod_get_icon( $icon, $icon_class );
		}

		if ( 'friends' === $layout ) {
			$output .= '<span class="truncate">' . esc_html( $title ) . '</span>';
			$output .= '<i class="fa-solid fa-arrow-up-right-from-square ml-auto text-[10px] text-slate-400" aria-hidden="true"></i>';
		} else {
			$output .= '<span>' . esc_html( $title ) . '</span>';
		}

		$output .= '</a>';
	}

	/**
	 * End the element output.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		unset( $item, $depth );

		$layout = isset( $args->ip_layout ) ? $args->ip_layout : 'inline';

		if ( 'stacked' !== $layout ) {
			$output .= '</li>';
		}
	}

	/**
	 * Get the wrapper classes for a list item.
	 */
	private function item_classes( $layout ) {
		if ( 'pill' === $layout ) {
			return 'shrink-0';
		}

		return '';
	}

	/**
	 * Get the anchor classes for a layout.
	 */
	private function link_classes( $layout, $active, $fill = '' ) {
		switch ( $layout ) {
			case 'stacked':
				return 'flex flex-col items-center justify-center gap-1 py-2.5 min-h-14 md:min-h-0 font-mono text-[10px] font-bold uppercase ' .
					( $active
						? 'bg-paper text-isoleft shadow-[inset_0_3px_0_#4a6fe8]'
						: 'text-slate-500 hover:bg-paper hover:text-isoleft' );

			case 'pill':
				$pill = 'inline-flex shrink-0 items-center gap-1.5 rounded-sharp border-2 px-3 py-1.5 font-mono text-xs font-bold uppercase min-h-[44px] md:min-h-0 hover:[transform:translate(1px,-1px)] motion-reduce:hover:[transform:none]';

				$pill .= '' !== $fill
					? ' ' . $fill
					: ' border-isoright bg-white text-isoright hover:bg-paper';

				if ( $active ) {
					$pill .= ' outline outline-2 outline-offset-2 outline-accleft';
				}

				return $pill;

			case 'sidebar':
				return $active
					? 'flex items-center gap-3 rounded-lg bg-isoleft px-3 py-2.5 text-sm font-semibold text-white shadow-page-num min-h-[44px] md:min-h-0 lg:py-2'
					: 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-paper hover:text-isoleft [&>i]:text-isoleft min-h-[44px] md:min-h-0 lg:py-2';

			case 'friends':
				return 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-paper hover:text-isoleft [&>i:first-child]:text-isoleft min-h-[44px] md:min-h-0 lg:py-2';

			case 'footer':
				return 'inline-flex items-center min-h-10 md:min-h-0 rounded-lg px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-paper hover:text-isoleft';

			case 'inline':
			default:
				return $active
					? 'inline-flex items-center gap-2 rounded-lg bg-isoleft px-3 py-2 text-sm font-semibold text-white shadow-page-num'
					: 'inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-paper hover:text-isoleft';
		}
	}

	/**
	 * Get the icon classes for a layout.
	 */
	private function icon_classes( $layout ) {
		switch ( $layout ) {
			case 'stacked':
				return 'text-[15px]';

			case 'sidebar':
				return 'w-4 text-center text-[13px]';

			case 'friends':
				return 'w-4 text-[13px]';

			case 'footer':
				return 'mr-1.5 text-[9px]';

			default:
				return 'text-[11px]';
		}
	}
}

/**
 * Render one of the theme's menus.
 */
function iso_pod_nav_menu( $location, $args = [] ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	$defaults = [
		'theme_location' => $location,
		'container'      => false,
		'depth'          => 1,
		'echo'           => true,
		'fallback_cb'    => false,
		'walker'         => new Iso_Pod_Walker_Nav_Menu(),
		'ip_layout'      => 'inline',
	];

	$args         = wp_parse_args( $args, $defaults );
	$echo         = ! empty( $args['echo'] );
	$args['echo'] = false;

	$shared  = iso_pod_nav_menu_cache( $location, $args );
	$context = iso_pod_nav_menu_context();

	$shared_answers = is_array( $shared ) && ! iso_pod_nav_menu_is_current( $shared['targets'] );

	if ( $shared_answers ) {
		if ( $echo ) {
			echo $shared['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by the walker, which escapes as it goes.
		}

		return $shared['html'];
	}

	if ( '' !== $context ) {
		$view = iso_pod_nav_menu_cache( $location, $args, null, $context );

		if ( is_array( $view ) ) {
			if ( $echo ) {
				echo $view['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by the walker, which escapes as it goes.
			}

			return $view['html'];
		}
	}

	$targets = [
		'objects'  => [],
		'urls'     => [],
		'archives' => [],
	];

	$current = false;

	$collect = static function ( $items ) use ( &$targets, &$current ) {
		foreach ( (array) $items as $item ) {
			if ( ! empty( $item->current ) || ! empty( $item->current_item_ancestor ) || ! empty( $item->current_item_parent ) ) {
				$current = true;
			}

			if ( isset( $item->type ) && 'custom' === $item->type ) {
				$targets['urls'][] = iso_pod_nav_menu_url( isset( $item->url ) ? $item->url : '' );

				continue;
			}

			if ( isset( $item->type ) && 'post_type_archive' === $item->type ) {
				$targets['archives'][] = isset( $item->object ) ? (string) $item->object : '';

				continue;
			}

			if ( ! empty( $item->object_id ) ) {
				$targets['objects'][] = (int) $item->object_id;
			}
		}

		return $items;
	};

	add_filter( 'wp_nav_menu_objects', $collect, 99 );

	$html = wp_nav_menu( $args );

	remove_filter( 'wp_nav_menu_objects', $collect, 99 );

	$html = is_string( $html ) ? $html : '';

	$targets['objects']  = array_values( array_unique( $targets['objects'] ) );
	$targets['urls']     = array_values( array_unique( array_filter( $targets['urls'] ) ) );
	$targets['archives'] = array_values( array_unique( array_filter( $targets['archives'] ) ) );

	$store = [
		'html'    => $html,
		'targets' => $targets,
	];

	if ( ! $current ) {
		iso_pod_nav_menu_cache( $location, $args, $store );
	} elseif ( '' !== iso_pod_nav_menu_context() ) {
		iso_pod_nav_menu_cache( $location, $args, $store, iso_pod_nav_menu_context() );
	}

	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by the walker, which escapes as it goes.
	}

	return $html;
}

/**
 * Normalise a URL for comparison against the address being requested.
 */
function iso_pod_nav_menu_url( $url ) {
	$url = (string) strtok( (string) $url, '#' );

	if ( '' === $url ) {
		return '';
	}

	return untrailingslashit( strtolower( set_url_scheme( $url ) ) );
}

/**
 * Get the address being requested, in the form the menu targets are stored in.
 */
function iso_pod_nav_menu_current_url() {
	static $url = null;

	if ( null !== $url ) {
		return $url;
	}

	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$path = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$url  = iso_pod_nav_menu_url( 'http://' . $host . $path );

	return $url;
}

/**
 * Whether a stored menu links to whatever this request is showing.
 */
function iso_pod_nav_menu_is_current( $targets ) {
	$objects  = isset( $targets['objects'] ) ? (array) $targets['objects'] : [];
	$urls     = isset( $targets['urls'] ) ? (array) $targets['urls'] : [];
	$archives = isset( $targets['archives'] ) ? (array) $targets['archives'] : [];
	$queried  = get_queried_object_id();

	if ( $queried && in_array( (int) $queried, array_map( 'intval', $objects ), true ) ) {
		return true;
	}

	if ( $archives && is_post_type_archive( $archives ) ) {
		return true;
	}

	if ( ! $urls ) {
		return false;
	}

	if ( ( is_front_page() || is_home() ) && in_array( iso_pod_nav_menu_url( home_url( '/' ) ), $urls, true ) ) {
		return true;
	}

	return in_array( iso_pod_nav_menu_current_url(), $urls, true );
}

/**
 * Read or write the stored copy of one rendered menu.
 */
function iso_pod_nav_menu_cache( $location, $args, $store = null, $context = '' ) {
	/**
	 * Filters whether rendered menus are stored between requests.
	 */
	if ( ! apply_filters( 'iso_pod_cache_nav_menus', true, $location ) ) {
		return null;
	}

	if ( is_user_logged_in() || is_customize_preview() ) {
		return null;
	}

	$layout = isset( $args['ip_layout'] ) ? $args['ip_layout'] : 'inline';
	$key    = md5(
		implode(
			'|',
			[
				$location,
				$layout,
				(string) $args['depth'],
				get_locale(),
				(string) $context,
				(string) iso_pod_nav_menu_version(),
			]
		)
	);

	$menus = iso_pod_nav_menu_store( null, $context );

	if ( null === $store ) {
		$stored = isset( $menus[ $key ] ) ? $menus[ $key ] : null;

		return is_array( $stored ) && isset( $stored['html'], $stored['targets'] ) ? $stored : null;
	}

	iso_pod_nav_menu_store( [ $key => $store ], $context );

	return $store;
}

/**
 * Read, and optionally extend, the stored menus for this request.
 */
function iso_pod_nav_menu_store( $add = null, $context = '' ) {
	static $stores = [];
	static $dirty  = [];

	$context = (string) $context;

	if ( null === $add && 'dirty' === $context ) {
		return $dirty;
	}

	if ( ! isset( $stores[ $context ] ) ) {
		$stored = '' === $context
			? get_transient( ISO_POD_MENU_STORE_KEY )
			: wp_cache_get( iso_pod_nav_menu_store_key( $context ), 'iso_pod' );

		$stores[ $context ] = is_array( $stored ) ? $stored : [];
	}

	if ( is_array( $add ) && $add ) {
		$stores[ $context ] = $add + $stores[ $context ];

		if ( empty( $dirty ) ) {
			add_action( 'shutdown', 'iso_pod_persist_nav_menus', 20 );
		}

		$dirty[ $context ] = true;
	}

	return $stores[ $context ];
}

/**
 * Get the name one store lives under.
 */
function iso_pod_nav_menu_store_key( $context ) {
	$context = (string) $context;

	if ( '' === $context ) {
		return ISO_POD_MENU_STORE_KEY;
	}

	return ISO_POD_MENU_STORE_KEY . '_' . md5( $context . '|' . iso_pod_nav_menu_version() );
}

/**
 * Write the stored menus once, after the response has been sent.
 */
function iso_pod_persist_nav_menus() {
	foreach ( array_keys( iso_pod_nav_menu_store( null, 'dirty' ) ) as $context ) {
		$menus = iso_pod_nav_menu_store( null, $context );

		if ( ! $menus ) {
			continue;
		}

		$keep = max(
			14,
			(int) apply_filters( 'iso_pod_menu_store_size', count( (array) get_registered_nav_menus() ) * 2 )
		);

		$menus = array_slice( $menus, -$keep, null, true );

		if ( '' === $context ) {
			set_transient( ISO_POD_MENU_STORE_KEY, $menus, DAY_IN_SECONDS );

			continue;
		}

		wp_cache_set( iso_pod_nav_menu_store_key( $context ), $menus, 'iso_pod', HOUR_IN_SECONDS );
	}
}

/**
 * Name the view a context-sensitive menu copy belongs to.
 */
function iso_pod_nav_menu_context() {
	static $context = null;

	if ( null !== $context ) {
		return $context;
	}

	if ( is_front_page() || is_home() ) {
		$context = 'home';

		return $context;
	}

	$queried = get_queried_object_id();
	$context = $queried && ( is_category() || is_tag() || is_singular() || is_tax() )
		? 'obj' . absint( $queried )
		: '';

	return $context;
}

/**
 * Get the version the stored menus are keyed by.
 */
function iso_pod_nav_menu_version() {
	return absint( get_option( 'iso_pod_menu_version', 1 ) );
}

/**
 * Delete every stored menu.
 */
function iso_pod_flush_nav_menus() {
	delete_transient( ISO_POD_MENU_STORE_KEY );

	update_option( 'iso_pod_menu_version', iso_pod_nav_menu_version() + 1, false );
}
add_action( 'wp_update_nav_menu', 'iso_pod_flush_nav_menus' );
add_action( 'wp_delete_nav_menu', 'iso_pod_flush_nav_menus' );
add_action( 'wp_update_nav_menu_item', 'iso_pod_flush_nav_menus' );
add_action( 'customize_save_after', 'iso_pod_flush_nav_menus' );
add_action( 'after_switch_theme', 'iso_pod_flush_nav_menus' );
add_action( 'update_option_theme_mods_' . get_option( 'stylesheet' ), 'iso_pod_flush_nav_menus' );

/**
 * Flush the stored menus when a page a menu might link to is renamed.
 */
function iso_pod_flush_menus_on_title( $post_id, $after, $before ) {
	unset( $post_id );

	if ( $after instanceof WP_Post && $before instanceof WP_Post && $after->post_title !== $before->post_title ) {
		iso_pod_flush_nav_menus();
	}
}
add_action( 'post_updated', 'iso_pod_flush_menus_on_title', 10, 3 );

/**
 * Hold a term's name before it is written, for the comparison after.
 */
function iso_pod_note_term_name( $term_id, $taxonomy ) {
	$term = get_term( absint( $term_id ), $taxonomy );

	iso_pod_stored_term_name( absint( $term_id ), $term instanceof WP_Term ? $term->name : '' );
}
add_action( 'edit_terms', 'iso_pod_note_term_name', 10, 2 );

/**
 * Read or write the noted term names for this request.
 */
function iso_pod_stored_term_name( $term_id, $name = null ) {
	static $names = [];

	if ( null !== $name ) {
		$names[ $term_id ] = $name;
	}

	return isset( $names[ $term_id ] ) ? $names[ $term_id ] : null;
}

/**
 * Flush the stored menus when a term a menu might link to is renamed.
 */
function iso_pod_flush_menus_on_term( $term_id, $tt_id, $taxonomy ) {
	unset( $tt_id );

	$before = iso_pod_stored_term_name( absint( $term_id ) );
	$term   = get_term( absint( $term_id ), $taxonomy );

	if ( null === $before || ! $term instanceof WP_Term || $term->name === $before ) {
		return;
	}

	iso_pod_flush_nav_menus();
}
add_action( 'edited_term', 'iso_pod_flush_menus_on_term', 10, 3 );
