<?php
/**
 * Click-event tracking helper, REST endpoint, strict payload validator, and log writer.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build, JSON-encode, and attribute-escape the data-track attribute for any tracked element.
 *
 * @param string $event     Event type ('link' or 'button').
 * @param string $label     Short slug label describing the element.
 * @param string $section   Section name context (e.g. 'programme-listing', 'programme-overview').
 * @param string $component UI component identifier (e.g. 'componentCard', 'componentLink', 'componentButton').
 * @return string Complete HTML attribute string: data-track="..."
 */
function program_track_attr( $event, $label, $section, $component ) {
	$event     = in_array( $event, array( 'link', 'button' ), true ) ? $event : 'link';
	$label     = sanitize_title( (string) $label );
	$section   = sanitize_text_field( (string) $section );
	$component = sanitize_text_field( (string) $component );

	$tracking_data = array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array(
			'label' => $label,
		),
		'content_data' => array(
			'sectionName' => $section,
			'uiComponent' => $component,
		),
	);

	return 'data-track="' . esc_attr( wp_json_encode( $tracking_data ) ) . '"';
}

/**
 * Resolve the filterable tracking log file path inside wp-content/uploads/logs/.
 *
 * @return string Absolute filesystem path to the log file.
 */
function aberdeen_get_tracking_log_path() {
	$uploads      = wp_upload_dir();
	$default_dir  = trailingslashit( $uploads['basedir'] ) . 'logs';
	$default_path = trailingslashit( $default_dir ) . 'data-track.log';

	/**
	 * Filter the filesystem path where click-tracking JSON Lines are written.
	 *
	 * @param string $default_path Default path inside wp-content/uploads/logs/data-track.log.
	 */
	return (string) apply_filters( 'program_tracking_log_path', $default_path );
}

/**
 * Ensure the log directory exists and is protected from direct public HTTP access.
 *
 * @param string $log_dir Directory path.
 * @return bool True if directory exists and is writable.
 */
function aberdeen_ensure_protected_log_dir( $log_dir ) {
	if ( ! file_exists( $log_dir ) ) {
		if ( ! wp_mkdir_p( $log_dir ) ) {
			return false;
		}
	}

	if ( ! is_dir( $log_dir ) || ! is_writable( $log_dir ) ) {
		return false;
	}

	$index_file = trailingslashit( $log_dir ) . 'index.php';
	if ( ! file_exists( $index_file ) ) {
		@file_put_contents( $index_file, "<?php\n// Silence is golden.\n", LOCK_EX ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$htaccess_file = trailingslashit( $log_dir ) . '.htaccess';
	if ( ! file_exists( $htaccess_file ) ) {
		$rules  = "<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n";
		$rules .= "<IfModule !mod_authz_core.c>\n\tOrder deny,allow\n\tDeny from all\n</IfModule>\n";
		@file_put_contents( $htaccess_file, $rules, LOCK_EX ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$web_config = trailingslashit( $log_dir ) . 'web.config';
	if ( ! file_exists( $web_config ) ) {
		$xml  = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
		$xml .= "<configuration><system.webServer><authorization><deny users=\"*\" /></authorization></system.webServer></configuration>\n";
		@file_put_contents( $web_config, $xml, LOCK_EX ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	return true;
}

/**
 * Validate and sanitize a raw click-tracking payload strictly against the schema.
 *
 * Unknown keys are dropped, malformed values return WP_Error.
 *
 * @param mixed $raw_data Decoded JSON payload.
 * @return array<string, mixed>|WP_Error Sanitized payload or WP_Error.
 */
function aberdeen_validate_tracking_payload( $raw_data ) {
	if ( ! is_array( $raw_data ) ) {
		return new WP_Error( 'invalid_payload', __( 'Payload must be a JSON object.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	// Support either direct payload or { payload: {...}, page_url: "..." } wrapper.
	$payload_source = ( isset( $raw_data['payload'] ) && is_array( $raw_data['payload'] ) )
		? $raw_data['payload']
		: $raw_data;

	if ( ! isset( $payload_source['type'] ) || 'click' !== $payload_source['type'] ) {
		return new WP_Error( 'invalid_type', __( 'Payload type must be "click".', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$allowed_events = array( 'link', 'button' );
	if ( ! isset( $payload_source['event'] ) || ! in_array( $payload_source['event'], $allowed_events, true ) ) {
		return new WP_Error( 'invalid_event', __( 'Event must be "link" or "button".', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$event = $payload_source['event'];

	if ( ! isset( $payload_source[ $event ] ) || ! is_array( $payload_source[ $event ] ) || ! isset( $payload_source[ $event ]['label'] ) ) {
		return new WP_Error( 'missing_label', __( 'Missing event label.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$raw_label = $payload_source[ $event ]['label'];
	if ( ! is_string( $raw_label ) ) {
		return new WP_Error( 'invalid_label', __( 'Label must be a string.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$label = mb_substr( sanitize_title( $raw_label ), 0, 100 );
	if ( '' === $label ) {
		return new WP_Error( 'empty_label', __( 'Label cannot be empty.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	if ( ! isset( $payload_source['content_data'] ) || ! is_array( $payload_source['content_data'] ) ) {
		return new WP_Error( 'missing_content_data', __( 'Missing content_data object.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$raw_section   = isset( $payload_source['content_data']['sectionName'] ) && is_string( $payload_source['content_data']['sectionName'] )
		? mb_substr( sanitize_text_field( $payload_source['content_data']['sectionName'] ), 0, 100 )
		: '';
	$raw_component = isset( $payload_source['content_data']['uiComponent'] ) && is_string( $payload_source['content_data']['uiComponent'] )
		? mb_substr( sanitize_text_field( $payload_source['content_data']['uiComponent'] ), 0, 100 )
		: '';

	if ( '' === $raw_section || '' === $raw_component ) {
		return new WP_Error( 'invalid_content_data', __( 'content_data fields must be non-empty strings.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	// Whitelist only expected keys; drop all unknown keys.
	return array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array(
			'label' => $label,
		),
		'content_data' => array(
			'sectionName' => $raw_section,
			'uiComponent' => $raw_component,
		),
	);
}

/**
 * Extract a sanitized relative page path without query parameters or PII.
 *
 * @param WP_REST_Request $request REST request.
 * @param array           $raw_data Decoded JSON body.
 * @return string Relative URL path, e.g. '/programmes/undergraduate'.
 */
function aberdeen_extract_safe_page_url( WP_REST_Request $request, array $raw_data ) {
	$candidate = '';

	if ( ! empty( $raw_data['page_url'] ) && is_string( $raw_data['page_url'] ) ) {
		$candidate = $raw_data['page_url'];
	} elseif ( $request->get_header( 'referer' ) ) {
		$candidate = (string) $request->get_header( 'referer' );
	}

	$parsed = wp_parse_url( $candidate );
	$path   = isset( $parsed['path'] ) ? (string) $parsed['path'] : '/';
	$path   = '/' . ltrim( sanitize_text_field( $path ), '/' );

	return mb_substr( $path, 0, 255 );
}

/**
 * Permission callback for the public click-tracking REST endpoint.
 *
 * Protected by REST nonce verification and transient-based rate limiting using an
 * anonymized one-way hash (never storing raw IP addresses).
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return bool|WP_Error
 */
function aberdeen_track_permission_callback( WP_REST_Request $request ) {
	$nonce = $request->get_header( 'x_wp_nonce' );
	if ( empty( $nonce ) ) {
		$nonce = $request->get_param( '_wpnonce' );
	}

	if ( empty( $nonce ) || ! wp_verify_nonce( sanitize_text_field( (string) $nonce ), 'wp_rest' ) ) {
		return new WP_Error(
			'rest_forbidden',
			__( 'Invalid or missing REST nonce.', 'aberdeen-mumbai' ),
			array( 'status' => 403 )
		);
	}

	// Anonymized daily-salted rate limit key (no raw IP stored or logged).
	$remote_addr = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_hash   = hash_hmac( 'sha256', $remote_addr . '|' . gmdate( 'Y-m-d' ), wp_salt( 'nonce' ) );
	$rate_key    = 'aberdeen_trk_' . substr( $rate_hash, 0, 20 );
	$hits        = absint( get_transient( $rate_key ) );

	if ( $hits >= 120 ) {
		return new WP_Error(
			'rate_limit_exceeded',
			__( 'Tracking rate limit exceeded.', 'aberdeen-mumbai' ),
			array( 'status' => 429 )
		);
	}

	set_transient( $rate_key, $hits + 1, MINUTE_IN_SECONDS );

	return true;
}

/**
 * Handle POST /wp-json/programs/v1/track requests and append JSON Lines to the log file.
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return WP_REST_Response|WP_Error
 */
function aberdeen_handle_track_event( WP_REST_Request $request ) {
	$raw_body = $request->get_body();

	if ( strlen( $raw_body ) > 2048 ) {
		return new WP_Error(
			'payload_too_large',
			__( 'Tracking payload exceeds maximum allowed size.', 'aberdeen-mumbai' ),
			array( 'status' => 413 )
		);
	}

	if ( '' === trim( $raw_body ) ) {
		return new WP_Error(
			'empty_body',
			__( 'Empty request body.', 'aberdeen-mumbai' ),
			array( 'status' => 400 )
		);
	}

	$decoded = json_decode( $raw_body, true );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
		return new WP_Error(
			'malformed_json',
			__( 'Malformed JSON body.', 'aberdeen-mumbai' ),
			array( 'status' => 400 )
		);
	}

	$validated = aberdeen_validate_tracking_payload( $decoded );
	if ( is_wp_error( $validated ) ) {
		return $validated;
	}

	$log_entry = array(
		'timestamp' => gmdate( 'c' ),
		'page_url'  => aberdeen_extract_safe_page_url( $request, $decoded ),
		'payload'   => $validated,
	);

	$written = aberdeen_write_tracking_log_line( $log_entry );

	if ( ! $written ) {
		return new WP_REST_Response(
			array(
				'logged'  => false,
				'message' => __( 'Event validated but log file could not be written.', 'aberdeen-mumbai' ),
			),
			202
		);
	}

	return new WP_REST_Response(
		array(
			'logged' => true,
		),
		201
	);
}

/**
 * Append a single JSON Lines record to the tracking log with LOCK_EX.
 *
 * @param array<string, mixed> $log_entry Entry containing timestamp, page_url, and payload.
 * @return bool True on success, false on write failure.
 */
function aberdeen_write_tracking_log_line( array $log_entry ) {
	$log_path = aberdeen_get_tracking_log_path();
	$log_dir  = dirname( $log_path );

	if ( ! aberdeen_ensure_protected_log_dir( $log_dir ) ) {
		return false;
	}

	$json_line = wp_json_encode( $log_entry, JSON_UNESCAPED_SLASHES );
	if ( false === $json_line ) {
		return false;
	}

	$result = @file_put_contents( $log_path, $json_line . "\n", FILE_APPEND | LOCK_EX ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged

	return false !== $result;
}

/**
 * Register the click-tracking REST API route.
 *
 * @return void
 */
function aberdeen_register_tracking_rest_route() {
	register_rest_route(
		'programs/v1',
		'/track',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'aberdeen_handle_track_event',
			'permission_callback' => 'aberdeen_track_permission_callback',
		)
	);
}
add_action( 'rest_api_init', 'aberdeen_register_tracking_rest_route' );

/**
 * Schedule daily WP-Cron task for rotating and pruning logs older than 30 days.
 *
 * @return void
 */
function aberdeen_schedule_log_rotation() {
	if ( ! wp_next_scheduled( 'aberdeen_rotate_tracking_logs' ) ) {
		wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'aberdeen_rotate_tracking_logs' );
	}
}
add_action( 'init', 'aberdeen_schedule_log_rotation' );

/**
 * Rotate previous day's log to tracking-YYYY-MM-DD.log and prune archives older than 30 days.
 *
 * @return void
 */
function aberdeen_run_log_rotation() {
	$log_path = aberdeen_get_tracking_log_path();
	$log_dir  = dirname( $log_path );

	if ( file_exists( $log_path ) && is_writable( $log_path ) ) {
		$mtime = filemtime( $log_path );
		if ( false !== $mtime && gmdate( 'Y-m-d', $mtime ) < gmdate( 'Y-m-d' ) ) {
			$archive_name = trailingslashit( $log_dir ) . 'tracking-' . gmdate( 'Y-m-d', $mtime ) . '.log';
			if ( ! file_exists( $archive_name ) ) {
				@rename( $log_path, $archive_name ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			}
		}
	}

	$archives = glob( trailingslashit( $log_dir ) . 'tracking-*.log' );
	if ( is_array( $archives ) ) {
		$cutoff = time() - ( 30 * DAY_IN_SECONDS );
		foreach ( $archives as $file ) {
			if ( is_file( $file ) && filemtime( $file ) < $cutoff ) {
				@unlink( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			}
		}
	}
}
add_action( 'aberdeen_rotate_tracking_logs', 'aberdeen_run_log_rotation' );
