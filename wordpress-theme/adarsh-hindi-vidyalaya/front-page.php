<?php
/**
 * Front Page Template — 100% Dynamic WordPress Conversion
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ahv_school_name   = ahv_get_option( 'ahv_school_name', 'ADARSH HINDI VIDYALAYA' );
$ahv_motto         = ahv_get_option( 'ahv_motto', '|| ज्ञानेन प्रकाशते जगत ||' );
$ahv_motto_en      = ahv_get_option( 'ahv_motto_english', '"Knowledge Illuminates the World"' );
$ahv_adm_badge     = ahv_get_option( 'ahv_admissions_badge', 'Admissions Open 2026-27' );
$ahv_phone_disp    = ahv_get_option( 'ahv_phone_display', '+91 88668 83591' );
$ahv_ig_handle     = ahv_get_option( 'ahv_instagram_handle', '@adarshhindividhyalay' );
$ahv_ig_url        = ahv_get_option( 'ahv_instagram_url', 'https://www.instagram.com/adarshhindividhyalay/' );
$ahv_maps_url      = ahv_get_option( 'ahv_maps_url', 'https://maps.app.goo.gl/euPs2gkvUQuGgQHE7' );
$ahv_maps_embed    = ahv_get_option( 'ahv_maps_embed_url', 'https://maps.google.com/maps?q=21.2131752,72.8707102&t=&z=17&ie=UTF8&iwloc=&output=embed' );
$ahv_timings       = ahv_get_option( 'ahv_office_timings', 'Monday – Saturday: 07:30 AM – 01:30 PM (Office open till 03:00 PM)' );
$ahv_loc_addr      = ahv_get_option( 'ahv_location_address', 'Adarsh Hindi Vidyalaya Campus — Click "Open in Google Maps" to get exact turn-by-turn navigation.' );
$ahv_logo_url      = ahv_get_logo_url();

$ahv_hero_line1    = ahv_get_option( 'ahv_hero_heading_line1', 'Illuminating Young Minds with' );
$ahv_hero_grad     = ahv_get_option( 'ahv_hero_heading_grad', 'Knowledge, Sanskar & Excellence' );
$ahv_hero_quote    = ahv_get_option( 'ahv_hero_hindi_quote', '"हिंदी माध्यम में गुणवत्तापूर्ण शिक्षा, भारतीय संस्कार और आधुनिक ज्ञान का संगम"' );
$ahv_hero_desc     = ahv_get_option( 'ahv_hero_description', 'Welcome to Adarsh Hindi Vidyalaya — a trusted Hindi Medium School where strong mother-tongue conceptual learning meets Spoken English, smart digital classrooms, and disciplined character building from Nursery to Class 12.' );
$ahv_hero_cta      = ahv_get_option( 'ahv_hero_cta_text', 'Apply for Admission 2026-27' );

$ahv_slides = array(
	array(
		'img'   => ahv_get_option( 'ahv_slide1_img', 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1600&q=80' ),
		'badge' => ahv_get_option( 'ahv_slide1_badge', 'Disciplined Campus' ),
		'bg'    => 'bg-amber-400',
		'title' => ahv_get_option( 'ahv_slide1_title', 'Inspiring Learning Environment' ),
		'desc'  => ahv_get_option( 'ahv_slide1_desc', 'Morning prayer assemblies, bright airy classrooms, and values that shape confident future citizens.' ),
	),
	array(
		'img'   => ahv_get_option( 'ahv_slide2_img', 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80' ),
		'badge' => ahv_get_option( 'ahv_slide2_badge', 'Smart Education' ),
		'bg'    => 'bg-sky-400',
		'title' => ahv_get_option( 'ahv_slide2_title', 'Interactive Classrooms & Caring Faculty' ),
		'desc'  => ahv_get_option( 'ahv_slide2_desc', 'Personal attention to every student with modern audio-visual teaching aids and regular parent updates.' ),
	),
	array(
		'img'   => ahv_get_option( 'ahv_slide3_img', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=80' ),
		'badge' => ahv_get_option( 'ahv_slide3_badge', 'Practical Labs' ),
		'bg'    => 'bg-emerald-400',
		'title' => ahv_get_option( 'ahv_slide3_title', 'Science, Computer & Activity Labs' ),
		'desc'  => ahv_get_option( 'ahv_slide3_desc', 'Hands-on experiments, digital literacy, and creative co-curricular activities for all-round growth.' ),
	),
);

$ahv_stats = array(
	array(
		'num'    => ahv_get_option( 'ahv_stat1_num', '100' ),
		'suffix' => ahv_get_option( 'ahv_stat1_suffix', '%' ),
		'label'  => ahv_get_option( 'ahv_stat1_label', 'Board Result Focus' ),
		'sub'    => ahv_get_option( 'ahv_stat1_sub', 'Dedicated Academic Mentoring' ),
		'border' => 'border-blue-100',
		'color'  => 'text-blue-700',
	),
	array(
		'num'    => ahv_get_option( 'ahv_stat2_num', '25' ),
		'suffix' => ahv_get_option( 'ahv_stat2_suffix', '+ Yrs' ),
		'label'  => ahv_get_option( 'ahv_stat2_label', 'Educational Trust' ),
		'sub'    => ahv_get_option( 'ahv_stat2_sub', 'Trusted by Thousands of Parents' ),
		'border' => 'border-amber-100',
		'color'  => 'text-amber-600',
	),
	array(
		'num'    => ahv_get_option( 'ahv_stat3_num', '2000' ),
		'suffix' => ahv_get_option( 'ahv_stat3_suffix', '+' ),
		'label'  => ahv_get_option( 'ahv_stat3_label', 'Happy Students' ),
		'sub'    => ahv_get_option( 'ahv_stat3_sub', 'Nursery to Higher Secondary' ),
		'border' => 'border-emerald-100',
		'color'  => 'text-emerald-600',
	),
	array(
		'num'    => ahv_get_option( 'ahv_stat4_num', '45' ),
		'suffix' => ahv_get_option( 'ahv_stat4_suffix', '+' ),
		'label'  => ahv_get_option( 'ahv_stat4_label', 'Qualified Teachers' ),
		'sub'    => ahv_get_option( 'ahv_stat4_sub', 'Experienced & Caring Mentors' ),
		'border' => 'border-sky-100',
		'color'  => 'text-sky-600',
	),
);

$ahv_marquee_items = array(
	ahv_get_option( 'ahv_marquee_1', '|| ज्ञानेन प्रकाशते जगत ||' ),
	ahv_get_option( 'ahv_marquee_2', 'आदर्श हिंदी विद्यालय — नर्सरी से कक्षा 12 (हिंदी माध्यम)' ),
	ahv_get_option( 'ahv_marquee_3', 'Admissions Open 2026-27 (Limited Seats)' ),
	ahv_get_option( 'ahv_marquee_4', 'संस्कार, अनुशासन एवं स्मार्ट क्लासरूम' ),
	ahv_get_option( 'ahv_marquee_5', 'Spoken English & Practical Computer Labs' ),
);

$ahv_about_cards = array(
	array(
		'title' => ahv_get_option( 'ahv_about_card1_title', '📘 मातृभाषा में मज़बूत नींव' ),
		'desc'  => ahv_get_option( 'ahv_about_card1_desc', 'Hindi medium conceptual clarity makes Science, Maths, and Board exams natural and stress-free.' ),
		'wrap'  => 'bg-blue-50/70 border-blue-100',
		'tcol'  => 'text-blue-900',
	),
	array(
		'title' => ahv_get_option( 'ahv_about_card2_title', '🙏 संस्कार और अनुशासन' ),
		'desc'  => ahv_get_option( 'ahv_about_card2_desc', 'Respect for elders, daily prayer assembly, teamwork, and ethical habits built every day.' ),
		'wrap'  => 'bg-amber-50/70 border-amber-100',
		'tcol'  => 'text-amber-900',
	),
	array(
		'title' => ahv_get_option( 'ahv_about_card3_title', '💻 Digital & Spoken English' ),
		'desc'  => ahv_get_option( 'ahv_about_card3_desc', 'Dedicated Spoken English practice, computer lab sessions, and smart board audio-visual learning.' ),
		'wrap'  => 'bg-emerald-50/70 border-emerald-100',
		'tcol'  => 'text-emerald-900',
	),
	array(
		'title' => ahv_get_option( 'ahv_about_card4_title', '🤝 अभिभावक-शिक्षक संवाद' ),
		'desc'  => ahv_get_option( 'ahv_about_card4_desc', 'Regular progress reviews, WhatsApp updates, and open parent-teacher consultations.' ),
		'wrap'  => 'bg-sky-50/70 border-sky-100',
		'tcol'  => 'text-sky-900',
	),
);

$ahv_wings = array(
	array(
		'icon'   => ahv_get_option( 'ahv_wing1_icon', '🎨' ),
		'badge'  => ahv_get_option( 'ahv_wing1_badge', 'Balvatika' ),
		'title'  => ahv_get_option( 'ahv_wing1_title', 'Pre-Primary Wing' ),
		'desc'   => ahv_get_option( 'ahv_wing1_desc', 'Nursery, Jr. KG & Sr. KG. Play-way learning, phonics, storytelling, art & craft, and joyful motor skill development.' ),
		'cta'    => ahv_get_option( 'ahv_wing1_cta', 'Enquire for Balvatika →' ),
		'border' => 'border-amber-200/80',
		'ibadge' => 'bg-amber-50 text-amber-600 border-amber-100',
		'pbadge' => 'text-amber-700 bg-amber-50',
		'lcol'   => 'text-amber-700',
	),
	array(
		'icon'   => ahv_get_option( 'ahv_wing2_icon', '📖' ),
		'badge'  => ahv_get_option( 'ahv_wing2_badge', 'Std 1 to 5' ),
		'title'  => ahv_get_option( 'ahv_wing2_title', 'Primary Section' ),
		'desc'   => ahv_get_option( 'ahv_wing2_desc', 'Strong foundation in Hindi, Mathematics, Environmental Studies, English, and foundational computer skills.' ),
		'cta'    => ahv_get_option( 'ahv_wing2_cta', 'Enquire for Primary →' ),
		'border' => 'border-sky-200/80',
		'ibadge' => 'bg-sky-50 text-sky-600 border-sky-100',
		'pbadge' => 'text-sky-700 bg-sky-50',
		'lcol'   => 'text-sky-700',
	),
	array(
		'icon'   => ahv_get_option( 'ahv_wing3_icon', '🔬' ),
		'badge'  => ahv_get_option( 'ahv_wing3_badge', 'Std 6 to 10 SSC' ),
		'title'  => ahv_get_option( 'ahv_wing3_title', 'Secondary Wing' ),
		'desc'   => ahv_get_option( 'ahv_wing3_desc', 'Focused Science, Mathematics, Social Studies & Board exam preparation with weekly unit tests & doubt-solving.' ),
		'cta'    => ahv_get_option( 'ahv_wing3_cta', 'Enquire for Secondary →' ),
		'border' => 'border-blue-200/80',
		'ibadge' => 'bg-blue-50 text-blue-700 border-blue-100',
		'pbadge' => 'text-blue-700 bg-blue-50',
		'lcol'   => 'text-blue-700',
	),
	array(
		'icon'   => ahv_get_option( 'ahv_wing4_icon', '🎓' ),
		'badge'  => ahv_get_option( 'ahv_wing4_badge', 'Std 11 & 12 HSC' ),
		'title'  => ahv_get_option( 'ahv_wing4_title', 'Higher Secondary' ),
		'desc'   => ahv_get_option( 'ahv_wing4_desc', 'Commerce & Arts / Science streams with career guidance, practical lab mastery, and 100% board result mentoring.' ),
		'cta'    => ahv_get_option( 'ahv_wing4_cta', 'Enquire for HSC →' ),
		'border' => 'border-emerald-200/80',
		'ibadge' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
		'pbadge' => 'text-emerald-700 bg-emerald-50',
		'lcol'   => 'text-emerald-700',
	),
);

$ahv_facilities = array(
	array(
		'icon'  => ahv_get_option( 'ahv_fac1_icon', '🖥️' ),
		'title' => ahv_get_option( 'ahv_fac1_title', 'Smart Digital Classrooms' ),
		'desc'  => ahv_get_option( 'ahv_fac1_desc', 'Well-ventilated, bright classrooms equipped with audio-visual aids to make complex concepts crystal clear.' ),
	),
	array(
		'icon'  => ahv_get_option( 'ahv_fac2_icon', '⚗️' ),
		'title' => ahv_get_option( 'ahv_fac2_title', 'Science & Computer Labs' ),
		'desc'  => ahv_get_option( 'ahv_fac2_desc', 'Hands-on science apparatus and modern computer workstations so students learn by doing.' ),
	),
	array(
		'icon'  => ahv_get_option( 'ahv_fac3_icon', '📹' ),
		'title' => ahv_get_option( 'ahv_fac3_title', '24x7 CCTV & Campus Security' ),
		'desc'  => ahv_get_option( 'ahv_fac3_desc', 'Complete CCTV surveillance, verified staff, and gated entry-exit monitoring for total parent peace of mind.' ),
	),
	array(
		'icon'  => ahv_get_option( 'ahv_fac4_icon', '📚' ),
		'title' => ahv_get_option( 'ahv_fac4_title', 'Rich Vidyalaya Library' ),
		'desc'  => ahv_get_option( 'ahv_fac4_desc', 'Curated collection of Hindi, English, reference, and story books to cultivate lifelong reading habits.' ),
	),
	array(
		'icon'  => ahv_get_option( 'ahv_fac5_icon', '💧' ),
		'title' => ahv_get_option( 'ahv_fac5_title', 'RO Water & Hygiene' ),
		'desc'  => ahv_get_option( 'ahv_fac5_desc', 'Clean RO purified drinking water stations and sanitized, hygienic washrooms maintained daily.' ),
	),
	array(
		'icon'  => ahv_get_option( 'ahv_fac6_icon', '🏆' ),
		'title' => ahv_get_option( 'ahv_fac6_title', 'Sports, Yoga & Cultural Stage' ),
		'desc'  => ahv_get_option( 'ahv_fac6_desc', 'Regular yoga sessions, indoor/outdoor games, annual day, and cultural competitions to build confidence.' ),
	),
);

// Dynamic Activities Query (with fallback to default 6 cards)
$ahv_activities_query = new WP_Query(
	array(
		'post_type'      => 'ahv_activity',
		'posts_per_page' => 12,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);

$ahv_default_activities = array(
	array(
		'cat'      => 'trip',
		'cat_name' => 'School Trips',
		'badge'    => '🚌 School Trip',
		'bcol'     => 'text-sky-700',
		'img'      => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=800&q=80',
		'title'    => 'Educational & Science City Tour',
		'desc'     => 'Safe, guided outdoor learning trips to museums, parks, and historical landmarks.',
		'full'     => 'Students exploring science museums, heritage sites, and nature parks with teacher supervision and safe bus transport.',
	),
	array(
		'cat'      => 'seminar',
		'cat_name' => 'Seminars & Workshops',
		'badge'    => '🎤 Seminar',
		'bcol'     => 'text-amber-700',
		'img'      => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80',
		'title'    => 'Board Success & Career Seminar',
		'desc'     => 'Expert guidance on study planning, time management, and future career streams.',
		'full'     => 'Interactive motivational & career counseling seminar for Std 9 to 12 students and parents by experienced mentors.',
	),
	array(
		'cat'      => 'cultural',
		'cat_name' => 'Cultural & Expo',
		'badge'    => '🔬 Science Expo',
		'bcol'     => 'text-emerald-700',
		'img'      => 'https://images.unsplash.com/photo-1567168544813-cc03465b4fa8?auto=format&fit=crop&w=800&q=80',
		'title'    => 'Annual Science & Art Expo',
		'desc'     => 'Working science models, creative craft displays, and hands-on student innovation.',
		'full'     => 'Students presenting working science models, robotics demos, and creative art projects in front of parents.',
	),
	array(
		'cat'      => 'sports',
		'cat_name' => 'Sports & Yoga',
		'badge'    => '🧘 Sports & Yoga',
		'bcol'     => 'text-blue-700',
		'img'      => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=800&q=80',
		'title'    => 'Annual Sports & Yoga Meet',
		'desc'     => 'Building physical fitness, sportsmanship, and healthy daily habits for every grade.',
		'full'     => 'Morning yoga, athletics races, kabaddi, kho-kho, and team spirit competitions on campus.',
	),
	array(
		'cat'      => 'seminar',
		'cat_name' => 'Seminars & Workshops',
		'badge'    => '🤝 Workshop',
		'bcol'     => 'text-amber-700',
		'img'      => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
		'title'    => 'Parenting & Sanskar Workshop',
		'desc'     => 'Partnering with parents for healthy screen habits, reading culture, and confidence.',
		'full'     => 'Interactive session for parents on balancing screen time, study routines, and value-based upbringing.',
	),
	array(
		'cat'      => 'cultural',
		'cat_name' => 'Cultural & Expo',
		'badge'    => '🎭 Cultural Fest',
		'bcol'     => 'text-rose-600',
		'img'      => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80',
		'title'    => 'Annual Cultural & Hindi Diwas',
		'desc'     => 'Stage performances, patriotic parades, poetry recitation, and annual award ceremonies.',
		'full'     => 'Celebration of Independence Day, Republic Day, Hindi Diwas, and Annual Prize Distribution Ceremony.',
	),
);

// Dynamic Reviews Query (with fallback to 3 defaults)
$ahv_reviews_query = new WP_Query(
	array(
		'post_type'      => 'ahv_review',
		'posts_per_page' => 6,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);

$ahv_default_reviews = array(
	array(
		'score'  => '★★★★★',
		'badge'  => 'Parent Review',
		'text'   => '"Teachers give personal attention to every child. My son\'s confidence in both Hindi and English has improved tremendously."',
		'author' => '— Mrs. Sunita Verma (Parent, Std 6)',
		'border' => 'border-blue-100',
		'scol'   => 'text-amber-600',
		'bcol'   => 'bg-blue-50 text-blue-700',
	),
	array(
		'score'  => '🏆 94.6% SSC',
		'badge'  => 'Board Topper',
		'text'   => '"Weekly tests, doubt-solving sessions, and motivational seminars by our teachers helped me score distinction in Board exams."',
		'author' => '— Rohit Gupta (Class 10 Topper)',
		'border' => 'border-emerald-100',
		'scol'   => 'text-emerald-600',
		'bcol'   => 'bg-emerald-50 text-emerald-700',
	),
	array(
		'score'  => '★★★★★',
		'badge'  => 'Parent Review',
		'text'   => '"Very clean campus, disciplined morning assembly, and great focus on Sanskar along with modern computer & science labs."',
		'author' => '— Mr. Rajesh Tiwari (Parent, Std 9)',
		'border' => 'border-sky-100',
		'scol'   => 'text-amber-600',
		'bcol'   => 'bg-sky-50 text-sky-700',
	),
);

// Dynamic FAQs Query (with fallback to 3 defaults)
$ahv_faqs_query = new WP_Query(
	array(
		'post_type'      => 'ahv_faq',
		'posts_per_page' => 15,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
	)
);

$ahv_default_faqs = array(
	array(
		'q' => 'Which classes are offered at ' . $ahv_school_name . '?',
		'a' => 'We offer complete schooling from Pre-Primary (Nursery, Jr. KG, Sr. KG) and Primary (Std 1–8) up to Secondary (Std 9–10) and Higher Secondary (Std 11–12) in Hindi Medium.',
	),
	array(
		'q' => 'How can I apply for admission or visit the school campus?',
		'a' => 'You can fill out the Admission Inquiry Form above or message us directly on WhatsApp at ' . $ahv_phone_disp . '. Parents are welcome to visit the school office Monday to Saturday between 8:00 AM and 2:00 PM.',
	),
	array(
		'q' => 'Is English and Computer education included in Hindi Medium?',
		'a' => 'Yes! Along with strong Hindi medium core subjects, we place special emphasis on English reading/speaking skills, practical computer education, and smart classroom learning.',
	),
);
?>

	<!-- 3. HERO SECTION WITH GRAPHIC MOTION ANIMATIONS & CAMPUS SLIDER -->
	<section class="relative pt-8 sm:pt-14 pb-12 sm:pb-16 overflow-hidden bg-gradient-to-b from-white via-[#F4F8FF] to-[#F8FAFF]">

		<!-- Graphic Motion: Ambient Floating Pastel Orbs -->
		<div class="pointer-events-none absolute -top-24 -left-24 w-72 sm:w-96 h-72 sm:h-96 bg-sky-200/45 rounded-full blur-3xl animate-blob"></div>
		<div class="pointer-events-none absolute top-10 -right-24 w-72 sm:w-96 h-72 sm:h-96 bg-amber-200/40 rounded-full blur-3xl animate-blob animation-delay-2000"></div>
		<div class="pointer-events-none absolute bottom-0 left-1/3 w-64 h-64 bg-emerald-100/45 rounded-full blur-3xl animate-blob animation-delay-4000"></div>

		<!-- Graphic Motion: Subtle Rotating Geometric Sunburst SVG -->
		<div class="pointer-events-none absolute top-8 left-1/2 -translate-x-1/2 opacity-20">
			<svg class="w-[460px] h-[460px] sm:w-[620px] sm:h-[620px] text-sky-400 animate-spin-slow" viewBox="0 0 200 200" fill="none">
				<circle cx="100" cy="100" r="88" stroke="currentColor" stroke-width="0.6" stroke-dasharray="4 6"/>
				<circle cx="100" cy="100" r="68" stroke="#F59E0B" stroke-width="0.6" stroke-dasharray="3 5"/>
				<polygon points="100,14 175,148 25,148" stroke="#1D4ED8" stroke-width="0.5" fill="none"/>
			</svg>
		</div>

		<div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

			<div class="text-center max-w-3xl mx-auto space-y-4 mb-8 sm:mb-12">
				<!-- Floating Crest & Motto Pill -->
				<div class="inline-flex flex-wrap items-center justify-center gap-x-2 gap-y-0.5 px-3.5 sm:px-4 py-1.5 rounded-full bg-white border border-blue-200 shadow-sm text-[11px] sm:text-xs font-bold text-blue-900 animate-float-gentle max-w-full">
					<span class="inline-flex items-center gap-1.5 whitespace-nowrap">
						<span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
						<span class="devanagari-font"><?php echo esc_html( $ahv_motto ); ?></span>
					</span>
					<span class="hidden sm:inline text-blue-300">•</span>
					<span class="text-emerald-700 whitespace-nowrap"><?php echo esc_html( $ahv_adm_badge ); ?></span>
				</div>

				<h1 class="heading-font text-3xl sm:text-5xl lg:text-6xl font-black text-blue-950 tracking-tight leading-[1.12]">
					<?php echo esc_html( $ahv_hero_line1 ); ?> <br class="hidden sm:inline">
					<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-700 via-sky-500 to-amber-500 animate-gradient-text">
						<?php echo esc_html( $ahv_hero_grad ); ?>
					</span>
				</h1>

				<p class="devanagari-font text-sm sm:text-lg font-bold text-blue-800">
					<?php echo esc_html( $ahv_hero_quote ); ?>
				</p>

				<p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto font-normal">
					<?php echo esc_html( $ahv_hero_desc ); ?>
				</p>

				<div class="flex flex-wrap items-center justify-center gap-3 pt-2">
					<a href="#sec-admission" class="btn-shimmer w-full sm:w-auto bg-gradient-to-r from-blue-700 to-sky-600 hover:from-blue-800 hover:to-sky-700 text-white font-bold px-7 py-3.5 rounded-2xl shadow-lg shadow-blue-600/25 transition text-xs sm:text-sm flex items-center justify-center gap-2">
						<span><?php echo esc_html( $ahv_hero_cta ); ?></span>
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
					</a>
					<a href="<?php echo esc_url( ahv_whatsapp_url( 'Namaste! I would like to know more about ' . $ahv_school_name . ' admissions.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold px-6 py-3.5 rounded-2xl transition text-xs sm:text-sm shadow-sm flex items-center justify-center gap-2">
						<span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
						<span>WhatsApp Inquiry</span>
					</a>
					<a href="#sec-location" class="w-full sm:w-auto bg-white hover:bg-blue-50 border border-blue-200 text-blue-800 font-bold px-5 py-3.5 rounded-2xl transition text-xs sm:text-sm shadow-sm flex items-center justify-center gap-2">
						<span>📍 View School Map</span>
					</a>
				</div>
			</div>

			<!-- DYNAMIC CAMPUS PHOTO SLIDER (LIGHT FRAME + SOFT BLUE OVERLAY) -->
			<div class="relative rounded-3xl overflow-hidden border-4 border-white shadow-2xl shadow-blue-900/10 aspect-[16/10] sm:aspect-[21/9] bg-blue-50 group">
				<?php foreach ( $ahv_slides as $idx => $slide ) : ?>
					<div id="slide-<?php echo esc_attr( $idx ); ?>" class="hero-slide <?php echo 0 === $idx ? 'slide-active' : 'slide-hidden'; ?> absolute inset-0 bg-cover bg-center flex items-end p-5 sm:p-10" style="background-image: linear-gradient(to top, rgba(30, 58, 138, 0.85) 0%, rgba(30, 58, 138, 0.28) 55%, rgba(255, 255, 255, 0.05) 100%), url('<?php echo esc_url( $slide['img'] ); ?>');">
						<div class="relative z-10 text-white space-y-1.5 max-w-xl">
							<span class="<?php echo esc_attr( $slide['bg'] ); ?> text-blue-950 font-black px-3 py-0.5 rounded-full text-[10px] uppercase tracking-wider"><?php echo esc_html( $slide['badge'] ); ?></span>
							<h3 class="heading-font text-lg sm:text-3xl font-black"><?php echo esc_html( $slide['title'] ); ?></h3>
							<p class="text-xs sm:text-sm text-sky-100 hidden sm:block"><?php echo esc_html( $slide['desc'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="absolute bottom-4 right-4 z-20 flex items-center gap-2">
					<button onclick="prevSlide()" aria-label="Previous Slide" class="w-8 h-8 rounded-full bg-white/85 hover:bg-white text-blue-900 font-bold flex items-center justify-center shadow transition">‹</button>
					<div class="flex items-center gap-1.5 px-2.5 py-1.5 bg-white/80 backdrop-blur-md rounded-full shadow">
						<span id="dot-0" onclick="goToSlide(0)" class="w-2.5 h-2.5 rounded-full bg-blue-700 cursor-pointer transition"></span>
						<span id="dot-1" onclick="goToSlide(1)" class="w-2.5 h-2.5 rounded-full bg-blue-200 cursor-pointer transition"></span>
						<span id="dot-2" onclick="goToSlide(2)" class="w-2.5 h-2.5 rounded-full bg-blue-200 cursor-pointer transition"></span>
					</div>
					<button onclick="nextSlide()" aria-label="Next Slide" class="w-8 h-8 rounded-full bg-white/85 hover:bg-white text-blue-900 font-bold flex items-center justify-center shadow transition">›</button>
				</div>
			</div>

			<!-- ANIMATED STATS STRIP -->
			<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5 mt-7 reveal">
				<?php foreach ( $ahv_stats as $st ) : ?>
					<div class="p-4 sm:p-5 rounded-2xl bg-white border <?php echo esc_attr( $st['border'] ); ?> shadow-sm text-center card-hover">
						<div class="heading-font font-black <?php echo esc_attr( $st['color'] ); ?> text-2xl sm:text-3xl counter" data-target="<?php echo esc_attr( $st['num'] ); ?>" data-suffix="<?php echo esc_attr( $st['suffix'] ); ?>">
							<?php echo esc_html( $st['num'] . $st['suffix'] ); ?>
						</div>
						<div class="text-xs text-slate-700 font-bold mt-0.5"><?php echo esc_html( $st['label'] ); ?></div>
						<p class="text-[11px] text-slate-400 hidden sm:block"><?php echo esc_html( $st['sub'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
	</section>

	<!-- 4. GRAPHIC MOTION MARQUEE RIBBON -->
	<div class="bg-gradient-to-r from-blue-700 via-sky-600 to-blue-700 text-white py-3 overflow-hidden border-y border-blue-600/20 shadow-inner">
		<div class="marquee-track text-xs sm:text-sm font-bold tracking-wide items-center gap-8">
			<?php for ( $m = 0; $m < 2; $m++ ) : ?>
				<?php foreach ( $ahv_marquee_items as $m_item ) : ?>
					<span class="flex items-center gap-2"><span class="text-amber-300">✦</span> <span class="devanagari-font"><?php echo esc_html( $m_item ); ?></span></span>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>

	<!-- 5. ABOUT VIDYALAYA & CORE PHILOSOPHY -->
	<section id="sec-about" class="py-12 sm:py-16 bg-white">
		<div class="max-w-7xl mx-auto px-4 sm:px-6">
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center reveal">
				<div class="lg:col-span-5 flex justify-center">
					<div class="relative p-6 sm:p-8 rounded-3xl bg-gradient-to-br from-blue-50 via-white to-amber-50 border border-blue-100 shadow-lg max-w-sm w-full text-center space-y-4">
						<img src="<?php echo esc_url( $ahv_logo_url ); ?>" alt="<?php echo esc_attr( $ahv_school_name ); ?> Emblem" class="w-40 h-40 sm:w-48 sm:h-48 mx-auto object-contain rounded-2xl bg-white p-3 shadow-md border border-blue-100 animate-float-gentle">
						<div>
							<h3 class="heading-font font-black text-lg text-blue-950"><?php echo esc_html( $ahv_school_name ); ?></h3>
							<p class="devanagari-font text-sm font-bold text-amber-600 mt-1"><?php echo esc_html( $ahv_motto ); ?></p>
							<p class="text-xs text-slate-500 mt-1 italic"><?php echo esc_html( $ahv_motto_en ); ?></p>
						</div>
					</div>
				</div>

				<div class="lg:col-span-7 space-y-4">
					<span class="inline-block text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-50 border border-blue-200 px-3 py-1 rounded-full">About Our Institution</span>
					<h2 class="heading-font text-2xl sm:text-4xl font-black text-blue-950 leading-tight">
						<?php echo esc_html( ahv_get_option( 'ahv_about_heading', 'Where Tradition Meets Modern Education' ) ); ?>
					</h2>
					<p class="text-sm sm:text-base text-slate-600 leading-relaxed">
						<?php echo esc_html( ahv_get_option( 'ahv_about_desc', 'At Adarsh Hindi Vidyalaya, we believe every child carries immense potential. Rooted in Indian cultural values (Sanskar) and guided by our motto ज्ञानेन प्रकाशते जगत, we blend strong Hindi medium academic fundamentals with English proficiency, computer literacy, and real-world confidence.' ) ); ?>
					</p>

					<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
						<?php foreach ( $ahv_about_cards as $ac ) : ?>
							<div class="p-4 rounded-2xl <?php echo esc_attr( $ac['wrap'] ); ?> border space-y-1 card-hover">
								<div class="font-bold <?php echo esc_attr( $ac['tcol'] ); ?> text-sm"><?php echo esc_html( $ac['title'] ); ?></div>
								<p class="text-xs text-slate-600"><?php echo esc_html( $ac['desc'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 6. ACADEMIC WINGS (NURSERY TO CLASS 12) -->
	<section id="sec-academics" class="py-12 sm:py-16 bg-[#F4F8FF] border-y border-blue-100/80">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-8">
			<div class="text-center max-w-2xl mx-auto space-y-2 reveal">
				<span class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-white border border-blue-200 px-3 py-1 rounded-full">Academic Programs</span>
				<h2 class="heading-font text-2xl sm:text-4xl font-black text-blue-950"><?php echo esc_html( ahv_get_option( 'ahv_academics_heading', 'Structured Learning Journey' ) ); ?></h2>
				<p class="devanagari-font text-xs sm:text-sm font-bold text-blue-800"><?php echo esc_html( ahv_get_option( 'ahv_academics_hindi', 'नर्सरी से कक्षा 12 तक — हर पड़ाव पर उज्ज्वल भविष्य की तैयारी' ) ); ?></p>
				<p class="text-xs sm:text-sm text-slate-600">Age-appropriate Hindi medium curriculum designed to nurture curiosity in early years and academic mastery in board classes.</p>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 reveal">
				<?php foreach ( $ahv_wings as $w ) : ?>
					<div class="bg-white p-6 rounded-3xl border <?php echo esc_attr( $w['border'] ); ?> shadow-sm card-hover flex flex-col justify-between space-y-4">
						<div class="space-y-2.5">
							<div class="w-12 h-12 rounded-2xl <?php echo esc_attr( $w['ibadge'] ); ?> flex items-center justify-center text-2xl border"><?php echo esc_html( $w['icon'] ); ?></div>
							<span class="inline-block text-[10px] font-bold uppercase tracking-wider <?php echo esc_attr( $w['pbadge'] ); ?> px-2.5 py-0.5 rounded-full"><?php echo esc_html( $w['badge'] ); ?></span>
							<h3 class="heading-font text-lg font-extrabold text-blue-950"><?php echo esc_html( $w['title'] ); ?></h3>
							<p class="text-xs text-slate-600 leading-relaxed"><?php echo esc_html( $w['desc'] ); ?></p>
						</div>
						<a href="#sec-admission" class="text-xs font-bold <?php echo esc_attr( $w['lcol'] ); ?> hover:underline flex items-center gap-1"><?php echo esc_html( $w['cta'] ); ?></a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 7. CAMPUS FACILITIES & SAFETY -->
	<section id="sec-facilities" class="py-12 sm:py-16 bg-white">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-8">
			<div class="text-center max-w-2xl mx-auto space-y-2 reveal">
				<span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">Modern Infrastructure</span>
				<h2 class="heading-font text-2xl sm:text-4xl font-black text-blue-950"><?php echo esc_html( ahv_get_option( 'ahv_facilities_heading', 'Safe, Clean & Future-Ready Campus' ) ); ?></h2>
				<p class="text-xs sm:text-sm text-slate-600">Every facility is thoughtfully designed to support safe, joyful, and effective learning.</p>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 reveal">
				<?php foreach ( $ahv_facilities as $fac ) : ?>
					<div class="p-6 rounded-3xl bg-[#F8FAFF] border border-blue-100 card-hover space-y-2">
						<div class="text-3xl"><?php echo esc_html( $fac['icon'] ); ?></div>
						<h3 class="heading-font font-extrabold text-blue-950 text-base"><?php echo esc_html( $fac['title'] ); ?></h3>
						<p class="text-xs text-slate-600 leading-relaxed"><?php echo esc_html( $fac['desc'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 8. INTERACTIVE ACTIVITIES, SEMINARS & SCHOOL TRIPS (CPT-DRIVEN WITH FALLBACK) -->
	<section id="sec-gallery" class="py-12 sm:py-16 bg-gradient-to-b from-[#F4F8FF] to-white border-t border-blue-100">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-8">
			<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal">
				<div class="space-y-2">
					<span class="text-xs font-bold uppercase tracking-wider text-rose-600 bg-rose-50 border border-rose-200 px-3 py-1 rounded-full">Beyond Classrooms</span>
					<h2 class="heading-font text-2xl sm:text-4xl font-black text-blue-950"><?php echo esc_html( ahv_get_option( 'ahv_activities_heading', 'Activities, Seminars & School Trips' ) ); ?></h2>
					<p class="text-xs sm:text-sm text-slate-600">Tap any category below or click any photo card to view event highlights.</p>
				</div>
				<a href="<?php echo esc_url( $ahv_ig_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-gradient-to-r from-rose-500 to-amber-500 text-white font-bold text-xs px-5 py-3 rounded-xl shadow-md hover:opacity-95 transition shrink-0 w-fit">
					<span>Follow <?php echo esc_html( $ahv_ig_handle ); ?> ↗</span>
				</a>
			</div>

			<!-- Interactive Category Filter Tabs -->
			<div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 reveal" role="tablist" aria-label="Activity Categories">
				<button onclick="filterActivities('all', this)" class="activity-tab filter-tab-active shrink-0 px-4 py-2 rounded-full text-xs font-bold border border-blue-200 bg-white text-blue-900 transition">
					✨ All Moments
				</button>
				<button onclick="filterActivities('trip', this)" class="activity-tab shrink-0 px-4 py-2 rounded-full text-xs font-bold border border-blue-200 bg-white text-slate-700 hover:bg-blue-50 transition">
					🚌 School Trips &amp; Picnics
				</button>
				<button onclick="filterActivities('seminar', this)" class="activity-tab shrink-0 px-4 py-2 rounded-full text-xs font-bold border border-blue-200 bg-white text-slate-700 hover:bg-blue-50 transition">
					🎤 Seminars &amp; Workshops
				</button>
				<button onclick="filterActivities('sports', this)" class="activity-tab shrink-0 px-4 py-2 rounded-full text-xs font-bold border border-blue-200 bg-white text-slate-700 hover:bg-blue-50 transition">
					🧘 Sports &amp; Yoga
				</button>
				<button onclick="filterActivities('cultural', this)" class="activity-tab shrink-0 px-4 py-2 rounded-full text-xs font-bold border border-blue-200 bg-white text-slate-700 hover:bg-blue-50 transition">
					🎭 Cultural &amp; Science Expo
				</button>
			</div>

			<!-- Filterable Photo Cards Grid -->
			<div id="activities-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 reveal">
				<?php
				if ( $ahv_activities_query->have_posts() ) :
					while ( $ahv_activities_query->have_posts() ) :
						$ahv_activities_query->the_post();
						$act_id    = get_the_ID();
						$terms     = get_the_terms( $act_id, 'ahv_activity_cat' );
						$cat_slug  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : 'cultural';
						$cat_label = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Campus Activity';
						$badge     = get_post_meta( $act_id, '_ahv_activity_badge', true ) ?: '✨ ' . $cat_label;
						$img_url   = get_the_post_thumbnail_url( $act_id, 'large' ) ?: 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=800&q=80';
						$act_title = get_the_title();
						$act_desc  = wp_strip_all_tags( get_the_content() );
						?>
						<div data-category="<?php echo esc_attr( $cat_slug ); ?>"
							onclick="openLightbox(<?php echo esc_attr( wp_json_encode( $img_url ) ); ?>, <?php echo esc_attr( wp_json_encode( $act_title ) ); ?>, <?php echo esc_attr( wp_json_encode( $cat_label ) ); ?>, <?php echo esc_attr( wp_json_encode( $act_desc ) ); ?>)"
							class="activity-card group cursor-pointer bg-white rounded-3xl overflow-hidden border border-blue-100 shadow-sm card-hover">
							<div class="relative aspect-[16/10] overflow-hidden bg-blue-50">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $act_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
								<span class="absolute top-3 left-3 bg-white/95 text-blue-700 text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm"><?php echo esc_html( $badge ); ?></span>
							</div>
							<div class="p-4 space-y-1">
								<h3 class="heading-font font-extrabold text-blue-950 text-base"><?php echo esc_html( $act_title ); ?></h3>
								<p class="text-xs text-slate-600 line-clamp-2"><?php echo esc_html( wp_trim_words( $act_desc, 16 ) ); ?></p>
								<div class="text-[11px] font-bold text-blue-700 pt-1">Tap to view details →</div>
							</div>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					foreach ( $ahv_default_activities as $act ) :
						?>
						<div data-category="<?php echo esc_attr( $act['cat'] ); ?>"
							onclick="openLightbox(<?php echo esc_attr( wp_json_encode( $act['img'] ) ); ?>, <?php echo esc_attr( wp_json_encode( $act['title'] ) ); ?>, <?php echo esc_attr( wp_json_encode( $act['cat_name'] ) ); ?>, <?php echo esc_attr( wp_json_encode( $act['full'] ) ); ?>)"
							class="activity-card group cursor-pointer bg-white rounded-3xl overflow-hidden border border-blue-100 shadow-sm card-hover">
							<div class="relative aspect-[16/10] overflow-hidden bg-blue-50">
								<img src="<?php echo esc_url( $act['img'] ); ?>" alt="<?php echo esc_attr( $act['title'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
								<span class="absolute top-3 left-3 bg-white/95 <?php echo esc_attr( $act['bcol'] ); ?> text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm"><?php echo esc_html( $act['badge'] ); ?></span>
							</div>
							<div class="p-4 space-y-1">
								<h3 class="heading-font font-extrabold text-blue-950 text-base"><?php echo esc_html( $act['title'] ); ?></h3>
								<p class="text-xs text-slate-600 line-clamp-2"><?php echo esc_html( $act['desc'] ); ?></p>
								<div class="text-[11px] font-bold text-blue-700 pt-1">Tap to view details →</div>
							</div>
						</div>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- 8C. STUDENT ACHIEVERS & PARENT REVIEWS (CPT-DRIVEN WITH FALLBACK) -->
	<section class="py-12 sm:py-16 bg-[#F4F8FF] border-t border-blue-100">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-8 reveal">
			<div class="text-center max-w-2xl mx-auto space-y-2">
				<span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">Pride &amp; Trust</span>
				<h2 class="heading-font text-2xl sm:text-3xl font-black text-blue-950">Student Achievers &amp; Parent Voices</h2>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
				<?php
				if ( $ahv_reviews_query->have_posts() ) :
					while ( $ahv_reviews_query->have_posts() ) :
						$ahv_reviews_query->the_post();
						$rev_id     = get_the_ID();
						$rev_score  = get_post_meta( $rev_id, '_ahv_review_score', true ) ?: '★★★★★';
						$rev_badge  = get_post_meta( $rev_id, '_ahv_review_badge', true ) ?: 'Parent Review';
						$rev_author = get_post_meta( $rev_id, '_ahv_review_author', true ) ?: '— ' . get_the_title();
						?>
						<div class="bg-white p-5 rounded-3xl border border-blue-100 shadow-sm card-hover space-y-2">
							<div class="flex items-center justify-between">
								<span class="text-xs font-extrabold text-amber-600"><?php echo esc_html( $rev_score ); ?></span>
								<span class="text-[10px] font-bold bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full"><?php echo esc_html( $rev_badge ); ?></span>
							</div>
							<p class="text-xs text-slate-600 leading-relaxed"><?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?></p>
							<div class="text-xs font-bold text-blue-950 pt-1"><?php echo esc_html( $rev_author ); ?></div>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					foreach ( $ahv_default_reviews as $rev ) :
						?>
						<div class="bg-white p-5 rounded-3xl border <?php echo esc_attr( $rev['border'] ); ?> shadow-sm card-hover space-y-2">
							<div class="flex items-center justify-between">
								<span class="text-xs font-extrabold <?php echo esc_attr( $rev['scol'] ); ?>"><?php echo esc_html( $rev['score'] ); ?></span>
								<span class="text-[10px] font-bold <?php echo esc_attr( $rev['bcol'] ); ?> px-2.5 py-0.5 rounded-full"><?php echo esc_html( $rev['badge'] ); ?></span>
							</div>
							<p class="text-xs text-slate-600 leading-relaxed"><?php echo esc_html( $rev['text'] ); ?></p>
							<div class="text-xs font-bold text-blue-950 pt-1"><?php echo esc_html( $rev['author'] ); ?></div>
						</div>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- 9. DEDICATED ADMISSION INQUIRY SECTION (WP AJAX + WHATSAPP) -->
	<section id="sec-admission" class="py-12 sm:py-16 bg-white border-t border-blue-100">
		<div class="max-w-7xl mx-auto px-4 sm:px-6">
			<div class="rounded-3xl bg-gradient-to-br from-blue-50 via-white to-sky-50 border border-blue-200/80 shadow-xl p-6 sm:p-10 lg:p-12 reveal">
				<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

					<div class="lg:col-span-5 space-y-4">
						<span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full">
							<span class="w-2 h-2 rounded-full bg-emerald-500"></span>
							<?php echo esc_html( $ahv_adm_badge ); ?>
						</span>
						<h2 class="heading-font text-2xl sm:text-4xl font-black text-blue-950 leading-tight">
							<?php echo esc_html( ahv_get_option( 'ahv_admission_heading', 'Admission Inquiry Form' ) ); ?>
						</h2>
						<p class="devanagari-font text-xs sm:text-sm font-bold text-blue-800">
							<?php echo esc_html( ahv_get_option( 'ahv_admission_hindi', 'प्रवेश प्रारंभ 2026-27 — अपने बच्चे के उज्ज्वल भविष्य के लिए आज ही संपर्क करें।' ) ); ?>
						</p>
						<p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
							Submit your child's details below. Your inquiry is saved in our school portal and you can also send a copy directly to our Admission Desk on WhatsApp (<strong><?php echo esc_html( $ahv_phone_disp ); ?></strong>).
						</p>

						<div class="space-y-2.5 pt-2 text-xs">
							<div class="flex items-center gap-3 bg-white p-3 rounded-2xl border border-blue-100 shadow-sm">
								<span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">💬</span>
								<div>
									<div class="font-bold text-blue-950">WhatsApp Admission Desk</div>
									<a href="<?php echo esc_url( ahv_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="text-emerald-700 font-bold hover:underline"><?php echo esc_html( $ahv_phone_disp ); ?></a>
								</div>
							</div>
							<div class="flex items-center gap-3 bg-white p-3 rounded-2xl border border-blue-100 shadow-sm">
								<span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold">📄</span>
								<div>
									<div class="font-bold text-blue-950">Simple Document Process</div>
									<div class="text-slate-500">Birth Certificate, Aadhar Card, Passport Photos &amp; Previous LC</div>
								</div>
							</div>
						</div>
					</div>

					<div class="lg:col-span-7 bg-white p-5 sm:p-7 rounded-3xl border border-blue-100 shadow-md">
						<form id="inline-admission-form" class="space-y-3.5 text-xs sm:text-sm" onsubmit="handleAdmissionFormSubmit(event)">
							<div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
								<div>
									<label class="block font-bold text-slate-700 mb-1 text-xs">Student's Full Name *</label>
									<input id="inline-student" type="text" placeholder="e.g. Aarav Sharma" required class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium" />
								</div>
								<div>
									<label class="block font-bold text-slate-700 mb-1 text-xs">Parent / Guardian Name *</label>
									<input id="inline-parent" type="text" placeholder="e.g. Rajesh Sharma" required class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium" />
								</div>
							</div>

							<div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
								<div>
									<label class="block font-bold text-slate-700 mb-1 text-xs">Parent Mobile / WhatsApp No. *</label>
									<input id="inline-phone" type="tel" placeholder="+91 98XXX XXXXX" required class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium" />
								</div>
								<div>
									<label class="block font-bold text-slate-700 mb-1 text-xs">Class / Grade Seeking *</label>
									<select id="inline-grade" class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-600">
										<option>Pre-Primary (Nursery / Jr. KG / Sr. KG)</option>
										<option>Primary (Std 1 to 5)</option>
										<option>Upper Primary (Std 6 to 8)</option>
										<option>Secondary (Std 9 - 10 SSC)</option>
										<option>Higher Secondary (Std 11 - 12 HSC)</option>
									</select>
								</div>
							</div>

							<div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
								<div>
									<label class="block font-bold text-slate-700 mb-1 text-xs">Residential Area / Locality *</label>
									<input id="inline-area" type="text" placeholder="Your Area / Landmark" required class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium" />
								</div>
								<div>
									<label class="block font-bold text-slate-700 mb-1 text-xs">Previous School (If Applicable)</label>
									<input id="inline-prev-school" type="text" placeholder="Optional" class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium" />
								</div>
							</div>

							<div>
								<label class="block font-bold text-slate-700 mb-1 text-xs">Message / Query (Optional)</label>
								<textarea id="inline-msg" rows="2" placeholder="Ask about fee structure, timings, or school visit..." class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium"></textarea>
							</div>

							<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
								<button type="submit" class="btn-shimmer w-full bg-gradient-to-r from-blue-700 to-sky-600 hover:from-blue-800 hover:to-sky-700 text-white font-extrabold py-3.5 rounded-xl text-xs sm:text-sm tracking-wide shadow-lg shadow-blue-600/20 transition flex items-center justify-center gap-2">
									<span>Submit Admission Inquiry</span>
									<span>✓</span>
								</button>
								<button type="button" onclick="sendInlineToWhatsApp()" class="w-full bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 font-extrabold py-3.5 rounded-xl text-xs sm:text-sm tracking-wide transition flex items-center justify-center gap-2">
									<span>💬 Send via WhatsApp</span>
								</button>
							</div>
						</form>

						<!-- Instant On-Page Confirmation Card -->
						<div id="inline-admission-success" class="hidden text-center py-6 space-y-4">
							<div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl font-bold shadow-sm">✓</div>
							<div class="space-y-1">
								<span class="inline-block text-[11px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 px-3 py-1 rounded-full border border-blue-100">
									Inquiry Ref: <span id="inquiry-ref-id">AHV-2026-104</span>
								</span>
								<h3 class="heading-font text-xl font-black text-blue-950">Admission Inquiry Received!</h3>
								<p id="inquiry-summary-text" class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto"></p>
							</div>
							<div class="flex flex-wrap items-center justify-center gap-3 pt-2">
								<a id="inquiry-wa-link" href="<?php echo esc_url( ahv_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="btn-shimmer bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-3 rounded-xl shadow-md transition">
									💬 Send Copy on WhatsApp ↗
								</a>
								<button type="button" onclick="resetAdmissionForm()" class="bg-blue-50 hover:bg-blue-100 text-blue-800 font-bold text-xs px-5 py-3 rounded-xl border border-blue-200 transition">
									Submit Another Inquiry
								</button>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</section>

	<!-- 10. PARENT FAQs ACCORDION (CPT-DRIVEN WITH FALLBACK) -->
	<section id="sec-faq" class="py-12 sm:py-16 bg-[#F4F8FF] border-t border-blue-100">
		<div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6 reveal">
			<div class="text-center space-y-2">
				<span class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-white border border-blue-200 px-3 py-1 rounded-full">Parent Guide</span>
				<h2 class="heading-font text-2xl sm:text-3xl font-black text-blue-950">Frequently Asked Questions</h2>
			</div>

			<div class="space-y-3">
				<?php
				if ( $ahv_faqs_query->have_posts() ) :
					while ( $ahv_faqs_query->have_posts() ) :
						$ahv_faqs_query->the_post();
						?>
						<div class="faq-item bg-white rounded-2xl border border-blue-100 shadow-sm overflow-hidden">
							<button onclick="toggleFaq(this)" class="w-full px-5 py-4 text-left flex items-center justify-between font-bold text-sm text-blue-950">
								<span><?php echo esc_html( get_the_title() ); ?></span>
								<span class="faq-icon text-xl text-blue-600 transition-transform duration-300">+</span>
							</button>
							<div class="faq-content px-5 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
								<?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?>
							</div>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					foreach ( $ahv_default_faqs as $faq ) :
						?>
						<div class="faq-item bg-white rounded-2xl border border-blue-100 shadow-sm overflow-hidden">
							<button onclick="toggleFaq(this)" class="w-full px-5 py-4 text-left flex items-center justify-between font-bold text-sm text-blue-950">
								<span><?php echo esc_html( $faq['q'] ); ?></span>
								<span class="faq-icon text-xl text-blue-600 transition-transform duration-300">+</span>
							</button>
							<div class="faq-content px-5 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
								<?php echo esc_html( $faq['a'] ); ?>
							</div>
						</div>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- 11. LIVE GOOGLE MAPS & CONTACT LOCATION -->
	<section id="sec-location" class="py-12 sm:py-16 bg-white border-t border-blue-100">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-6 reveal">
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
				<div class="lg:col-span-5 space-y-4">
					<span class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-50 border border-blue-200 px-3 py-1 rounded-full">Campus Visit</span>
					<h2 class="heading-font text-2xl sm:text-3xl font-black text-blue-950">Visit <?php echo esc_html( $ahv_school_name ); ?></h2>
					<p class="devanagari-font text-xs sm:text-sm font-bold text-blue-800">
						विद्यालय परिसर में आपका स्वागत है — आइए और स्वयं अनुभव करें।
					</p>
					<p class="text-xs sm:text-sm text-slate-600">
						We welcome parents and students to tour our classrooms, meet our teachers, and experience our peaceful learning environment.
					</p>

					<div class="space-y-3 text-xs">
						<div class="bg-[#F8FAFF] p-4 rounded-2xl border border-blue-100 shadow-sm space-y-1">
							<span class="font-bold text-blue-950 block">📍 School Location:</span>
							<p class="text-slate-600"><?php echo esc_html( $ahv_loc_addr ); ?></p>
							<a href="<?php echo esc_url( $ahv_maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-block text-blue-700 font-bold hover:underline pt-1">
								Open Campus Map ↗
							</a>
						</div>

						<div class="bg-[#F8FAFF] p-4 rounded-2xl border border-blue-100 shadow-sm space-y-1">
							<span class="font-bold text-blue-950 block">⏰ School &amp; Office Timings:</span>
							<p class="text-slate-600"><?php echo esc_html( $ahv_timings ); ?></p>
						</div>

						<div class="bg-[#F8FAFF] p-4 rounded-2xl border border-blue-100 shadow-sm space-y-1">
							<span class="font-bold text-blue-950 block">📞 Phone &amp; WhatsApp Helpline:</span>
							<p class="text-emerald-700 font-bold text-sm"><?php echo esc_html( $ahv_phone_disp ); ?></p>
						</div>
					</div>
				</div>

				<div class="lg:col-span-7 bg-[#F8FAFF] p-4 rounded-3xl border border-blue-100 shadow-sm space-y-3">
					<div class="flex items-center justify-between pb-2 border-b border-blue-100 text-xs">
						<span class="font-bold text-blue-950">📍 School Location Map</span>
						<a href="<?php echo esc_url( $ahv_maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-blue-700 font-bold hover:underline">Open in Google Maps App ↗</a>
					</div>

					<div class="w-full rounded-2xl overflow-hidden border border-blue-100 aspect-[16/10] bg-blue-50">
						<iframe
							title="<?php echo esc_attr( $ahv_school_name ); ?> Location Map"
							src="<?php echo esc_url( $ahv_maps_embed ); ?>"
							class="w-full h-full border-0"
							loading="lazy"
							allowfullscreen>
						</iframe>
					</div>

					<div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 pt-1">
						<span>Tap "Get Directions" for exact Google Maps pin</span>
						<a href="<?php echo esc_url( $ahv_maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-shimmer bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-xs hover:bg-blue-800 transition shadow-sm">
							Get Directions on Google Maps ↗
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

<?php
get_footer();
