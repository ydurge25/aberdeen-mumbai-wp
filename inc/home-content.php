<?php
/**
 * Dynamic Home Page Content management: defaults, sanitization, WP Admin React page, and REST API.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ABERDEEN_HOME_CONTENT_OPTION', 'aberdeen_home_content' );

/**
 * Resolve image URL from an attachment ID with a theme asset fallback.
 *
 * @param int    $image_id      WP attachment ID.
 * @param string $fallback_file Filename inside assets/images/ or fallback URL.
 * @param string $size          WordPress image size.
 * @return string
 */
function aberdeen_resolve_home_image_url( $image_id, $fallback_file = '', $size = 'large' ) {
	$image_id = absint( $image_id );
	if ( $image_id > 0 && 'attachment' === get_post_type( $image_id ) ) {
		$url = wp_get_attachment_image_url( $image_id, $size );
		if ( $url ) {
			return $url;
		}
	}

	if ( '' !== $fallback_file ) {
		if ( 0 === strpos( $fallback_file, 'http' ) ) {
			return $fallback_file;
		}
		return get_template_directory_uri() . '/assets/images/' . ltrim( $fallback_file, '/' );
	}

	return get_template_directory_uri() . '/assets/images/hero-mumbai.png';
}

/**
 * Default structured Home Page content matching the approved design.
 *
 * @return array<string, mixed>
 */
function aberdeen_get_default_home_content() {
	$img_base = get_template_directory_uri() . '/assets/images/';

	return array(
		'hero_slides'    => array(
			array(
				'headline'  => 'Join the University of Aberdeen in India',
				'subhead'   => 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world',
				'image_id'  => 0,
				'image_url' => $img_base . 'hero-mumbai.png',
				'image_alt' => 'Panoramic view of Mumbai city skyline and waterfront',
			),
			array(
				'headline'  => '500+ Years of Scottish Academic Distinction',
				'subhead'   => 'Experience internationally accredited British degrees in Mumbai taught by globally renowned researchers and industry practitioners',
				'image_id'  => 0,
				'image_url' => $img_base . 'hero-mumbai.png',
				'image_alt' => 'University of Aberdeen Mumbai campus view',
			),
			array(
				'headline'  => 'Empowering Future Innovators & Leaders',
				'subhead'   => 'Access worldwide research partnerships, leadership incubators, and high-impact career pathways across 140 countries',
				'image_id'  => 0,
				'image_url' => $img_base . 'hero-mumbai.png',
				'image_alt' => 'Students in modern university learning environment',
			),
		),
		'stat_cards'     => array(
			array(
				'title'     => 'Top 20',
				'text'      => 'Ranked among the best global universities.',
				'image_id'  => 0,
				'image_url' => $img_base . 'stat-tower.png',
				'image_alt' => 'University of Aberdeen historic campus stone tower framed by greenery',
			),
			array(
				'title'     => 'Top 10',
				'text'      => 'Globally for graduate employability.',
				'image_id'  => 0,
				'image_url' => $img_base . 'stat-tower.png',
				'image_alt' => 'University of Aberdeen collegiate architecture and campus grounds',
			),
			array(
				'title'     => '95%',
				'text'      => 'Of graduates are employed or in further study 15 months after graduation.',
				'image_id'  => 0,
				'image_url' => $img_base . 'stat-tower.png',
				'image_alt' => 'University of Aberdeen campus greenery and historic halls',
			),
		),
		'why_aberdeen'   => array(
			'heading'  => 'Why Choose Aberdeen',
			'subtitle' => 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!',
			'cards'    => array(
				array(
					'title'     => 'UK Degree in India',
					'text'      => 'Earn an internationally recognised British degree accredited by UK QAA standards right here in Mumbai.',
					'image_id'  => 0,
					'image_url' => $img_base . 'why-choose.png',
					'image_alt' => 'Students collaborating at computer terminal',
				),
				array(
					'title'     => 'Global Faculty',
					'text'      => 'Learn directly from world-leading researchers and industry practitioners from Aberdeen and India.',
					'image_id'  => 0,
					'image_url' => $img_base . 'why-choose.png',
					'image_alt' => 'Students in finance and trading laboratory',
				),
				array(
					'title'     => 'Research Excellence',
					'text'      => 'Join a 530-year academic legacy known for pioneering breakthroughs across science, AI, and commerce.',
					'image_id'  => 0,
					'image_url' => $img_base . 'why-choose.png',
					'image_alt' => 'Collaborative learning environment',
				),
				array(
					'title'     => 'Industry Partnerships',
					'text'      => 'Work on live corporate briefs, internships, and mentorship with multinational leaders in Mumbai.',
					'image_id'  => 0,
					'image_url' => $img_base . 'why-choose.png',
					'image_alt' => 'Academic laboratory and teamwork',
				),
				array(
					'title'     => 'Global Mobility',
					'text'      => 'Access exchange semesters and postgraduate pathways connected with our historic campus in Scotland.',
					'image_id'  => 0,
					'image_url' => $img_base . 'why-choose.png',
					'image_alt' => 'Finance and data analytics workspace',
				),
				array(
					'title'     => 'Career Acceleration',
					'text'      => 'Dedicated employability coaching, leadership workshops, and access to 160,000+ global alumni.',
					'image_id'  => 0,
					'image_url' => $img_base . 'why-choose.png',
					'image_alt' => 'Global university seminar and study session',
				),
			),
		),
		'discover'       => array(
			'heading'     => 'Discover Aberdeen Mumbai',
			'description' => 'At the core of the Aberdeen Mumbai campus is the Graduate Research Hub, dedicated to nurturing the next generation of scholars. We provide a stimulating, interdisciplinary environment where students can hone their research skills and tackle pressing global issues. Our comprehensive support system and cutting-edge resources empower you to excel in your field and make a lasting impact. Discover how our tailored programs can help you achieve your academic and professional aspirations.',
			'image_id'    => 0,
			'image_url'   => $img_base . 'sea-link-banner.png',
			'image_alt'   => 'Bandra-Worli Sea Link and Mumbai skyline over the bay',
		),
		'programmes'     => array(
			'heading'      => 'Our Programmes',
			'ug_title'     => 'Undergraduate Programmes',
			'ug_desc'      => 'Build a strong global foundation with accredited British honours degrees across computing, data science, and international business.',
			'ug_cta_label' => 'See More',
			'ug_image_id'  => 0,
			'ug_image_url' => $img_base . 'programme-ug.png',
			'ug_image_alt' => 'Hands typing on laptop with AI graphics',
			'pg_title'     => 'Postgraduate Programmes',
			'pg_desc'      => "Advance your expertise with specialised master's degrees led by research-active faculty and industry mentors.",
			'pg_cta_label' => 'See More',
			'pg_image_id'  => 0,
			'pg_image_url' => $img_base . 'programme-pg.png',
			'pg_image_alt' => 'Businesswoman and professor presenting in seminar',
		),
		'careers'        => array(
			'heading'     => 'Careers and Employability',
			'paragraph_1' => 'Our dedicated Careers and Employability Service connects students in Mumbai with global employers, startup incubators, and international career advisors from day one.',
			'paragraph_2' => 'Through applied industry capstones, mock assessment centres, and alumni mentoring, graduates enter top roles across technology, banking, consulting, and life sciences.',
			'cta_label'   => 'See More',
			'image_id'    => 0,
			'image_url'   => $img_base . 'careers-students.png',
			'image_alt'   => 'Students with coffee cups smiling outside historic campus building',
		),
		'mid_cta'        => array(
			'heading'      => 'Ready to Move Forward?',
			'text'         => "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.",
			'button_label' => 'Enquire Now',
			'image_id'     => 0,
			'image_url'    => $img_base . 'student-portrait.png',
			'image_alt'    => 'Aberdeen student smiling in historic campus hall',
		),
		'student_life'   => array(
			'heading'   => 'Students Life at Aberdeen',
			'subtitle'  => 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!',
			'cta_label' => 'See More',
			'cards'     => array(
				array(
					'title'     => 'Global Scholars Program',
					'text'      => 'Supporting students through merit scholarships, peer mentorship, vibrant campus societies, and a global alumni network.',
					'image_id'  => 0,
					'image_url' => $img_base . 'stat-tower.png',
					'image_alt' => 'Historic campus tower framed by greenery',
				),
				array(
					'title'     => 'Innovation & AI Labs',
					'text'      => 'Supporting students through merit scholarships, peer mentorship, vibrant campus societies, and a global alumni network.',
					'image_id'  => 0,
					'image_url' => $img_base . 'why-choose.png',
					'image_alt' => 'Students collaborating in modern computer lab',
				),
				array(
					'title'     => 'Student Societies & Clubs',
					'text'      => 'Supporting students through merit scholarships, peer mentorship, vibrant campus societies, and a global alumni network.',
					'image_id'  => 0,
					'image_url' => $img_base . 'student-portrait.png',
					'image_alt' => 'Student smiling in university chapel',
				),
				array(
					'title'     => 'Mentorship & Wellbeing',
					'text'      => 'Supporting students through merit scholarships, peer mentorship, vibrant campus societies, and a global alumni network.',
					'image_id'  => 0,
					'image_url' => $img_base . 'programme-pg.png',
					'image_alt' => 'Faculty and students discussing academic research',
				),
			),
		),
		'alumni'         => array(
			'heading'     => 'Discover Our Alumni',
			'paragraph_1' => 'University of Aberdeen alumni lead impactful initiatives across 140+ countries—including Nobel laureates, technology founders, policy advisors, and clinical pioneers.',
			'paragraph_2' => 'Graduating from Aberdeen Mumbai connects you to lifelong professional chapters, executive roundtables, and global networking forums.',
			'cta_label'   => 'See More',
			'image_id'    => 0,
			'image_url'   => $img_base . 'alumni-graduates.png',
			'image_alt'   => 'Graduating students in black caps and gowns celebrating with faculty',
		),
		'news'           => array(
			'heading'  => 'Latest News',
			'featured' => array(
				'title'       => 'New Global Scholars Program',
				'description' => 'Announcing the New Global Scholars Program designed to empower exceptional minds on their academic journey. Dedicated to nurture next generation leaders and scholars, this initiative offers generous financial aid packages, personalized mentorship, and a vibrant community of accomplished alumni.',
				'link_label'  => 'Read more about the Global Scholars Program',
				'image_id'    => 0,
				'image_url'   => $img_base . 'news-featured.png',
				'image_alt'   => 'Researcher in laboratory examining medical equipment',
			),
			'items'    => array(
				array(
					'title'     => 'Aberdeen Mumbai launches new research initiative focused on sustainable energy solutions',
					'image_id'  => 0,
					'image_url' => $img_base . 'news-1.png',
					'image_alt' => 'DNA strand and bio-molecular research',
				),
				array(
					'title'     => 'University celebrates completion of state-of-the-art computing and data science hub',
					'image_id'  => 0,
					'image_url' => $img_base . 'news-2.png',
					'image_alt' => 'Engineers on building site with laptops',
				),
				array(
					'title'     => 'Faculty researchers publish groundbreaking study on artificial intelligence ethics',
					'image_id'  => 0,
					'image_url' => $img_base . 'news-3.png',
					'image_alt' => 'Bird soaring in cloud-filled blue sky',
				),
				array(
					'title'     => 'Aberdeen international researchers develop next-generation environmental monitoring system',
					'image_id'  => 0,
					'image_url' => $img_base . 'news-4.png',
					'image_alt' => 'Polar bear on melting iceberg in Arctic',
				),
			),
		),
		'bottom_cta'     => array(
			'heading'      => 'Feeling Inspired?',
			'text'         => "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.",
			'button_label' => 'Apply Now',
			'image_id'     => 0,
			'image_url'    => $img_base . 'student-portrait.png',
			'image_alt'    => 'Aberdeen student smiling in historic campus hall',
		),
	);
}

/**
 * Retrieve saved Home Page content merged cleanly with defaults.
 *
 * @return array<string, mixed>
 */
function aberdeen_get_home_content() {
	$defaults = aberdeen_get_default_home_content();
	$saved    = get_option( ABERDEEN_HOME_CONTENT_OPTION, array() );

	if ( ! is_array( $saved ) || empty( $saved ) ) {
		return $defaults;
	}

	$merged = $defaults;

	foreach ( array( 'hero_slides', 'stat_cards' ) as $list_key ) {
		if ( isset( $saved[ $list_key ] ) && is_array( $saved[ $list_key ] ) && ! empty( $saved[ $list_key ] ) ) {
			$merged[ $list_key ] = $saved[ $list_key ];
		}
	}

	foreach ( array( 'why_aberdeen', 'discover', 'programmes', 'careers', 'mid_cta', 'student_life', 'alumni', 'news', 'bottom_cta' ) as $section_key ) {
		if ( isset( $saved[ $section_key ] ) && is_array( $saved[ $section_key ] ) ) {
			$merged[ $section_key ] = array_merge( $defaults[ $section_key ], $saved[ $section_key ] );
			if ( isset( $defaults[ $section_key ]['featured'] ) && isset( $saved[ $section_key ]['featured'] ) && is_array( $saved[ $section_key ]['featured'] ) ) {
				$merged[ $section_key ]['featured'] = array_merge( $defaults[ $section_key ]['featured'], $saved[ $section_key ]['featured'] );
			}
		}
	}

	return $merged;
}

/**
 * Sanitize an image trio (image_id, image_url, image_alt).
 *
 * @param array  $item          Input array.
 * @param string $fallback_file Default image filename in assets/images/.
 * @return array{image_id: int, image_url: string, image_alt: string}
 */
function aberdeen_sanitize_home_image_fields( array $item, $fallback_file = 'hero-mumbai.png' ) {
	$image_id  = isset( $item['image_id'] ) ? absint( $item['image_id'] ) : 0;
	$image_alt = isset( $item['image_alt'] ) ? sanitize_text_field( (string) $item['image_alt'] ) : '';
	$image_url = '';

	if ( $image_id > 0 && 'attachment' === get_post_type( $image_id ) ) {
		$resolved  = wp_get_attachment_image_url( $image_id, 'large' );
		$image_url = $resolved ? esc_url_raw( $resolved ) : '';
	} elseif ( ! empty( $item['image_url'] ) && is_string( $item['image_url'] ) ) {
		$image_url = esc_url_raw( $item['image_url'] );
	}

	if ( '' === $image_url ) {
		$image_url = aberdeen_resolve_home_image_url( 0, $fallback_file );
	}

	return array(
		'image_id'  => $image_id,
		'image_url' => $image_url,
		'image_alt' => $image_alt,
	);
}

/**
 * Sanitize the entire Home Page content payload before saving to wp_options.
 *
 * @param mixed $raw Raw decoded JSON payload.
 * @return array<string, mixed>
 */
function aberdeen_sanitize_home_content( $raw ) {
	$defaults = aberdeen_get_default_home_content();
	if ( ! is_array( $raw ) ) {
		return $defaults;
	}

	$clean = array();

	// Hero slides.
	$clean['hero_slides'] = array();
	if ( ! empty( $raw['hero_slides'] ) && is_array( $raw['hero_slides'] ) ) {
		foreach ( $raw['hero_slides'] as $slide ) {
			if ( ! is_array( $slide ) ) {
				continue;
			}
			$headline = isset( $slide['headline'] ) ? sanitize_text_field( (string) $slide['headline'] ) : '';
			$subhead  = isset( $slide['subhead'] ) ? sanitize_textarea_field( (string) $slide['subhead'] ) : '';
			if ( '' === $headline && '' === $subhead ) {
				continue;
			}
			$img = aberdeen_sanitize_home_image_fields( $slide, 'hero-mumbai.png' );
			$clean['hero_slides'][] = array_merge(
				array(
					'headline' => $headline,
					'subhead'  => $subhead,
				),
				$img
			);
		}
	}
	if ( empty( $clean['hero_slides'] ) ) {
		$clean['hero_slides'] = $defaults['hero_slides'];
	}

	// Stat cards.
	$clean['stat_cards'] = array();
	if ( ! empty( $raw['stat_cards'] ) && is_array( $raw['stat_cards'] ) ) {
		foreach ( $raw['stat_cards'] as $card ) {
			if ( ! is_array( $card ) ) {
				continue;
			}
			$title = isset( $card['title'] ) ? sanitize_text_field( (string) $card['title'] ) : '';
			$text  = isset( $card['text'] ) ? sanitize_textarea_field( (string) $card['text'] ) : '';
			if ( '' === $title && '' === $text ) {
				continue;
			}
			$img = aberdeen_sanitize_home_image_fields( $card, 'stat-tower.png' );
			$clean['stat_cards'][] = array_merge(
				array(
					'title' => $title,
					'text'  => $text,
				),
				$img
			);
		}
	}
	if ( empty( $clean['stat_cards'] ) ) {
		$clean['stat_cards'] = $defaults['stat_cards'];
	}

	// Why Choose Aberdeen.
	$why_raw   = isset( $raw['why_aberdeen'] ) && is_array( $raw['why_aberdeen'] ) ? $raw['why_aberdeen'] : array();
	$why_cards = array();
	if ( ! empty( $why_raw['cards'] ) && is_array( $why_raw['cards'] ) ) {
		foreach ( $why_raw['cards'] as $card ) {
			if ( ! is_array( $card ) ) {
				continue;
			}
			$title = isset( $card['title'] ) ? sanitize_text_field( (string) $card['title'] ) : '';
			$text  = isset( $card['text'] ) ? sanitize_textarea_field( (string) $card['text'] ) : '';
			if ( '' === $title && '' === $text ) {
				continue;
			}
			$why_cards[] = array_merge(
				array(
					'title' => $title,
					'text'  => $text,
				),
				aberdeen_sanitize_home_image_fields( $card, 'why-choose.png' )
			);
		}
	}
	$clean['why_aberdeen'] = array(
		'heading'  => isset( $why_raw['heading'] ) ? sanitize_text_field( (string) $why_raw['heading'] ) : $defaults['why_aberdeen']['heading'],
		'subtitle' => isset( $why_raw['subtitle'] ) ? sanitize_textarea_field( (string) $why_raw['subtitle'] ) : $defaults['why_aberdeen']['subtitle'],
		'cards'    => ! empty( $why_cards ) ? $why_cards : $defaults['why_aberdeen']['cards'],
	);

	// Discover Aberdeen Mumbai.
	$disc_raw          = isset( $raw['discover'] ) && is_array( $raw['discover'] ) ? $raw['discover'] : array();
	$clean['discover'] = array_merge(
		array(
			'heading'     => isset( $disc_raw['heading'] ) ? sanitize_text_field( (string) $disc_raw['heading'] ) : $defaults['discover']['heading'],
			'description' => isset( $disc_raw['description'] ) ? sanitize_textarea_field( (string) $disc_raw['description'] ) : $defaults['discover']['description'],
		),
		aberdeen_sanitize_home_image_fields( $disc_raw, 'sea-link-banner.png' )
	);

	// Our Programmes section.
	$prog_raw = isset( $raw['programmes'] ) && is_array( $raw['programmes'] ) ? $raw['programmes'] : array();
	$ug_img   = aberdeen_sanitize_home_image_fields(
		array(
			'image_id'  => isset( $prog_raw['ug_image_id'] ) ? $prog_raw['ug_image_id'] : 0,
			'image_url' => isset( $prog_raw['ug_image_url'] ) ? $prog_raw['ug_image_url'] : '',
			'image_alt' => isset( $prog_raw['ug_image_alt'] ) ? $prog_raw['ug_image_alt'] : '',
		),
		'programme-ug.png'
	);
	$pg_img   = aberdeen_sanitize_home_image_fields(
		array(
			'image_id'  => isset( $prog_raw['pg_image_id'] ) ? $prog_raw['pg_image_id'] : 0,
			'image_url' => isset( $prog_raw['pg_image_url'] ) ? $prog_raw['pg_image_url'] : '',
			'image_alt' => isset( $prog_raw['pg_image_alt'] ) ? $prog_raw['pg_image_alt'] : '',
		),
		'programme-pg.png'
	);
	$clean['programmes'] = array(
		'heading'      => isset( $prog_raw['heading'] ) ? sanitize_text_field( (string) $prog_raw['heading'] ) : $defaults['programmes']['heading'],
		'ug_title'     => isset( $prog_raw['ug_title'] ) ? sanitize_text_field( (string) $prog_raw['ug_title'] ) : $defaults['programmes']['ug_title'],
		'ug_desc'      => isset( $prog_raw['ug_desc'] ) ? sanitize_textarea_field( (string) $prog_raw['ug_desc'] ) : $defaults['programmes']['ug_desc'],
		'ug_cta_label' => isset( $prog_raw['ug_cta_label'] ) ? sanitize_text_field( (string) $prog_raw['ug_cta_label'] ) : $defaults['programmes']['ug_cta_label'],
		'ug_image_id'  => $ug_img['image_id'],
		'ug_image_url' => $ug_img['image_url'],
		'ug_image_alt' => $ug_img['image_alt'],
		'pg_title'     => isset( $prog_raw['pg_title'] ) ? sanitize_text_field( (string) $prog_raw['pg_title'] ) : $defaults['programmes']['pg_title'],
		'pg_desc'      => isset( $prog_raw['pg_desc'] ) ? sanitize_textarea_field( (string) $prog_raw['pg_desc'] ) : $defaults['programmes']['pg_desc'],
		'pg_cta_label' => isset( $prog_raw['pg_cta_label'] ) ? sanitize_text_field( (string) $prog_raw['pg_cta_label'] ) : $defaults['programmes']['pg_cta_label'],
		'pg_image_id'  => $pg_img['image_id'],
		'pg_image_url' => $pg_img['image_url'],
		'pg_image_alt' => $pg_img['image_alt'],
	);

	// Careers & Alumni split sections.
	foreach ( array(
		'careers' => 'careers-students.png',
		'alumni'  => 'alumni-graduates.png',
	) as $key => $fallback ) {
		$sec_raw       = isset( $raw[ $key ] ) && is_array( $raw[ $key ] ) ? $raw[ $key ] : array();
		$clean[ $key ] = array_merge(
			array(
				'heading'     => isset( $sec_raw['heading'] ) ? sanitize_text_field( (string) $sec_raw['heading'] ) : $defaults[ $key ]['heading'],
				'paragraph_1' => isset( $sec_raw['paragraph_1'] ) ? sanitize_textarea_field( (string) $sec_raw['paragraph_1'] ) : $defaults[ $key ]['paragraph_1'],
				'paragraph_2' => isset( $sec_raw['paragraph_2'] ) ? sanitize_textarea_field( (string) $sec_raw['paragraph_2'] ) : $defaults[ $key ]['paragraph_2'],
				'cta_label'   => isset( $sec_raw['cta_label'] ) ? sanitize_text_field( (string) $sec_raw['cta_label'] ) : $defaults[ $key ]['cta_label'],
			),
			aberdeen_sanitize_home_image_fields( $sec_raw, $fallback )
		);
	}

	// Mid & Bottom CTA banners.
	foreach ( array( 'mid_cta', 'bottom_cta' ) as $cta_key ) {
		$cta_raw           = isset( $raw[ $cta_key ] ) && is_array( $raw[ $cta_key ] ) ? $raw[ $cta_key ] : array();
		$clean[ $cta_key ] = array_merge(
			array(
				'heading'      => isset( $cta_raw['heading'] ) ? sanitize_text_field( (string) $cta_raw['heading'] ) : $defaults[ $cta_key ]['heading'],
				'text'         => isset( $cta_raw['text'] ) ? sanitize_textarea_field( (string) $cta_raw['text'] ) : $defaults[ $cta_key ]['text'],
				'button_label' => isset( $cta_raw['button_label'] ) ? sanitize_text_field( (string) $cta_raw['button_label'] ) : $defaults[ $cta_key ]['button_label'],
			),
			aberdeen_sanitize_home_image_fields( $cta_raw, 'student-portrait.png' )
		);
	}

	// Student Life.
	$life_raw   = isset( $raw['student_life'] ) && is_array( $raw['student_life'] ) ? $raw['student_life'] : array();
	$life_cards = array();
	if ( ! empty( $life_raw['cards'] ) && is_array( $life_raw['cards'] ) ) {
		foreach ( $life_raw['cards'] as $card ) {
			if ( ! is_array( $card ) ) {
				continue;
			}
			$title = isset( $card['title'] ) ? sanitize_text_field( (string) $card['title'] ) : '';
			$text  = isset( $card['text'] ) ? sanitize_textarea_field( (string) $card['text'] ) : '';
			if ( '' === $title && '' === $text ) {
				continue;
			}
			$life_cards[] = array_merge(
				array(
					'title' => $title,
					'text'  => $text,
				),
				aberdeen_sanitize_home_image_fields( $card, 'stat-tower.png' )
			);
		}
	}
	$clean['student_life'] = array(
		'heading'   => isset( $life_raw['heading'] ) ? sanitize_text_field( (string) $life_raw['heading'] ) : $defaults['student_life']['heading'],
		'subtitle'  => isset( $life_raw['subtitle'] ) ? sanitize_textarea_field( (string) $life_raw['subtitle'] ) : $defaults['student_life']['subtitle'],
		'cta_label' => isset( $life_raw['cta_label'] ) ? sanitize_text_field( (string) $life_raw['cta_label'] ) : $defaults['student_life']['cta_label'],
		'cards'     => ! empty( $life_cards ) ? $life_cards : $defaults['student_life']['cards'],
	);

	// Latest News.
	$news_raw   = isset( $raw['news'] ) && is_array( $raw['news'] ) ? $raw['news'] : array();
	$feat_raw   = isset( $news_raw['featured'] ) && is_array( $news_raw['featured'] ) ? $news_raw['featured'] : array();
	$news_items = array();
	if ( ! empty( $news_raw['items'] ) && is_array( $news_raw['items'] ) ) {
		foreach ( $news_raw['items'] as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$title = isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '';
			if ( '' === $title ) {
				continue;
			}
			$news_items[] = array_merge(
				array( 'title' => $title ),
				aberdeen_sanitize_home_image_fields( $item, 'news-1.png' )
			);
		}
	}
	$clean['news'] = array(
		'heading'  => isset( $news_raw['heading'] ) ? sanitize_text_field( (string) $news_raw['heading'] ) : $defaults['news']['heading'],
		'featured' => array_merge(
			array(
				'title'       => isset( $feat_raw['title'] ) ? sanitize_text_field( (string) $feat_raw['title'] ) : $defaults['news']['featured']['title'],
				'description' => isset( $feat_raw['description'] ) ? sanitize_textarea_field( (string) $feat_raw['description'] ) : $defaults['news']['featured']['description'],
				'link_label'  => isset( $feat_raw['link_label'] ) ? sanitize_text_field( (string) $feat_raw['link_label'] ) : $defaults['news']['featured']['link_label'],
			),
			aberdeen_sanitize_home_image_fields( $feat_raw, 'news-featured.png' )
		),
		'items'    => ! empty( $news_items ) ? $news_items : $defaults['news']['items'],
	);

	return $clean;
}

/**
 * Register the Home Content admin page in WordPress Admin.
 *
 * @return void
 */
function aberdeen_register_home_content_admin_page() {
	add_menu_page(
		__( 'Home Page Content', 'aberdeen-mumbai' ),
		__( 'Home Content', 'aberdeen-mumbai' ),
		'manage_options',
		'aberdeen-home-content',
		'aberdeen_render_home_content_admin_page',
		'dashicons-admin-home',
		22
	);
}
add_action( 'admin_menu', 'aberdeen_register_home_content_admin_page' );

/**
 * Render the React mount node for the Home Content manager.
 *
 * @return void
 */
function aberdeen_render_home_content_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'aberdeen-mumbai' ) );
	}
	?>
	<div class="wrap">
		<div id="aberdeen-home-admin-root"></div>
	</div>
	<?php
}

/**
 * Enqueue React assets on the Home Content WP Admin page only.
 *
 * @param string $hook_suffix Current admin hook suffix.
 * @return void
 */
function aberdeen_enqueue_home_admin_assets( $hook_suffix ) {
	if ( 'toplevel_page_aberdeen-home-content' !== $hook_suffix ) {
		return;
	}

	$build_dir = get_template_directory() . '/build/home-admin';
	$build_uri = get_template_directory_uri() . '/build/home-admin';

	$asset_file = $build_dir . '/index.asset.php';
	$asset_data = file_exists( $asset_file )
		? require $asset_file
		: array(
			'dependencies' => array( 'wp-element', 'wp-i18n' ),
			'version'      => ABERDEEN_THEME_VERSION,
		);

	wp_enqueue_media();

	if ( file_exists( $build_dir . '/index.js' ) ) {
		wp_enqueue_script(
			'aberdeen-home-admin',
			$build_uri . '/index.js',
			$asset_data['dependencies'],
			$asset_data['version'],
			true
		);

		wp_localize_script(
			'aberdeen-home-admin',
			'aberdeenHomeAdminConfig',
			array(
				'endpoint'       => esc_url_raw( rest_url( 'programs/v1/home-content' ) ),
				'nonce'          => wp_create_nonce( 'wp_rest' ),
				'homeUrl'        => esc_url_raw( home_url( '/' ) ),
				'initialContent' => aberdeen_get_home_content(),
				'defaults'       => aberdeen_get_default_home_content(),
			)
		);
	}

	if ( file_exists( $build_dir . '/index.css' ) ) {
		wp_enqueue_style(
			'aberdeen-home-admin-style',
			$build_uri . '/index.css',
			array(),
			$asset_data['version']
		);
	}
}
add_action( 'admin_enqueue_scripts', 'aberdeen_enqueue_home_admin_assets' );

/**
 * Register GET / POST / DELETE endpoints for Home Content management (admin-only).
 *
 * @return void
 */
function aberdeen_register_home_content_rest_routes() {
	register_rest_route(
		'programs/v1',
		'/home-content',
		array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => function () {
					return new WP_REST_Response( aberdeen_get_home_content(), 200 );
				},
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => 'aberdeen_rest_save_home_content',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			),
			array(
				'methods'             => WP_REST_Server::DELETABLE,
				'callback'            => 'aberdeen_rest_reset_home_content',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			),
		)
	);
}
add_action( 'rest_api_init', 'aberdeen_register_home_content_rest_routes' );

/**
 * Save sanitized Home Page content via REST API.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response|WP_Error
 */
function aberdeen_rest_save_home_content( WP_REST_Request $request ) {
	$decoded = json_decode( $request->get_body(), true );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
		return new WP_Error( 'invalid_json', __( 'Invalid JSON payload.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$sanitized = aberdeen_sanitize_home_content( $decoded );
	update_option( ABERDEEN_HOME_CONTENT_OPTION, $sanitized, false );

	return new WP_REST_Response(
		array(
			'saved'   => true,
			'content' => $sanitized,
		),
		200
	);
}

/**
 * Reset Home Page content to defaults.
 *
 * @return WP_REST_Response
 */
function aberdeen_rest_reset_home_content() {
	delete_option( ABERDEEN_HOME_CONTENT_OPTION );

	return new WP_REST_Response(
		array(
			'reset'   => true,
			'content' => aberdeen_get_default_home_content(),
		),
		200
	);
}
