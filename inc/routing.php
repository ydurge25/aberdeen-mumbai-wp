<?php
/**
 * Custom frontend routing, rewrite rules, document titles, and rewrite flushing.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ABERDEEN_REWRITE_VERSION', '1.0.0' );

/**
 * Register priority-ordered rewrite rules for /programmes, /programmes/{term}, and /programmes/{slug}.
 *
 * Ordering ensures taxonomy term URLs (/programmes/undergraduate, /programmes/postgraduate)
 * match before the single program post slug rule (/programmes/{program-slug}).
 *
 * @return void
 */
function aberdeen_register_program_rewrite_rules() {
	$term_slugs = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
			'fields'     => 'slugs',
		)
	);

	if ( is_wp_error( $term_slugs ) || empty( $term_slugs ) ) {
		$term_slugs = array( 'undergraduate', 'postgraduate' );
	}

	$term_slugs = array_map( 'preg_quote', array_map( 'sanitize_title', $term_slugs ) );
	$term_regex = implode( '|', $term_slugs );

	// 1. Archive root: /programmes and /programmes/page/2
	add_rewrite_rule(
		'^programmes/page/([0-9]{1,})/?$',
		'index.php?post_type=program&paged=$matches[1]',
		'top'
	);
	add_rewrite_rule(
		'^programmes/?$',
		'index.php?post_type=program',
		'top'
	);

	// 2. Program type term archives: /programmes/undergraduate and /programmes/postgraduate
	if ( '' !== $term_regex ) {
		add_rewrite_rule(
			'^programmes/(' . $term_regex . ')/page/([0-9]{1,})/?$',
			'index.php?program-type=$matches[1]&paged=$matches[2]',
			'top'
		);
		add_rewrite_rule(
			'^programmes/(' . $term_regex . ')/?$',
			'index.php?program-type=$matches[1]',
			'top'
		);
	}

	// 3. Single program detail: /programmes/{program-slug}
	add_rewrite_rule(
		'^programmes/([^/]+)/?$',
		'index.php?program=$matches[1]',
		'bottom'
	);
}
add_action( 'init', 'aberdeen_register_program_rewrite_rules', 20 );

/**
 * Flush rewrite rules on theme activation.
 *
 * @return void
 */
function aberdeen_flush_rewrites_on_activation() {
	aberdeen_register_program_cpt_and_taxonomy();
	aberdeen_ensure_default_program_terms();
	aberdeen_register_program_rewrite_rules();
	flush_rewrite_rules();
	update_option( 'aberdeen_rewrite_version', ABERDEEN_REWRITE_VERSION );
}
add_action( 'after_switch_theme', 'aberdeen_flush_rewrites_on_activation' );

/**
 * Automatically flush rewrite rules once when rewrite version changes or terms change.
 *
 * @return void
 */
function aberdeen_maybe_flush_rewrites() {
	if ( get_option( 'aberdeen_rewrite_version' ) !== ABERDEEN_REWRITE_VERSION ) {
		flush_rewrite_rules();
		update_option( 'aberdeen_rewrite_version', ABERDEEN_REWRITE_VERSION );
	}
}
add_action( 'init', 'aberdeen_maybe_flush_rewrites', 99 );

/**
 * Flush rewrites whenever a program-type term is added, edited, or deleted.
 *
 * @return void
 */
function aberdeen_flush_rewrites_on_term_change() {
	delete_option( 'aberdeen_rewrite_version' );
}
add_action( 'created_program-type', 'aberdeen_flush_rewrites_on_term_change' );
add_action( 'edited_program-type', 'aberdeen_flush_rewrites_on_term_change' );
add_action( 'delete_program-type', 'aberdeen_flush_rewrites_on_term_change' );

/**
 * Ensure context-aware page titles on /programmes, term archives, and single programs.
 *
 * @param array<string, string> $title_parts Document title parts.
 * @return array<string, string>
 */
function aberdeen_filter_document_title_parts( $title_parts ) {
	if ( is_post_type_archive( 'program' ) ) {
		$title_parts['title'] = __( 'Programmes', 'aberdeen-mumbai' );
	} elseif ( is_tax( 'program-type' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			/* translators: %s: Program type term name */
			$title_parts['title'] = sprintf( __( '%s Programmes', 'aberdeen-mumbai' ), $term->name );
		}
	} elseif ( is_singular( 'program' ) ) {
		$terms = get_the_terms( get_queried_object_id(), 'program-type' );
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			$title_parts['tagline'] = $terms[0]->name . ' | ' . get_bloginfo( 'name' );
		}
	}

	return $title_parts;
}
add_filter( 'document_title_parts', 'aberdeen_filter_document_title_parts' );
