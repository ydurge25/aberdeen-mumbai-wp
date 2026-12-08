<?php
/**
 * Single Program Detail Page Template (/programmes/{program-slug}).
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$program_id   = get_the_ID();
	$meta         = aberdeen_get_program_meta( $program_id );
	$academic_yr  = '' !== $meta['academic_year'] ? $meta['academic_year'] : __( '2025-26', 'aberdeen-mumbai' );
	$duration     = '' !== $meta['duration'] ? $meta['duration'] : __( 'Full-time', 'aberdeen-mumbai' );
	$sections     = $meta['content_sections'];
	$terms        = get_the_terms( $program_id, 'program-type' );
	$primary_term = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0] : null;
	$term_link    = ( $primary_term instanceof WP_Term ) ? get_term_link( $primary_term ) : '';
	$archive_url  = get_post_type_archive_link( 'program' );
	if ( ! $archive_url ) {
		$archive_url = home_url( '/programmes/' );
	}

	$thumb_id  = get_post_thumbnail_id( $program_id );
	$image_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : get_template_directory_uri() . '/assets/images/programme-ug.png';
	$image_alt = $thumb_id ? get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) : get_the_title();
	if ( ! $image_alt ) {
		$image_alt = get_the_title();
	}

	// Query related programmes in the same program-type term (excluding current).
	$related_ids = array();
	if ( $primary_term instanceof WP_Term ) {
		$cached_ids  = aberdeen_get_cached_program_ids( $primary_term->slug );
		$related_ids = array_slice(
			array_values(
				array_filter(
					$cached_ids,
					function ( $id ) use ( $program_id ) {
						return absint( $id ) !== absint( $program_id );
					}
				)
			),
			0,
			3
		);
	}

	aberdeen_breadcrumbs();
	?>
	<main id="main-content">
		<section class="program-detail-hero">
			<div class="container">
				<a
					href="<?php echo esc_url( $archive_url ); ?>"
					class="program-detail-hero__back"
					<?php echo program_track_attr( 'link', 'back-to-programmes', 'programme-overview', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<span aria-hidden="true">&larr;</span> <?php esc_html_e( 'Back to programmes', 'aberdeen-mumbai' ); ?>
				</a>

				<div class="program-detail-hero__grid">
					<div>
						<?php if ( $primary_term instanceof WP_Term && ! is_wp_error( $term_link ) ) : ?>
							<a
								href="<?php echo esc_url( $term_link ); ?>"
								class="program-detail-hero__type"
								<?php echo program_track_attr( 'link', 'program-type-' . $primary_term->slug, 'programme-overview', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php echo esc_html( $primary_term->name ); ?>
							</a>
						<?php endif; ?>

						<h1 class="program-detail-hero__title"><?php the_title(); ?></h1>

						<div class="program-detail-facts">
							<div class="program-detail-fact">
								<span class="program-detail-fact__label"><?php esc_html_e( 'Academic Year', 'aberdeen-mumbai' ); ?></span>
								<span class="program-detail-fact__value"><?php echo esc_html( $academic_yr ); ?></span>
							</div>
							<div class="program-detail-fact">
								<span class="program-detail-fact__label"><?php esc_html_e( 'Duration', 'aberdeen-mumbai' ); ?></span>
								<span class="program-detail-fact__value"><?php echo esc_html( $duration ); ?></span>
							</div>
						</div>

						<div class="program-detail-actions">
							<a
								href="<?php echo esc_url( home_url( '/#programmes' ) ); ?>"
								class="btn btn--gold btn--pill"
								<?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'Apply now', 'aberdeen-mumbai' ); ?>
							</a>

							<button
								type="button"
								class="btn btn--outline-light btn--pill open-apply-modal"
								data-program-level="<?php echo esc_attr( $primary_term instanceof WP_Term ? $primary_term->slug : '' ); ?>"
								data-program-slug="<?php echo esc_attr( get_post_field( 'post_name', $program_id ) ); ?>"
								<?php echo program_track_attr( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'Enquire now', 'aberdeen-mumbai' ); ?>
							</button>
						</div>
					</div>

					<div class="program-detail-hero__media">
						<img
							src="<?php echo esc_url( $image_url ); ?>"
							alt="<?php echo esc_attr( $image_alt ); ?>"
							class="program-detail-hero__img"
							fetchpriority="high"
						/>
					</div>
				</div>
			</div>
		</section>

		<section class="section section--white" aria-labelledby="overview-heading">
			<div class="container">
				<h2 class="section-title" id="overview-heading"><?php esc_html_e( 'Programme Overview', 'aberdeen-mumbai' ); ?></h2>
				<span class="heading-gold-line heading-gold-line--left"></span>

				<div class="program-overview-body">
					<?php the_content(); ?>
				</div>
			</div>
		</section>

		<?php if ( ! empty( $sections ) ) : ?>
			<section class="section section--light" aria-labelledby="curriculum-sections-heading">
				<div class="container">
					<h2 class="section-title" id="curriculum-sections-heading"><?php esc_html_e( 'Programme Details & Curriculum', 'aberdeen-mumbai' ); ?></h2>
					<span class="heading-gold-line heading-gold-line--left"></span>

					<div class="program-sections-list">
						<?php foreach ( $sections as $section ) : ?>
							<?php
							$sec_title = isset( $section['title'] ) ? $section['title'] : '';
							$sec_desc  = isset( $section['description'] ) ? $section['description'] : '';
							$sec_img   = isset( $section['image_url'] ) ? $section['image_url'] : '';
							$sec_id    = isset( $section['image_id'] ) ? absint( $section['image_id'] ) : 0;
							$sec_alt   = $sec_id ? get_post_meta( $sec_id, '_wp_attachment_image_alt', true ) : '';
							if ( ! $sec_alt ) {
								$sec_alt = $sec_title ? $sec_title : get_the_title();
							}
							?>
							<article class="program-section-block<?php echo $sec_img ? ' program-section-block--with-image' : ''; ?>">
								<div>
									<?php if ( '' !== $sec_title ) : ?>
										<h3 class="program-section-block__title"><?php echo esc_html( $sec_title ); ?></h3>
										<span class="gold-underline"></span>
									<?php endif; ?>
									<?php if ( '' !== $sec_desc ) : ?>
										<div class="program-section-block__desc">
											<?php echo wpautop( esc_html( $sec_desc ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</div>
									<?php endif; ?>
								</div>

								<?php if ( '' !== $sec_img ) : ?>
									<div class="program-section-block__media">
										<img
											src="<?php echo esc_url( $sec_img ); ?>"
											alt="<?php echo esc_attr( $sec_alt ); ?>"
											class="program-section-block__img"
											loading="lazy"
										/>
									</div>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>

					<div class="program-bottom-nav">
						<a
							href="<?php echo esc_url( $archive_url ); ?>"
							class="program-group__archive-link"
							<?php echo program_track_attr( 'link', 'back-to-programmes-footer', 'programme-details', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<span aria-hidden="true">&larr;</span> <?php esc_html_e( 'Back to programmes', 'aberdeen-mumbai' ); ?>
						</a>

						<div class="program-detail-actions">
							<button
								type="button"
								class="btn btn--gold btn--pill open-apply-modal"
								data-program-level="<?php echo esc_attr( $primary_term instanceof WP_Term ? $primary_term->slug : '' ); ?>"
								data-program-slug="<?php echo esc_attr( get_post_field( 'post_name', $program_id ) ); ?>"
								<?php echo program_track_attr( 'button', 'open-enquiry-form-footer', 'programme-details', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'Enquire now', 'aberdeen-mumbai' ); ?>
							</button>
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $related_ids ) ) : ?>
			<section class="section section--white" aria-labelledby="related-programmes-heading">
				<div class="container">
					<header class="section-heading">
						<h2 class="section-title" id="related-programmes-heading"><?php esc_html_e( 'Related Programmes', 'aberdeen-mumbai' ); ?></h2>
						<span class="heading-gold-line heading-gold-line--left"></span>
					</header>
					<?php
					aberdeen_render_program_grid(
						$related_ids,
						array(
							'section'     => 'related-programmes',
							'heading_tag' => 'h3',
						)
					);
					?>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
	aberdeen_render_program_schema_json_ld( $program_id );
endwhile;

get_footer();
