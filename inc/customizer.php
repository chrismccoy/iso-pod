<?php
/**
 * Customizer settings.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitise the site mode value.
 */
function iso_pod_sanitize_mode( $value ) {
	return 'video' === $value ? 'video' : 'gallery';
}

/**
 * Sanitise a checkbox value down to a plain boolean.
 */
function iso_pod_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitise a sponsor choice down to the ID of a real sponsor, or zero.
 */
function iso_pod_sanitize_sponsor_id( $value ) {
	$sponsor_id = absint( $value );

	if ( ! $sponsor_id ) {
		return 0;
	}

	$sponsor = get_post( $sponsor_id );

	if ( ! $sponsor instanceof WP_Post || ISO_POD_SPONSOR_TYPE !== $sponsor->post_type ) {
		return 0;
	}

	return $sponsor_id;
}

/**
 * Sanitise the sponsor scope value.
 */
function iso_pod_sanitize_sponsor_scope( $value ) {
	$allowed = [ 'both', 'home', 'archives' ];

	return in_array( $value, $allowed, true ) ? $value : 'both';
}

/**
 * Sanitise the sponsor size value.
 */
function iso_pod_sanitize_sponsor_size( $value ) {
	return 'small' === $value ? 'small' : 'large';
}

/**
 * Sanitise the sponsor placement value.
 */
function iso_pod_sanitize_sponsor_position( $value ) {
	$allowed = [ 'interval', 'end', 'after' ];

	return in_array( $value, $allowed, true ) ? $value : 'end';
}

/**
 * Sanitise a positive integer within a sensible sponsor interval range.
 */
function iso_pod_sanitize_interval( $value ) {
	$value = absint( $value );

	if ( $value < 1 ) {
		return 4;
	}

	return min( $value, 24 );
}

/**
 * Add one setting and its control in a single step.
 */
function iso_pod_add_control( $wp_customize, $setting_id, $setting, $control ) {
	$wp_customize->add_setting(
		$setting_id,
		array_merge( [ 'transport' => 'refresh' ], $setting )
	);

	$wp_customize->add_control( $setting_id, $control );
}

/**
 * Register the controls one sponsor spot needs.
 */
function iso_pod_add_sponsor_controls( $wp_customize, $slot, $priority ) {
	$section  = isset( $slot['section'] ) ? $slot['section'] : 'iso_pod_sponsor_section';
	$prefix   = $slot['prefix'];
	$sponsors = [ 0 => esc_html__( '- None -', 'iso-pod' ) ] + iso_pod_sponsor_options();

	iso_pod_add_control(
		$wp_customize,
		$prefix . 'enable',
		[
			'default'           => $slot['enable'],
			'sanitize_callback' => 'iso_pod_sanitize_checkbox',
		],
		[
			'label'    => sprintf( esc_html__( '%1$s - %2$s', 'iso-pod' ), $slot['label'], $slot['enable_label'] ),
			'section'  => $section,
			'type'     => 'checkbox',
			'priority' => $priority,
		]
	);

	iso_pod_add_control(
		$wp_customize,
		$prefix . 'id',
		[
			'default'           => 0,
			'sanitize_callback' => 'iso_pod_sanitize_sponsor_id',
		],
		[
			'label'    => sprintf( esc_html__( '%s - sponsor', 'iso-pod' ), $slot['label'] ),
			'section'  => $section,
			'type'     => 'select',
			'choices'  => $sponsors,
			'priority' => $priority + 1,
		]
	);

	iso_pod_add_control(
		$wp_customize,
		$prefix . 'size',
		[
			'default'           => $slot['size'],
			'sanitize_callback' => 'iso_pod_sanitize_sponsor_size',
		],
		[
			'label'    => sprintf( esc_html__( '%s - size', 'iso-pod' ), $slot['label'] ),
			'section'  => 'iso_pod_sponsor_size_section',
			'type'     => 'radio',
			'choices'  => [
				'large' => esc_html__( 'Large - badge and copy opposite the button', 'iso-pod' ),
				'small' => esc_html__( 'Small - compact row', 'iso-pod' ),
			],
			'priority' => $priority + 2,
		]
	);

	if ( $slot['scope'] ) {
		iso_pod_add_control(
			$wp_customize,
			$prefix . 'scope',
			[
				'default'           => 'both',
				'sanitize_callback' => 'iso_pod_sanitize_sponsor_scope',
			],
			[
				'label'       => sprintf( esc_html__( '%s - show on', 'iso-pod' ), $slot['label'] ),
				'description' => esc_html__( 'Archives covers category, tag, date, author and search views.', 'iso-pod' ),
				'section'     => $section,
				'type'        => 'radio',
				'choices'     => [
					'both'     => esc_html__( 'Home and archives', 'iso-pod' ),
					'home'     => esc_html__( 'Home only', 'iso-pod' ),
					'archives' => esc_html__( 'Archives only', 'iso-pod' ),
				],
				'priority'    => $priority + 3,
			]
		);

		iso_pod_add_control(
			$wp_customize,
			$prefix . 'paged_home',
			[
				'default'           => true,
				'sanitize_callback' => 'iso_pod_sanitize_checkbox',
			],
			[
				'label'       => sprintf( esc_html__( '%s - keep on paginated home pages', 'iso-pod' ), $slot['label'] ),
				'description' => esc_html__( 'Unchecked, the block shows on page 1 of the home feed only.', 'iso-pod' ),
				'section'     => $section,
				'type'        => 'checkbox',
				'priority'    => $priority + 6,
			]
		);

		iso_pod_add_control(
			$wp_customize,
			$prefix . 'paged_archive',
			[
				'default'           => true,
				'sanitize_callback' => 'iso_pod_sanitize_checkbox',
			],
			[
				'label'       => sprintf( esc_html__( '%s - keep on paginated archive pages', 'iso-pod' ), $slot['label'] ),
				'description' => esc_html__( 'Unchecked, the block shows on page 1 of each archive only.', 'iso-pod' ),
				'section'     => $section,
				'type'        => 'checkbox',
				'priority'    => $priority + 7,
			]
		);
	}

	if ( ! $slot['placement'] ) {
		return;
	}

	iso_pod_add_control(
		$wp_customize,
		$prefix . 'position',
		[
			'default'           => 'end',
			'sanitize_callback' => 'iso_pod_sanitize_sponsor_position',
		],
		[
			'label'       => sprintf( esc_html__( '%s - placement', 'iso-pod' ), $slot['label'] ),
			'description' => esc_html__( 'Placing the block between rows splits the grid, which leaves a gap in the last row of each run unless the card count divides evenly at every screen width.', 'iso-pod' ),
			'section'     => $section,
			'type'        => 'radio',
			'choices'     => [
				'end'      => esc_html__( 'End of the feed, above pagination', 'iso-pod' ),
				'after'    => esc_html__( 'End of the feed, below pagination', 'iso-pod' ),
				'interval' => esc_html__( 'Between rows of cards', 'iso-pod' ),
			],
			'priority'    => $priority + 4,
		]
	);

	iso_pod_add_control(
		$wp_customize,
		$prefix . 'interval',
		[
			'default'           => 4,
			'sanitize_callback' => 'iso_pod_sanitize_interval',
		],
		[
			'label'       => sprintf( esc_html__( '%s - show after every N cards', 'iso-pod' ), $slot['label'] ),
			'description' => esc_html__( 'Only used by the between-rows placement. Set it to the number of columns in your grid so the block lands at the end of a row.', 'iso-pod' ),
			'section'     => $section,
			'type'        => 'number',
			'input_attrs' => [
				'min'  => 1,
				'max'  => 24,
				'step' => 1,
			],
			'priority'    => $priority + 5,
		]
	);
}

/**
 * Register Customizer panels, sections, settings and controls.
 */
function iso_pod_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'iso_pod_panel',
		[
			'title'       => esc_html__( 'Iso Pod', 'iso-pod' ),
			'priority'    => 30,
			'description' => esc_html__( 'Every setting the theme adds, in one place.', 'iso-pod' ),
		]
	);

	$wp_customize->add_section(
		'iso_pod_mode_section',
		[
			'title'       => esc_html__( 'Site Mode', 'iso-pod' ),
			'panel'       => 'iso_pod_panel',
			'priority'    => 10,
			'description' => esc_html__( 'Switches the whole site between photo galleries and video. Cards, archives, single posts and the categories page all follow this setting.', 'iso-pod' ),
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_mode',
		[
			'default'           => 'gallery',
			'sanitize_callback' => 'iso_pod_sanitize_mode',
		],
		[
			'label'   => esc_html__( 'Mode', 'iso-pod' ),
			'section' => 'iso_pod_mode_section',
			'type'    => 'radio',
			'choices' => [
				'gallery' => esc_html__( 'Gallery - portrait photo sets', 'iso-pod' ),
				'video'   => esc_html__( 'Video - widescreen player', 'iso-pod' ),
			],
		]
	);

	$wp_customize->add_section(
		'iso_pod_hero_section',
		[
			'title'    => esc_html__( 'Home Hero', 'iso-pod' ),
			'panel'    => 'iso_pod_panel',
			'priority' => 15,
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_comments',
		[
			'default'           => true,
			'sanitize_callback' => 'iso_pod_sanitize_checkbox',
		],
		[
			'label'       => esc_html__( 'Enable comments', 'iso-pod' ),
			'description' => esc_html__( 'Off closes comments across the site and stops the comment scripts and REST route from loading. Existing comments stay in the database.', 'iso-pod' ),
			'section'     => 'iso_pod_mode_section',
			'type'        => 'checkbox',
			'priority'    => 20,
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_home_hero',
		[
			'default'           => true,
			'sanitize_callback' => 'iso_pod_sanitize_checkbox',
		],
		[
			'label'       => esc_html__( 'Show home hero', 'iso-pod' ),
			'description' => esc_html__( 'The status line, large title and tagline above the home feed.', 'iso-pod' ),
			'section'     => 'iso_pod_hero_section',
			'type'        => 'checkbox',
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_hero_paged',
		[
			'default'           => true,
			'sanitize_callback' => 'iso_pod_sanitize_checkbox',
		],
		[
			'label'       => esc_html__( 'Show on paginated pages', 'iso-pod' ),
			'description' => esc_html__( 'Uncheck to show the hero on the first page only, so pages 2 and up open straight onto the cards.', 'iso-pod' ),
			'section'     => 'iso_pod_hero_section',
			'type'        => 'checkbox',
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_hero_title_lead',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Title - plain word', 'iso-pod' ),
			'description' => esc_html__( 'First half of the hero title, shown in white. Leave both title fields empty to split the site name on its first space.', 'iso-pod' ),
			'section'     => 'iso_pod_hero_section',
			'type'        => 'text',
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_hero_title_accent',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Title - gradient word', 'iso-pod' ),
			'description' => esc_html__( 'Second half of the hero title, shown in the cyan to pink gradient.', 'iso-pod' ),
			'section'     => 'iso_pod_hero_section',
			'type'        => 'text',
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_hero_blurb',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Hero description', 'iso-pod' ),
			'description' => esc_html__( 'Line under the hero title. Leave it empty to reuse the site tagline, which is also what sits beside the logo.', 'iso-pod' ),
			'section'     => 'iso_pod_hero_section',
			'type'        => 'text',
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_hero_status',
		[
			'default'           => esc_html__( 'Live index', 'iso-pod' ),
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Status line', 'iso-pod' ),
			'description' => esc_html__( 'Small cyan line above the title. Leave it empty to drop the text.', 'iso-pod' ),
			'section'     => 'iso_pod_hero_section',
			'type'        => 'text',
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_hero_pages',
		[
			'default'           => true,
			'sanitize_callback' => 'iso_pod_sanitize_checkbox',
		],
		[
			'label'       => esc_html__( 'Show page counter', 'iso-pod' ),
			'description' => esc_html__( 'Appends "Page 1 of 3" to the status line. Hidden automatically when there is only one page.', 'iso-pod' ),
			'section'     => 'iso_pod_hero_section',
			'type'        => 'checkbox',
		]
	);

	$wp_customize->add_section(
		'iso_pod_headings_section',
		[
			'title'    => esc_html__( 'Headings and Footer', 'iso-pod' ),
			'panel'    => 'iso_pod_panel',
			'priority' => 20,
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_home_heading',
		[
			'default'           => esc_html__( 'Recommended', 'iso-pod' ),
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Home feed heading', 'iso-pod' ),
			'description' => esc_html__( 'Shown above the cards on the home page. Leave it empty to drop the heading.', 'iso-pod' ),
			'section'     => 'iso_pod_headings_section',
			'type'        => 'text',
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_archive_heading',
		[
			'default'           => esc_html__( 'Posts', 'iso-pod' ),
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Archive feed heading', 'iso-pod' ),
			'description' => esc_html__( 'Shown above the cards on date and author archives. Leave it empty to drop the heading.', 'iso-pod' ),
			'section'     => 'iso_pod_headings_section',
			'type'        => 'text',
		]
	);

	iso_pod_add_control(
		$wp_customize,
		'iso_pod_footer_text',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'   => esc_html__( 'Footer line', 'iso-pod' ),
			'section' => 'iso_pod_headings_section',
			'type'    => 'text',
		]
	);

	$wp_customize->add_section(
		'iso_pod_sponsor_section',
		[
			'title'       => esc_html__( 'Sponsors - Feed', 'iso-pod' ),
			'panel'       => 'iso_pod_panel',
			'priority'    => 30,
			'description' => esc_html__( 'The two blocks that run with the card grid on the home page and on archives. Each slot runs one of the sponsors written under Sponsors in the admin menu.', 'iso-pod' ),
		]
	);

	$wp_customize->add_section(
		'iso_pod_sponsor_single_section',
		[
			'title'       => esc_html__( 'Sponsors - Single Post', 'iso-pod' ),
			'panel'       => 'iso_pod_panel',
			'priority'    => 31,
			'description' => esc_html__( 'The two blocks on a single post. A post can name a different sponsor for either slot from its own editor screen.', 'iso-pod' ),
		]
	);

	$wp_customize->add_section(
		'iso_pod_sponsor_size_section',
		[
			'title'       => esc_html__( 'Sponsors - Sizes', 'iso-pod' ),
			'panel'       => 'iso_pod_panel',
			'priority'    => 32,
			'description' => esc_html__( 'Layout for each of the four sponsor slots. Large puts the badge and copy opposite the button; small keeps it to a single compact row.', 'iso-pod' ),
		]
	);

	$priority = 10;

	foreach ( iso_pod_sponsor_slots() as $slot ) {
		iso_pod_add_sponsor_controls( $wp_customize, $slot, $priority );

		$priority += 10;
	}

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
		$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
	}
}
add_action( 'customize_register', 'iso_pod_customize_register' );
