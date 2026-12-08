<?php
/**
 * 404 Not Found Template.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$programmes_url = get_post_type_archive_link( 'program' );
if ( ! $programmes_url ) {
	$programmes_url = home_url( '/programmes/' );
}
?>
<main id="main-content" class="section section--light">
	<div class="container text-center">
		<h1 class="section-title"><?php esc_html_e( 'Page Not Found', 'aberdeen-mumbai' ); ?></h1>
		<span class="heading-gold-line"></span>
		<p class="section-subtitle" style="margin-bottom: 28px;">
			<?php esc_html_e( 'The page you requested could not be found. Explore our academic programmes or return to the homepage.', 'aberdeen-mumbai' ); ?>
		</p>
		<div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--gold btn--pill"><?php esc_html_e( 'Back to Home', 'aberdeen-mumbai' ); ?></a>
			<a href="<?php echo esc_url( $programmes_url ); ?>" class="btn btn--pill" style="border:1.5px solid #0B1E2D; color:#0B1E2D;"><?php esc_html_e( 'Browse Programmes', 'aberdeen-mumbai' ); ?></a>
		</div>
	</div>
</main>
<?php
get_footer();
