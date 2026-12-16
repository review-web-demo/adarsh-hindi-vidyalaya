<?php
/**
 * Adarsh Hindi Vidyalaya Theme Functions
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AHV_THEME_VERSION', '1.0.0' );
define( 'AHV_THEME_DIR', get_template_directory() );
define( 'AHV_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup: supports, nav menus, custom logo.
 */
function ahv_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'            => __( 'Primary Header Menu', 'adarsh-hindi-vidyalaya' ),
			'footer_quick_links' => __( 'Footer Quick Links', 'adarsh-hindi-vidyalaya' ),
		)
	);
}
add_action( 'after_setup_theme', 'ahv_theme_setup' );

/**
 * Enqueue styles and scripts.
 */
function ahv_enqueue_assets() {
	// Google Fonts
	wp_enqueue_style(
		'ahv-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Outfit:wght@500;600;700;800;900&family=Noto+Sans+Devanagari:wght@500;700;800&display=swap',
		array(),
		null
	);

	// Theme main stylesheet (WP metadata)
	wp_enqueue_style( 'ahv-style', get_stylesheet_uri(), array(), AHV_THEME_VERSION );

	// Custom animations & UI styles
	wp_enqueue_style(
		'ahv-custom-css',
		AHV_THEME_URI . '/assets/css/custom.css',
		array( 'ahv-google-fonts' ),
		AHV_THEME_VERSION
	);

	// Tailwind CSS Play CDN (matches original exact utility classes & JIT)
	wp_enqueue_script(
		'ahv-tailwindcss',
		'https://cdn.tailwindcss.com',
		array(),
		null,
		false
	);

	// Lenis Smooth Scroll
	wp_enqueue_script(
		'ahv-lenis',
		'https://unpkg.com/lenis@1.1.18/dist/lenis.min.js',
		array(),
		'1.1.18',
		false
	);

	// Main interactive & animation script
	wp_enqueue_script(
		'ahv-main-js',
		AHV_THEME_URI . '/assets/js/main.js',
		array( 'ahv-lenis' ),
		AHV_THEME_VERSION,
		true
	);

	$whatsapp_raw = ahv_get_option( 'ahv_whatsapp_number', '918866883591' );
	$whatsapp_digits = preg_replace( '/\D+/', '', $whatsapp_raw );

	wp_localize_script(
		'ahv-main-js',
		'ahvThemeData',
		array(
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'nonce'          => wp_create_nonce( 'ahv_inquiry_nonce' ),
			'whatsappNumber' => $whatsapp_digits ? $whatsapp_digits : '918866883591',
			'schoolName'     => ahv_get_option( 'ahv_school_name', 'Adarsh Hindi Vidyalaya' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ahv_enqueue_assets' );

/**
 * Helper to fetch theme_mod with default fallback.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function ahv_get_option( $key, $default = '' ) {
	$val = get_theme_mod( $key, $default );
	return ( '' === $val || null === $val ) ? $default : $val;
}

/**
 * Helper to get school logo URL (Custom Logo or bundled logo.jpg).
 *
 * @return string
 */
function ahv_get_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$image = wp_get_attachment_image_src( $custom_logo_id, 'full' );
		if ( ! empty( $image[0] ) ) {
			return $image[0];
		}
	}
	return AHV_THEME_URI . '/assets/images/logo.jpg';
}

/**
 * Helper to build clean tel: href.
 *
 * @param string $phone Raw phone string.
 * @return string
 */
function ahv_tel_href( $phone ) {
	$clean = preg_replace( '/[^0-9+]/', '', $phone );
	return 'tel:' . ( $clean ? $clean : '+918866883591' );
}

/**
 * Helper to build WhatsApp link.
 *
 * @param string $text Optional prefilled message.
 * @return string
 */
function ahv_whatsapp_url( $text = '' ) {
	$digits = preg_replace( '/\D+/', '', ahv_get_option( 'ahv_whatsapp_number', '918866883591' ) );
	$digits = $digits ? $digits : '918866883591';
	$url    = 'https://wa.me/' . $digits;
	if ( '' !== $text ) {
		$url .= '?text=' . rawurlencode( $text );
	}
	return $url;
}

require_once AHV_THEME_DIR . '/inc/customizer.php';
require_once AHV_THEME_DIR . '/inc/post-types.php';
require_once AHV_THEME_DIR . '/inc/inquiry-handler.php';
require_once AHV_THEME_DIR . '/inc/school-role.php';
