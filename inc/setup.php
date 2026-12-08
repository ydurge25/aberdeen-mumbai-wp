<?php
/**
 * Theme setup, menus, frontend styles, vanilla JS, and Interactivity API script modules.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme supports and navigation menus.
 *
 * @return void
 */
function aberdeen_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Navigation', 'aberdeen-mumbai' ),
		)
	);
}
add_action( 'after_setup_theme', 'aberdeen_theme_setup' );

/**
 * Enqueue frontend fonts, stylesheets, vanilla JS modules, and Interactivity API module.
 *
 * Strictly zero jQuery on the frontend.
 *
 * @return void
 */
function aberdeen_enqueue_frontend_assets() {
	wp_enqueue_style(
		'aberdeen-google-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	$css_path = get_template_directory() . '/assets/css/main.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : ABERDEEN_THEME_VERSION;

	wp_enqueue_style(
		'aberdeen-main-style',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'aberdeen-google-fonts' ),
		$css_ver
	);

	$main_js_path = get_template_directory() . '/assets/js/main.js';
	$main_js_ver  = file_exists( $main_js_path ) ? (string) filemtime( $main_js_path ) : ABERDEEN_THEME_VERSION;

	wp_enqueue_script(
		'aberdeen-main-js',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$main_js_ver,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	wp_localize_script(
		'aberdeen-main-js',
		'aberdeenSiteConfig',
		array(
			'leadsEndpoint' => esc_url_raw( rest_url( 'programs/v1/leads' ) ),
			'nonce'         => wp_create_nonce( 'wp_rest' ),
		)
	);

	$tracker_js_path = get_template_directory() . '/assets/js/tracker.js';
	$tracker_js_ver  = file_exists( $tracker_js_path ) ? (string) filemtime( $tracker_js_path ) : ABERDEEN_THEME_VERSION;

	wp_enqueue_script(
		'aberdeen-tracker-js',
		get_template_directory_uri() . '/assets/js/tracker.js',
		array(),
		$tracker_js_ver,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	wp_localize_script(
		'aberdeen-tracker-js',
		'aberdeenTrackingConfig',
		array(
			'endpoint' => esc_url_raw( rest_url( 'programs/v1/track' ) ),
			'nonce'    => wp_create_nonce( 'wp_rest' ),
		)
	);

	// Enqueue WordPress Interactivity API script module on Programmes archive and term pages.
	if ( is_post_type_archive( 'program' ) || is_tax( 'program-type' ) ) {
		$module_file = get_template_directory() . '/build/interactivity/programmes-filter.js';
		$module_uri  = get_template_directory_uri() . '/build/interactivity/programmes-filter.js';
		$module_ver  = file_exists( $module_file ) ? (string) filemtime( $module_file ) : ABERDEEN_THEME_VERSION;

		if ( file_exists( $module_file ) && function_exists( 'wp_enqueue_script_module' ) ) {
			wp_enqueue_script_module(
				'aberdeen/programmes-filter',
				$module_uri,
				array( '@wordpress/interactivity' ),
				$module_ver
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'aberdeen_enqueue_frontend_assets' );
