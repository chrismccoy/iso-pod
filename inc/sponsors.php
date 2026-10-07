<?php
/**
 * Sponsors: the post type holding the sponsor info
 */

defined( 'ABSPATH' ) || exit;

/**
 * Post type holding the sponsors.
 */
define( 'ISO_POD_SPONSOR_TYPE', 'ip_sponsor' );

/**
 * Meta keys holding one sponsor's copy.
 */
define( 'ISO_POD_SPONSOR_BADGE_KEY', '_iso_pod_sponsor_badge' );
define( 'ISO_POD_SPONSOR_TEXT_KEY', '_iso_pod_sponsor_text' );
define( 'ISO_POD_SPONSOR_CTA_KEY', '_iso_pod_sponsor_cta_label' );
define( 'ISO_POD_SPONSOR_URL_KEY', '_iso_pod_sponsor_url' );

/**
 * Meta keys holding a post's own choice of sponsor for its two slots.
 */
define( 'ISO_POD_SPONSOR_SINGLE_TOP_KEY', '_iso_pod_sponsor_single_top_id' );
define( 'ISO_POD_SPONSOR_SINGLE_KEY', '_iso_pod_sponsor_single_id' );

/**
 * Meta keys holding a post's per slot size override.
 */
define( 'ISO_POD_SPONSOR_SINGLE_TOP_SIZE_KEY', '_iso_pod_sponsor_single_top_size' );
define( 'ISO_POD_SPONSOR_SINGLE_SIZE_KEY', '_iso_pod_sponsor_single_size' );

/**
 * The four spots for a sponsor
 */
function iso_pod_sponsor_slots() {
	return [
		'top'        => [
			'label'        => __( 'Feed top', 'iso-pod' ),
			'section'      => 'iso_pod_sponsor_section',
			'size_meta'    => '',
			'prefix'       => 'iso_pod_sponsor_top_',
			'enable'       => false,
			'enable_label' => __( 'Show above the cards', 'iso-pod' ),
			'size'         => 'large',
			'scope'        => true,
			'placement'    => false,
			'meta'         => '',
		],
		'archive'    => [
			'label'        => __( 'Feed bottom', 'iso-pod' ),
			'section'      => 'iso_pod_sponsor_section',
			'size_meta'    => '',
			'prefix'       => 'iso_pod_sponsor_',
			'enable'       => true,
			'enable_label' => __( 'Show below the cards', 'iso-pod' ),
			'size'         => 'large',
			'scope'        => true,
			'placement'    => true,
			'meta'         => '',
		],
		'single-top' => [
			'label'        => __( 'Top of Post', 'iso-pod' ),
			'section'      => 'iso_pod_sponsor_single_section',
			'prefix'       => 'iso_pod_sponsor_single_top_',
			'enable'       => false,
			'enable_label' => __( 'Show above the title', 'iso-pod' ),
			'size'         => 'small',
			'scope'        => false,
			'placement'    => false,
			'meta'         => ISO_POD_SPONSOR_SINGLE_TOP_KEY,
			'size_meta'    => ISO_POD_SPONSOR_SINGLE_TOP_SIZE_KEY,
		],
		'single'     => [
			'label'        => __( 'Bottom of Post', 'iso-pod' ),
			'section'      => 'iso_pod_sponsor_single_section',
			'prefix'       => 'iso_pod_sponsor_single_',
			'enable'       => true,
			'enable_label' => __( 'Show below the media', 'iso-pod' ),
			'size'         => 'small',
			'scope'        => false,
			'placement'    => false,
			'meta'         => ISO_POD_SPONSOR_SINGLE_KEY,
			'size_meta'    => ISO_POD_SPONSOR_SINGLE_SIZE_KEY,
		],
	];
}

/**
 * The Spots a single post can override.
 */
function iso_pod_sponsor_override_slots() {
	return array_filter(
		iso_pod_sponsor_slots(),
		static function ( $slot ) {
			return '' !== $slot['meta'];
		}
	);
}

/**
 * The input fields a sponsor has
 */
function iso_pod_sponsor_fields() {
	return [
		ISO_POD_SPONSOR_BADGE_KEY => [
			'label'       => __( 'Badge text', 'iso-pod' ),
			'type'        => 'text',
			'description' => __( 'Small label above the name. Left empty it reads Sponsor.', 'iso-pod' ),
		],
		ISO_POD_SPONSOR_TEXT_KEY  => [
			'label'       => __( 'Description', 'iso-pod' ),
			'type'        => 'textarea',
			'description' => __( 'A sentence or two of copy beside the name.', 'iso-pod' ),
		],
		ISO_POD_SPONSOR_CTA_KEY   => [
			'label'       => __( 'Button label', 'iso-pod' ),
			'type'        => 'text',
			'description' => __( 'Left empty it reads Visit sponsor.', 'iso-pod' ),
		],
		ISO_POD_SPONSOR_URL_KEY   => [
			'label'       => __( 'Button URL', 'iso-pod' ),
			'type'        => 'url',
			'description' => __( 'Where the button goes. Without one the block renders without a button.', 'iso-pod' ),
		],
	];
}

/**
 * Register the sponsor post type.
 */
function iso_pod_register_sponsor_type() {
	register_post_type(
		ISO_POD_SPONSOR_TYPE,
		[
			'labels'              => [
				'name'                  => esc_html__( 'Sponsors', 'iso-pod' ),
				'singular_name'         => esc_html__( 'Sponsor', 'iso-pod' ),
				'add_new'               => esc_html__( 'Add sponsor', 'iso-pod' ),
				'add_new_item'          => esc_html__( 'Add sponsor', 'iso-pod' ),
				'edit_item'             => esc_html__( 'Edit sponsor', 'iso-pod' ),
				'new_item'              => esc_html__( 'New sponsor', 'iso-pod' ),
				'view_item'             => esc_html__( 'View sponsor', 'iso-pod' ),
				'search_items'          => esc_html__( 'Search sponsors', 'iso-pod' ),
				'not_found'             => esc_html__( 'No sponsors yet', 'iso-pod' ),
				'not_found_in_trash'    => esc_html__( 'No sponsors in the bin', 'iso-pod' ),
				'all_items'             => esc_html__( 'Sponsors', 'iso-pod' ),
				'menu_name'             => esc_html__( 'Sponsors', 'iso-pod' ),
				'name_admin_bar'        => esc_html__( 'Sponsor', 'iso-pod' ),
				'item_published'        => esc_html__( 'Sponsor published.', 'iso-pod' ),
				'item_updated'          => esc_html__( 'Sponsor updated.', 'iso-pod' ),
				'items_list'            => esc_html__( 'Sponsors list', 'iso-pod' ),
				'item_link'             => esc_html__( 'Sponsor link', 'iso-pod' ),
				'item_link_description' => esc_html__( 'A link to a sponsor.', 'iso-pod' ),
			],
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-megaphone',
			'supports'            => [ 'title' ],
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		]
	);
}
add_action( 'init', 'iso_pod_register_sponsor_type' );

/**
 * List the published sponsors as an ID to title map, sorted by title.
 */
function iso_pod_sponsor_options() {
	static $options = null;

	if ( null !== $options ) {
		return $options;
	}

	$options  = [];
	$sponsors = get_posts(
		[
			'post_type'              => ISO_POD_SPONSOR_TYPE,
			'post_status'            => 'publish',
			'numberposts'            => 200,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		]
	);

	foreach ( $sponsors as $sponsor ) {
		$title = trim( $sponsor->post_title );

		if ( '' === $title ) {
			$title = sprintf( esc_html__( 'Sponsor #%d', 'iso-pod' ), $sponsor->ID );
		}

		$options[ $sponsor->ID ] = $title;
	}

	return $options;
}

/**
 * Load one sponsor, or null when it cannot be shown.
 */
function iso_pod_sponsor_content( $sponsor_id ) {
	$sponsor_id = absint( $sponsor_id );

	if ( ! $sponsor_id ) {
		return null;
	}

	$sponsor = get_post( $sponsor_id );

	if ( ! $sponsor instanceof WP_Post || ISO_POD_SPONSOR_TYPE !== $sponsor->post_type ) {
		return null;
	}

	if ( 'publish' !== $sponsor->post_status ) {
		return null;
	}

	$title = trim( $sponsor->post_title );

	if ( '' === $title ) {
		return null;
	}

	$badge = trim( (string) get_post_meta( $sponsor_id, ISO_POD_SPONSOR_BADGE_KEY, true ) );
	$label = trim( (string) get_post_meta( $sponsor_id, ISO_POD_SPONSOR_CTA_KEY, true ) );

	return [
		'badge' => '' !== $badge ? $badge : __( 'Sponsor', 'iso-pod' ),
		'title' => $title,
		'text'  => (string) get_post_meta( $sponsor_id, ISO_POD_SPONSOR_TEXT_KEY, true ),
		'label' => '' !== $label ? $label : __( 'Visit sponsor', 'iso-pod' ),
		'url'   => (string) get_post_meta( $sponsor_id, ISO_POD_SPONSOR_URL_KEY, true ),
	];
}

/**
 * Get the sponsor one spot should render
 */
function iso_pod_get_sponsor( $context = 'archive' ) {
	$slots = iso_pod_sponsor_slots();

	if ( ! isset( $slots[ $context ] ) ) {
		$context = 'archive';
	}

	$slot = $slots[ $context ];

	if ( ! get_theme_mod( $slot['prefix'] . 'enable', $slot['enable'] ) ) {
		return null;
	}

	$sponsor_id = 0;

	if ( '' !== $slot['meta'] && is_singular( 'post' ) ) {
		$sponsor_id = absint( get_post_meta( get_queried_object_id(), $slot['meta'], true ) );
	}

	if ( ! $sponsor_id ) {
		$sponsor_id = absint( get_theme_mod( $slot['prefix'] . 'id', 0 ) );
	}

	return iso_pod_sponsor_content( $sponsor_id );
}

/**
 * Get a post's size override for one sponsor slot.
 */
function iso_pod_get_post_sponsor_size( $context ) {
	$slots = iso_pod_sponsor_slots();

	if ( ! isset( $slots[ $context ] ) || ! is_singular( 'post' ) ) {
		return '';
	}

	$slot = $slots[ $context ];

	if ( empty( $slot['size_meta'] ) ) {
		return '';
	}

	$post_id = get_queried_object_id();

	if ( ! absint( get_post_meta( $post_id, $slot['meta'], true ) ) ) {
		return '';
	}

	$size = (string) get_post_meta( $post_id, $slot['size_meta'], true );

	return in_array( $size, [ 'large', 'small' ], true ) ? $size : '';
}

/**
 * Register the two meta boxes
 */
function iso_pod_sponsor_meta_boxes() {
	add_meta_box(
		'iso-pod-sponsor-copy',
		esc_html__( 'Sponsor details', 'iso-pod' ),
		'iso_pod_sponsor_copy_box',
		ISO_POD_SPONSOR_TYPE,
		'normal',
		'high'
	);

	add_meta_box(
		'iso-pod-post-sponsors',
		esc_html__( 'Sponsors', 'iso-pod' ),
		'iso_pod_post_sponsor_box',
		'post',
		'normal',
		'low'
	);
}
add_action( 'add_meta_boxes', 'iso_pod_sponsor_meta_boxes' );

/**
 * Render the fields on the sponsor edit screen.
 */
function iso_pod_sponsor_copy_box( $post ) {
	wp_nonce_field( 'iso_pod_sponsor_copy', 'iso_pod_sponsor_copy_nonce' );
	?>
	<table class="form-table" role="presentation">
		<tbody>
		<?php foreach ( iso_pod_sponsor_fields() as $key => $field ) : ?>
			<?php $value = (string) get_post_meta( $post->ID, $key, true ); ?>
			<tr>
				<th scope="row">
					<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
				</th>
				<td>
					<?php if ( 'textarea' === $field['type'] ) : ?>
						<textarea class="large-text"
							rows="3"
							id="<?php echo esc_attr( $key ); ?>"
							name="<?php echo esc_attr( $key ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
					<?php else : ?>
						<input type="<?php echo esc_attr( $field['type'] ); ?>"
							class="large-text"
							id="<?php echo esc_attr( $key ); ?>"
							name="<?php echo esc_attr( $key ); ?>"
							value="<?php echo esc_attr( $value ); ?>">
					<?php endif; ?>
					<p class="description"><?php echo esc_html( $field['description'] ); ?></p>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Save the fields on the sponsor edit screen.
 */
function iso_pod_save_sponsor_copy( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! isset( $_POST['iso_pod_sponsor_copy_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_key( wp_unslash( $_POST['iso_pod_sponsor_copy_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'iso_pod_sponsor_copy' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( iso_pod_sponsor_fields() as $key => $field ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';

		if ( 'url' === $field['type'] ) {
			$value = esc_url_raw( $raw );
		} elseif ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );

			continue;
		}

		update_post_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_' . ISO_POD_SPONSOR_TYPE, 'iso_pod_save_sponsor_copy', 10, 1 );

/**
 * Load the chained size control on the post editor.
 */
function iso_pod_post_sponsor_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, [ 'post.php', 'post-new.php' ], true ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen || 'post' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_script(
		'iso-pod-post-sponsors',
		ISO_POD_URI . '/assets/admin/js/post-sponsors.js',
		[],
		iso_pod_asset_version( '/assets/admin/js/post-sponsors.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_add_inline_style(
		'common',
		'.ip-sponsor-size{display:inline-flex;align-items:center;gap:6px;margin-left:12px}' .
		'.ip-sponsor-size[hidden]{display:none}'
	);
}
add_action( 'admin_enqueue_scripts', 'iso_pod_post_sponsor_assets' );

/**
 * Render the per post sponsor overrides.
 */
function iso_pod_post_sponsor_box( $post ) {
	$options = iso_pod_sponsor_options();

	wp_nonce_field( 'iso_pod_post_sponsors', 'iso_pod_post_sponsors_nonce' );

	if ( ! $options ) {
		printf(
			'<p>%s</p>',
			esc_html__( 'No sponsors have been added yet. Add one under Sponsors and it will appear here.', 'iso-pod' )
		);

		return;
	}

	?>
	<table class="form-table" role="presentation">
		<tbody>
		<?php foreach ( iso_pod_sponsor_override_slots() as $slot ) : ?>
			<?php $current = absint( get_post_meta( $post->ID, $slot['meta'], true ) ); ?>
			<?php $size = (string) get_post_meta( $post->ID, $slot['size_meta'], true ); ?>
			<tr>
				<th scope="row">
					<label for="<?php echo esc_attr( $slot['meta'] ); ?>"><?php echo esc_html( $slot['label'] ); ?></label>
				</th>
				<td>
					<select id="<?php echo esc_attr( $slot['meta'] ); ?>"
						class="ip-sponsor-select"
						data-ip-size="<?php echo esc_attr( $slot['size_meta'] ); ?>"
						name="<?php echo esc_attr( $slot['meta'] ); ?>">
						<option value="0"><?php esc_html_e( 'Uses the default set in Customizer', 'iso-pod' ); ?></option>
						<?php foreach ( $options as $sponsor_id => $title ) : ?>
							<option value="<?php echo esc_attr( (string) $sponsor_id ); ?>" <?php selected( $current, $sponsor_id ); ?>>
								<?php echo esc_html( $title ); ?>
							</option>
						<?php endforeach; ?>
					</select>

					<span class="ip-sponsor-size" id="<?php echo esc_attr( $slot['size_meta'] ); ?>-wrap"<?php echo $current ? '' : ' hidden'; ?>>
						<label for="<?php echo esc_attr( $slot['size_meta'] ); ?>">
							<?php esc_html_e( 'Size', 'iso-pod' ); ?>
						</label>
						<select id="<?php echo esc_attr( $slot['size_meta'] ); ?>"
							name="<?php echo esc_attr( $slot['size_meta'] ); ?>">
							<option value=""><?php esc_html_e( 'Uses the size set in Customizer', 'iso-pod' ); ?></option>
							<option value="large" <?php selected( $size, 'large' ); ?>><?php esc_html_e( 'Large - badge and copy opposite the button', 'iso-pod' ); ?></option>
							<option value="small" <?php selected( $size, 'small' ); ?>><?php esc_html_e( 'Small - compact row', 'iso-pod' ); ?></option>
						</select>
					</span>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Save the per post sponsor overrides.
 */
function iso_pod_save_post_sponsors( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! isset( $_POST['iso_pod_post_sponsors_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_key( wp_unslash( $_POST['iso_pod_post_sponsors_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'iso_pod_post_sponsors' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( iso_pod_sponsor_override_slots() as $slot ) {
		$raw     = isset( $_POST[ $slot['meta'] ] ) ? wp_unslash( $_POST[ $slot['meta'] ] ) : 0;
		$sponsor = iso_pod_sanitize_sponsor_id( $raw );

		if ( ! $sponsor ) {
			delete_post_meta( $post_id, $slot['meta'] );
			delete_post_meta( $post_id, $slot['size_meta'] );

			continue;
		}

		update_post_meta( $post_id, $slot['meta'], $sponsor );

		$size = isset( $_POST[ $slot['size_meta'] ] ) ? sanitize_key( wp_unslash( $_POST[ $slot['size_meta'] ] ) ) : '';

		if ( in_array( $size, [ 'large', 'small' ], true ) ) {
			update_post_meta( $post_id, $slot['size_meta'], $size );
		} else {
			delete_post_meta( $post_id, $slot['size_meta'] );
		}
	}
}
add_action( 'save_post_post', 'iso_pod_save_post_sponsors', 10, 1 );
