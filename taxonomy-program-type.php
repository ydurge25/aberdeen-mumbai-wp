<?php
/**
 * Program Type Taxonomy Archive Template.
 *
 * Delegates cleanly to archive-program.php so /programmes/undergraduate and
 * /programmes/postgraduate share the exact same interactive filtering and layout.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/archive-program.php';
