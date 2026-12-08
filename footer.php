<?php
/**
 * Global site footer template.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$programmes_url = get_post_type_archive_link( 'program' );
if ( ! $programmes_url ) {
	$programmes_url = home_url( '/programmes/' );
}
?>
<footer class="site-footer" id="contact">
	<div class="container footer__inner">
		<div class="footer-grid">
			<div class="footer-info">
				<div class="brand brand--footer">
					<img
						src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>"
						alt="<?php esc_attr_e( 'University of Aberdeen Mumbai Logo', 'aberdeen-mumbai' ); ?>"
						class="brand__logo-img brand__logo-img--footer"
						width="180"
						height="42"
						loading="lazy"
					>
				</div>
				<address class="footer-address">
					<p>The University of Aberdeen<br>India Location,<br>Mumbai</p>
					<p class="footer-tel">Tel: <a href="tel:+911212121212" class="text-gold">+91-1212121212</a></p>
				</address>
				<div class="footer-quick-links">
					<a href="<?php echo esc_url( $programmes_url ); ?>" class="text-gold" <?php echo program_track_attr( 'link', 'footer-programmes', 'site-footer', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php esc_html_e( 'Programmes', 'aberdeen-mumbai' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="text-gold" <?php echo program_track_attr( 'link', 'footer-contact', 'site-footer', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php esc_html_e( 'Contact Us', 'aberdeen-mumbai' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="text-gold" <?php echo program_track_attr( 'link', 'footer-policies', 'site-footer', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php esc_html_e( 'Student Policies', 'aberdeen-mumbai' ); ?></a>
				</div>
			</div>

			<div class="footer-connect">
				<h4 class="footer-connect__title"><?php esc_html_e( 'Connect With Us', 'aberdeen-mumbai' ); ?></h4>
				<div class="footer-social-icons">
					<a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="X (Twitter)" <?php echo program_track_attr( 'link', 'social-twitter', 'site-footer', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
						</svg>
					</a>
					<a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Instagram" <?php echo program_track_attr( 'link', 'social-instagram', 'site-footer', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
						</svg>
					</a>
					<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="LinkedIn" <?php echo program_track_attr( 'link', 'social-linkedin', 'site-footer', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.64 1.64 0 1 0 0-3.28 1.64 1.64 0 0 0 0 3.28m1.4 9.74v-8.37H5.06v8.37h2.8z" />
						</svg>
					</a>
				</div>
			</div>
		</div>

		<div class="footer__bottom">
			<div class="footer-legal-links">
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'aberdeen-mumbai' ); ?></a>
				<a href="#accessibility"><?php esc_html_e( 'Accessibility', 'aberdeen-mumbai' ); ?></a>
				<a href="#cookies"><?php esc_html_e( 'Cookies', 'aberdeen-mumbai' ); ?></a>
			</div>
			<p class="footer-copyright">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'University of Aberdeen', 'aberdeen-mumbai' ); ?></p>
		</div>
	</div>
</footer>

<?php get_template_part( 'template-parts/lead-modal' ); ?>
<?php wp_footer(); ?>
</body>
</html>
