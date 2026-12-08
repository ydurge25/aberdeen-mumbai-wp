<?php
/**
 * Transient caching and automatic invalidation for Program queries.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve cached program post IDs for a given program-type slug (or all).
 *
 * @param string $term_slug Optional term slug ('undergraduate', 'postgraduate', or '').
 * @return int[] Array of program post IDs.
 */
function aberdeen_get_cached_program_ids( $term_slug = '' ) {
	$term_slug = sanitize_title( $term_slug );
	$cache_key = 'aberdeen_prog_ids_' . ( '' !== $term_slug ? $term_slug : 'all' );
	$cached    = get_transient( $cache_key );

	if ( is_array( $cached ) ) {
		return array_map( 'absint', $cached );
	}

	$query_args = array(
		'post_type'              => 'program',
		'post_status'            => 'publish',
		'posts_per_page'         => 100,
		'orderby'                => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	);

	if ( '' !== $term_slug ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'program-type',
				'field'    => 'slug',
				'terms'    => $term_slug,
			),
		);
	}

	$query = new WP_Query( $query_args );
	$ids   = array_map( 'absint', $query->posts );

	set_transient( $cache_key, $ids, HOUR_IN_SECONDS );

	return $ids;
}

/**
 * Retrieve ordered program-type terms (Undergraduate first, then Postgraduate, then any others).
 *
 * @return WP_Term[]
 */
function aberdeen_get_ordered_program_types() {
	$cache_key = 'aberdeen_prog_types_ordered';
	$cached    = get_transient( $cache_key );

	if ( is_array( $cached ) && ! empty( $cached ) ) {
		$terms = array();
		foreach ( $cached as $term_id ) {
			$term = get_term( absint( $term_id ), 'program-type' );
			if ( $term instanceof WP_Term ) {
				$terms[] = $term;
			}
		}
		if ( ! empty( $terms ) ) {
			return $terms;
		}
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	$priority = array(
		'undergraduate' => 1,
		'postgraduate'  => 2,
	);

	usort(
		$terms,
		function ( $a, $b ) use ( $priority ) {
			$pa = isset( $priority[ $a->slug ] ) ? $priority[ $a->slug ] : 99;
			$pb = isset( $priority[ $b->slug ] ) ? $priority[ $b->slug ] : 99;
			if ( $pa !== $pb ) {
				return $pa <=> $pb;
			}
			return strcmp( $a->name, $b->name );
		}
	);

	set_transient(
		$cache_key,
		array_map(
			function ( $t ) {
				return $t->term_id;
			},
			$terms
		),
		HOUR_IN_SECONDS
	);

	return $terms;
}

/**
 * Flush all program-related transient caches.
 *
 * @return void
 */
function aberdeen_flush_program_caches() {
	delete_transient( 'aberdeen_prog_ids_all' );
	delete_transient( 'aberdeen_prog_types_ordered' );

	$terms = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
			'fields'     => 'slugs',
		)
	);

	if ( ! is_wp_error( $terms ) && is_array( $terms ) ) {
		foreach ( $terms as $slug ) {
			delete_transient( 'aberdeen_prog_ids_' . sanitize_title( $slug ) );
		}
	}
}
add_action( 'save_post_program', 'aberdeen_flush_program_caches' );
add_action( 'deleted_post', 'aberdeen_flush_program_caches' );
add_action( 'created_program-type', 'aberdeen_flush_program_caches' );
add_action( 'edited_program-type', 'aberdeen_flush_program_caches' );
add_action( 'delete_program-type', 'aberdeen_flush_program_caches' );
