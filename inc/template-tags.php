<?php
/**
 * Reusable template helpers, breadcrumbs, and JSON-LD schema for Programs.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a single reusable Program Card using template-parts/program-card.php.
 *
 * Shortcode-free helper usable from any theme template.
 *
 * @param int|WP_Post          $post Program post ID or object.
 * @param array<string, mixed> $args Optional rendering arguments ('section', 'heading_tag').
 * @return void
 */
function aberdeen_render_program_card( $post, array $args = array() ) {
	$post_obj = get_post( $post );
	if ( ! ( $post_obj instanceof WP_Post ) || 'program' !== $post_obj->post_type ) {
		return;
	}

	$defaults = array(
		'post_id'     => $post_obj->ID,
		'section'     => 'programme-listing',
		'heading_tag' => 'h3',
	);

	get_template_part(
		'template-parts/program-card',
		null,
		wp_parse_args( $args, $defaults )
	);
}

/**
 * Render a responsive 3 / 2 / 1 column grid of Program Cards.
 *
 * @param int[]                $post_ids Array of program post IDs.
 * @param array<string, mixed> $args     Optional arguments passed to each card.
 * @return void
 */
function aberdeen_render_program_grid( array $post_ids, array $args = array() ) {
	if ( empty( $post_ids ) ) {
		return;
	}
	?>
	<div class="programs-grid">
		<?php
		foreach ( $post_ids as $program_id ) {
			aberdeen_render_program_card( absint( $program_id ), $args );
		}
		?>
	</div>
	<?php
}

/**
 * Render context-aware tracked breadcrumbs for Programmes views.
 *
 * @return void
 */
function aberdeen_breadcrumbs() {
	get_template_part( 'template-parts/breadcrumbs' );
}

/**
 * Output EducationalOccupationalProgram JSON-LD schema on single program detail pages.
 *
 * @param int $post_id Program post ID.
 * @return void
 */
function aberdeen_render_program_schema_json_ld( $post_id ) {
	$post_id = absint( $post_id );
	if ( ! $post_id || 'program' !== get_post_type( $post_id ) ) {
		return;
	}

	$meta  = aberdeen_get_program_meta( $post_id );
	$terms = get_the_terms( $post_id, 'program-type' );
	$type  = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Academic Programme';

	$schema = array(
		'@context'               => 'https://schema.org',
		'@type'                  => 'EducationalOccupationalProgram',
		'name'                   => get_the_title( $post_id ),
		'description'            => wp_strip_all_tags( get_the_excerpt( $post_id ) ),
		'url'                    => get_permalink( $post_id ),
		'educationalProgramMode' => 'Full-time',
		'programType'            => $type,
		'provider'               => array(
			'@type' => 'CollegeOrUniversity',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( '' !== $meta['duration'] ) {
		$schema['timeToComplete'] = $meta['duration'];
	}

	if ( '' !== $meta['academic_year'] ) {
		$schema['startDate'] = $meta['academic_year'];
	}

	$image_url = get_the_post_thumbnail_url( $post_id, 'large' );
	if ( $image_url ) {
		$schema['image'] = $image_url;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
