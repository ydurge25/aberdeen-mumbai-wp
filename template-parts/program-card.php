<?php
/**
 * Reusable Program Card Template Part.
 *
 * Strictly displays ONLY:
 * 1. Image
 * 2. Program name (title)
 * 3. Academic year (meta)
 * 4. Duration (meta)
 *
 * @package Aberdeen_Mumbai
 * @var array $args Template arguments ('post_id', 'section', 'heading_tag').
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id     = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$section     = isset( $args['section'] ) ? sanitize_text_field( (string) $args['section'] ) : 'programme-listing';
$heading_tag = isset( $args['heading_tag'] ) && in_array( $args['heading_tag'], array( 'h2', 'h3', 'h4' ), true )
	? $args['heading_tag']
	: 'h3';

if ( ! $post_id || 'program' !== get_post_type( $post_id ) ) {
	return;
}

$title        = get_the_title( $post_id );
$permalink    = get_permalink( $post_id );
$meta         = aberdeen_get_program_meta( $post_id );
$academic_yr  = '' !== $meta['academic_year'] ? $meta['academic_year'] : __( '2025-26', 'aberdeen-mumbai' );
$duration     = '' !== $meta['duration'] ? $meta['duration'] : __( 'Full-time', 'aberdeen-mumbai' );
$thumbnail_id = get_post_thumbnail_id( $post_id );
$image_url    = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'medium_large' ) : '';
$image_alt    = $thumbnail_id ? get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ) : '';

if ( ! $image_url ) {
	$image_url = get_template_directory_uri() . '/assets/images/programme-ug.png';
}
if ( ! $image_alt ) {
	$image_alt = $title;
}

$card_slug = sanitize_title( $title );
?>
<article class="program-card">
	<a
		href="<?php echo esc_url( $permalink ); ?>"
		class="program-card__link"
		<?php echo program_track_attr( 'link', $card_slug, $section, 'componentCard' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	>
		<div class="program-card__media">
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $image_alt ); ?>"
				class="program-card__img"
				loading="lazy"
			/>
		</div>
		<div class="program-card__body">
			<<?php echo esc_html( $heading_tag ); ?> class="program-card__title">
				<?php echo esc_html( $title ); ?>
			</<?php echo esc_html( $heading_tag ); ?>>

			<dl class="program-card__meta">
				<div class="program-card__meta-item">
					<dt class="program-card__meta-label"><?php esc_html_e( 'Academic Year', 'aberdeen-mumbai' ); ?></dt>
					<dd class="program-card__meta-value"><?php echo esc_html( $academic_yr ); ?></dd>
				</div>
				<div class="program-card__meta-item">
					<dt class="program-card__meta-label"><?php esc_html_e( 'Duration', 'aberdeen-mumbai' ); ?></dt>
					<dd class="program-card__meta-value"><?php echo esc_html( $duration ); ?></dd>
				</div>
			</dl>
		</div>
	</a>
</article>
