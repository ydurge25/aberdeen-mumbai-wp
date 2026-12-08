<?php
/**
 * Custom Fields registration, sanitization, and React admin metabox for Programs.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Capability check callback for program meta REST writes.
 *
 * @param bool   $allowed  Whether the user can add the post meta.
 * @param string $meta_key The meta key.
 * @param int    $post_id  The post ID.
 * @return bool
 */
function aberdeen_program_meta_auth_callback( $allowed, $meta_key, $post_id ) {
	return current_user_can( 'edit_post', $post_id );
}

/**
 * Sanitize Academic Year or Duration string.
 *
 * @param mixed $value Raw input value.
 * @return string
 */
function aberdeen_sanitize_program_text_meta( $value ) {
	if ( ! is_string( $value ) && ! is_numeric( $value ) ) {
		return '';
	}
	return mb_substr( sanitize_text_field( wp_unslash( (string) $value ) ), 0, 120 );
}

/**
 * Sanitize the Content Sections repeater array.
 *
 * @param mixed $sections Raw repeater data (array or JSON string).
 * @return array<int, array<string, mixed>>
 */
function aberdeen_sanitize_content_sections( $sections ) {
	if ( is_string( $sections ) ) {
		$decoded = json_decode( $sections, true );
		$sections = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $sections ) ) {
		return array();
	}

	$sanitized = array();

	foreach ( $sections as $index => $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$title       = isset( $item['title'] ) ? mb_substr( sanitize_text_field( (string) $item['title'] ), 0, 200 ) : '';
		$description = isset( $item['description'] ) ? sanitize_textarea_field( (string) $item['description'] ) : '';
		$image_id    = isset( $item['image_id'] ) ? absint( $item['image_id'] ) : 0;
		$image_url   = '';

		if ( $image_id > 0 && 'attachment' === get_post_type( $image_id ) ) {
			$resolved = wp_get_attachment_image_url( $image_id, 'large' );
			$image_url = $resolved ? esc_url_raw( $resolved ) : '';
		} elseif ( ! empty( $item['image_url'] ) && is_string( $item['image_url'] ) ) {
			$image_url = esc_url_raw( $item['image_url'] );
		}

		// Skip completely blank repeater rows.
		if ( '' === $title && '' === $description && 0 === $image_id ) {
			continue;
		}

		$row_id = ! empty( $item['id'] ) && is_string( $item['id'] )
			? sanitize_key( $item['id'] )
			: 'section_' . ( $index + 1 ) . '_' . wp_rand( 100, 999 );

		$sanitized[] = array(
			'id'          => $row_id,
			'title'       => $title,
			'description' => $description,
			'image_id'    => $image_id,
			'image_url'   => $image_url,
		);
	}

	return array_values( $sanitized );
}

/**
 * Register post meta fields for 'program' with REST support.
 *
 * @return void
 */
function aberdeen_register_program_post_meta() {
	register_post_meta(
		'program',
		'program_academic_year',
		array(
			'type'              => 'string',
			'description'       => __( 'Academic intake year, e.g. 2025-26.', 'aberdeen-mumbai' ),
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'aberdeen_sanitize_program_text_meta',
			'auth_callback'     => 'aberdeen_program_meta_auth_callback',
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'program',
		'program_duration',
		array(
			'type'              => 'string',
			'description'       => __( 'Program duration, e.g. 3 Years.', 'aberdeen-mumbai' ),
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'aberdeen_sanitize_program_text_meta',
			'auth_callback'     => 'aberdeen_program_meta_auth_callback',
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'program',
		'program_content_sections',
		array(
			'type'              => 'array',
			'description'       => __( 'Repeatable structured content sections for the program detail page.', 'aberdeen-mumbai' ),
			'single'            => true,
			'default'           => array(),
			'sanitize_callback' => 'aberdeen_sanitize_content_sections',
			'auth_callback'     => 'aberdeen_program_meta_auth_callback',
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'id'          => array( 'type' => 'string' ),
							'title'       => array( 'type' => 'string' ),
							'description' => array( 'type' => 'string' ),
							'image_id'    => array( 'type' => 'integer' ),
							'image_url'   => array( 'type' => 'string' ),
						),
					),
				),
			),
		)
	);
}
add_action( 'init', 'aberdeen_register_program_post_meta', 15 );

/**
 * Retrieve normalized program meta for a post ID.
 *
 * @param int $post_id Program post ID.
 * @return array{academic_year: string, duration: string, content_sections: array<int, array<string, mixed>>}
 */
function aberdeen_get_program_meta( $post_id ) {
	$post_id       = absint( $post_id );
	$academic_year = get_post_meta( $post_id, 'program_academic_year', true );
	$duration      = get_post_meta( $post_id, 'program_duration', true );
	$sections      = get_post_meta( $post_id, 'program_content_sections', true );

	if ( ! is_array( $sections ) ) {
		$sections = array();
	}

	// Ensure image URLs are resolved cleanly for each section.
	foreach ( $sections as &$section ) {
		if ( ! empty( $section['image_id'] ) && empty( $section['image_url'] ) ) {
			$url = wp_get_attachment_image_url( absint( $section['image_id'] ), 'large' );
			$section['image_url'] = $url ? $url : '';
		}
	}
	unset( $section );

	return array(
		'academic_year'    => is_string( $academic_year ) ? $academic_year : '',
		'duration'         => is_string( $duration ) ? $duration : '',
		'content_sections' => array_values( $sections ),
	);
}

/**
 * Register the React-powered Program Details metabox.
 *
 * @return void
 */
function aberdeen_add_program_meta_box() {
	add_meta_box(
		'aberdeen_program_details',
		__( 'Program Details & Content Sections', 'aberdeen-mumbai' ),
		'aberdeen_render_program_meta_box',
		'program',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'aberdeen_add_program_meta_box' );

/**
 * Render the metabox container, nonce field, and hidden payload input for React.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function aberdeen_render_program_meta_box( $post ) {
	$meta = aberdeen_get_program_meta( $post->ID );
	wp_nonce_field( 'aberdeen_save_program_meta', 'aberdeen_program_meta_nonce' );
	?>
	<div class="aberdeen-metabox-shell">
		<input
			type="hidden"
			id="aberdeen-program-meta-payload"
			name="aberdeen_program_meta_payload"
			value="<?php echo esc_attr( wp_json_encode( $meta ) ); ?>"
		/>
		<div id="aberdeen-program-meta-root" data-initial-meta="<?php echo esc_attr( wp_json_encode( $meta ) ); ?>">
			<noscript>
				<p><?php esc_html_e( 'JavaScript is required to use the Program Details editor.', 'aberdeen-mumbai' ); ?></p>
			</noscript>
		</div>
	</div>
	<?php
}

/**
 * Enqueue React admin assets and WP Media Library on Program edit screens only.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 * @return void
 */
function aberdeen_enqueue_program_admin_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'program' !== $screen->post_type ) {
		return;
	}

	$build_dir = get_template_directory() . '/build/admin';
	$build_uri = get_template_directory_uri() . '/build/admin';

	$asset_file = $build_dir . '/index.asset.php';
	$asset_data = file_exists( $asset_file )
		? require $asset_file
		: array(
			'dependencies' => array( 'wp-element', 'wp-i18n' ),
			'version'      => ABERDEEN_THEME_VERSION,
		);

	wp_enqueue_media();

	if ( file_exists( $build_dir . '/index.js' ) ) {
		wp_enqueue_script(
			'aberdeen-program-admin',
			$build_uri . '/index.js',
			$asset_data['dependencies'],
			$asset_data['version'],
			true
		);

		wp_localize_script(
			'aberdeen-program-admin',
			'aberdeenProgramAdmin',
			array(
				'i18n' => array(
					'mediaTitle'  => __( 'Select Section Image', 'aberdeen-mumbai' ),
					'mediaButton' => __( 'Use this image', 'aberdeen-mumbai' ),
				),
			)
		);
	}

	if ( file_exists( $build_dir . '/index.css' ) ) {
		wp_enqueue_style(
			'aberdeen-program-admin-style',
			$build_uri . '/index.css',
			array(),
			$asset_data['version']
		);
	}
}
add_action( 'admin_enqueue_scripts', 'aberdeen_enqueue_program_admin_assets' );

/**
 * Validate, sanitize, and save Program metadata on post save.
 *
 * @param int $post_id Post ID being saved.
 * @return void
 */
function aberdeen_save_program_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['aberdeen_program_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['aberdeen_program_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'aberdeen_save_program_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['aberdeen_program_meta_payload'] ) ) {
		return;
	}

	$raw_json = wp_unslash( $_POST['aberdeen_program_meta_payload'] );
	if ( ! is_string( $raw_json ) || strlen( $raw_json ) > 262144 ) {
		return;
	}

	$decoded = json_decode( $raw_json, true );
	if ( ! is_array( $decoded ) ) {
		return;
	}

	$academic_year = isset( $decoded['academic_year'] ) ? aberdeen_sanitize_program_text_meta( $decoded['academic_year'] ) : '';
	$duration      = isset( $decoded['duration'] ) ? aberdeen_sanitize_program_text_meta( $decoded['duration'] ) : '';
	$sections      = isset( $decoded['content_sections'] ) ? aberdeen_sanitize_content_sections( $decoded['content_sections'] ) : array();

	update_post_meta( $post_id, 'program_academic_year', $academic_year );
	update_post_meta( $post_id, 'program_duration', $duration );
	update_post_meta( $post_id, 'program_content_sections', $sections );
}
add_action( 'save_post_program', 'aberdeen_save_program_meta' );
