<?php
/**
 * Aberdeen Mumbai theme functions and modular bootstrap.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ABERDEEN_THEME_VERSION', '1.0.0' );

$aberdeen_includes = array(
	'/inc/setup.php',
	'/inc/cpt-program.php',
	'/inc/meta-program.php',
	'/inc/cache.php',
	'/inc/routing.php',
	'/inc/tracking.php',
	'/inc/template-tags.php',
	'/inc/rest-programs.php',
	'/inc/leads.php',
	'/inc/home-content.php',
	'/inc/seeder.php',
);

foreach ( $aberdeen_includes as $aberdeen_file ) {
	$filepath = get_template_directory() . $aberdeen_file;
	if ( file_exists( $filepath ) ) {
		require_once $filepath;
	}
}
