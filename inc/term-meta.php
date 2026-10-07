<?php
/**
 * Category term image.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key holding the attachment ID used as a term's tile image.
 */
define( 'ISO_POD_TERM_IMAGE_KEY', '_iso_pod_term_image' );

/**
 * Get the attachment ID stored as a term's tile image.
 */
function iso_pod_get_term_image_id( $term_id ) {
	return absint( get_term_meta( absint( $term_id ), ISO_POD_TERM_IMAGE_KEY, true ) );
}

/**
 * Render the image control shared by the add and edit screens.
 */
function iso_pod_render_term_image_control( $attachment_id ) {
	$attachment_id = absint( $attachment_id );
	$preview       = $attachment_id ? wp_get_attachment_image( $attachment_id, 'thumbnail' ) : '';
	?>
	<span class="ip-term-image">
		<span class="ip-term-image__preview"><?php echo wp_kses_post( $preview ); ?></span>
		<input type="hidden"
			id="iso-pod-term-image"
			name="iso_pod_term_image"
			value="<?php echo esc_attr( (string) $attachment_id ); ?>">
		<button type="button" class="button ip-term-image__select">
			<?php esc_html_e( 'Choose image', 'iso-pod' ); ?>
		</button>
		<button type="button" class="button ip-term-image__remove"<?php echo $attachment_id ? '' : ' hidden'; ?>>
			<?php esc_html_e( 'Remove', 'iso-pod' ); ?>
		</button>
	</span>
	<?php
}

/**
 * Render the image field on the add-category screen.
 */
function iso_pod_term_image_add_field() {
	?>
	<div class="form-field term-iso-pod-image-wrap">
		<label for="iso-pod-term-image"><?php esc_html_e( 'Category image', 'iso-pod' ); ?></label>
		<?php iso_pod_render_term_image_control( 0 ); ?>
		<p><?php esc_html_e( 'Used as the tile artwork on the categories page.', 'iso-pod' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'iso_pod_term_image_add_field' );

/**
 * Render the image field on the edit-category screen.
 */
function iso_pod_term_image_edit_field( $term ) {
	?>
	<tr class="form-field term-iso-pod-image-wrap">
		<th scope="row">
			<label for="iso-pod-term-image"><?php esc_html_e( 'Category image', 'iso-pod' ); ?></label>
		</th>
		<td>
			<?php iso_pod_render_term_image_control( iso_pod_get_term_image_id( $term->term_id ) ); ?>
			<p class="description"><?php esc_html_e( 'Used as the tile artwork on the categories page.', 'iso-pod' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'iso_pod_term_image_edit_field', 10, 1 );

/**
 * Save the chosen term image.
 */
function iso_pod_save_term_image( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( ! isset( $_POST['iso_pod_term_image'] ) ) {
		return;
	}

	check_admin_referer( isset( $_POST['tag_ID'] ) ? 'update-tag_' . (int) $_POST['tag_ID'] : 'add-tag', '_wpnonce' );

	$attachment_id = absint( wp_unslash( $_POST['iso_pod_term_image'] ) );

	if ( ! $attachment_id || 'attachment' !== get_post_type( $attachment_id ) ) {
		delete_term_meta( $term_id, ISO_POD_TERM_IMAGE_KEY );

		return;
	}

	update_term_meta( $term_id, ISO_POD_TERM_IMAGE_KEY, $attachment_id );
}
add_action( 'created_category', 'iso_pod_save_term_image', 10, 1 );
add_action( 'edited_category', 'iso_pod_save_term_image', 10, 1 );

/**
 * Load the media frame and picker script on the category screens.
 */
function iso_pod_term_image_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, [ 'edit-tags.php', 'term.php' ], true ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen || 'category' !== $screen->taxonomy ) {
		return;
	}

	wp_enqueue_media();

	wp_enqueue_script(
		'iso-pod-term-image',
		ISO_POD_URI . '/assets/admin/js/term-image.js',
		[ 'jquery' ],
		iso_pod_asset_version( '/assets/admin/js/term-image.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_localize_script(
		'iso-pod-term-image',
		'isoPodTermImage',
		[
			'title'  => esc_html__( 'Choose a category image', 'iso-pod' ),
			'button' => esc_html__( 'Use this image', 'iso-pod' ),
		]
	);
}
add_action( 'admin_enqueue_scripts', 'iso_pod_term_image_assets' );

/**
 * Meta key holding a term's chosen accent colour.
 */
define( 'ISO_POD_TERM_COLOR_KEY', '_iso_pod_term_color' );

/**
 * Get the selectable term accent colours.
 */
function iso_pod_term_colors() {
	return [
		'cyan'   => __( 'Navy', 'iso-pod' ),
		'violet' => __( 'Violet', 'iso-pod' ),
		'amber'  => __( 'Blue', 'iso-pod' ),
		'teal'   => __( 'Mist', 'iso-pod' ),
		'rose'   => __( 'Lilac', 'iso-pod' ),
		'pink'   => __( 'Pale violet', 'iso-pod' ),
	];
}

/**
 * Get the accent colour stored for a term, or '' when it is automatic.
 */
function iso_pod_get_term_color( $term_id ) {
	$stored = (string) get_term_meta( absint( $term_id ), ISO_POD_TERM_COLOR_KEY, true );

	return isset( iso_pod_term_colors()[ $stored ] ) ? $stored : '';
}

/**
 * Render the colour select shared by the add and edit screens.
 */
function iso_pod_render_term_color_control( $selected ) {
	?>
	<select id="iso-pod-term-color" name="iso_pod_term_color">
		<option value=""<?php selected( $selected, '' ); ?>><?php esc_html_e( 'Automatic (from slug)', 'iso-pod' ); ?></option>
		<?php foreach ( iso_pod_term_colors() as $iso_pod_key => $iso_pod_label ) : ?>
			<option value="<?php echo esc_attr( $iso_pod_key ); ?>"<?php selected( $selected, $iso_pod_key ); ?>>
				<?php echo esc_html( $iso_pod_label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * Render the colour field on the add-category screen.
 */
function iso_pod_term_color_add_field() {
	?>
	<div class="form-field term-iso-pod-color-wrap">
		<label for="iso-pod-term-color"><?php esc_html_e( 'Category colour', 'iso-pod' ); ?></label>
		<?php iso_pod_render_term_color_control( '' ); ?>
		<p><?php esc_html_e( 'Tints the category icon, badge and tile. Automatic derives a stable colour from the slug.', 'iso-pod' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'iso_pod_term_color_add_field' );

/**
 * Render the colour field on the edit-category screen.
 */
function iso_pod_term_color_edit_field( $term ) {
	?>
	<tr class="form-field term-iso-pod-color-wrap">
		<th scope="row">
			<label for="iso-pod-term-color"><?php esc_html_e( 'Category colour', 'iso-pod' ); ?></label>
		</th>
		<td>
			<?php iso_pod_render_term_color_control( iso_pod_get_term_color( $term->term_id ) ); ?>
			<p class="description"><?php esc_html_e( 'Tints the category icon, badge and tile. Automatic derives a stable colour from the slug.', 'iso-pod' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'iso_pod_term_color_edit_field', 10, 1 );

/**
 * Save the chosen term colour.
 */
function iso_pod_save_term_color( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( ! isset( $_POST['iso_pod_term_color'] ) ) {
		return;
	}

	check_admin_referer( isset( $_POST['tag_ID'] ) ? 'update-tag_' . (int) $_POST['tag_ID'] : 'add-tag', '_wpnonce' );

	$color = sanitize_key( wp_unslash( $_POST['iso_pod_term_color'] ) );

	if ( ! isset( iso_pod_term_colors()[ $color ] ) ) {
		delete_term_meta( $term_id, ISO_POD_TERM_COLOR_KEY );

		return;
	}

	update_term_meta( $term_id, ISO_POD_TERM_COLOR_KEY, $color );
}
add_action( 'created_category', 'iso_pod_save_term_color', 10, 1 );
add_action( 'edited_category', 'iso_pod_save_term_color', 10, 1 );

/**
 * Transient holding the number of categories with posts in them.
 */
define( 'ISO_POD_CATEGORY_COUNT_KEY', 'iso_pod_category_count' );

/**
 * Get the number of non-empty categories.
 */
function iso_pod_category_count() {
	$count = get_transient( ISO_POD_CATEGORY_COUNT_KEY );

	if ( false !== $count ) {
		return (int) $count;
	}

	$count = iso_pod_count_categories();

	set_transient( ISO_POD_CATEGORY_COUNT_KEY, $count, DAY_IN_SECONDS );

	return $count;
}

/**
 * Count the non-empty categories.
 */
function iso_pod_count_categories() {
	return (int) wp_count_terms(
		[
			'taxonomy'   => 'category',
			'hide_empty' => true,
		]
	);
}

/**
 * Store the category count.
 */
function iso_pod_store_category_count() {
	set_transient( ISO_POD_CATEGORY_COUNT_KEY, iso_pod_count_categories(), DAY_IN_SECONDS );
}

/**
 * Transient holding the sidebar category list.
 */
define( 'ISO_POD_SIDEBAR_TERMS_KEY', 'iso_pod_sidebar_terms' );

/**
 * Get the categories the sidebar lists, cached alongside the other shared reads.
 */
function iso_pod_sidebar_categories() {
	$terms = get_transient( ISO_POD_SIDEBAR_TERMS_KEY );

	if ( is_array( $terms ) ) {
		return $terms;
	}

	$terms = iso_pod_build_sidebar_categories();

	set_transient( ISO_POD_SIDEBAR_TERMS_KEY, $terms, DAY_IN_SECONDS );

	return $terms;
}

/**
 * Read the sidebar categories, reduced to what the template renders.
 */
function iso_pod_build_sidebar_categories() {
	$categories = get_categories(
		[
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => true,
			'number'     => 12,
		]
	);

	if ( ! $categories || is_wp_error( $categories ) ) {
		return [];
	}

	$terms = [];

	foreach ( $categories as $category ) {
		$terms[] = [
			'id'    => (int) $category->term_id,
			'name'  => $category->name,
			'count' => (int) $category->count,
			'url'   => (string) get_category_link( $category->term_id ),
			'icon'  => iso_pod_get_term_icon( $category->term_id ),
			'tint'  => iso_pod_term_tint( $category->term_id ),
		];
	}

	return $terms;
}

/**
 * Store the sidebar category list.
 */
function iso_pod_store_sidebar_categories() {
	set_transient( ISO_POD_SIDEBAR_TERMS_KEY, iso_pod_build_sidebar_categories(), DAY_IN_SECONDS );
}

/**
 * Transient holding the rendered tag cloud entries.
 */
define( 'ISO_POD_TAG_CLOUD_KEY', 'iso_pod_tag_cloud' );

/**
 * Get the tag cloud entries for the sidebar.
 */
function iso_pod_tag_cloud() {
	$tags = get_transient( ISO_POD_TAG_CLOUD_KEY );

	if ( is_array( $tags ) ) {
		return $tags;
	}

	$tags = iso_pod_build_tag_cloud();

	set_transient( ISO_POD_TAG_CLOUD_KEY, $tags, DAY_IN_SECONDS );

	return $tags;
}

/**
 * Build the tag cloud entries.
 */
function iso_pod_build_tag_cloud() {
	$terms = get_tags(
		[
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => true,
			'number'     => 18,
		]
	);

	$tags = [];

	if ( ! $terms || is_wp_error( $terms ) ) {
		return $tags;
	}

	foreach ( $terms as $term ) {
		$tags[] = [
			'id'   => (int) $term->term_id,
			'name' => $term->name,
			'url'  => (string) get_tag_link( $term->term_id ),
		];
	}

	return $tags;
}

/**
 * Store the tag cloud entries.
 */
function iso_pod_store_tag_cloud() {
	set_transient( ISO_POD_TAG_CLOUD_KEY, iso_pod_build_tag_cloud(), DAY_IN_SECONDS );
}

/**
 * Rebuild the category count when the set of categories changes.
 */
function iso_pod_flush_term_cache() {
	iso_pod_store_category_count();
	iso_pod_store_sidebar_categories();
}
add_action( 'edited_category', 'iso_pod_flush_term_cache', 20 );
add_action( 'created_category', 'iso_pod_flush_term_cache', 20 );
add_action( 'delete_category', 'iso_pod_flush_term_cache', 20 );

/**
 * Rebuild the tag cloud when a tag changes.
 */
function iso_pod_flush_tag_cloud() {
	iso_pod_store_tag_cloud();
}
add_action( 'edited_post_tag', 'iso_pod_flush_tag_cloud', 20 );
add_action( 'created_post_tag', 'iso_pod_flush_tag_cloud', 20 );
add_action( 'delete_post_tag', 'iso_pod_flush_tag_cloud', 20 );
