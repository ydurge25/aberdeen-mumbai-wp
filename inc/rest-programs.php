<?php
/**
 * REST API endpoints for the Programs module (Interactivity API filtering).
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register GET /wp-json/programs/v1/list endpoint.
 *
 * @return void
 */
function aberdeen_register_programs_rest_routes() {
	register_rest_route(
		'programs/v1',
		'/list',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'aberdeen_rest_list_programs',
			'permission_callback' => '__return_true',
			'args'                => array(
				'type' => array(
					'description'       => __( 'Program type slug (undergraduate, postgraduate, or all).', 'aberdeen-mumbai' ),
					'type'              => 'string',
					'default'           => 'all',
					'sanitize_callback' => 'sanitize_title',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'aberdeen_register_programs_rest_routes' );

/**
 * Build grouped program listings HTML and metadata for the Interactivity API filter.
 *
 * Uses the same reusable template-parts/program-card.php component so cards and
 * data-track attributes remain strictly consistent between SSR and REST renders.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response
 */
function aberdeen_rest_list_programs( WP_REST_Request $request ) {
	$type = sanitize_title( (string) $request->get_param( 'type' ) );
	if ( '' === $type ) {
		$type = 'all';
	}

	$terms       = aberdeen_get_ordered_program_types();
	$groups_html = '';
	$total_count = 0;

	if ( 'all' === $type ) {
		foreach ( $terms as $term ) {
			$ids = aberdeen_get_cached_program_ids( $term->slug );
			if ( empty( $ids ) ) {
				continue;
			}
			$total_count += count( $ids );
			$groups_html .= aberdeen_render_program_group_html( $term, $ids, 'h2', 'h3' );
		}
		$heading     = __( 'All Programmes', 'aberdeen-mumbai' );
		$description = __( 'Explore our globally accredited Undergraduate and Postgraduate UK degrees delivered at the University of Aberdeen Mumbai campus.', 'aberdeen-mumbai' );
		$doc_title   = __( 'Programmes', 'aberdeen-mumbai' ) . ' — ' . get_bloginfo( 'name' );
	} else {
		$term = get_term_by( 'slug', $type, 'program-type' );
		if ( $term instanceof WP_Term ) {
			$ids = aberdeen_get_cached_program_ids( $term->slug );
			$total_count = count( $ids );
			if ( ! empty( $ids ) ) {
				$groups_html .= aberdeen_render_program_group_html( $term, $ids, 'h2', 'h3' );
			}
			/* translators: %s: Program type name */
			$heading     = sprintf( __( '%s Programmes', 'aberdeen-mumbai' ), $term->name );
			$description = $term->description ? $term->description : __( 'Explore accredited British degrees in Mumbai.', 'aberdeen-mumbai' );
			$doc_title   = $heading . ' — ' . get_bloginfo( 'name' );
		} else {
			$heading     = __( 'Programmes', 'aberdeen-mumbai' );
			$description = '';
			$doc_title   = __( 'Programmes', 'aberdeen-mumbai' ) . ' — ' . get_bloginfo( 'name' );
		}
	}

	return new WP_REST_Response(
		array(
			'activeType'  => $type,
			'totalCount'  => $total_count,
			'heading'     => $heading,
			'description' => $description,
			'docTitle'    => $doc_title,
			'html'        => $groups_html,
		),
		200
	);
}

/**
 * Render a program-type group heading + responsive card grid to an HTML string.
 *
 * @param WP_Term $term        Program type term.
 * @param int[]   $program_ids Program post IDs in this group.
 * @param string  $group_tag   Heading tag for group title.
 * @param string  $card_tag    Heading tag for card titles.
 * @return string
 */
function aberdeen_render_program_group_html( WP_Term $term, array $program_ids, $group_tag = 'h2', $card_tag = 'h3' ) {
	if ( empty( $program_ids ) ) {
		return '';
	}

	$term_link = get_term_link( $term );
	$group_tag = in_array( $group_tag, array( 'h2', 'h3' ), true ) ? $group_tag : 'h2';

	ob_start();
	?>
	<section class="program-group" aria-labelledby="group-<?php echo esc_attr( $term->slug ); ?>">
		<div class="program-group__header">
			<div>
				<<?php echo esc_html( $group_tag ); ?> class="program-group__title" id="group-<?php echo esc_attr( $term->slug ); ?>">
					<?php echo esc_html( $term->name ); ?> <?php esc_html_e( 'Programmes', 'aberdeen-mumbai' ); ?>
				</<?php echo esc_html( $group_tag ); ?>>
				<span class="heading-gold-line heading-gold-line--left"></span>
				<?php if ( ! empty( $term->description ) ) : ?>
					<p class="program-group__desc"><?php echo esc_html( $term->description ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! is_wp_error( $term_link ) ) : ?>
				<a
					href="<?php echo esc_url( $term_link ); ?>"
					class="program-group__archive-link"
					<?php echo program_track_attr( 'link', 'view-all-' . $term->slug, 'programme-listing', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php
					/* translators: %s: Program type name */
					printf( esc_html__( 'View %s only', 'aberdeen-mumbai' ), esc_html( $term->name ) );
					?>
					<span aria-hidden="true">&rarr;</span>
				</a>
			<?php endif; ?>
		</div>
		<?php
		aberdeen_render_program_grid(
			$program_ids,
			array(
				'section'     => 'programme-listing',
				'heading_tag' => $card_tag,
			)
		);
		?>
	</section>
	<?php
	return (string) ob_get_clean();
}
