<?php
/**
 * Lead Enquiry persistence: private 'lead_enquiry' CPT, REST submission endpoint, and WP Admin table.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register private 'lead_enquiry' CPT visible only inside WordPress Admin.
 *
 * @return void
 */
function aberdeen_register_lead_enquiry_cpt() {
	$labels = array(
		'name'               => _x( 'Enquiries', 'Post type general name', 'aberdeen-mumbai' ),
		'singular_name'      => _x( 'Enquiry', 'Post type singular name', 'aberdeen-mumbai' ),
		'menu_name'          => _x( 'Enquiries', 'Admin Menu text', 'aberdeen-mumbai' ),
		'all_items'          => __( 'All Enquiries', 'aberdeen-mumbai' ),
		'view_item'          => __( 'View Enquiry', 'aberdeen-mumbai' ),
		'edit_item'          => __( 'Enquiry Details', 'aberdeen-mumbai' ),
		'search_items'       => __( 'Search Enquiries', 'aberdeen-mumbai' ),
		'not_found'          => __( 'No enquiries received yet.', 'aberdeen-mumbai' ),
		'not_found_in_trash' => __( 'No enquiries found in Trash.', 'aberdeen-mumbai' ),
	);

	register_post_type(
		'lead_enquiry',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-email-alt',
			'capability_type'     => 'post',
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
			'supports'            => array( 'title' ),
		)
	);
}
add_action( 'init', 'aberdeen_register_lead_enquiry_cpt' );

/**
 * Customize WP Admin columns for the Enquiries list table.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function aberdeen_lead_enquiry_columns( $columns ) {
	return array(
		'cb'          => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'title'       => __( 'Applicant', 'aberdeen-mumbai' ),
		'email'       => __( 'Email', 'aberdeen-mumbai' ),
		'phone'       => __( 'Phone', 'aberdeen-mumbai' ),
		'level'       => __( 'Level', 'aberdeen-mumbai' ),
		'programme'   => __( 'Programme', 'aberdeen-mumbai' ),
		'enquiringAs' => __( 'Enquiring As', 'aberdeen-mumbai' ),
		'location'    => __( 'Location', 'aberdeen-mumbai' ),
		'date'        => __( 'Submitted', 'aberdeen-mumbai' ),
	);
}
add_filter( 'manage_lead_enquiry_posts_columns', 'aberdeen_lead_enquiry_columns' );

/**
 * Render custom column values in the Enquiries WP Admin table.
 *
 * @param string $column  Column key.
 * @param int    $post_id Lead post ID.
 * @return void
 */
function aberdeen_render_lead_enquiry_column( $column, $post_id ) {
	switch ( $column ) {
		case 'email':
			$email = (string) get_post_meta( $post_id, '_lead_email', true );
			if ( $email ) {
				printf( '<a href="mailto:%1$s">%2$s</a>', esc_attr( $email ), esc_html( $email ) );
			}
			break;
		case 'phone':
			echo esc_html( (string) get_post_meta( $post_id, '_lead_phone', true ) );
			break;
		case 'level':
			echo esc_html( ucfirst( (string) get_post_meta( $post_id, '_lead_level_interest', true ) ) );
			break;
		case 'programme':
			$slug = (string) get_post_meta( $post_id, '_lead_prog_interest', true );
			$prog = $slug ? get_page_by_path( $slug, OBJECT, 'program' ) : null;
			echo esc_html( $prog instanceof WP_Post ? $prog->post_title : $slug );
			break;
		case 'enquiringAs':
			echo esc_html( ucfirst( (string) get_post_meta( $post_id, '_lead_enquiring_as', true ) ) );
			break;
		case 'location':
			$city    = ucfirst( (string) get_post_meta( $post_id, '_lead_city', true ) );
			$country = ucfirst( (string) get_post_meta( $post_id, '_lead_country', true ) );
			echo esc_html( trim( $city . ( $city && $country ? ', ' : '' ) . $country ) );
			break;
	}
}
add_action( 'manage_lead_enquiry_posts_custom_column', 'aberdeen_render_lead_enquiry_column', 10, 2 );

/**
 * Register a read-only details metabox when viewing an individual Enquiry in WP Admin.
 *
 * @return void
 */
function aberdeen_add_lead_enquiry_metabox() {
	add_meta_box(
		'aberdeen_lead_details',
		__( 'Submitted Enquiry Details', 'aberdeen-mumbai' ),
		'aberdeen_render_lead_enquiry_metabox',
		'lead_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'aberdeen_add_lead_enquiry_metabox' );

/**
 * Render the Enquiry details metabox.
 *
 * @param WP_Post $post Lead enquiry post.
 * @return void
 */
function aberdeen_render_lead_enquiry_metabox( $post ) {
	$prog_slug = (string) get_post_meta( $post->ID, '_lead_prog_interest', true );
	$prog      = $prog_slug ? get_page_by_path( $prog_slug, OBJECT, 'program' ) : null;
	$prog_name = ( $prog instanceof WP_Post ) ? $prog->post_title : $prog_slug;

	$fields = array(
		__( 'Enquiring As', 'aberdeen-mumbai' )          => ucfirst( (string) get_post_meta( $post->ID, '_lead_enquiring_as', true ) ),
		__( 'Level of Interest', 'aberdeen-mumbai' )     => ucfirst( (string) get_post_meta( $post->ID, '_lead_level_interest', true ) ),
		__( 'Programme of Interest', 'aberdeen-mumbai' ) => $prog_name,
		__( 'First Name', 'aberdeen-mumbai' )            => (string) get_post_meta( $post->ID, '_lead_first_name', true ),
		__( 'Last Name', 'aberdeen-mumbai' )             => (string) get_post_meta( $post->ID, '_lead_last_name', true ),
		__( 'Email', 'aberdeen-mumbai' )                 => (string) get_post_meta( $post->ID, '_lead_email', true ),
		__( 'Phone Number', 'aberdeen-mumbai' )          => (string) get_post_meta( $post->ID, '_lead_phone', true ),
		__( 'Country', 'aberdeen-mumbai' )               => ucfirst( (string) get_post_meta( $post->ID, '_lead_country', true ) ),
		__( 'City', 'aberdeen-mumbai' )                  => ucfirst( (string) get_post_meta( $post->ID, '_lead_city', true ) ),
		__( 'Submitted At (UTC)', 'aberdeen-mumbai' )    => $post->post_date_gmt,
	);
	?>
	<table class="widefat striped" style="max-width: 720px; margin-top: 8px;">
		<tbody>
			<?php foreach ( $fields as $label => $value ) : ?>
				<tr>
					<th style="width: 220px; font-weight: 600;"><?php echo esc_html( $label ); ?></th>
					<td><?php echo esc_html( $value ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Permission callback for public lead submission REST endpoint.
 *
 * Verifies WP REST nonce and enforces anonymized transient rate limiting.
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return bool|WP_Error
 */
function aberdeen_leads_permission_callback( WP_REST_Request $request ) {
	$nonce = $request->get_header( 'x_wp_nonce' );
	if ( empty( $nonce ) ) {
		$nonce = $request->get_param( '_wpnonce' );
	}

	if ( empty( $nonce ) || ! wp_verify_nonce( sanitize_text_field( (string) $nonce ), 'wp_rest' ) ) {
		return new WP_Error(
			'rest_forbidden',
			__( 'Security verification failed. Please reload the page and try again.', 'aberdeen-mumbai' ),
			array( 'status' => 403 )
		);
	}

	$remote_addr = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_hash   = hash_hmac( 'sha256', $remote_addr . '|' . gmdate( 'Y-m-d' ), wp_salt( 'nonce' ) );
	$rate_key    = 'aberdeen_lead_' . substr( $rate_hash, 0, 20 );
	$hits        = absint( get_transient( $rate_key ) );

	if ( $hits >= 20 ) {
		return new WP_Error(
			'rate_limit_exceeded',
			__( 'Too many submissions. Please wait a few minutes before trying again.', 'aberdeen-mumbai' ),
			array( 'status' => 429 )
		);
	}

	set_transient( $rate_key, $hits + 1, 5 * MINUTE_IN_SECONDS );

	return true;
}

/**
 * Handle POST /wp-json/programs/v1/leads and store validated enquiries in WP Admin.
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return WP_REST_Response|WP_Error
 */
function aberdeen_handle_lead_submission( WP_REST_Request $request ) {
	$raw_body = $request->get_body();
	if ( strlen( $raw_body ) > 8192 ) {
		return new WP_Error( 'payload_too_large', __( 'Request payload is too large.', 'aberdeen-mumbai' ), array( 'status' => 413 ) );
	}

	$data = json_decode( $raw_body, true );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $data ) ) {
		return new WP_Error( 'invalid_json', __( 'Invalid request payload.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$enquiring_as   = isset( $data['enquiringAs'] ) ? sanitize_text_field( (string) $data['enquiringAs'] ) : '';
	$level_interest = isset( $data['levelInterest'] ) ? sanitize_title( (string) $data['levelInterest'] ) : '';
	$prog_interest  = isset( $data['progInterest'] ) ? sanitize_title( (string) $data['progInterest'] ) : '';
	$first_name     = isset( $data['firstName'] ) ? mb_substr( sanitize_text_field( (string) $data['firstName'] ), 0, 100 ) : '';
	$last_name      = isset( $data['lastName'] ) ? mb_substr( sanitize_text_field( (string) $data['lastName'] ), 0, 100 ) : '';
	$country        = isset( $data['country'] ) ? sanitize_text_field( (string) $data['country'] ) : '';
	$city           = isset( $data['city'] ) ? sanitize_text_field( (string) $data['city'] ) : '';
	$phone          = isset( $data['phone'] ) ? mb_substr( sanitize_text_field( (string) $data['phone'] ), 0, 32 ) : '';
	$email          = isset( $data['email'] ) ? sanitize_email( (string) $data['email'] ) : '';

	if ( '' === $enquiring_as || '' === $level_interest || '' === $prog_interest || '' === $first_name || '' === $last_name || '' === $country || '' === $city || '' === $phone || '' === $email ) {
		return new WP_Error( 'missing_fields', __( 'Please complete all required fields.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	if ( ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', __( 'Please enter a valid email address.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'lead_enquiry',
			'post_status' => 'publish',
			'post_title'  => trim( $first_name . ' ' . $last_name ),
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return new WP_Error( 'save_failed', __( 'Unable to save your enquiry right now.', 'aberdeen-mumbai' ), array( 'status' => 500 ) );
	}

	update_post_meta( $post_id, '_lead_enquiring_as', $enquiring_as );
	update_post_meta( $post_id, '_lead_level_interest', $level_interest );
	update_post_meta( $post_id, '_lead_prog_interest', $prog_interest );
	update_post_meta( $post_id, '_lead_first_name', $first_name );
	update_post_meta( $post_id, '_lead_last_name', $last_name );
	update_post_meta( $post_id, '_lead_country', $country );
	update_post_meta( $post_id, '_lead_city', $city );
	update_post_meta( $post_id, '_lead_phone', $phone );
	update_post_meta( $post_id, '_lead_email', $email );

	return new WP_REST_Response(
		array(
			'success' => true,
			'leadId'  => absint( $post_id ),
		),
		201
	);
}

/**
 * Register the lead submission REST endpoint.
 *
 * @return void
 */
function aberdeen_register_leads_rest_route() {
	register_rest_route(
		'programs/v1',
		'/leads',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'aberdeen_handle_lead_submission',
			'permission_callback' => 'aberdeen_leads_permission_callback',
		)
	);
}
add_action( 'rest_api_init', 'aberdeen_register_leads_rest_route' );
