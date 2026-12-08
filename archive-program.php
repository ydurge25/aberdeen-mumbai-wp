<?php
/**
 * Programmes Archive & Program Type Term Archive Template.
 *
 * Powers /programmes, /programmes/undergraduate, and /programmes/postgraduate
 * with WordPress Interactivity API filtering, REST API fetching, history.pushState,
 * loading/empty states, and full non-JS link fallbacks.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$queried_term = is_tax( 'program-type' ) ? get_queried_object() : null;
$current_type = ( $queried_term instanceof WP_Term ) ? $queried_term->slug : 'all';

$terms       = aberdeen_get_ordered_program_types();
$valid_slugs = array();
foreach ( $terms as $term_item ) {
	$valid_slugs[] = $term_item->slug;
}

$archive_url = get_post_type_archive_link( 'program' );
if ( ! $archive_url ) {
	$archive_url = home_url( '/programmes/' );
}

$initial_html = '';
$total_count  = 0;

if ( 'all' === $current_type ) {
	foreach ( $terms as $term_item ) {
		$ids = aberdeen_get_cached_program_ids( $term_item->slug );
		if ( empty( $ids ) ) {
			continue;
		}
		$total_count  += count( $ids );
		$initial_html .= aberdeen_render_program_group_html( $term_item, $ids, 'h2', 'h3' );
	}
	$hero_heading     = __( 'All Programmes', 'aberdeen-mumbai' );
	$hero_description = __( 'Explore our globally accredited Undergraduate and Postgraduate UK degrees delivered at the University of Aberdeen Mumbai campus.', 'aberdeen-mumbai' );
} else {
	$ids          = aberdeen_get_cached_program_ids( $current_type );
	$total_count  = count( $ids );
	if ( $queried_term instanceof WP_Term && ! empty( $ids ) ) {
		$initial_html .= aberdeen_render_program_group_html( $queried_term, $ids, 'h2', 'h3' );
	}
	/* translators: %s: Program type name */
	$hero_heading     = ( $queried_term instanceof WP_Term ) ? sprintf( __( '%s Programmes', 'aberdeen-mumbai' ), $queried_term->name ) : __( 'Programmes', 'aberdeen-mumbai' );
	$hero_description = ( $queried_term instanceof WP_Term && ! empty( $queried_term->description ) )
		? $queried_term->description
		: __( 'Explore accredited British degrees in Mumbai.', 'aberdeen-mumbai' );
}

if ( function_exists( 'wp_interactivity_state' ) ) {
	wp_interactivity_state(
		'aberdeen/programmes',
		array(
			'activeType'    => $current_type,
			'isLoading'     => false,
			'isEmpty'       => ( 0 === $total_count ),
			'hasError'      => false,
			'errorMessage'  => '',
			'heading'       => $hero_heading,
			'description'   => $hero_description,
			'restBase'      => esc_url_raw( rest_url( 'programs/v1/list' ) ),
			'validSlugs'    => $valid_slugs,
			'pendingHtml'   => '',
			'renderVersion' => 0,
		)
	);
}

aberdeen_breadcrumbs();

ob_start();
?>
<main
	id="main-content"
	data-wp-interactive="aberdeen/programmes"
	data-wp-init="callbacks.init"
	data-wp-watch="callbacks.syncResults"
>
	<section class="programs-hero">
		<div class="container">
			<span class="programs-hero__eyebrow"><?php esc_html_e( 'University of Aberdeen Mumbai', 'aberdeen-mumbai' ); ?></span>
			<h1 class="programs-hero__title" data-wp-text="state.heading">
				<?php echo esc_html( $hero_heading ); ?>
			</h1>
			<p class="programs-hero__subtitle" data-wp-text="state.description">
				<?php echo esc_html( $hero_description ); ?>
			</p>
		</div>
	</section>

	<section class="section section--light" aria-label="<?php esc_attr_e( 'Programmes Catalogue', 'aberdeen-mumbai' ); ?>">
		<div class="container">
			<nav class="programs-filter-bar" aria-label="<?php esc_attr_e( 'Filter programmes by level', 'aberdeen-mumbai' ); ?>">
				<div class="programs-filter-bar__tabs">
					<a
						href="<?php echo esc_url( $archive_url ); ?>"
						class="filter-pill<?php echo 'all' === $current_type ? ' is-active' : ''; ?>"
						data-type="all"
						<?php echo function_exists( 'wp_interactivity_data_wp_context' ) ? wp_interactivity_data_wp_context( array( 'type' => 'all' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						data-wp-on--click="actions.selectType"
						data-wp-class--is-active="state.isFilterActive"
						data-wp-bind--aria-current="state.ariaCurrentValue"
						<?php echo 'all' === $current_type ? 'aria-current="page"' : ''; ?>
						<?php echo program_track_attr( 'link', 'filter-all', 'programme-filter-bar', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php esc_html_e( 'All', 'aberdeen-mumbai' ); ?>
					</a>

					<?php foreach ( $terms as $term_item ) : ?>
						<?php
						$term_url = get_term_link( $term_item );
						if ( is_wp_error( $term_url ) ) {
							continue;
						}
						$is_current = ( $term_item->slug === $current_type );
						?>
						<a
							href="<?php echo esc_url( $term_url ); ?>"
							class="filter-pill<?php echo $is_current ? ' is-active' : ''; ?>"
							data-type="<?php echo esc_attr( $term_item->slug ); ?>"
							<?php echo function_exists( 'wp_interactivity_data_wp_context' ) ? wp_interactivity_data_wp_context( array( 'type' => $term_item->slug ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							data-wp-on--click="actions.selectType"
							data-wp-class--is-active="state.isFilterActive"
							data-wp-bind--aria-current="state.ariaCurrentValue"
							<?php echo $is_current ? 'aria-current="page"' : ''; ?>
							<?php echo program_track_attr( 'link', 'filter-' . $term_item->slug, 'programme-filter-bar', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php echo esc_html( $term_item->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>

				<button
					type="button"
					class="btn btn--gold btn--pill open-apply-modal"
					<?php echo program_track_attr( 'button', 'archive-enquire-now', 'programme-filter-bar', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php esc_html_e( 'Enquire Now', 'aberdeen-mumbai' ); ?>
				</button>
			</nav>

			<div
				class="programs-status-box"
				role="status"
				aria-live="polite"
				data-wp-bind--hidden="!state.isLoading"
				hidden
			>
				<div class="programs-status-box__spinner" aria-hidden="true"></div>
				<p><?php esc_html_e( 'Loading programmes...', 'aberdeen-mumbai' ); ?></p>
			</div>

			<div
				class="programs-status-box"
				role="alert"
				data-wp-bind--hidden="!state.hasError"
				hidden
			>
				<p data-wp-text="state.errorMessage"></p>
			</div>

			<div
				class="programs-status-box"
				role="status"
				data-wp-bind--hidden="!state.isEmpty"
				<?php echo 0 === $total_count ? '' : 'hidden'; ?>
			>
				<p><?php esc_html_e( 'No programmes are currently available for this selection.', 'aberdeen-mumbai' ); ?></p>
			</div>

			<div
				id="programmes-results-container"
				data-wp-bind--hidden="!state.showResults"
				<?php echo 0 === $total_count ? 'hidden' : ''; ?>
			>
				<?php echo $initial_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>
</main>
<?php
$interactive_markup = ob_get_clean();

if ( function_exists( 'wp_interactivity_process_directives' ) ) {
	echo wp_interactivity_process_directives( $interactive_markup ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
} else {
	echo $interactive_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

get_footer();
