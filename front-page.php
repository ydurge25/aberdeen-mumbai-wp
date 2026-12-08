<?php
/**
 * Home Page template (matches Figma / University_Website_WP desktop & responsive layout).
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$img_base = get_template_directory_uri() . '/assets/images/';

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
?>
<main id="main-content">
	<section class="hero" id="home" aria-label="<?php esc_attr_e( 'Featured University Showcase', 'aberdeen-mumbai' ); ?>">
		<div class="hero-slider" id="hero-slider">
			<div class="hero-slide hero-slide--active" data-slide="0">
				<div class="hero-slide__skyline">
					<img src="<?php echo esc_url( $img_base . 'hero-mumbai.png' ); ?>" alt="<?php esc_attr_e( 'Panoramic view of Mumbai city skyline and waterfront', 'aberdeen-mumbai' ); ?>" class="hero-slide__skyline-img" fetchpriority="high">
					<div class="hero-slide__gradient"></div>
				</div>
				<div class="container hero-slide__content">
					<h1 class="hero__headline"><?php esc_html_e( 'Join the University of Aberdeen in India', 'aberdeen-mumbai' ); ?></h1>
					<p class="hero__subhead">
						<?php esc_html_e( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world', 'aberdeen-mumbai' ); ?> &rarr;
					</p>
				</div>
			</div>

			<div class="hero-slide" data-slide="1">
				<div class="hero-slide__skyline">
					<img src="<?php echo esc_url( $img_base . 'hero-mumbai.png' ); ?>" alt="<?php esc_attr_e( 'University of Aberdeen Mumbai campus view', 'aberdeen-mumbai' ); ?>" class="hero-slide__skyline-img">
					<div class="hero-slide__gradient"></div>
				</div>
				<div class="container hero-slide__content">
					<h2 class="hero__headline"><?php esc_html_e( '500+ Years of Scottish Academic Distinction', 'aberdeen-mumbai' ); ?></h2>
					<p class="hero__subhead">
						<?php esc_html_e( 'Experience internationally accredited British degrees in Mumbai taught by globally renowned researchers and industry practitioners', 'aberdeen-mumbai' ); ?> &rarr;
					</p>
				</div>
			</div>

			<div class="hero-slide" data-slide="2">
				<div class="hero-slide__skyline">
					<img src="<?php echo esc_url( $img_base . 'hero-mumbai.png' ); ?>" alt="<?php esc_attr_e( 'Students in modern university learning environment', 'aberdeen-mumbai' ); ?>" class="hero-slide__skyline-img">
					<div class="hero-slide__gradient"></div>
				</div>
				<div class="container hero-slide__content">
					<h2 class="hero__headline"><?php esc_html_e( 'Empowering Future Innovators & Leaders', 'aberdeen-mumbai' ); ?></h2>
					<p class="hero__subhead">
						<?php esc_html_e( 'Access worldwide research partnerships, leadership incubators, and high-impact career pathways across 140 countries', 'aberdeen-mumbai' ); ?> &rarr;
					</p>
				</div>
			</div>
		</div>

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
			<button class="hero-dot hero-dot--active" role="tab" aria-selected="true" aria-label="Go to Slide 1" data-index="0"></button>
			<button class="hero-dot" role="tab" aria-selected="false" aria-label="Go to Slide 2" data-index="1"></button>
			<button class="hero-dot" role="tab" aria-selected="false" aria-label="Go to Slide 3" data-index="2"></button>
		</div>

		<div class="hero-stats-wrapper">
			<div class="container">
				<div class="hero-stats-grid">
					<article class="stat-card">
						<div class="stat-card__media">
							<img class="stat-card__img" src="<?php echo esc_url( $img_base . 'stat-tower.png' ); ?>" alt="University of Aberdeen historic campus stone tower framed by greenery" width="380" height="200" loading="lazy">
						</div>
						<div class="stat-card__body">
							<h3 class="stat-card__title">Top 20</h3>
							<span class="gold-underline"></span>
							<p class="stat-card__text">Ranked among the best global universities.</p>
						</div>
					</article>

					<article class="stat-card">
						<div class="stat-card__media">
							<img class="stat-card__img" src="<?php echo esc_url( $img_base . 'stat-tower.png' ); ?>" alt="University of Aberdeen collegiate architecture and campus grounds" width="380" height="200" loading="lazy">
						</div>
						<div class="stat-card__body">
							<h3 class="stat-card__title">Top 10</h3>
							<span class="gold-underline"></span>
							<p class="stat-card__text">Globally for graduate employability.</p>
						</div>
					</article>

					<article class="stat-card">
						<div class="stat-card__media">
							<img class="stat-card__img" src="<?php echo esc_url( $img_base . 'stat-tower.png' ); ?>" alt="University of Aberdeen campus greenery and historic halls" width="380" height="200" loading="lazy">
						</div>
						<div class="stat-card__body">
							<h3 class="stat-card__title">95%</h3>
							<span class="gold-underline"></span>
							<p class="stat-card__text">Of graduates are employed or in further study 15 months after graduation.</p>
						</div>
					</article>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--light" id="why-aberdeen" aria-labelledby="why-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="why-heading">Why Choose Aberdeen</h2>
				<span class="heading-gold-line underline-block"></span>
				<p class="section-subtitle">
					Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!
				</p>
			</header>

			<div class="cards-grid cards-grid--3col">
				<?php
				$why_cards = array(
					array(
						'title' => 'UK Degree in India',
						'text'  => 'Earn an internationally recognised British degree accredited by UK QAA standards right here in Mumbai.',
						'alt'   => 'Students collaborating at computer terminal',
					),
					array(
						'title' => 'Global Faculty',
						'text'  => 'Learn directly from world-leading researchers and industry practitioners from Aberdeen and India.',
						'alt'   => 'Students in finance and trading laboratory',
					),
					array(
						'title' => 'Research Excellence',
						'text'  => 'Join a 530-year academic legacy known for pioneering breakthroughs across science, AI, and commerce.',
						'alt'   => 'Collaborative learning environment',
					),
					array(
						'title' => 'Industry Partnerships',
						'text'  => 'Work on live corporate briefs, internships, and mentorship with multinational leaders in Mumbai.',
						'alt'   => 'Academic laboratory and teamwork',
					),
					array(
						'title' => 'Global Mobility',
						'text'  => 'Access exchange semesters and postgraduate pathways connected with our historic campus in Scotland.',
						'alt'   => 'Finance and data analytics workspace',
					),
					array(
						'title' => 'Career Acceleration',
						'text'  => 'Dedicated employability coaching, leadership workshops, and access to 160,000+ global alumni.',
						'alt'   => 'Global university seminar and study session',
					),
				);
				foreach ( $why_cards as $card ) :
					?>
					<article class="cream-card">
						<div class="cream-card__media">
							<img class="cream-card__img" src="<?php echo esc_url( $img_base . 'why-choose.png' ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>" width="584" height="311" loading="lazy">
						</div>
						<div class="cream-card__body">
							<h3 class="cream-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
							<span class="gold-underline"></span>
							<p class="cream-card__text"><?php echo esc_html( $card['text'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section--white" id="discover-mumbai" aria-labelledby="discover-heading">
		<div class="container text-center">
			<header class="section-heading text-center">
				<h2 class="section-title" id="discover-heading">Discover Aberdeen Mumbai</h2>
				<span class="heading-gold-line"></span>
				<p class="discover-lead">
					At the core of the Aberdeen Mumbai campus is the Graduate Research Hub, dedicated to nurturing the next generation of scholars. We provide a stimulating, interdisciplinary environment where students can hone their research skills and tackle pressing global issues. Our comprehensive support system and cutting-edge resources empower you to excel in your field and make a lasting impact. Discover how our tailored programs can help you achieve your academic and professional aspirations.
				</p>
			</header>

			<div class="video-banner">
				<img class="video-banner__img" src="<?php echo esc_url( $img_base . 'sea-link-banner.png' ); ?>" alt="Bandra-Worli Sea Link and Mumbai skyline over the bay" width="980" height="326" loading="lazy">
			</div>
		</div>
	</section>

	<section class="section section--navy" id="programmes" aria-labelledby="programmes-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title text-gold" id="programmes-heading">Our Programmes</h2>
				<span class="heading-gold-line underline-block"></span>
			</header>

			<div class="cards-grid cards-grid--2col">
				<article class="programme-card">
					<div class="programme-card__media">
						<img class="programme-card__img" src="<?php echo esc_url( $img_base . 'programme-ug.png' ); ?>" alt="Hands typing on laptop with AI graphics" width="616" height="343" loading="lazy">
					</div>
					<div class="programme-card__body">
						<h3 class="programme-card__title"><?php esc_html_e( 'Undergraduate Programmes', 'aberdeen-mumbai' ); ?></h3>
						<span class="gold-underline underline-block"></span>
						<p class="programme-card__desc">
							<?php esc_html_e( 'Build a strong global foundation with accredited British honours degrees across computing, data science, and international business.', 'aberdeen-mumbai' ); ?>
						</p>
						<div class="programme-card__footer">
							<a
								href="<?php echo esc_url( $ug_link ); ?>"
								class="programme-card__link"
								<?php echo program_track_attr( 'link', 'home-see-undergraduate', 'home-programmes', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'See More', 'aberdeen-mumbai' ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>

				<article class="programme-card">
					<div class="programme-card__media">
						<img class="programme-card__img" src="<?php echo esc_url( $img_base . 'programme-pg.png' ); ?>" alt="Businesswoman and professor presenting in seminar" width="584" height="311" loading="lazy">
					</div>
					<div class="programme-card__body">
						<h3 class="programme-card__title"><?php esc_html_e( 'Postgraduate Programmes', 'aberdeen-mumbai' ); ?></h3>
						<span class="gold-underline underline-block"></span>
						<p class="programme-card__desc">
							<?php esc_html_e( 'Advance your expertise with specialised master\'s degrees led by research-active faculty and industry mentors.', 'aberdeen-mumbai' ); ?>
						</p>
						<div class="programme-card__footer">
							<a
								href="<?php echo esc_url( $pg_link ); ?>"
								class="programme-card__link"
								<?php echo program_track_attr( 'link', 'home-see-postgraduate', 'home-programmes', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'See More', 'aberdeen-mumbai' ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<section class="section section--light" id="careers" aria-labelledby="careers-heading">
		<div class="container">
			<div class="split-layout__desktop-header">
				<h2 class="split-title" id="careers-heading">Careers and Employability</h2>
				<span class="heading-gold-line heading-gold-line--left"></span>
			</div>

			<div class="split-layout split-layout--careers">
				<div class="split-layout__mobile-header">
					<h2 class="split-title">Careers and Employability</h2>
					<span class="heading-gold-line heading-gold-line--left"></span>
				</div>

				<div class="split-layout__media">
					<img class="split-img" src="<?php echo esc_url( $img_base . 'careers-students.png' ); ?>" alt="Students with coffee cups smiling outside historic campus building" width="687" height="385" loading="lazy">
				</div>

				<div class="split-layout__content">
					<div class="split-text">
						<p>
							Our dedicated Careers and Employability Service connects students in Mumbai with global employers, startup incubators, and international career advisors from day one.
						</p>
						<p>
							Through applied industry capstones, mock assessment centres, and alumni mentoring, graduates enter top roles across technology, banking, consulting, and life sciences.
						</p>
					</div>
					<div class="split-action">
						<a
							href="<?php echo esc_url( $programmes_url ); ?>"
							class="btn btn--gold btn--pill"
							<?php echo program_track_attr( 'link', 'home-careers-explore', 'home-careers', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'See More', 'aberdeen-mumbai' ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="cta-section">
		<div class="container">
			<div class="cta-card">
				<div class="cta-card__media-wrap">
					<img class="cta-card__img" src="<?php echo esc_url( $img_base . 'student-portrait.png' ); ?>" alt="Aberdeen student smiling in historic campus hall" width="331" height="232" loading="lazy">
				</div>
				<div class="cta-card__content">
					<h2 class="cta-card__title">Ready to Move Forward?</h2>
					<span class="cta-card__teal-line"></span>
					<p class="cta-card__text">
						Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.
					</p>
					<div class="cta-card__action">
						<button
							type="button"
							class="btn btn--gold btn--pill open-apply-modal"
							<?php echo program_track_attr( 'button', 'home-ready-enquire-now', 'home-cta', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Enquire Now', 'aberdeen-mumbai' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--white" id="student-life" aria-labelledby="life-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="life-heading">Students Life at Aberdeen</h2>
				<span class="heading-gold-line"></span>
				<p class="section-subtitle">
					Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!
				</p>
			</header>

			<div class="cards-grid cards-grid--2col">
				<?php
				$life_items = array(
					array(
						'img'   => 'stat-tower.png',
						'alt'   => 'Historic campus tower framed by greenery',
						'title' => 'Global Scholars Program',
					),
					array(
						'img'   => 'why-choose.png',
						'alt'   => 'Students collaborating in modern computer lab',
						'title' => 'Innovation & AI Labs',
					),
					array(
						'img'   => 'student-portrait.png',
						'alt'   => 'Student smiling in university chapel',
						'title' => 'Student Societies & Clubs',
					),
					array(
						'img'   => 'programme-pg.png',
						'alt'   => 'Faculty and students discussing academic research',
						'title' => 'Mentorship & Wellbeing',
					),
				);
				foreach ( $life_items as $item ) :
					?>
					<article class="navy-card">
						<div class="navy-card__media">
							<img class="navy-card__img" src="<?php echo esc_url( $img_base . $item['img'] ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>" width="584" height="311" loading="lazy">
						</div>
						<div class="navy-card__body">
							<h3 class="navy-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
							<span class="gold-underline underline-block"></span>
							<p class="navy-card__text">
								Supporting students through merit scholarships, peer mentorship, vibrant campus societies, and a global alumni network.
							</p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="student-life-cta text-center">
				<a href="<?php echo esc_url( $programmes_url ); ?>" class="btn btn--gold btn--pill"><?php esc_html_e( 'See More', 'aberdeen-mumbai' ); ?></a>
			</div>
		</div>
	</section>

	<section class="section section--light" id="alumni" aria-labelledby="alumni-heading">
		<div class="container">
			<div class="split-layout__desktop-header">
				<h2 class="split-title" id="alumni-heading">Discover Our Alumni</h2>
				<span class="heading-gold-line heading-gold-line--left"></span>
			</div>
			<div class="split-layout split-layout--alumni">
				<div class="split-layout__mobile-header">
					<h2 class="split-title">Discover Our Alumni</h2>
					<span class="heading-gold-line heading-gold-line--left"></span>
				</div>

				<div class="split-layout__media">
					<img class="split-img" src="<?php echo esc_url( $img_base . 'alumni-graduates.png' ); ?>" alt="Graduating students in black caps and gowns celebrating with faculty" width="687" height="385" loading="lazy">
				</div>

				<div class="split-layout__content">
					<div class="split-text">
						<p>
							University of Aberdeen alumni lead impactful initiatives across 140+ countries—including Nobel laureates, technology founders, policy advisors, and clinical pioneers.
						</p>
						<p>
							Graduating from Aberdeen Mumbai connects you to lifelong professional chapters, executive roundtables, and global networking forums.
						</p>
					</div>
					<div class="split-action">
						<a href="<?php echo esc_url( $programmes_url ); ?>" class="btn btn--gold btn--pill"><?php esc_html_e( 'See More', 'aberdeen-mumbai' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--white" id="news" aria-labelledby="news-heading">
		<div class="container">
			<header class="section-heading text-center">
				<h2 class="section-title" id="news-heading">Latest News</h2>
				<span class="heading-gold-line"></span>
			</header>

			<div class="news-layout">
				<article class="featured-news-card">
					<div class="featured-news-card__media">
						<img class="featured-news-card__img" src="<?php echo esc_url( $img_base . 'news-featured.png' ); ?>" alt="Researcher in laboratory examining medical equipment" width="584" height="311" loading="lazy">
					</div>
					<div class="featured-news-card__body">
						<h3 class="featured-news-card__title">New Global Scholars Program</h3>
						<span class="gold-underline"></span>
						<p class="featured-news-card__desc">
							Announcing the New Global Scholars Program designed to empower exceptional minds on their academic journey. Dedicated to nurture next generation leaders and scholars, this initiative offers generous financial aid packages, personalized mentorship, and a vibrant community of accomplished alumni.
						</p>
						<div class="featured-news-card__footer">
							<a href="<?php echo esc_url( $programmes_url ); ?>" class="featured-news-link">
								Read more about the Global Scholars Program <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>

				<div class="news-stack">
					<article class="news-card-row">
						<div class="news-card-row__media">
							<img class="news-card-row__thumb" src="<?php echo esc_url( $img_base . 'news-1.png' ); ?>" alt="DNA strand and bio-molecular research" width="177" height="115" loading="lazy">
						</div>
						<div class="news-card-row__content">
							<h4 class="news-card-row__title"><a href="<?php echo esc_url( $programmes_url ); ?>">Aberdeen Mumbai launches new research initiative focused on sustainable energy solutions</a></h4>
						</div>
					</article>
					<article class="news-card-row">
						<div class="news-card-row__media">
							<img class="news-card-row__thumb" src="<?php echo esc_url( $img_base . 'news-2.png' ); ?>" alt="Engineers on building site with laptops" width="177" height="115" loading="lazy">
						</div>
						<div class="news-card-row__content">
							<h4 class="news-card-row__title"><a href="<?php echo esc_url( $programmes_url ); ?>">University celebrates completion of state-of-the-art computing and data science hub</a></h4>
						</div>
					</article>
					<article class="news-card-row">
						<div class="news-card-row__media">
							<img class="news-card-row__thumb" src="<?php echo esc_url( $img_base . 'news-3.png' ); ?>" alt="Bird soaring in cloud-filled blue sky" width="177" height="115" loading="lazy">
						</div>
						<div class="news-card-row__content">
							<h4 class="news-card-row__title"><a href="<?php echo esc_url( $programmes_url ); ?>">Faculty researchers publish groundbreaking study on artificial intelligence ethics</a></h4>
						</div>
					</article>
					<article class="news-card-row">
						<div class="news-card-row__media">
							<img class="news-card-row__thumb" src="<?php echo esc_url( $img_base . 'news-4.png' ); ?>" alt="Polar bear on melting iceberg in Arctic" width="177" height="115" loading="lazy">
						</div>
						<div class="news-card-row__content">
							<h4 class="news-card-row__title"><a href="<?php echo esc_url( $programmes_url ); ?>">Aberdeen international researchers develop next-generation environmental monitoring system</a></h4>
						</div>
					</article>
				</div>
			</div>
		</div>
	</section>

	<section class="cta-section">
		<div class="container">
			<div class="cta-card">
				<div class="cta-card__media-wrap">
					<img class="cta-card__img" src="<?php echo esc_url( $img_base . 'student-portrait.png' ); ?>" alt="Aberdeen student smiling in historic campus hall" width="331" height="232" loading="lazy">
				</div>
				<div class="cta-card__content">
					<h2 class="cta-card__title">Feeling Inspired?</h2>
					<span class="cta-card__teal-line"></span>
					<p class="cta-card__text">
						Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.
					</p>
					<div class="cta-card__action">
						<button
							type="button"
							class="btn btn--gold btn--pill open-apply-modal"
							<?php echo program_track_attr( 'button', 'home-feeling-inspired-apply', 'home-cta-bottom', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Apply Now', 'aberdeen-mumbai' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
