<?php
/**
 * Context-aware tracked Breadcrumbs component.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$trail = array(
	array(
		'label' => __( 'Home', 'aberdeen-mumbai' ),
		'url'   => home_url( '/' ),
		'slug'  => 'breadcrumb-home',
	),
);

$programmes_archive_url = get_post_type_archive_link( 'program' );
if ( ! $programmes_archive_url ) {
	$programmes_archive_url = home_url( '/programmes/' );
}

if ( is_post_type_archive( 'program' ) ) {
	$trail[] = array(
		'label' => __( 'Programmes', 'aberdeen-mumbai' ),
		'url'   => '',
		'slug'  => 'breadcrumb-programmes',
	);
} elseif ( is_tax( 'program-type' ) ) {
	$trail[] = array(
		'label' => __( 'Programmes', 'aberdeen-mumbai' ),
		'url'   => $programmes_archive_url,
		'slug'  => 'breadcrumb-programmes',
	);
	$term = get_queried_object();
	if ( $term instanceof WP_Term ) {
		$trail[] = array(
			'label' => $term->name,
			'url'   => '',
			'slug'  => 'breadcrumb-' . $term->slug,
		);
	}
} elseif ( is_singular( 'program' ) ) {
	$trail[] = array(
		'label' => __( 'Programmes', 'aberdeen-mumbai' ),
		'url'   => $programmes_archive_url,
		'slug'  => 'breadcrumb-programmes',
	);
	$terms = get_the_terms( get_the_ID(), 'program-type' );
	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$term      = $terms[0];
		$term_link = get_term_link( $term );
		$trail[]   = array(
			'label' => $term->name,
			'url'   => ! is_wp_error( $term_link ) ? $term_link : '',
			'slug'  => 'breadcrumb-' . $term->slug,
		);
	}
	$trail[] = array(
		'label' => get_the_title(),
		'url'   => '',
		'slug'  => 'breadcrumb-current',
	);
}
?>
<nav class="site-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aberdeen-mumbai' ); ?>">
	<div class="container">
		<ol class="breadcrumbs__list">
			<?php foreach ( $trail as $index => $crumb ) : ?>
				<?php $is_last = ( $index === count( $trail ) - 1 ); ?>
				<li class="breadcrumbs__item">
					<?php if ( ! $is_last && ! empty( $crumb['url'] ) ) : ?>
						<a
							href="<?php echo esc_url( $crumb['url'] ); ?>"
							class="breadcrumbs__link"
							<?php echo program_track_attr( 'link', $crumb['slug'], 'breadcrumbs', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php echo esc_html( $crumb['label'] ); ?>
						</a>
					<?php else : ?>
						<span class="breadcrumbs__current" aria-current="page">
							<?php echo esc_html( $crumb['label'] ); ?>
						</span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</nav>
