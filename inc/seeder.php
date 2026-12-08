<?php
/**
 * Idempotent sample data seeder and WP-CLI command (`wp aberdeen seed`).
 *
 * Seeds 10 realistic University of Aberdeen Mumbai programmes (5 Undergraduate, 5 Postgraduate)
 * with Media Library featured images, meta values, and Content Sections repeater rows.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Import a theme image asset into the WordPress Media Library idempotently.
 *
 * @param string $filename Filename inside assets/images/.
 * @param string $title    Attachment title / alt text.
 * @return int Attachment ID or 0 on failure.
 */
function aberdeen_seed_media_asset( $filename, $title ) {
	$filename = basename( $filename );
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_aberdeen_seed_asset',
			'meta_value'     => $filename,
		)
	);

	if ( ! empty( $existing ) ) {
		return absint( $existing[0] );
	}

	$source_path = get_template_directory() . '/assets/images/' . $filename;
	if ( ! file_exists( $source_path ) ) {
		return 0;
	}

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return 0;
	}

	wp_mkdir_p( $upload_dir['path'] );
	$dest_filename = wp_unique_filename( $upload_dir['path'], $filename );
	$dest_path     = trailingslashit( $upload_dir['path'] ) . $dest_filename;

	if ( ! @copy( $source_path, $dest_path ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		return 0;
	}

	$filetype = wp_check_filetype( $dest_filename, null );
	$attach   = array(
		'guid'           => trailingslashit( $upload_dir['url'] ) . $dest_filename,
		'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/png',
		'post_title'     => sanitize_text_field( $title ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);

	$attach_id = wp_insert_attachment( $attach, $dest_path );
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$attach_meta = wp_generate_attachment_metadata( $attach_id, $dest_path );
	if ( is_array( $attach_meta ) ) {
		wp_update_attachment_metadata( $attach_id, $attach_meta );
	}

	update_post_meta( $attach_id, '_wp_attachment_image_alt', sanitize_text_field( $title ) );
	update_post_meta( $attach_id, '_aberdeen_seed_asset', $filename );

	return absint( $attach_id );
}

/**
 * Seed 10 sample programmes (5 Undergraduate, 5 Postgraduate) idempotently.
 *
 * @param bool $force Whether to update existing programmes matched by slug.
 * @return array{created: int, updated: int, skipped: int}
 */
function aberdeen_seed_sample_programs( $force = false ) {
	aberdeen_ensure_default_program_terms();

	$media = array(
		'ug'        => aberdeen_seed_media_asset( 'programme-ug.png', 'Undergraduate computing and AI learning at Aberdeen Mumbai' ),
		'pg'        => aberdeen_seed_media_asset( 'programme-pg.png', 'Postgraduate seminar at University of Aberdeen Mumbai' ),
		'why'       => aberdeen_seed_media_asset( 'why-choose.png', 'Collaborative university computer laboratory' ),
		'careers'   => aberdeen_seed_media_asset( 'careers-students.png', 'Students discussing career opportunities on campus' ),
		'alumni'    => aberdeen_seed_media_asset( 'alumni-graduates.png', 'Graduating Aberdeen students in academic regalia' ),
		'news'      => aberdeen_seed_media_asset( 'news-featured.png', 'Researcher working in university laboratory' ),
		'tower'     => aberdeen_seed_media_asset( 'stat-tower.png', 'Historic University of Aberdeen campus tower' ),
		'sealink'   => aberdeen_seed_media_asset( 'sea-link-banner.png', 'Mumbai skyline and Bandra-Worli Sea Link' ),
	);

	$programs = array(
		// 5 Undergraduate Programmes
		array(
			'slug'     => 'bsc-computer-science-artificial-intelligence',
			'title'    => 'BSc (Hons) Computer Science & Artificial Intelligence',
			'type'     => 'undergraduate',
			'image'    => $media['ug'],
			'year'     => '2025-26',
			'duration' => '3 Years',
			'content'  => 'Gain a rigorous foundation in software engineering, algorithms, and applied artificial intelligence with a globally accredited UK honours degree delivered in Mumbai. Students work on real-world machine learning systems, cloud architectures, and ethical AI design.',
			'sections' => array(
				array(
					'id'          => 'sec_cs_curriculum',
					'title'       => 'Core Curriculum & Technical Modules',
					'description' => 'Year 1 covers programming paradigms, discrete mathematics, and computer systems. Years 2 and 3 advance into neural networks, natural language processing, distributed cloud engineering, and an industry-mentored capstone dissertation.',
					'image_id'    => $media['why'],
				),
				array(
					'id'          => 'sec_cs_careers',
					'title'       => 'Career Pathways & Industry Placements',
					'description' => 'Graduates progress into roles as AI Engineers, Software Architects, Quantitative Developers, and Research Scientists across global technology firms in Mumbai, London, and Singapore.',
					'image_id'    => $media['careers'],
				),
			),
		),
		array(
			'slug'     => 'ma-international-business-management',
			'title'    => 'MA (Hons) International Business Management',
			'type'     => 'undergraduate',
			'image'    => $media['careers'],
			'year'     => '2025-26',
			'duration' => '3 Years',
			'content'  => 'Develop strategic leadership, cross-border operations expertise, and financial fluency tailored to high-growth global markets. Taught by Business School faculty from Aberdeen and visiting corporate leaders in Mumbai.',
			'sections' => array(
				array(
					'id'          => 'sec_ibm_overview',
					'title'       => 'Global Strategy & Entrepreneurship',
					'description' => 'Analyse multinational supply chains, digital transformation, corporate governance, and venture creation through Harvard-style case studies and live Mumbai enterprise consulting sprints.',
					'image_id'    => $media['sealink'],
				),
				array(
					'id'          => 'sec_ibm_entry',
					'title'       => 'Entry Requirements & Assessment',
					'description' => 'Assessed via strategic simulations, executive presentations, and research reports rather than rote memorisation. Open to CBSE, ISC, IB, and A-Level applicants.',
					'image_id'    => 0,
				),
			),
		),
		array(
			'slug'     => 'bsc-data-science-analytics',
			'title'    => 'BSc (Hons) Data Science & Analytics',
			'type'     => 'undergraduate',
			'image'    => $media['why'],
			'year'     => '2025-26',
			'duration' => '3 Years',
			'content'  => 'Master statistical modelling, big-data engineering, and visual storytelling to solve complex commercial and societal challenges. Built around Python, R, SQL, and cloud analytics pipelines.',
			'sections' => array(
				array(
					'id'          => 'sec_ds_labs',
					'title'       => 'Applied Analytics Laboratories',
					'description' => 'Hands-on weekly labs covering Bayesian inference, time-series forecasting, causal analysis, and scalable data warehousing on live industry datasets.',
					'image_id'    => $media['ug'],
				),
				array(
					'id'          => 'sec_ds_outcomes',
					'title'       => 'Graduate Outcomes',
					'description' => 'Prepares students for high-demand positions in fintech, healthcare analytics, management consulting, and global e-commerce.',
					'image_id'    => 0,
				),
			),
		),
		array(
			'slug'     => 'ma-economics-global-finance',
			'title'    => 'MA (Hons) Economics & Global Finance',
			'type'     => 'undergraduate',
			'image'    => $media['tower'],
			'year'     => '2025-26',
			'duration' => '3 Years',
			'content'  => 'Combine modern macroeconomic theory and econometrics with capital markets, corporate valuation, and regulatory policy in India\'s financial capital.',
			'sections' => array(
				array(
					'id'          => 'sec_ef_trading',
					'title'       => 'Capital Markets & Econometric Modelling',
					'description' => 'Explore derivatives pricing, central bank monetary policy, ESG sustainable finance, and emerging market macro-trends using real-time financial terminals.',
					'image_id'    => $media['sealink'],
				),
			),
		),
		array(
			'slug'     => 'bsc-biomedical-life-sciences',
			'title'    => 'BSc (Hons) Biomedical & Life Sciences',
			'type'     => 'undergraduate',
			'image'    => $media['news'],
			'year'     => '2025-26',
			'duration' => '3 Years',
			'content'  => 'Investigate human physiology, molecular genetics, immunology, and translational medicine in modern teaching laboratories linked to Aberdeen\'s internationally ranked Institute of Medical Sciences.',
			'sections' => array(
				array(
					'id'          => 'sec_bio_research',
					'title'       => 'Laboratory Training & Research Project',
					'description' => 'Dedicated wet-lab modules in genomics, bioinformatics, and pharmacology culminating in an independent final-year laboratory research dissertation.',
					'image_id'    => $media['news'],
				),
			),
		),

		// 5 Postgraduate Programmes
		array(
			'slug'     => 'msc-artificial-intelligence-machine-learning',
			'title'    => 'MSc Artificial Intelligence & Machine Learning',
			'type'     => 'postgraduate',
			'image'    => $media['pg'],
			'year'     => '2025-26',
			'duration' => '1 Year',
			'content'  => 'An intensive, research-driven UK master\'s degree equipping graduates and technology professionals to architect production deep-learning, generative AI, and autonomous decision systems.',
			'sections' => array(
				array(
					'id'          => 'sec_msc_ai_modules',
					'title'       => 'Advanced Machine Learning & Generative AI',
					'description' => 'Deep dive into transformer architectures, reinforcement learning, computer vision, MLOps deployment, and AI governance frameworks.',
					'image_id'    => $media['ug'],
				),
				array(
					'id'          => 'sec_msc_ai_thesis',
					'title'       => 'Summer Research Thesis',
					'description' => 'Complete a three-month applied research project supervised jointly by Aberdeen UK faculty and Mumbai AI industry partners.',
					'image_id'    => 0,
				),
			),
		),
		array(
			'slug'     => 'mba-global-strategic-leadership',
			'title'    => 'MBA Global Strategic Leadership',
			'type'     => 'postgraduate',
			'image'    => $media['alumni'],
			'year'     => '2025-26',
			'duration' => '1 Year',
			'content'  => 'Designed for ambitious mid-career leaders seeking C-suite readiness, the Aberdeen MBA blends corporate strategy, digital innovation, and global leadership immersion.',
			'sections' => array(
				array(
					'id'          => 'sec_mba_boardroom',
					'title'       => 'Executive Boardroom & Global Immersion',
					'description' => 'Includes live boardroom simulations, international study week opportunities, and 1-on-1 executive leadership coaching.',
					'image_id'    => $media['pg'],
				),
			),
		),
		array(
			'slug'     => 'msc-international-banking-finance',
			'title'    => 'MSc International Banking & Finance',
			'type'     => 'postgraduate',
			'image'    => $media['sealink'],
			'year'     => '2025-26',
			'duration' => '1 Year',
			'content'  => 'Prepare for senior roles in investment banking, asset management, and fintech risk analytics with quantitative finance modules aligned to global CFA standards.',
			'sections' => array(
				array(
					'id'          => 'sec_ibf_modules',
					'title'       => 'Portfolio Theory, Risk & FinTech',
					'description' => 'Covers fixed-income securities, algorithmic risk management, M&A valuation, and cross-border banking regulation.',
					'image_id'    => $media['careers'],
				),
			),
		),
		array(
			'slug'     => 'msc-sustainable-energy-clean-technology',
			'title'    => 'MSc Sustainable Energy & Clean Technology',
			'type'     => 'postgraduate',
			'image'    => $media['tower'],
			'year'     => '2025-26',
			'duration' => '1 Year',
			'content'  => 'Drawing on Aberdeen\'s global reputation as an energy transition pioneer, this interdisciplinary MSc tackles renewable grids, green hydrogen, carbon capture, and energy economics.',
			'sections' => array(
				array(
					'id'          => 'sec_se_transition',
					'title'       => 'Energy Transition & Grid Decarbonisation',
					'description' => 'Combines engineering feasibility analysis with climate finance and policy design for net-zero infrastructure across India and Europe.',
					'image_id'    => $media['news'],
				),
			),
		),
		array(
			'slug'     => 'msc-data-analytics-business-intelligence',
			'title'    => 'MSc Data Analytics & Business Intelligence',
			'type'     => 'postgraduate',
			'image'    => $media['why'],
			'year'     => '2025-26',
			'duration' => '1 Year',
			'content'  => 'Bridge technical data science and executive decision-making. Learn predictive analytics, enterprise BI architecture, and data-driven product strategy.',
			'sections' => array(
				array(
					'id'          => 'sec_dabi_capstone',
					'title'       => 'Enterprise Analytics Capstone',
					'description' => 'Partner directly with leading Mumbai enterprises to build end-to-end decision dashboards and predictive customer models.',
					'image_id'    => $media['why'],
				),
			),
		),
	);

	$stats = array(
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
	);

	foreach ( $programs as $index => $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'program' );

		if ( $existing instanceof WP_Post && ! $force ) {
			$stats['skipped']++;
			continue;
		}

		$post_arr = array(
			'post_type'    => 'program',
			'post_status'  => 'publish',
			'post_title'   => $item['title'],
			'post_name'    => $item['slug'],
			'post_content' => wp_kses_post( $item['content'] ),
			'post_excerpt' => wp_trim_words( $item['content'], 26 ),
			'menu_order'   => $index + 1,
		);

		if ( $existing instanceof WP_Post ) {
			$post_arr['ID'] = $existing->ID;
			$post_id        = wp_update_post( $post_arr, true );
			$is_update      = true;
		} else {
			$post_id   = wp_insert_post( $post_arr, true );
			$is_update = false;
		}

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		wp_set_object_terms( $post_id, $item['type'], 'program-type', false );

		if ( ! empty( $item['image'] ) ) {
			set_post_thumbnail( $post_id, absint( $item['image'] ) );
		}

		update_post_meta( $post_id, 'program_academic_year', aberdeen_sanitize_program_text_meta( $item['year'] ) );
		update_post_meta( $post_id, 'program_duration', aberdeen_sanitize_program_text_meta( $item['duration'] ) );

		$sections_prepared = array();
		foreach ( $item['sections'] as $sec ) {
			$sec_img_id  = ! empty( $sec['image_id'] ) ? absint( $sec['image_id'] ) : 0;
			$sec_img_url = $sec_img_id ? wp_get_attachment_image_url( $sec_img_id, 'large' ) : '';
			$sections_prepared[] = array(
				'id'          => $sec['id'],
				'title'       => $sec['title'],
				'description' => $sec['description'],
				'image_id'    => $sec_img_id,
				'image_url'   => $sec_img_url ? $sec_img_url : '',
			);
		}
		update_post_meta( $post_id, 'program_content_sections', aberdeen_sanitize_content_sections( $sections_prepared ) );

		if ( $is_update ) {
			$stats['updated']++;
		} else {
			$stats['created']++;
		}
	}

	aberdeen_flush_program_caches();

	return $stats;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'aberdeen seed',
		/**
		 * Seed 10 sample Undergraduate and Postgraduate programmes with media and metadata.
		 *
		 * ## OPTIONS
		 *
		 * [--force]
		 * : Update existing seeded programmes matched by slug.
		 *
		 * ## EXAMPLES
		 *
		 *     wp aberdeen seed
		 *     wp aberdeen seed --force
		 */
		function ( $args, $assoc_args ) {
			$force  = isset( $assoc_args['force'] );
			$result = aberdeen_seed_sample_programs( $force );
			WP_CLI::success(
				sprintf(
					'Programmes seeded — created: %d, updated: %d, skipped: %d.',
					$result['created'],
					$result['updated'],
					$result['skipped']
				)
			);
		}
	);
}
