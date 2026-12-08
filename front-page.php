<?php
/**
 * Dynamic Home Page template driven by WP Admin -> Home Content (`aberdeen_home_content`).
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$home = aberdeen_get_home_content();

$ug_link = get_term_link( 'undergraduate', 'program-type' );
if ( is_wp_error( $ug_link ) ) {
	$ug_link = home_url( '/programmes/undergraduate/' );
}

$pg_link = get_term_link( 'postgraduate', 'program-type' );
if ( is_wp_error( $pg_link ) ) {
	$pg_link = home_url( '/programmes/postgraduate/' );
}

$programmes_url = get_post_type_archive_link( 'program' );
if ( ! $programmes_url ) {
	$programmes_url = home_url( '/programmes/' );
}

$hero_slides = ! empty( $home['hero_slides'] ) && is_array( $home['hero_slides'] ) ? $home['hero_slides'] : array();
$stat_cards  = ! empty( $home['stat_cards'] ) && is_array( $home['stat_cards'] ) ? $home['stat_cards'] : array();
?>
<main id="main-content">
	<section class="hero" id="home" aria-label="<?php esc_attr_e( 'Featured University Showcase', 'aberdeen-mumbai' ); ?>">
		<div class="hero-slider" id="hero-slider">
			<?php foreach ( $hero_slides as $index => $slide ) : ?>
				<?php
				$slide_img = aberdeen_resolve_home_image_url(
					isset( $slide['image_id'] ) ? $slide['image_id'] : 0,
					isset( $slide['image_url'] ) ? $slide['image_url'] : 'hero-mumbai.png',
					'full'
				);
				$slide_alt = ! empty( $slide['image_alt'] ) ? $slide['image_alt'] : ( isset( $slide['headline'] ) ? $slide['headline'] : '' );
				$heading_tag = 0 === $index ? 'h1' : 'h2';
				?>
				<div class="hero-slide<?php echo 0 === $index ? ' hero-slide--active' : ''; ?>" data-slide="<?php echo esc_attr( (string) $index ); ?>">
					<div class="hero-slide__skyline">
						<img
							src="<?php echo esc_url( $slide_img ); ?>"
							alt="<?php echo esc_attr( $slide_alt ); ?>"
							class="hero-slide__skyline-img"
							<?php echo 0 === $index ? 'fetchpriority="high"' : ''; ?>
						>
						<div class="hero-slide__gradient"></div>
					</div>
					<div class="container hero-slide__content">
						<<?php echo esc_html( $heading_tag ); ?> class="hero__headline">
							<?php echo esc_html( isset( $slide['headline'] ) ? $slide['headline'] : '' ); ?>
						</<?php echo esc_html( $heading_tag ); ?>>
						<p class="hero__subhead">
							<?php echo esc_html( isset( $slide['subhead'] ) ? $slide['subhead'] : '' ); ?> &rarr;
						</p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( count( $hero_slides ) > 1 ) : ?>
			<button class="hero-arrow hero-arrow--prev" id="hero-prev" type="button" aria-label="<?php esc_attr_e( 'Previous slide', 'aberdeen-mumbai' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M15 18l-6-6 6-6" />
				</svg>
			</button>
			<button class="hero-arrow hero-arrow--next" id="hero-next" type="button" aria-label="<?php esc_attr_e( 'Next slide', 'aberdeen-mumbai' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M9 18l6-6-6-6" />
				</svg>
			</button>

			<div class="hero-dots" id="hero-dots" role="tablist" aria-label="<?php esc_attr_e( 'Hero slide selection', 'aberdeen-mumbai' ); ?>">
				<?php foreach ( $hero_slides as $index => $slide ) : ?>
					<button
						class="hero-dot<?php echo 0 === $index ? ' hero-dot--active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						aria-label="<?php echo esc_attr( sprintf( __( 'Go to Slide %d', 'aberdeen-mumbai' ), $index + 1 ) ); ?>"
						data-index="<?php echo esc_attr( (string) $index ); ?>"
					></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $stat_cards ) ) : ?>
			<div class="hero-stats-wrapper">
				<div class="container">
					<div class="hero-stats-grid">
						<?php foreach ( $stat_cards as $stat ) : ?>
							<?php
							$stat_img = aberdeen_resolve_home_image_url(
								isset( $stat['image_id'] ) ? $stat['image_id'] : 0,
								isset( $stat['image_url'] ) ? $stat['image_url'] : 'stat-tower.png',
								'medium_large'
							);
							$stat_alt = ! empty( $stat['image_alt'] ) ? $stat['image_alt'] : ( isset( $stat['title'] ) ? $stat['title'] : '' );
							?>
							<article class="stat-card">
								<div class="stat-card__media">
									<img class="stat-card__img" src="<?php echo esc_url( $stat_img ); ?>" alt="<?php echo esc_attr( $stat_alt ); ?>" width="380" height="200" loading="lazy">
								</div>
								<div class="stat-card__body">
									<h3 class="stat-card__title"><?php echo esc_html( isset( $stat['title'] ) ? $stat['title'] : '' ); ?></h3>
									<span class="gold-underline"></span>
									<p class="stat-card__text"><?php echo esc_html( isset( $stat['text'] ) ? $stat['text'] : '' ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</section>

	<?php $why = $home['why_aberdeen']; ?>
	<section class="section section--light" id="why-aberdeen" aria-labelledby="why-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="why-heading"><?php echo esc_html( $why['heading'] ); ?></h2>
				<span class="heading-gold-line underline-block"></span>
				<p class="section-subtitle"><?php echo esc_html( $why['subtitle'] ); ?></p>
			</header>

			<div class="cards-grid cards-grid--3col">
				<?php foreach ( $why['cards'] as $card ) : ?>
					<?php
					$card_img = aberdeen_resolve_home_image_url(
						isset( $card['image_id'] ) ? $card['image_id'] : 0,
						isset( $card['image_url'] ) ? $card['image_url'] : 'why-choose.png',
						'medium_large'
					);
					$card_alt = ! empty( $card['image_alt'] ) ? $card['image_alt'] : ( isset( $card['title'] ) ? $card['title'] : '' );
					?>
					<article class="cream-card">
						<div class="cream-card__media">
							<img class="cream-card__img" src="<?php echo esc_url( $card_img ); ?>" alt="<?php echo esc_attr( $card_alt ); ?>" width="584" height="311" loading="lazy">
						</div>
						<div class="cream-card__body">
							<h3 class="cream-card__title"><?php echo esc_html( isset( $card['title'] ) ? $card['title'] : '' ); ?></h3>
							<span class="gold-underline"></span>
							<p class="cream-card__text"><?php echo esc_html( isset( $card['text'] ) ? $card['text'] : '' ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php
	$discover     = $home['discover'];
	$discover_img = aberdeen_resolve_home_image_url( $discover['image_id'], $discover['image_url'], 'large' );
	?>
	<section class="section section--white" id="discover-mumbai" aria-labelledby="discover-heading">
		<div class="container text-center">
			<header class="section-heading text-center">
				<h2 class="section-title" id="discover-heading"><?php echo esc_html( $discover['heading'] ); ?></h2>
				<span class="heading-gold-line"></span>
				<p class="discover-lead"><?php echo esc_html( $discover['description'] ); ?></p>
			</header>

			<div class="video-banner">
				<img class="video-banner__img" src="<?php echo esc_url( $discover_img ); ?>" alt="<?php echo esc_attr( $discover['image_alt'] ); ?>" width="980" height="326" loading="lazy">
			</div>
		</div>
	</section>

	<?php
	$progs  = $home['programmes'];
	$ug_img = aberdeen_resolve_home_image_url( $progs['ug_image_id'], $progs['ug_image_url'], 'large' );
	$pg_img = aberdeen_resolve_home_image_url( $progs['pg_image_id'], $progs['pg_image_url'], 'large' );
	?>
	<section class="section section--navy" id="programmes" aria-labelledby="programmes-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title text-gold" id="programmes-heading"><?php echo esc_html( $progs['heading'] ); ?></h2>
				<span class="heading-gold-line underline-block"></span>
			</header>

			<div class="cards-grid cards-grid--2col">
				<article class="programme-card">
					<div class="programme-card__media">
						<img class="programme-card__img" src="<?php echo esc_url( $ug_img ); ?>" alt="<?php echo esc_attr( $progs['ug_image_alt'] ); ?>" width="616" height="343" loading="lazy">
					</div>
					<div class="programme-card__body">
						<h3 class="programme-card__title"><?php echo esc_html( $progs['ug_title'] ); ?></h3>
						<span class="gold-underline underline-block"></span>
						<p class="programme-card__desc"><?php echo esc_html( $progs['ug_desc'] ); ?></p>
						<div class="programme-card__footer">
							<a
								href="<?php echo esc_url( $ug_link ); ?>"
								class="programme-card__link"
								<?php echo program_track_attr( 'link', 'home-see-undergraduate', 'home-programmes', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php echo esc_html( $progs['ug_cta_label'] ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>

				<article class="programme-card">
					<div class="programme-card__media">
						<img class="programme-card__img" src="<?php echo esc_url( $pg_img ); ?>" alt="<?php echo esc_attr( $progs['pg_image_alt'] ); ?>" width="584" height="311" loading="lazy">
					</div>
					<div class="programme-card__body">
						<h3 class="programme-card__title"><?php echo esc_html( $progs['pg_title'] ); ?></h3>
						<span class="gold-underline underline-block"></span>
						<p class="programme-card__desc"><?php echo esc_html( $progs['pg_desc'] ); ?></p>
						<div class="programme-card__footer">
							<a
								href="<?php echo esc_url( $pg_link ); ?>"
								class="programme-card__link"
								<?php echo program_track_attr( 'link', 'home-see-postgraduate', 'home-programmes', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php echo esc_html( $progs['pg_cta_label'] ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<?php
	$careers     = $home['careers'];
	$careers_img = aberdeen_resolve_home_image_url( $careers['image_id'], $careers['image_url'], 'large' );
	?>
	<section class="section section--light" id="careers" aria-labelledby="careers-heading">
		<div class="container">
			<div class="split-layout__desktop-header">
				<h2 class="split-title" id="careers-heading"><?php echo esc_html( $careers['heading'] ); ?></h2>
				<span class="heading-gold-line heading-gold-line--left"></span>
			</div>

			<div class="split-layout split-layout--careers">
				<div class="split-layout__mobile-header">
					<h2 class="split-title"><?php echo esc_html( $careers['heading'] ); ?></h2>
					<span class="heading-gold-line heading-gold-line--left"></span>
				</div>

				<div class="split-layout__media">
					<img class="split-img" src="<?php echo esc_url( $careers_img ); ?>" alt="<?php echo esc_attr( $careers['image_alt'] ); ?>" width="687" height="385" loading="lazy">
				</div>

				<div class="split-layout__content">
					<div class="split-text">
						<?php if ( '' !== $careers['paragraph_1'] ) : ?>
							<p><?php echo esc_html( $careers['paragraph_1'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $careers['paragraph_2'] ) : ?>
							<p><?php echo esc_html( $careers['paragraph_2'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="split-action">
						<a
							href="<?php echo esc_url( $programmes_url ); ?>"
							class="btn btn--gold btn--pill"
							<?php echo program_track_attr( 'link', 'home-careers-explore', 'home-careers', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php echo esc_html( $careers['cta_label'] ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	$mid_cta     = $home['mid_cta'];
	$mid_cta_img = aberdeen_resolve_home_image_url( $mid_cta['image_id'], $mid_cta['image_url'], 'medium_large' );
	?>
	<section class="cta-section">
		<div class="container">
			<div class="cta-card">
				<div class="cta-card__media-wrap">
					<img class="cta-card__img" src="<?php echo esc_url( $mid_cta_img ); ?>" alt="<?php echo esc_attr( $mid_cta['image_alt'] ); ?>" width="331" height="232" loading="lazy">
				</div>
				<div class="cta-card__content">
					<h2 class="cta-card__title"><?php echo esc_html( $mid_cta['heading'] ); ?></h2>
					<span class="cta-card__teal-line"></span>
					<p class="cta-card__text"><?php echo esc_html( $mid_cta['text'] ); ?></p>
					<div class="cta-card__action">
						<button
							type="button"
							class="btn btn--gold btn--pill open-apply-modal"
							<?php echo program_track_attr( 'button', 'home-ready-enquire-now', 'home-cta', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php echo esc_html( $mid_cta['button_label'] ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php $life = $home['student_life']; ?>
	<section class="section section--white" id="student-life" aria-labelledby="life-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="life-heading"><?php echo esc_html( $life['heading'] ); ?></h2>
				<span class="heading-gold-line"></span>
				<p class="section-subtitle"><?php echo esc_html( $life['subtitle'] ); ?></p>
			</header>

			<div class="cards-grid cards-grid--2col">
				<?php foreach ( $life['cards'] as $item ) : ?>
					<?php
					$life_img = aberdeen_resolve_home_image_url(
						isset( $item['image_id'] ) ? $item['image_id'] : 0,
						isset( $item['image_url'] ) ? $item['image_url'] : 'stat-tower.png',
						'medium_large'
					);
					$life_alt = ! empty( $item['image_alt'] ) ? $item['image_alt'] : ( isset( $item['title'] ) ? $item['title'] : '' );
					?>
					<article class="navy-card">
						<div class="navy-card__media">
							<img class="navy-card__img" src="<?php echo esc_url( $life_img ); ?>" alt="<?php echo esc_attr( $life_alt ); ?>" width="584" height="311" loading="lazy">
						</div>
						<div class="navy-card__body">
							<h3 class="navy-card__title"><?php echo esc_html( isset( $item['title'] ) ? $item['title'] : '' ); ?></h3>
							<span class="gold-underline underline-block"></span>
							<p class="navy-card__text"><?php echo esc_html( isset( $item['text'] ) ? $item['text'] : '' ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="student-life-cta text-center">
				<a href="<?php echo esc_url( $programmes_url ); ?>" class="btn btn--gold btn--pill"><?php echo esc_html( $life['cta_label'] ); ?></a>
			</div>
		</div>
	</section>

	<?php
	$alumni     = $home['alumni'];
	$alumni_img = aberdeen_resolve_home_image_url( $alumni['image_id'], $alumni['image_url'], 'large' );
	?>
	<section class="section section--light" id="alumni" aria-labelledby="alumni-heading">
		<div class="container">
			<div class="split-layout__desktop-header">
				<h2 class="split-title" id="alumni-heading"><?php echo esc_html( $alumni['heading'] ); ?></h2>
				<span class="heading-gold-line heading-gold-line--left"></span>
			</div>
			<div class="split-layout split-layout--alumni">
				<div class="split-layout__mobile-header">
					<h2 class="split-title"><?php echo esc_html( $alumni['heading'] ); ?></h2>
					<span class="heading-gold-line heading-gold-line--left"></span>
				</div>

				<div class="split-layout__media">
					<img class="split-img" src="<?php echo esc_url( $alumni_img ); ?>" alt="<?php echo esc_attr( $alumni['image_alt'] ); ?>" width="687" height="385" loading="lazy">
				</div>

				<div class="split-layout__content">
					<div class="split-text">
						<?php if ( '' !== $alumni['paragraph_1'] ) : ?>
							<p><?php echo esc_html( $alumni['paragraph_1'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $alumni['paragraph_2'] ) : ?>
							<p><?php echo esc_html( $alumni['paragraph_2'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="split-action">
						<a href="<?php echo esc_url( $programmes_url ); ?>" class="btn btn--gold btn--pill"><?php echo esc_html( $alumni['cta_label'] ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	$news          = $home['news'];
	$featured_news = $news['featured'];
	$featured_img  = aberdeen_resolve_home_image_url( $featured_news['image_id'], $featured_news['image_url'], 'large' );
	?>
	<section class="section section--white" id="news" aria-labelledby="news-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="news-heading"><?php echo esc_html( $news['heading'] ); ?></h2>
				<span class="heading-gold-line"></span>
			</header>

			<div class="news-layout">
				<article class="featured-news-card">
					<div class="featured-news-card__media">
						<img class="featured-news-card__img" src="<?php echo esc_url( $featured_img ); ?>" alt="<?php echo esc_attr( $featured_news['image_alt'] ); ?>" width="584" height="311" loading="lazy">
					</div>
					<div class="featured-news-card__body">
						<h3 class="featured-news-card__title"><?php echo esc_html( $featured_news['title'] ); ?></h3>
						<span class="gold-underline"></span>
						<p class="featured-news-card__desc"><?php echo esc_html( $featured_news['description'] ); ?></p>
						<div class="featured-news-card__footer">
							<a href="<?php echo esc_url( $programmes_url ); ?>" class="featured-news-link">
								<?php echo esc_html( $featured_news['link_label'] ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>

				<div class="news-stack">
					<?php foreach ( $news['items'] as $news_item ) : ?>
						<?php
						$news_img = aberdeen_resolve_home_image_url(
							isset( $news_item['image_id'] ) ? $news_item['image_id'] : 0,
							isset( $news_item['image_url'] ) ? $news_item['image_url'] : 'news-1.png',
							'medium'
						);
						$news_alt = ! empty( $news_item['image_alt'] ) ? $news_item['image_alt'] : ( isset( $news_item['title'] ) ? $news_item['title'] : '' );
						?>
						<article class="news-card-row">
							<div class="news-card-row__media">
								<img class="news-card-row__thumb" src="<?php echo esc_url( $news_img ); ?>" alt="<?php echo esc_attr( $news_alt ); ?>" width="177" height="115" loading="lazy">
							</div>
							<div class="news-card-row__content">
								<h4 class="news-card-row__title"><a href="<?php echo esc_url( $programmes_url ); ?>"><?php echo esc_html( isset( $news_item['title'] ) ? $news_item['title'] : '' ); ?></a></h4>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<?php
	$bottom_cta     = $home['bottom_cta'];
	$bottom_cta_img = aberdeen_resolve_home_image_url( $bottom_cta['image_id'], $bottom_cta['image_url'], 'medium_large' );
	?>
	<section class="cta-section">
		<div class="container">
			<div class="cta-card">
				<div class="cta-card__media-wrap">
					<img class="cta-card__img" src="<?php echo esc_url( $bottom_cta_img ); ?>" alt="<?php echo esc_attr( $bottom_cta['image_alt'] ); ?>" width="331" height="232" loading="lazy">
				</div>
				<div class="cta-card__content">
					<h2 class="cta-card__title"><?php echo esc_html( $bottom_cta['heading'] ); ?></h2>
					<span class="cta-card__teal-line"></span>
					<p class="cta-card__text"><?php echo esc_html( $bottom_cta['text'] ); ?></p>
					<div class="cta-card__action">
						<button
							type="button"
							class="btn btn--gold btn--pill open-apply-modal"
							<?php echo program_track_attr( 'button', 'home-feeling-inspired-apply', 'home-cta-bottom', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php echo esc_html( $bottom_cta['button_label'] ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
