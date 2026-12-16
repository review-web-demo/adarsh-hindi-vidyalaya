<?php
/**
 * Theme Footer Template
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ahv_school_name      = ahv_get_option( 'ahv_school_name', 'ADARSH HINDI VIDYALAYA' );
$ahv_motto            = ahv_get_option( 'ahv_motto', '|| ज्ञानेन प्रकाशते जगत ||' );
$ahv_adm_badge        = ahv_get_option( 'ahv_admissions_badge', 'Admissions Open 2026-27' );
$ahv_phone_disp       = ahv_get_option( 'ahv_phone_display', '+91 88668 83591' );
$ahv_tel_href         = ahv_tel_href( $ahv_phone_disp );
$ahv_ig_handle        = ahv_get_option( 'ahv_instagram_handle', '@adarshhindividhyalay' );
$ahv_ig_url           = ahv_get_option( 'ahv_instagram_url', 'https://www.instagram.com/adarshhindividhyalay/' );
$ahv_maps_url         = ahv_get_option( 'ahv_maps_url', 'https://maps.app.goo.gl/euPs2gkvUQuGgQHE7' );
$ahv_logo_url         = ahv_get_logo_url();
$ahv_footer_desc      = ahv_get_option( 'ahv_footer_desc', 'Dedicated to nurturing academic excellence, moral values (Sanskar), and holistic student development in Hindi Medium education.' );
$ahv_footer_hindi     = ahv_get_option( 'ahv_footer_hindi', 'आदर्श हिंदी विद्यालय — शिक्षा, संस्कार और सफलता का विश्वास।' );
$ahv_footer_copyright = ahv_get_option( 'ahv_footer_copyright', '© 2026 Adarsh Hindi Vidyalaya. All Rights Reserved.' );
$ahv_wa_intro         = ahv_whatsapp_url( 'Namaste! I would like to enquire about admissions at ' . $ahv_school_name . '.' );
$ahv_home_prefix      = is_front_page() ? '' : trailingslashit( home_url( '/' ) );
?>

	<!-- 12. PROPER LIGHT-THEME INSTITUTIONAL FOOTER -->
	<footer class="bg-gradient-to-b from-[#EFF6FF] to-[#E0EEFF] text-slate-700 border-t border-blue-200/80 text-xs">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

				<div class="space-y-3">
					<div class="flex items-center gap-2.5">
						<img src="<?php echo esc_url( $ahv_logo_url ); ?>" alt="<?php echo esc_attr( $ahv_school_name ); ?> Logo" class="w-11 h-11 rounded-xl object-contain bg-white border border-blue-200 p-0.5 shadow-sm">
						<div>
							<h3 class="heading-font font-black text-blue-950 text-sm"><?php echo esc_html( $ahv_school_name ); ?></h3>
							<p class="devanagari-font text-[11px] text-blue-700 font-bold"><?php echo esc_html( $ahv_motto ); ?></p>
						</div>
					</div>
					<p class="text-xs text-slate-600 leading-relaxed">
						<?php echo esc_html( $ahv_footer_desc ); ?>
					</p>
					<p class="devanagari-font text-xs font-bold text-blue-800">
						<?php echo esc_html( $ahv_footer_hindi ); ?>
					</p>
				</div>

				<div class="space-y-2.5">
					<h4 class="font-bold text-blue-950 text-xs uppercase tracking-wider">Academic Wings</h4>
					<ul class="space-y-1.5 text-slate-600">
						<li><a href="<?php echo esc_url( $ahv_home_prefix . '#sec-academics' ); ?>" class="hover:text-blue-700 transition">Pre-Primary (Balvatika)</a></li>
						<li><a href="<?php echo esc_url( $ahv_home_prefix . '#sec-academics' ); ?>" class="hover:text-blue-700 transition">Primary Section (Std 1 – 5)</a></li>
						<li><a href="<?php echo esc_url( $ahv_home_prefix . '#sec-academics' ); ?>" class="hover:text-blue-700 transition">Upper Primary (Std 6 – 8)</a></li>
						<li><a href="<?php echo esc_url( $ahv_home_prefix . '#sec-academics' ); ?>" class="hover:text-blue-700 transition">Secondary &amp; HSC (Std 9 – 12)</a></li>
					</ul>
				</div>

				<div class="space-y-2.5">
					<h4 class="font-bold text-blue-950 text-xs uppercase tracking-wider">Quick Links</h4>
					<?php
					if ( has_nav_menu( 'footer_quick_links' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_quick_links',
								'container'      => false,
								'menu_class'     => 'space-y-1.5 text-slate-600',
								'depth'          => 1,
							)
						);
					} else {
						?>
						<ul class="space-y-1.5 text-slate-600">
							<li><a href="<?php echo esc_url( $ahv_home_prefix . '#home' ); ?>" class="hover:text-blue-700 transition">Home</a></li>
							<li><a href="<?php echo esc_url( $ahv_home_prefix . '#sec-about' ); ?>" class="hover:text-blue-700 transition">About Vidyalaya</a></li>
							<li><a href="<?php echo esc_url( $ahv_home_prefix . '#sec-facilities' ); ?>" class="hover:text-blue-700 transition">Campus Facilities</a></li>
							<li><a href="<?php echo esc_url( $ahv_home_prefix . '#sec-admission' ); ?>" class="hover:text-blue-700 transition">Admission Inquiry</a></li>
							<li><a href="<?php echo esc_url( $ahv_home_prefix . '#sec-faq' ); ?>" class="hover:text-blue-700 transition">Parent FAQs</a></li>
						</ul>
						<?php
					}
					?>
				</div>

				<div class="space-y-2.5">
					<h4 class="font-bold text-blue-950 text-xs uppercase tracking-wider">Connect With Us</h4>
					<div class="space-y-2">
						<a href="<?php echo esc_url( ahv_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-emerald-700 font-bold hover:underline">
							<span>💬 WhatsApp: <?php echo esc_html( $ahv_phone_disp ); ?></span>
						</a>
						<a href="<?php echo esc_url( $ahv_ig_url ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-slate-700 hover:text-rose-600">
							<span class="w-5 h-5 rounded bg-gradient-to-tr from-amber-500 to-rose-500 flex items-center justify-center text-white text-[9px] font-bold">IG</span>
							<span><?php echo esc_html( $ahv_ig_handle ); ?></span>
						</a>
						<a href="<?php echo esc_url( $ahv_maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-blue-700 font-semibold hover:underline">
							<span>📍 View School on Google Maps ↗</span>
						</a>
					</div>
				</div>

			</div>

			<div class="mt-8 pt-5 border-t border-blue-200/80 flex flex-wrap items-center justify-between text-[11px] text-slate-600 gap-2">
				<p><?php echo esc_html( $ahv_footer_copyright ); ?></p>
				<p class="devanagari-font font-semibold text-blue-800"><?php echo esc_html( $ahv_motto ); ?></p>
			</div>
			<div class="mt-4 pt-3 border-t border-blue-200/60 text-center">
				<div class="inline-flex items-center justify-center gap-2 text-xs text-slate-600 font-medium">
					<span>Developed &amp; Designed by</span>
					<img src="<?php echo esc_url( AHV_THEME_URI . '/assets/images/prashaltech-logo.png' ); ?>" alt="PrashalTech" class="h-6 sm:h-7 w-auto object-contain">
				</div>
			</div>
		</div>
	</footer>

	<!-- FLOATING WHATSAPP BUTTON (DESKTOP) -->
	<a href="<?php echo esc_url( $ahv_wa_intro ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="hidden lg:flex fixed bottom-6 right-6 z-40 items-center gap-2.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-xs px-4 py-3 rounded-full shadow-xl whatsapp-pulse transition">
		<svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
			<path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5L2 22l5.219-1.367c1.469.797 3.125 1.219 4.812 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.805 14.125c-.242.68-1.406 1.305-1.938 1.383-.5.078-1.133.109-1.828-.117-.422-.133-.969-.313-1.664-.617-2.922-1.266-4.828-4.219-4.977-4.414-.148-.195-1.188-1.578-1.188-3.008 0-1.43.75-2.133 1.016-2.422.266-.289.578-.359.773-.359.195 0 .391.008.563.016.18.008.422-.07.656.492.242.586.828 2.023.898 2.172.07.148.117.32.023.516-.094.195-.141.32-.281.484-.141.164-.297.367-.422.492-.141.141-.289.297-.125.578.164.281.734 1.211 1.578 1.961 1.086.969 2.008 1.266 2.289 1.406.281.141.445.117.609-.07.164-.188.703-.82.891-1.102.188-.281.375-.234.633-.141.258.094 1.641.773 1.922.914.281.141.469.211.539.328.07.117.07.68-.172 1.359z"/>
		</svg>
		<span>WhatsApp Inquiry</span>
	</a>

	<!-- 13. MOBILE BOTTOM NAVIGATION BAR -->
	<aside aria-label="Mobile Bottom Navigation" class="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-xl border-t border-blue-100 px-2 py-2 shadow-2xl">
		<div class="max-w-md mx-auto grid grid-cols-5 items-center text-center text-slate-600">
			<a href="<?php echo esc_url( $ahv_home_prefix . '#home' ); ?>" class="flex flex-col items-center gap-0.5 active:scale-95 transition">
				<svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
				<span class="text-[10px] font-bold text-blue-950">Home</span>
			</a>

			<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-academics' ); ?>" class="flex flex-col items-center gap-0.5 active:scale-95 transition">
				<svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
				<span class="text-[10px] font-bold text-blue-950">Academics</span>
			</a>

			<div class="flex justify-center">
				<a href="<?php echo esc_url( $ahv_tel_href ); ?>" aria-label="Call School Office" class="center-fab w-12 h-12 rounded-full bg-gradient-to-tr from-blue-700 to-sky-500 text-white flex items-center justify-center shadow-lg active:scale-90 transition transform">
					<svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
				</a>
			</div>

			<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-admission' ); ?>" class="flex flex-col items-center gap-0.5 active:scale-95 transition">
				<svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
				<span class="text-[10px] font-bold text-blue-950">Apply</span>
			</a>

			<a href="<?php echo esc_url( $ahv_home_prefix . '#sec-location' ); ?>" class="flex flex-col items-center gap-0.5 active:scale-95 transition">
				<svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
				<span class="text-[10px] font-bold text-blue-950">Map</span>
			</a>
		</div>
	</aside>

	<!-- 14. ADMISSION ENQUIRY MODAL (LIGHT THEME) -->
	<div id="enquiry-modal" class="fixed inset-0 z-50 bg-blue-950/35 backdrop-blur-sm hidden items-center justify-center p-4">
		<div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-blue-100 relative modal-animate">
			<button onclick="closeEnquiryModal()" aria-label="Close Modal" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm">✕</button>

			<div class="space-y-4">
				<div class="flex items-center gap-3">
					<img src="<?php echo esc_url( $ahv_logo_url ); ?>" alt="Logo" class="w-12 h-12 rounded-xl object-contain border border-blue-100 p-0.5">
					<div>
						<span class="text-[10px] font-black uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full"><?php echo esc_html( $ahv_adm_badge ); ?></span>
						<h3 class="heading-font text-lg sm:text-xl font-black text-blue-950 mt-0.5"><?php echo esc_html( $ahv_school_name ); ?></h3>
					</div>
				</div>

				<form class="space-y-3 text-xs" onsubmit="handleWhatsAppInquiry(event, 'modal')">
					<div>
						<label class="block font-bold text-slate-700 mb-1">Student's Full Name *</label>
						<input id="modal-student" type="text" placeholder="e.g. Aarav Sharma" required class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium" />
					</div>

					<div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
						<div>
							<label class="block font-bold text-slate-700 mb-1">Parent Mobile No. *</label>
							<input id="modal-phone" type="tel" placeholder="+91 98XXX XXXXX" required class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium" />
						</div>
						<div>
							<label class="block font-bold text-slate-700 mb-1">Grade Seeking *</label>
							<select id="modal-grade" class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3 py-2.5 text-slate-800 font-bold focus:outline-none focus:ring-2 focus:ring-blue-600">
								<option>Pre-Primary (Balvatika)</option>
								<option>Primary (Std 1 - 5)</option>
								<option>Upper Primary (Std 6 - 8)</option>
								<option>Secondary (Std 9 - 10 SSC)</option>
								<option>Higher Secondary (Std 11 - 12 HSC)</option>
							</select>
						</div>
					</div>

					<div>
						<label class="block font-bold text-slate-700 mb-1">Residential Area</label>
						<input id="modal-area" type="text" placeholder="Your Area / Locality" class="w-full bg-[#F8FAFF] border border-blue-100 rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 font-medium" />
					</div>

					<button type="submit" class="btn-shimmer w-full bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-extrabold py-3.5 rounded-xl text-xs sm:text-sm tracking-wide shadow-lg shadow-emerald-600/25 transition">
						Send Inquiry on WhatsApp ↗
					</button>
				</form>

				<div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
					<span>🔒 Instant WhatsApp Connect</span>
					<a href="<?php echo esc_url( $ahv_tel_href ); ?>" class="text-blue-700 font-bold hover:underline">Call: <?php echo esc_html( $ahv_phone_disp ); ?></a>
				</div>
			</div>
		</div>
	</div>

	<!-- 15. ACTIVITY PHOTO LIGHTBOX MODAL -->
	<div id="lightbox-modal" onclick="if(event.target===this) closeLightbox()" class="fixed inset-0 z-50 bg-blue-950/50 backdrop-blur-sm hidden items-center justify-center p-4">
		<div class="bg-white rounded-3xl overflow-hidden max-w-2xl w-full shadow-2xl border border-blue-100 relative modal-animate">
			<button onclick="closeLightbox()" aria-label="Close Preview" class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-blue-950 flex items-center justify-center font-bold text-sm shadow">✕</button>
			<div class="aspect-[16/10] bg-blue-50">
				<img id="lightbox-img" src="" alt="Event Preview" class="w-full h-full object-cover">
			</div>
			<div class="p-5 sm:p-6 space-y-1.5">
				<span id="lightbox-cat" class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full"></span>
				<h3 id="lightbox-title" class="heading-font text-lg sm:text-xl font-black text-blue-950"></h3>
				<p id="lightbox-desc" class="text-xs sm:text-sm text-slate-600 leading-relaxed"></p>
			</div>
		</div>
	</div>

<?php wp_footer(); ?>
</body>
</html>
