<?php
/**
 * WordPress Customizer Settings for Adarsh Hindi Vidyalaya
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer Panel, Sections, and Controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function ahv_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'ahv_theme_panel',
		array(
			'title'       => __( 'Vidyalaya Settings (Editable Theme)', 'adarsh-hindi-vidyalaya' ),
			'description' => __( 'Edit school identity, contact info, hero slider, stats, and section texts.', 'adarsh-hindi-vidyalaya' ),
			'priority'    => 25,
		)
	);

	// 1. School Identity & Contact Section
	$wp_customize->add_section(
		'ahv_identity_section',
		array(
			'title' => __( 'School Identity & Contact', 'adarsh-hindi-vidyalaya' ),
			'panel' => 'ahv_theme_panel',
		)
	);

	$identity_fields = array(
		'ahv_school_name'        => array( 'School Name', 'ADARSH HINDI VIDYALAYA', 'text' ),
		'ahv_motto'              => array( 'Sanskrit Motto', '|| ज्ञानेन प्रकाशते जगत ||', 'text' ),
		'ahv_motto_english'      => array( 'Motto English Translation', '"Knowledge Illuminates the World"', 'text' ),
		'ahv_medium_badge'       => array( 'Medium Badge', 'Hindi Medium', 'text' ),
		'ahv_admissions_badge'   => array( 'Admissions Badge Text', 'Admissions Open 2026-27', 'text' ),
		'ahv_topbar_subtitle'    => array( 'Top Bar Subtitle', 'Nursery to Class 12 (Hindi Medium)', 'text' ),
		'ahv_phone_display'      => array( 'Phone Display', '+91 88668 83591', 'text' ),
		'ahv_whatsapp_number'    => array( 'WhatsApp Number (digits with country code)', '918866883591', 'text' ),
		'ahv_inquiry_email'      => array( 'Inquiry Notification Email (optional)', '', 'email' ),
		'ahv_instagram_handle'   => array( 'Instagram Handle', '@adarshhindividhyalay', 'text' ),
		'ahv_instagram_url'      => array( 'Instagram URL', 'https://www.instagram.com/adarshhindividhyalay/', 'url' ),
		'ahv_maps_url'           => array( 'Google Maps Share Link', 'https://maps.app.goo.gl/euPs2gkvUQuGgQHE7', 'url' ),
		'ahv_maps_embed_url'     => array( 'Google Maps Embed URL', 'https://maps.google.com/maps?q=21.2131752,72.8707102&t=&z=17&ie=UTF8&iwloc=&output=embed', 'url' ),
		'ahv_office_timings'     => array( 'School & Office Timings', 'Monday – Saturday: 07:30 AM – 01:30 PM (Office open till 03:00 PM)', 'text' ),
		'ahv_location_address'   => array( 'Campus Location Description', 'Adarsh Hindi Vidyalaya Campus — Click "Open in Google Maps" to get exact turn-by-turn navigation.', 'textarea' ),
	);

	foreach ( $identity_fields as $id => $cfg ) {
		ahv_add_customizer_control( $wp_customize, 'ahv_identity_section', $id, $cfg[0], $cfg[1], $cfg[2] );
	}

	// 2. Hero & Slider Section
	$wp_customize->add_section(
		'ahv_hero_section',
		array(
			'title' => __( 'Hero Section & Campus Slider', 'adarsh-hindi-vidyalaya' ),
			'panel' => 'ahv_theme_panel',
		)
	);

	$hero_fields = array(
		'ahv_hero_heading_line1' => array( 'Hero Heading Line 1', 'Illuminating Young Minds with', 'text' ),
		'ahv_hero_heading_grad'  => array( 'Hero Gradient Highlight', 'Knowledge, Sanskar & Excellence', 'text' ),
		'ahv_hero_hindi_quote'   => array( 'Hero Hindi Quote', '"हिंदी माध्यम में गुणवत्तापूर्ण शिक्षा, भारतीय संस्कार और आधुनिक ज्ञान का संगम"', 'text' ),
		'ahv_hero_description'   => array( 'Hero Description', 'Welcome to Adarsh Hindi Vidyalaya — a trusted Hindi Medium School where strong mother-tongue conceptual learning meets Spoken English, smart digital classrooms, and disciplined character building from Nursery to Class 12.', 'textarea' ),
		'ahv_hero_cta_text'      => array( 'Primary CTA Button Text', 'Apply for Admission 2026-27', 'text' ),
		// Slide 1
		'ahv_slide1_img'         => array( 'Slide 1 Image URL', 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1600&q=80', 'url' ),
		'ahv_slide1_badge'       => array( 'Slide 1 Badge', 'Disciplined Campus', 'text' ),
		'ahv_slide1_title'       => array( 'Slide 1 Title', 'Inspiring Learning Environment', 'text' ),
		'ahv_slide1_desc'        => array( 'Slide 1 Description', 'Morning prayer assemblies, bright airy classrooms, and values that shape confident future citizens.', 'textarea' ),
		// Slide 2
		'ahv_slide2_img'         => array( 'Slide 2 Image URL', 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80', 'url' ),
		'ahv_slide2_badge'       => array( 'Slide 2 Badge', 'Smart Education', 'text' ),
		'ahv_slide2_title'       => array( 'Slide 2 Title', 'Interactive Classrooms & Caring Faculty', 'text' ),
		'ahv_slide2_desc'        => array( 'Slide 2 Description', 'Personal attention to every student with modern audio-visual teaching aids and regular parent updates.', 'textarea' ),
		// Slide 3
		'ahv_slide3_img'         => array( 'Slide 3 Image URL', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=80', 'url' ),
		'ahv_slide3_badge'       => array( 'Slide 3 Badge', 'Practical Labs', 'text' ),
		'ahv_slide3_title'       => array( 'Slide 3 Title', 'Science, Computer & Activity Labs', 'text' ),
		'ahv_slide3_desc'        => array( 'Slide 3 Description', 'Hands-on experiments, digital literacy, and creative co-curricular activities for all-round growth.', 'textarea' ),
	);

	foreach ( $hero_fields as $id => $cfg ) {
		if ( in_array( $id, array( 'ahv_slide1_img', 'ahv_slide2_img', 'ahv_slide3_img' ), true ) ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $cfg[1],
					'sanitize_callback' => 'esc_url_raw',
					'transport'         => 'refresh',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					$id,
					array(
						'label'   => $cfg[0],
						'section' => 'ahv_hero_section',
					)
				)
			);
		} else {
			ahv_add_customizer_control( $wp_customize, 'ahv_hero_section', $id, $cfg[0], $cfg[1], $cfg[2] );
		}
	}

	// 3. Animated Stats Strip
	$wp_customize->add_section(
		'ahv_stats_section',
		array(
			'title' => __( 'Animated Stats Counters', 'adarsh-hindi-vidyalaya' ),
			'panel' => 'ahv_theme_panel',
		)
	);

	$stat_defaults = array(
		1 => array( '100', '%', 'Board Result Focus', 'Dedicated Academic Mentoring' ),
		2 => array( '25', '+ Yrs', 'Educational Trust', 'Trusted by Thousands of Parents' ),
		3 => array( '2000', '+', 'Happy Students', 'Nursery to Higher Secondary' ),
		4 => array( '45', '+', 'Qualified Teachers', 'Experienced & Caring Mentors' ),
	);

	foreach ( $stat_defaults as $i => $d ) {
		ahv_add_customizer_control( $wp_customize, 'ahv_stats_section', "ahv_stat{$i}_num", "Stat {$i} Number", $d[0], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_stats_section', "ahv_stat{$i}_suffix", "Stat {$i} Suffix", $d[1], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_stats_section', "ahv_stat{$i}_label", "Stat {$i} Label", $d[2], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_stats_section', "ahv_stat{$i}_sub", "Stat {$i} Sub-label", $d[3], 'text' );
	}

	// 4. Section Headings & Footer
	$wp_customize->add_section(
		'ahv_sections_text',
		array(
			'title' => __( 'About, Sections & Footer Text', 'adarsh-hindi-vidyalaya' ),
			'panel' => 'ahv_theme_panel',
		)
	);

	$section_fields = array(
		'ahv_about_heading'       => array( 'About Section Heading', 'Where Tradition Meets Modern Education', 'text' ),
		'ahv_about_desc'          => array( 'About Section Description', 'At Adarsh Hindi Vidyalaya, we believe every child carries immense potential. Rooted in Indian cultural values (Sanskar) and guided by our motto ज्ञानेन प्रकाशते जगत, we blend strong Hindi medium academic fundamentals with English proficiency, computer literacy, and real-world confidence.', 'textarea' ),
		'ahv_academics_heading'   => array( 'Academics Heading', 'Structured Learning Journey', 'text' ),
		'ahv_academics_hindi'     => array( 'Academics Hindi Subtitle', 'नर्सरी से कक्षा 12 तक — हर पड़ाव पर उज्ज्वल भविष्य की तैयारी', 'text' ),
		'ahv_facilities_heading'  => array( 'Facilities Heading', 'Safe, Clean & Future-Ready Campus', 'text' ),
		'ahv_activities_heading'  => array( 'Activities Heading', 'Activities, Seminars & School Trips', 'text' ),
		'ahv_admission_heading'   => array( 'Admission Form Heading', 'Admission Inquiry Form', 'text' ),
		'ahv_admission_hindi'     => array( 'Admission Hindi Subtitle', 'प्रवेश प्रारंभ 2026-27 — अपने बच्चे के उज्ज्वल भविष्य के लिए आज ही संपर्क करें।', 'text' ),
		'ahv_footer_desc'         => array( 'Footer Description', 'Dedicated to nurturing academic excellence, moral values (Sanskar), and holistic student development in Hindi Medium education.', 'textarea' ),
		'ahv_footer_hindi'        => array( 'Footer Hindi Tagline', 'आदर्श हिंदी विद्यालय — शिक्षा, संस्कार और सफलता का विश्वास।', 'text' ),
		'ahv_footer_copyright'    => array( 'Footer Copyright Text', '© 2026 Adarsh Hindi Vidyalaya. All Rights Reserved.', 'text' ),
	);

	foreach ( $section_fields as $id => $cfg ) {
		ahv_add_customizer_control( $wp_customize, 'ahv_sections_text', $id, $cfg[0], $cfg[1], $cfg[2] );
	}

	// 5. Marquee Ribbon Items
	$wp_customize->add_section(
		'ahv_marquee_section',
		array(
			'title' => __( 'Marquee Ribbon Items', 'adarsh-hindi-vidyalaya' ),
			'panel' => 'ahv_theme_panel',
		)
	);

	$marquee_defaults = array(
		1 => '|| ज्ञानेन प्रकाशते जगत ||',
		2 => 'आदर्श हिंदी विद्यालय — नर्सरी से कक्षा 12 (हिंदी माध्यम)',
		3 => 'Admissions Open 2026-27 (Limited Seats)',
		4 => 'संस्कार, अनुशासन एवं स्मार्ट क्लासरूम',
		5 => 'Spoken English & Practical Computer Labs',
	);
	foreach ( $marquee_defaults as $i => $val ) {
		ahv_add_customizer_control( $wp_customize, 'ahv_marquee_section', "ahv_marquee_{$i}", "Marquee Item {$i}", $val, 'text' );
	}

	// 6. About Feature Cards (4 Cards)
	$wp_customize->add_section(
		'ahv_about_cards_section',
		array(
			'title' => __( 'About Feature Cards (4 Cards)', 'adarsh-hindi-vidyalaya' ),
			'panel' => 'ahv_theme_panel',
		)
	);

	$about_cards = array(
		1 => array( '📘 मातृभाषा में मज़बूत नींव', 'Hindi medium conceptual clarity makes Science, Maths, and Board exams natural and stress-free.' ),
		2 => array( '🙏 संस्कार और अनुशासन', 'Respect for elders, daily prayer assembly, teamwork, and ethical habits built every day.' ),
		3 => array( '💻 Digital & Spoken English', 'Dedicated Spoken English practice, computer lab sessions, and smart board audio-visual learning.' ),
		4 => array( '🤝 अभिभावक-शिक्षक संवाद', 'Regular progress reviews, WhatsApp updates, and open parent-teacher consultations.' ),
	);
	foreach ( $about_cards as $i => $c ) {
		ahv_add_customizer_control( $wp_customize, 'ahv_about_cards_section', "ahv_about_card{$i}_title", "Card {$i} Title", $c[0], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_about_cards_section', "ahv_about_card{$i}_desc", "Card {$i} Description", $c[1], 'textarea' );
	}

	// 7. Academic Wings (4 Cards)
	$wp_customize->add_section(
		'ahv_academics_cards_section',
		array(
			'title' => __( 'Academic Wings (4 Cards)', 'adarsh-hindi-vidyalaya' ),
			'panel' => 'ahv_theme_panel',
		)
	);

	$wings = array(
		1 => array( '🎨', 'Balvatika', 'Pre-Primary Wing', 'Nursery, Jr. KG & Sr. KG. Play-way learning, phonics, storytelling, art & craft, and joyful motor skill development.', 'Enquire for Balvatika →' ),
		2 => array( '📖', 'Std 1 to 5', 'Primary Section', 'Strong foundation in Hindi, Mathematics, Environmental Studies, English, and foundational computer skills.', 'Enquire for Primary →' ),
		3 => array( '🔬', 'Std 6 to 10 SSC', 'Secondary Wing', 'Focused Science, Mathematics, Social Studies & Board exam preparation with weekly unit tests & doubt-solving.', 'Enquire for Secondary →' ),
		4 => array( '🎓', 'Std 11 & 12 HSC', 'Higher Secondary', 'Commerce & Arts / Science streams with career guidance, practical lab mastery, and 100% board result mentoring.', 'Enquire for HSC →' ),
	);
	foreach ( $wings as $i => $w ) {
		ahv_add_customizer_control( $wp_customize, 'ahv_academics_cards_section', "ahv_wing{$i}_icon", "Wing {$i} Icon/Emoji", $w[0], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_academics_cards_section', "ahv_wing{$i}_badge", "Wing {$i} Badge", $w[1], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_academics_cards_section', "ahv_wing{$i}_title", "Wing {$i} Title", $w[2], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_academics_cards_section', "ahv_wing{$i}_desc", "Wing {$i} Description", $w[3], 'textarea' );
		ahv_add_customizer_control( $wp_customize, 'ahv_academics_cards_section', "ahv_wing{$i}_cta", "Wing {$i} Link Text", $w[4], 'text' );
	}

	// 8. Campus Facilities (6 Cards)
	$wp_customize->add_section(
		'ahv_facilities_cards_section',
		array(
			'title' => __( 'Campus Facilities (6 Cards)', 'adarsh-hindi-vidyalaya' ),
			'panel' => 'ahv_theme_panel',
		)
	);

	$facilities = array(
		1 => array( '🖥️', 'Smart Digital Classrooms', 'Well-ventilated, bright classrooms equipped with audio-visual aids to make complex concepts crystal clear.' ),
		2 => array( '⚗️', 'Science & Computer Labs', 'Hands-on science apparatus and modern computer workstations so students learn by doing.' ),
		3 => array( '📹', '24x7 CCTV & Campus Security', 'Complete CCTV surveillance, verified staff, and gated entry-exit monitoring for total parent peace of mind.' ),
		4 => array( '📚', 'Rich Vidyalaya Library', 'Curated collection of Hindi, English, reference, and story books to cultivate lifelong reading habits.' ),
		5 => array( '💧', 'RO Water & Hygiene', 'Clean RO purified drinking water stations and sanitized, hygienic washrooms maintained daily.' ),
		6 => array( '🏆', 'Sports, Yoga & Cultural Stage', 'Regular yoga sessions, indoor/outdoor games, annual day, and cultural competitions to build confidence.' ),
	);
	foreach ( $facilities as $i => $f ) {
		ahv_add_customizer_control( $wp_customize, 'ahv_facilities_cards_section', "ahv_fac{$i}_icon", "Facility {$i} Icon/Emoji", $f[0], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_facilities_cards_section', "ahv_fac{$i}_title", "Facility {$i} Title", $f[1], 'text' );
		ahv_add_customizer_control( $wp_customize, 'ahv_facilities_cards_section', "ahv_fac{$i}_desc", "Facility {$i} Description", $f[2], 'textarea' );
	}
}
add_action( 'customize_register', 'ahv_customize_register' );

/**
 * Helper to register a Customizer setting + control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $section      Section ID.
 * @param string               $id           Setting ID.
 * @param string               $label        Control label.
 * @param mixed                $default      Default value.
 * @param string               $type         Control type.
 */
function ahv_add_customizer_control( $wp_customize, $section, $id, $label, $default, $type = 'text' ) {
	$sanitize = 'sanitize_text_field';
	if ( 'textarea' === $type ) {
		$sanitize = 'sanitize_textarea_field';
	} elseif ( 'url' === $type ) {
		$sanitize = 'esc_url_raw';
	} elseif ( 'email' === $type ) {
		$sanitize = 'sanitize_email';
	}

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		$id,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		)
	);
}
