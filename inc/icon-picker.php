<?php
/**
 * Font Awesome icon picker for navigation menu items and category terms.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key holding the icon class for a navigation menu item.
 */
define( 'ISO_POD_MENU_ICON_KEY', '_iso_pod_icon' );

/**
 * Meta key holding the icon class for a taxonomy term.
 */
define( 'ISO_POD_TERM_ICON_KEY', '_iso_pod_term_icon' );

/**
 * Get the icon stored with a navigation menu item.
 */
function iso_pod_get_menu_icon( $item_id ) {
	$icon = get_post_meta( (int) $item_id, ISO_POD_MENU_ICON_KEY, true );

	return is_string( $icon ) ? $icon : '';
}

/**
 * Get the icon stored against a taxonomy term.
 */
function iso_pod_get_term_icon( $term_id ) {
	$icon = get_term_meta( (int) $term_id, ISO_POD_TERM_ICON_KEY, true );

	return is_string( $icon ) ? $icon : '';
}

/**
 * Render the picker control markup.
 */
function iso_pod_render_icon_control( $field_id, $field_name, $icon ) {
	$class = iso_pod_icon_class( $icon );
	?>
	<span class="ip-icon-control">
		<span class="ip-icon-preview<?php echo $icon ? ' is-set' : ''; ?>">
			<i class="ip-icon-preview__glyph <?php echo esc_attr( $class ); ?>" aria-hidden="true"></i>
		</span>
		<input type="text"
			id="<?php echo esc_attr( $field_id ); ?>"
			name="<?php echo esc_attr( $field_name ); ?>"
			value="<?php echo esc_attr( $icon ); ?>"
			class="ip-icon-input"
			placeholder="<?php esc_attr_e( 'No icon selected', 'iso-pod' ); ?>"
			readonly>
		<button type="button" class="button ip-icon-open" data-target="<?php echo esc_attr( $field_id ); ?>">
			<?php esc_html_e( 'Pick', 'iso-pod' ); ?>
		</button>
		<button type="button" class="button ip-icon-clear" data-target="<?php echo esc_attr( $field_id ); ?>">
			<?php esc_html_e( 'Clear', 'iso-pod' ); ?>
		</button>
	</span>
	<?php
}

/**
 * Add the icon field to the menu item editor.
 */
function iso_pod_menu_item_icon_field( $item_id ) {
	$field_id = 'iso-pod-icon-' . (int) $item_id;
	?>
	<p class="field-iso-pod-icon description description-wide">
		<label for="<?php echo esc_attr( $field_id ); ?>">
			<?php esc_html_e( 'Font Awesome icon', 'iso-pod' ); ?>
		</label>
		<?php
		iso_pod_render_icon_control(
			$field_id,
			'iso_pod_icon[' . (int) $item_id . ']',
			iso_pod_get_menu_icon( $item_id )
		);
		?>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'iso_pod_menu_item_icon_field', 10, 1 );

/**
 * Save the icon chosen for a menu item.
 */
function iso_pod_save_menu_item_icon( $menu_id, $menu_item_dbid ) {
	unset( $menu_id );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	check_admin_referer( 'update-nav_menu', 'update-nav-menu-nonce' );

	if ( ! isset( $_POST['iso_pod_icon'] ) || ! is_array( $_POST['iso_pod_icon'] ) ) {
		return;
	}

	$submitted = wp_unslash( $_POST['iso_pod_icon'] );

	if ( ! isset( $submitted[ $menu_item_dbid ] ) ) {
		delete_post_meta( $menu_item_dbid, ISO_POD_MENU_ICON_KEY );

		return;
	}

	$icon = iso_pod_sanitize_icon( $submitted[ $menu_item_dbid ] );

	if ( '' === $icon ) {
		delete_post_meta( $menu_item_dbid, ISO_POD_MENU_ICON_KEY );

		return;
	}

	update_post_meta( $menu_item_dbid, ISO_POD_MENU_ICON_KEY, $icon );
}
add_action( 'wp_update_nav_menu_item', 'iso_pod_save_menu_item_icon', 10, 2 );

/**
 * Render the icon field on the add category screen.
 */
function iso_pod_term_icon_add_field() {
	?>
	<div class="form-field term-iso-pod-icon-wrap">
		<label for="iso-pod-term-icon"><?php esc_html_e( 'Font Awesome icon', 'iso-pod' ); ?></label>
		<?php iso_pod_render_icon_control( 'iso-pod-term-icon', 'iso_pod_term_icon', '' ); ?>
		<p><?php esc_html_e( 'Shown beside this category in the sidebar, on card badges and in breadcrumbs.', 'iso-pod' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'iso_pod_term_icon_add_field' );

/**
 * Render the icon field on the edit category screen.
 */
function iso_pod_term_icon_edit_field( $term ) {
	?>
	<tr class="form-field term-iso-pod-icon-wrap">
		<th scope="row">
			<label for="iso-pod-term-icon"><?php esc_html_e( 'Font Awesome icon', 'iso-pod' ); ?></label>
		</th>
		<td>
			<?php
			iso_pod_render_icon_control(
				'iso-pod-term-icon',
				'iso_pod_term_icon',
				iso_pod_get_term_icon( $term->term_id )
			);
			?>
			<p class="description">
				<?php esc_html_e( 'Shown beside this category in the sidebar, on card badges and in breadcrumbs.', 'iso-pod' ); ?>
			</p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'iso_pod_term_icon_edit_field', 10, 1 );

/**
 * Save the icon chosen for a category term.
 */
function iso_pod_save_term_icon( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( ! isset( $_POST['iso_pod_term_icon'] ) ) {
		return;
	}

	check_admin_referer( isset( $_POST['tag_ID'] ) ? 'update-tag_' . (int) $_POST['tag_ID'] : 'add-tag', '_wpnonce' );

	$icon = iso_pod_sanitize_icon( sanitize_text_field( wp_unslash( $_POST['iso_pod_term_icon'] ) ) );

	if ( '' === $icon ) {
		delete_term_meta( $term_id, ISO_POD_TERM_ICON_KEY );

		return;
	}

	update_term_meta( $term_id, ISO_POD_TERM_ICON_KEY, $icon );
}
add_action( 'created_category', 'iso_pod_save_term_icon', 10, 1 );
add_action( 'edited_category', 'iso_pod_save_term_icon', 10, 1 );

/**
 * Print the shared picker modal in the admin footer.
 */
function iso_pod_icon_picker_modal() {
	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen ) {
		return;
	}

	$allowed = [ 'nav-menus', 'edit-category', 'category' ];

	if ( ! in_array( $screen->id, $allowed, true ) ) {
		return;
	}
	?>
	<div class="ip-icon-modal" id="ip-icon-modal" role="dialog" aria-modal="true" aria-labelledby="ip-icon-modal-title" hidden>
		<div class="ip-icon-modal__backdrop" data-ip-close></div>
		<div class="ip-icon-modal__panel">
			<div class="ip-icon-modal__head">
				<h2 id="ip-icon-modal-title"><?php esc_html_e( 'Choose an icon', 'iso-pod' ); ?></h2>
				<button type="button" class="button-link ip-icon-modal__close" data-ip-close>
					<span class="screen-reader-text"><?php esc_html_e( 'Close', 'iso-pod' ); ?></span>
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="ip-icon-modal__controls">
				<label class="screen-reader-text" for="ip-icon-search"><?php esc_html_e( 'Search icons', 'iso-pod' ); ?></label>
				<input type="search" id="ip-icon-search" class="ip-icon-search" placeholder="<?php esc_attr_e( 'Search icons&hellip;', 'iso-pod' ); ?>" autocomplete="off">
				<div class="ip-icon-groups" role="tablist"></div>
			</div>
			<div class="ip-icon-grid" role="listbox" aria-labelledby="ip-icon-modal-title" tabindex="0"></div>
			<p class="ip-icon-empty" hidden><?php esc_html_e( 'No icons match that search.', 'iso-pod' ); ?></p>
		</div>
	</div>
	<?php
}
add_action( 'admin_footer', 'iso_pod_icon_picker_modal' );

/**
 * Meta key holding the pill colour chosen for a navigation menu item.
 */
define( 'ISO_POD_MENU_PILL_KEY', '_iso_pod_pill_color' );

/**
 * Get the pill colour stored with a navigation menu item.
 */
function iso_pod_get_menu_pill_color( $item_id ) {
	$color = get_post_meta( (int) $item_id, ISO_POD_MENU_PILL_KEY, true );

	return is_string( $color ) ? $color : '';
}

/**
 * Get the colour choices offered for a pill, including the two defaults.
 */
function iso_pod_pill_color_choices() {
	return [
		''       => esc_html__( 'Automatic (follows position)', 'iso-pod' ),
		'pink'   => esc_html__( 'Blue', 'iso-pod' ),
		'violet' => esc_html__( 'Violet', 'iso-pod' ),
		'amber'  => esc_html__( 'Navy', 'iso-pod' ),
		'rose'   => esc_html__( 'Lilac', 'iso-pod' ),
		'cyan'   => esc_html__( 'Periwinkle', 'iso-pod' ),
		'teal'   => esc_html__( 'Mist', 'iso-pod' ),
		'none'   => esc_html__( 'Outline only', 'iso-pod' ),
	];
}

/**
 * Get the swatch colour used to preview a choice in the menu editor.
 */
function iso_pod_pill_swatch( $key ) {
	$swatches = [
		'pink'   => '#4a6fe8',
		'violet' => '#7c3aed',
		'amber'  => '#2a4db5',
		'rose'   => '#e4dbfe',
		'cyan'   => '#7c9dff',
		'teal'   => '#dce3fb',
	];

	return isset( $swatches[ $key ] ) ? $swatches[ $key ] : '';
}

/**
 * Add the pill colour field to the menu item editor.
 */
function iso_pod_menu_item_pill_field( $item_id ) {
	$item_id  = (int) $item_id;
	$field_id = 'iso-pod-pill-' . $item_id;
	$current  = iso_pod_get_menu_pill_color( $item_id );
	?>
	<p class="field-iso-pod-pill description description-wide">
		<label for="<?php echo esc_attr( $field_id ); ?>">
			<?php esc_html_e( 'Pill colour', 'iso-pod' ); ?>
		</label>
		<span class="ip-pill-control">
			<span class="ip-pill-swatch" style="background:<?php echo esc_attr( iso_pod_pill_swatch( $current ) ); ?>"></span>
			<select id="<?php echo esc_attr( $field_id ); ?>"
				name="iso_pod_pill_color[<?php echo esc_attr( (string) $item_id ); ?>]"
				class="ip-pill-select widefat">
				<?php foreach ( iso_pod_pill_color_choices() as $iso_pod_value => $iso_pod_label ) : ?>
					<option value="<?php echo esc_attr( $iso_pod_value ); ?>"
						data-swatch="<?php echo esc_attr( iso_pod_pill_swatch( $iso_pod_value ) ); ?>"
						<?php selected( $current, $iso_pod_value ); ?>>
						<?php echo esc_html( $iso_pod_label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</span>
		<span class="description ip-pill-note">
			<?php esc_html_e( 'Applies to the Header - Filter Pills location only.', 'iso-pod' ); ?>
		</span>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'iso_pod_menu_item_pill_field', 11, 1 );

/**
 * Save the pill colour chosen for a menu item.
 */
function iso_pod_save_menu_item_pill_color( $menu_id, $menu_item_dbid ) {
	unset( $menu_id );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	check_admin_referer( 'update-nav_menu', 'update-nav-menu-nonce' );

	if ( ! isset( $_POST['iso_pod_pill_color'] ) || ! is_array( $_POST['iso_pod_pill_color'] ) ) {
		return;
	}

	$submitted = wp_unslash( $_POST['iso_pod_pill_color'] );

	if ( ! isset( $submitted[ $menu_item_dbid ] ) ) {
		return;
	}

	$value = sanitize_key( $submitted[ $menu_item_dbid ] );

	if ( '' === $value || ! array_key_exists( $value, iso_pod_pill_color_choices() ) ) {
		delete_post_meta( $menu_item_dbid, ISO_POD_MENU_PILL_KEY );

		return;
	}

	update_post_meta( $menu_item_dbid, ISO_POD_MENU_PILL_KEY, $value );
}
add_action( 'wp_update_nav_menu_item', 'iso_pod_save_menu_item_pill_color', 10, 2 );
