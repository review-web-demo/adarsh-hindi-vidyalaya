<?php
/**
 * Theme Header Template
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ahv_school_name   = ahv_get_option( 'ahv_school_name', 'ADARSH HINDI VIDYALAYA' );
$ahv_motto         = ahv_get_option( 'ahv_motto', '|| ज्ञानेन प्रकाशते जगत ||' );
$ahv_medium_badge  = ahv_get_option( 'ahv_medium_badge', 'Hindi Medium' );
$ahv_adm_badge     = ahv_get_option( 'ahv_admissions_badge', 'Admissions Open 2026-27' );
$ahv_topbar_sub    = ahv_get_option( 'ahv_topbar_subtitle', 'Nursery to Class 12 (Hindi Medium)' );
$ahv_phone_disp    = ahv_get_option( 'ahv_phone_display', '+91 88668 83591' );
$ahv_tel_href      = ahv_tel_href( $ahv_phone_disp );
$ahv_ig_handle     = ahv_get_option( 'ahv_instagram_handle', '@adarshhindividhyalay' );
$ahv_ig_url        = ahv_get_option( 'ahv_instagram_url', 'https://www.instagram.com/adarshhindividhyalay/' );
$ahv_maps_url      = ahv_get_option( 'ahv_maps_url', 'https://maps.app.goo.gl/euPs2gkvUQuGgQHE7' );
$ahv_logo_url      = ahv_get_logo_url();
$ahv_wa_intro      = ahv_whatsapp_url( 'Namaste! I would like to enquire about admissions at ' . $ahv_school_name . '.' );
$ahv_home_prefix   = is_front_page() ? '' : trailingslashit( home_url( '/' ) );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
	<link rel="icon" type="image/jpeg" href="<?php echo esc_url( $ahv_logo_url ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#F8FAFF] text-slate-800 antialiased p-0 m-0 pb-24 lg:pb-0 selection:bg-blue-600 selection:text-white' ); ?> id="home">
<?php wp_body_open(); ?>

	<!-- 1. TOP ANNOUNCEMENT BAR (LIGHT & VIBRANT) -->
	<div class="bg-gradient-to-r from-blue-50 via-sky-50 to-amber-50 border-b border-blue-100 text-slate-700 text-[11px] sm:text-xs py-2 px-3 sm:px-6">
		<div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
			<div class="flex items-center gap-2 overflow-hidden">
				<span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold px-2.5 py-0.5 rounded-full text-[10px] shrink-0">
					<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
					<?php echo esc_html( $ahv_adm_badge ); ?>
				</span>
				<span class="text-slate-600 font-medium truncate hidden sm:inline">
					<span class="devanagari-font font-bold text-blue-900"><?php echo esc_html( $ahv_motto ); ?></span> • <?php echo esc_html( $ahv_topbar_sub ); ?>
				</span>
				<span class="text-slate-600 font-medium truncate sm:hidden">
					<?php echo esc_html( $ahv_topbar_sub ); ?>
				</span>
			</div>

			<div class="flex items-center gap-3 sm:gap-5 text-slate-600 font-medium shrink-0">
				<a href="<?php echo esc_url( $ahv_maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="hidden md:flex items-center gap-1.5 hover:text-blue-700 transition">
					<svg class="w-3.5 h-3.5 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
					<span>Campus Map</span>
				</a>
				<span class="hidden md:inline text-blue-200">|</span>
				<a href="<?php echo esc_url( $ahv_wa_intro ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-1.5 text-emerald-700 font-bold hover:text-emerald-800 transition">
					<span class="w-2 h-2 rounded-full bg-emerald-500"></span>
					<span class="hidden sm:inline"><?php echo esc_html( $ahv_phone_disp ); ?></span>
					<span class="sm:hidden">WhatsApp</span>
				</a>
				<a href="<?php echo esc_url( $ahv_ig_url ); ?>" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1 text-rose-600 font-semibold hover:underline">
					<span><?php echo esc_html( $ahv_ig_handle ); ?></span>
				</a>
			</div>
		</div>
	</div>

	<!-- 2. STICKY GLASS HEADER -->
	<header class="sticky top-0 z-40 glass-nav border-b border-blue-100/90 shadow-sm">
		<div class="max-w-7xl mx-auto px-3 sm:px-6 py-2.5 sm:py-3 flex items-center justify-between gap-2 sm:gap-4">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 sm:gap-3 group min-w-0">
				<img src="<?php echo esc_url( $ahv_logo_url ); ?>" alt="<?php echo esc_attr( $ahv_school_name ); ?> Logo" class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl object-contain bg-white border border-blue-100 p-1 shadow-sm group-hover:scale-105 transition shrink-0">
				<div class="min-w-0">
					<div class="flex items-center gap-2">
						<span class="heading-font font-black text-[13px] sm:text-base xl:text-lg text-blue-950 tracking-tight truncate sm:whitespace-nowrap">
							<?php echo esc_html( $ahv_school_name ); ?>
						</span>
						<span class="hidden xl:inline-block text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 px-2 py-0.5 rounded-full uppercase whitespace-nowrap shrink-0">
							<?php echo esc_html( $ahv_medium_badge ); ?>
						</span>
					</div>
					<p class="devanagari-font text-[10px] sm:text-[11px] font-bold text-blue-700 tracking-wide whitespace-nowrap">
						<?php echo esc_html( $ahv_motto ); ?>
					</p>
				</div>
			</a>

			<nav class="hidden lg:flex items-center gap-4 xl:gap-6 text-[13px] xl:text-sm font-semibold text-slate-700 whitespace-nowrap" aria-label="Primary Navigation">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'items_wrap'     => '%3$s',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#home' ); ?>" class="text-blue-700 font-bold hover:text-blue-800 transition">Home</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-about' ); ?>" class="hover:text-blue-700 transition">About</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-academics' ); ?>" class="hover:text-blue-700 transition">Academics</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-facilities' ); ?>" class="hover:text-blue-700 transition">Facilities</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-gallery' ); ?>" class="hover:text-blue-700 transition">Activities</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-admission' ); ?>" class="hover:text-blue-700 transition">Admissions</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-location' ); ?>" class="hover:text-blue-700 transition">Map</a>
					<?php
				}
				?>
			</nav>

			<div class="flex items-center gap-2 shrink-0">
				<a href="<?php echo esc_url( $ahv_tel_href ); ?>" class="hidden sm:inline-flex items-center gap-1.5 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-bold px-3.5 py-2.5 rounded-xl border border-blue-100 transition whitespace-nowrap shrink-0">
					<svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
					<span>Call Desk</span>
				</a>
				<button onclick="openEnquiryModal()" class="hidden sm:inline-flex btn-shimmer bg-gradient-to-r from-blue-700 to-sky-600 hover:from-blue-800 hover:to-sky-700 text-white text-xs sm:text-sm font-bold px-3.5 sm:px-4 xl:px-5 py-2 sm:py-2.5 rounded-xl shadow-md shadow-blue-600/20 transition whitespace-nowrap shrink-0">
					Apply Now
				</button>
				<button onclick="toggleMobileDrawer()" aria-label="Open Navigation Menu" class="lg:hidden p-2.5 rounded-xl bg-blue-50 text-blue-800 hover:bg-blue-100 border border-blue-100 transition shrink-0">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
				</button>
			</div>
		</div>
	</header>

	<!-- MOBILE SLIDE-OUT DRAWER (LIGHT THEME) -->
	<div id="mobile-drawer" class="fixed inset-0 z-50 bg-blue-950/30 backdrop-blur-sm hidden transition-opacity duration-300">
		<div class="fixed top-0 right-0 bottom-0 w-4/5 max-w-xs bg-white p-6 shadow-2xl border-l border-blue-100 flex flex-col justify-between">
			<div class="space-y-6">
				<div class="flex items-center justify-between pb-4 border-b border-blue-100">
					<div class="flex items-center gap-2.5">
						<img src="<?php echo esc_url( $ahv_logo_url ); ?>" alt="Logo" class="w-9 h-9 rounded-lg object-contain border border-blue-100 p-0.5">
						<div>
							<div class="font-extrabold text-sm text-blue-950"><?php echo esc_html( $ahv_school_name ); ?></div>
							<div class="devanagari-font text-[10px] text-blue-600 font-bold"><?php echo esc_html( $ahv_motto ); ?></div>
						</div>
					</div>
					<button onclick="toggleMobileDrawer()" aria-label="Close Menu" class="p-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold">✕</button>
				</div>
				<nav class="flex flex-col space-y-3.5 text-sm font-semibold text-slate-700">
					<a href="<?php echo esc_url( $ahv_home_prefix . '#home' ); ?>" onclick="toggleMobileDrawer()" class="hover:text-blue-700 py-1">🏠 Home</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-about' ); ?>" onclick="toggleMobileDrawer()" class="hover:text-blue-700 py-1">🏫 About Vidyalaya</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-academics' ); ?>" onclick="toggleMobileDrawer()" class="hover:text-blue-700 py-1">📚 Academic Wings</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-facilities' ); ?>" onclick="toggleMobileDrawer()" class="hover:text-blue-700 py-1">🔬 Campus Facilities</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-gallery' ); ?>" onclick="toggleMobileDrawer()" class="hover:text-blue-700 py-1">📸 Campus Life &amp; Events</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-admission' ); ?>" onclick="toggleMobileDrawer()" class="hover:text-blue-700 py-1">📝 Admission Inquiry</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-faq' ); ?>" onclick="toggleMobileDrawer()" class="hover:text-blue-700 py-1">❓ Parent FAQs</a>
					<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-location' ); ?>" onclick="toggleMobileDrawer()" class="hover:text-blue-700 py-1">📍 School Location &amp; Map</a>
				</nav>
			</div>
			<div class="pt-5 border-t border-blue-100 space-y-2.5">
				<a href="<?php echo esc_url( ahv_whatsapp_url( 'Namaste! I want admission details for ' . $ahv_school_name . '.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-center block text-xs shadow-sm">
					💬 WhatsApp Inquiry (<?php echo esc_html( $ahv_phone_disp ); ?>)
				</a>
				<a href="<?php echo esc_url( $ahv_tel_href ); ?>" class="w-full bg-blue-50 text-blue-800 border border-blue-200 font-bold py-2.5 rounded-xl text-center block text-xs">
					📞 Call <?php echo esc_html( $ahv_phone_disp ); ?>
				</a>
			</div>
		</div>
	</div>
