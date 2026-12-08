<?php
/**
 * Global site header template.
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
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#06213F">
	<link rel="icon" type="image/png" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="header">
	<div class="container header__inner">
		<div class="header__top-row">
			<a
				href="<?php echo esc_url( home_url( '/' ) ); ?>"
				class="brand"
				aria-label="<?php esc_attr_e( 'University of Aberdeen Mumbai Homepage', 'aberdeen-mumbai' ); ?>"
				<?php echo program_track_attr( 'link', 'header-logo', 'site-header', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
				<img
					src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>"
					alt="<?php esc_attr_e( 'University of Aberdeen Mumbai Logo', 'aberdeen-mumbai' ); ?>"
					class="brand__logo-img"
					width="180"
					height="42"
					loading="eager"
					fetchpriority="high"
				>
			</a>

			<nav class="nav" id="main-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'aberdeen-mumbai' ); ?>">
				<ul class="nav__list">
					<li class="nav__item">
						<a
							href="<?php echo esc_url( $programmes_url ); ?>"
							class="nav__link"
							<?php echo program_track_attr( 'link', 'nav-study-programmes', 'site-header', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Study', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
					<li class="nav__item">
						<a
							href="<?php echo esc_url( home_url( '/#programmes' ) ); ?>"
							class="nav__link"
							<?php echo program_track_attr( 'link', 'nav-admission', 'site-header', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Admission', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
					<li class="nav__item">
						<a
							href="<?php echo esc_url( home_url( '/#why-aberdeen' ) ); ?>"
							class="nav__link"
							<?php echo program_track_attr( 'link', 'nav-about-us', 'site-header', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'About Us', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
					<li class="nav__item">
						<a
							href="<?php echo esc_url( home_url( '/#alumni' ) ); ?>"
							class="nav__link"
							<?php echo program_track_attr( 'link', 'nav-alumni', 'site-header', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Alumni', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
					<li class="nav__item">
						<a
							href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"
							class="nav__link"
							<?php echo program_track_attr( 'link', 'nav-contact-us', 'site-header', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Contact Us', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
					<li class="nav__item nav__item--mobile">
						<button
							class="btn btn--gold btn--pill nav__mobile-cta open-apply-modal"
							id="mobile-drawer-apply-btn"
							type="button"
							<?php echo program_track_attr( 'button', 'mobile-apply-now', 'site-header', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Apply Now', 'aberdeen-mumbai' ); ?>
						</button>
					</li>
				</ul>
			</nav>

			<div class="header__action-area">
				<button
					class="btn btn--gold btn--pill header__cta open-apply-modal"
					id="header-apply-btn"
					type="button"
					<?php echo program_track_attr( 'button', 'header-apply-now', 'site-header', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php esc_html_e( 'Apply Now', 'aberdeen-mumbai' ); ?>
				</button>

				<button
					class="menu-toggle"
					type="button"
					aria-expanded="false"
					aria-controls="main-nav"
					aria-label="<?php esc_attr_e( 'Toggle navigation', 'aberdeen-mumbai' ); ?>"
				>
					<span></span><span></span><span></span>
				</button>
			</div>
		</div>

		<div class="header__sub-bar">
			<div class="header__sub-line"></div>
			<a
				href="https://www.abdn.ac.uk"
				target="_blank"
				rel="noopener noreferrer"
				class="header__sublink"
				title="<?php esc_attr_e( 'Visit University of Aberdeen UK Campus', 'aberdeen-mumbai' ); ?>"
				<?php echo program_track_attr( 'link', 'aberdeen-uk-campus', 'site-header', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
				<?php esc_html_e( 'University of Aberdeen UK', 'aberdeen-mumbai' ); ?>
			</a>
		</div>
	</div>
</header>
