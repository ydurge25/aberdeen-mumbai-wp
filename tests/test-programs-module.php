<?php
/**
 * Integration & Unit Tests for the Programs Module.
 *
 * Run via WP-CLI:
 *   wp eval-file wp-content/themes/aberdeen-mumbai/tests/test-programs-module.php
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $aberdeen_test_failures, $aberdeen_test_passes;
$aberdeen_test_failures = 0;
$aberdeen_test_passes   = 0;

/**
 * Assert helper for CLI verification.
 *
 * @param bool   $condition Assertion condition.
 * @param string $message   Test description.
 * @return void
 */
function aberdeen_assert_true( $condition, $message ) {
	global $aberdeen_test_failures, $aberdeen_test_passes;
	if ( $condition ) {
		$aberdeen_test_passes++;
		echo "[PASS] {$message}\n";
	} else {
		$aberdeen_test_failures++;
		echo "[FAIL] {$message}\n";
	}
}

echo "=== Aberdeen Mumbai Programs Module Test Suite ===\n";

// 1. CPT & Taxonomy registration.
aberdeen_assert_true( post_type_exists( 'program' ), 'CPT "program" is registered' );
aberdeen_assert_true( taxonomy_exists( 'program-type' ), 'Taxonomy "program-type" is registered' );

$ug_term = get_term_by( 'slug', 'undergraduate', 'program-type' );
$pg_term = get_term_by( 'slug', 'postgraduate', 'program-type' );
aberdeen_assert_true( $ug_term instanceof WP_Term, 'Term "undergraduate" exists' );
aberdeen_assert_true( $pg_term instanceof WP_Term, 'Term "postgraduate" exists' );

// 2. Content count & meta integrity.
$ug_ids = aberdeen_get_cached_program_ids( 'undergraduate' );
$pg_ids = aberdeen_get_cached_program_ids( 'postgraduate' );
aberdeen_assert_true( count( $ug_ids ) >= 5, 'At least 5 Undergraduate programmes published (found ' . count( $ug_ids ) . ')' );
aberdeen_assert_true( count( $pg_ids ) >= 5, 'At least 5 Postgraduate programmes published (found ' . count( $pg_ids ) . ')' );

$all_valid_meta = true;
foreach ( array_merge( $ug_ids, $pg_ids ) as $pid ) {
	$m = aberdeen_get_program_meta( $pid );
	if ( '' === $m['academic_year'] || '' === $m['duration'] || ! has_post_thumbnail( $pid ) ) {
		$all_valid_meta = false;
	}
}
aberdeen_assert_true( $all_valid_meta, 'All seeded programmes have featured image, academic_year, and duration' );

// 3. Meta REST registration.
$registered_meta = get_registered_meta_keys( 'post', 'program' );
aberdeen_assert_true( isset( $registered_meta['program_academic_year']['show_in_rest'] ) && true === $registered_meta['program_academic_year']['show_in_rest'], 'program_academic_year registered with show_in_rest => true' );
aberdeen_assert_true( isset( $registered_meta['program_duration']['show_in_rest'] ) && true === $registered_meta['program_duration']['show_in_rest'], 'program_duration registered with show_in_rest => true' );
aberdeen_assert_true( isset( $registered_meta['program_content_sections']['show_in_rest'] ) && ! empty( $registered_meta['program_content_sections']['show_in_rest'] ), 'program_content_sections registered with REST schema' );

// 4. Repeater sanitization.
$dirty_sections = array(
	array( 'id' => '', 'title' => '', 'description' => '', 'image_id' => 0 ), // blank row -> dropped
	array(
		'id'          => 'row-1!@#',
		'title'       => '<script>alert(1)</script>Curriculum',
		'description' => "Line 1\n<b>Bold</b>",
		'image_id'    => 9999999,
		'image_url'   => 'javascript:alert(1)',
	),
);
$clean_sections = aberdeen_sanitize_content_sections( $dirty_sections );
aberdeen_assert_true( 1 === count( $clean_sections ), 'Repeater sanitizer drops completely blank rows' );
aberdeen_assert_true( false === strpos( $clean_sections[0]['title'], '<script>' ), 'Repeater sanitizer strips script tags from title' );
aberdeen_assert_true( '' === $clean_sections[0]['image_url'], 'Repeater sanitizer rejects javascript: image URLs' );

// 5. Tracking helper output.
$link_attr = program_track_attr( 'link', 'Apply Now!', 'programme-overview', 'componentLink' );
aberdeen_assert_true( 0 === strpos( $link_attr, 'data-track="' ), 'program_track_attr builds data-track attribute' );
preg_match( '/data-track="([^"]+)"/', $link_attr, $matches );
$decoded_attr = json_decode( html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' ), true );
aberdeen_assert_true(
	is_array( $decoded_attr ) &&
	'click' === $decoded_attr['type'] &&
	'link' === $decoded_attr['event'] &&
	'apply-now' === $decoded_attr['link']['label'] &&
	'programme-overview' === $decoded_attr['content_data']['sectionName'] &&
	'componentLink' === $decoded_attr['content_data']['uiComponent'],
	'program_track_attr encodes valid escaped JSON matching required link schema'
);

// 6. Tracking payload strict validation (rejects bad payloads, strips unknown keys).
$invalid_type = aberdeen_validate_tracking_payload(
	array(
		'type'         => 'hover',
		'event'        => 'link',
		'link'         => array( 'label' => 'test' ),
		'content_data' => array( 'sectionName' => 's', 'uiComponent' => 'c' ),
	)
);
aberdeen_assert_true( is_wp_error( $invalid_type ), 'Tracker validator rejects non-"click" type' );

$invalid_event = aberdeen_validate_tracking_payload(
	array(
		'type'         => 'click',
		'event'        => 'submit',
		'submit'       => array( 'label' => 'test' ),
		'content_data' => array( 'sectionName' => 's', 'uiComponent' => 'c' ),
	)
);
aberdeen_assert_true( is_wp_error( $invalid_event ), 'Tracker validator rejects disallowed event type' );

$with_unknown = aberdeen_validate_tracking_payload(
	array(
		'type'         => 'click',
		'event'        => 'button',
		'button'       => array( 'label' => 'Open Enquiry Form', 'evil' => 'drop-me' ),
		'content_data' => array( 'sectionName' => 'programme-overview', 'uiComponent' => 'componentButton', 'extra' => 123 ),
		'email'        => 'pii@example.com',
	)
);
aberdeen_assert_true(
	is_array( $with_unknown ) &&
	! isset( $with_unknown['email'] ) &&
	! isset( $with_unknown['button']['evil'] ) &&
	! isset( $with_unknown['content_data']['extra'] ) &&
	'open-enquiry-form' === $with_unknown['button']['label'],
	'Tracker validator sanitizes slug and drops all unknown/PII keys'
);

// 7. REST API endpoints via rest_do_request().
$list_req = new WP_REST_Request( 'GET', '/programs/v1/list' );
$list_req->set_param( 'type', 'undergraduate' );
$list_res = rest_do_request( $list_req );
$list_data = $list_res->get_data();
aberdeen_assert_true( 200 === $list_res->get_status() && 5 <= $list_data['totalCount'], 'GET /programs/v1/list?type=undergraduate returns >= 5 programmes' );

// 8. REST Tracking endpoint with nonce & log verification.
wp_set_current_user( 1 );
$nonce = wp_create_nonce( 'wp_rest' );
$track_req = new WP_REST_Request( 'POST', '/programs/v1/track' );
$track_req->set_header( 'X-WP-Nonce', $nonce );
$track_req->set_header( 'Content-Type', 'application/json' );
$track_req->set_body(
	wp_json_encode(
		array(
			'page_url' => '/programmes/undergraduate',
			'payload'  => array(
				'type'         => 'click',
				'event'        => 'link',
				'link'         => array( 'label' => 'unit-test-probe' ),
				'content_data' => array(
					'sectionName' => 'programme-listing',
					'uiComponent' => 'componentCard',
				),
				'unexpected'   => 'should-be-dropped',
			),
		)
	)
);
$track_res = rest_do_request( $track_req );
aberdeen_assert_true( 201 === $track_res->get_status(), 'POST /programs/v1/track returns 201 and logs valid event' );

$log_path = aberdeen_get_tracking_log_path();
aberdeen_assert_true( file_exists( $log_path ) && filesize( $log_path ) > 0, 'Tracking log file created at uploads/logs/data-track.log' );
aberdeen_assert_true( file_exists( dirname( $log_path ) . '/.htaccess' ) && file_exists( dirname( $log_path ) . '/index.php' ), 'Tracking log directory protected by .htaccess and index.php' );

// 9. Lead Enquiry REST persistence & validation.
$bad_lead_req = new WP_REST_Request( 'POST', '/programs/v1/leads' );
$bad_lead_req->set_header( 'X-WP-Nonce', $nonce );
$bad_lead_req->set_header( 'Content-Type', 'application/json' );
$bad_lead_req->set_body(
	wp_json_encode(
		array(
			'enquiringAs'   => 'student',
			'levelInterest' => 'undergraduate',
			'progInterest'  => 'bsc-computer-science-artificial-intelligence',
			'firstName'     => 'Test',
			'lastName'      => 'User',
			'country'       => 'india',
			'city'          => 'mumbai',
			'phone'         => '+919999999999',
			'email'         => 'not-an-email',
		)
	)
);
$bad_lead_res = rest_do_request( $bad_lead_req );
aberdeen_assert_true( 400 === $bad_lead_res->get_status(), 'POST /programs/v1/leads rejects invalid email with 400' );

$lead_req = new WP_REST_Request( 'POST', '/programs/v1/leads' );
$lead_req->set_header( 'X-WP-Nonce', $nonce );
$lead_req->set_header( 'Content-Type', 'application/json' );
$lead_req->set_body(
	wp_json_encode(
		array(
			'enquiringAs'   => 'student',
			'levelInterest' => 'undergraduate',
			'progInterest'  => 'bsc-computer-science-artificial-intelligence',
			'firstName'     => 'Aarav',
			'lastName'      => 'Mehta',
			'country'       => 'india',
			'city'          => 'mumbai',
			'phone'         => '+919820012345',
			'email'         => 'aarav.mehta@example.com',
		)
	)
);
$lead_res  = rest_do_request( $lead_req );
$lead_data = $lead_res->get_data();
$lead_id   = isset( $lead_data['leadId'] ) ? absint( $lead_data['leadId'] ) : 0;
aberdeen_assert_true(
	201 === $lead_res->get_status() &&
	$lead_id > 0 &&
	'lead_enquiry' === get_post_type( $lead_id ) &&
	'aarav.mehta@example.com' === get_post_meta( $lead_id, '_lead_email', true ),
	'POST /programs/v1/leads persists validated enquiry to WP Admin lead_enquiry CPT'
);
if ( $lead_id > 0 ) {
	wp_delete_post( $lead_id, true );
}

// 10. Dynamic Home Content admin save, permission check, & sanitization.
$home_defaults = aberdeen_get_home_content();
aberdeen_assert_true(
	! empty( $home_defaults['hero_slides'][0]['headline'] ) && ! empty( $home_defaults['why_aberdeen']['cards'] ),
	'aberdeen_get_home_content returns complete structured home sections'
);

wp_set_current_user( 0 );
$unauth_home_req = new WP_REST_Request( 'POST', '/programs/v1/home-content' );
$unauth_home_req->set_body( wp_json_encode( $home_defaults ) );
$unauth_home_res = rest_do_request( $unauth_home_req );
aberdeen_assert_true( 401 === $unauth_home_res->get_status() || 403 === $unauth_home_res->get_status(), 'POST /programs/v1/home-content rejects unauthenticated requests' );

wp_set_current_user( 1 );
$edited_home                             = $home_defaults;
$edited_home['why_aberdeen']['heading']  = '<script>x</script>Why Aberdeen Dynamic';
$admin_home_req = new WP_REST_Request( 'POST', '/programs/v1/home-content' );
$admin_home_req->set_header( 'X-WP-Nonce', wp_create_nonce( 'wp_rest' ) );
$admin_home_req->set_body( wp_json_encode( $edited_home ) );
$admin_home_res  = rest_do_request( $admin_home_req );
$saved_home      = aberdeen_get_home_content();
aberdeen_assert_true(
	200 === $admin_home_res->get_status() &&
	'Why Aberdeen Dynamic' === $saved_home['why_aberdeen']['heading'],
	'POST /programs/v1/home-content sanitizes and persists Home Content for admins'
);
delete_option( ABERDEEN_HOME_CONTENT_OPTION );

echo "\nSummary: {$aberdeen_test_passes} passed, {$aberdeen_test_failures} failed.\n";
if ( $aberdeen_test_failures > 0 ) {
	exit( 1 );
}
