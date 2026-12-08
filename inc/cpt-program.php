<?php
/**
 * Custom Post Type and Taxonomy registration for Programs.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the 'program' custom post type and 'program-type' hierarchical taxonomy.
 *
 * @return void
 */
function aberdeen_register_program_cpt_and_taxonomy() {
	$program_labels = array(
		'name'                  => _x( 'Programs', 'Post type general name', 'aberdeen-mumbai' ),
		'singular_name'         => _x( 'Program', 'Post type singular name', 'aberdeen-mumbai' ),
		'menu_name'             => _x( 'Programs', 'Admin Menu text', 'aberdeen-mumbai' ),
		'name_admin_bar'        => _x( 'Program', 'Add New on Toolbar', 'aberdeen-mumbai' ),
		'add_new'               => __( 'Add New', 'aberdeen-mumbai' ),
		'add_new_item'          => __( 'Add New Program', 'aberdeen-mumbai' ),
		'new_item'              => __( 'New Program', 'aberdeen-mumbai' ),
		'edit_item'             => __( 'Edit Program', 'aberdeen-mumbai' ),
		'view_item'             => __( 'View Program', 'aberdeen-mumbai' ),
		'all_items'             => __( 'All Programs', 'aberdeen-mumbai' ),
		'search_items'          => __( 'Search Programs', 'aberdeen-mumbai' ),
		'not_found'             => __( 'No programs found.', 'aberdeen-mumbai' ),
		'not_found_in_trash'    => __( 'No programs found in Trash.', 'aberdeen-mumbai' ),
		'featured_image'        => _x( 'Program Featured Image', 'Overrides the Featured Image phrase', 'aberdeen-mumbai' ),
		'set_featured_image'    => _x( 'Set program image', 'Overrides the Set featured image phrase', 'aberdeen-mumbai' ),
		'remove_featured_image' => _x( 'Remove program image', 'Overrides the Remove featured image phrase', 'aberdeen-mumbai' ),
		'use_featured_image'    => _x( 'Use as program image', 'Overrides the Use as featured image phrase', 'aberdeen-mumbai' ),
	);

	register_post_type(
		'program',
		array(
			'labels'             => $program_labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'rest_base'          => 'programs',
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'programmes',
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => 'programmes',
			'hierarchical'       => false,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-welcome-learn-more',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
			'taxonomies'         => array( 'program-type' ),
		)
	);

	$tax_labels = array(
		'name'              => _x( 'Program Types', 'taxonomy general name', 'aberdeen-mumbai' ),
		'singular_name'     => _x( 'Program Type', 'taxonomy singular name', 'aberdeen-mumbai' ),
		'search_items'      => __( 'Search Program Types', 'aberdeen-mumbai' ),
		'all_items'         => __( 'All Program Types', 'aberdeen-mumbai' ),
		'parent_item'       => __( 'Parent Program Type', 'aberdeen-mumbai' ),
		'parent_item_colon' => __( 'Parent Program Type:', 'aberdeen-mumbai' ),
		'edit_item'         => __( 'Edit Program Type', 'aberdeen-mumbai' ),
		'update_item'       => __( 'Update Program Type', 'aberdeen-mumbai' ),
		'add_new_item'      => __( 'Add New Program Type', 'aberdeen-mumbai' ),
		'new_item_name'     => __( 'New Program Type Name', 'aberdeen-mumbai' ),
		'menu_name'         => __( 'Program Types', 'aberdeen-mumbai' ),
	);

	register_taxonomy(
		'program-type',
		array( 'program' ),
		array(
			'hierarchical'      => true,
			'labels'            => $tax_labels,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'         => 'programmes',
				'with_front'   => false,
				'hierarchical' => false,
			),
		)
	);
}
add_action( 'init', 'aberdeen_register_program_cpt_and_taxonomy', 5 );

/**
 * Ensure default Undergraduate and Postgraduate terms exist in program-type.
 *
 * @return void
 */
function aberdeen_ensure_default_program_terms() {
	$default_terms = array(
		'undergraduate' => array(
			'name'        => __( 'Undergraduate', 'aberdeen-mumbai' ),
			'description' => __( 'Globally accredited British undergraduate honours degrees delivered in Mumbai.', 'aberdeen-mumbai' ),
		),
		'postgraduate'  => array(
			'name'        => __( 'Postgraduate', 'aberdeen-mumbai' ),
			'description' => __( 'Specialised UK master\'s and postgraduate degrees taught by research-active faculty.', 'aberdeen-mumbai' ),
		),
	);

	foreach ( $default_terms as $slug => $term_data ) {
		if ( ! term_exists( $slug, 'program-type' ) ) {
			wp_insert_term(
				$term_data['name'],
				'program-type',
				array(
					'slug'        => $slug,
					'description' => $term_data['description'],
				)
			);
		}
	}
}
add_action( 'init', 'aberdeen_ensure_default_program_terms', 10 );
