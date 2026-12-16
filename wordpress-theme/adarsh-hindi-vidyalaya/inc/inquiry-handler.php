<?php
/**
 * Admission Inquiry Custom Post Type & AJAX Handler
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Admission Inquiries Custom Post Type in WP Admin.
 */
function ahv_register_inquiry_cpt() {
	register_post_type(
		'ahv_inquiry',
		array(
			'labels'       => array(
				'name'          => __( 'Admission Inquiries', 'adarsh-hindi-vidyalaya' ),
				'singular_name' => __( 'Admission Inquiry', 'adarsh-hindi-vidyalaya' ),
				'menu_name'     => __( 'Admission Inquiries', 'adarsh-hindi-vidyalaya' ),
				'all_items'     => __( 'All Inquiries', 'adarsh-hindi-vidyalaya' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'editor' ),
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'ahv_register_inquiry_cpt' );

/**
 * Add custom columns to Admission Inquiries admin list.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function ahv_inquiry_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'title'      => __( 'Student & Ref ID', 'adarsh-hindi-vidyalaya' ),
		'ahv_parent' => __( 'Parent Name', 'adarsh-hindi-vidyalaya' ),
		'ahv_phone'  => __( 'Mobile / WhatsApp', 'adarsh-hindi-vidyalaya' ),
		'ahv_grade'  => __( 'Class Seeking', 'adarsh-hindi-vidyalaya' ),
		'ahv_area'   => __( 'Area', 'adarsh-hindi-vidyalaya' ),
		'date'       => __( 'Submitted On', 'adarsh-hindi-vidyalaya' ),
	);
}
add_filter( 'manage_ahv_inquiry_posts_columns', 'ahv_inquiry_columns' );

/**
 * Render custom columns for Admission Inquiries.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function ahv_inquiry_column_content( $column, $post_id ) {
	$map = array(
		'ahv_parent' => '_ahv_parent',
		'ahv_phone'  => '_ahv_phone',
		'ahv_grade'  => '_ahv_grade',
		'ahv_area'   => '_ahv_area',
	);
	if ( isset( $map[ $column ] ) ) {
		echo esc_html( get_post_meta( $post_id, $map[ $column ], true ) ?: '—' );
	}
}
add_action( 'manage_ahv_inquiry_posts_custom_column', 'ahv_inquiry_column_content', 10, 2 );

/**
 * Handle AJAX Admission Inquiry Form Submission.
 */
function ahv_handle_ajax_inquiry() {
	check_ajax_referer( 'ahv_inquiry_nonce', 'nonce' );

	$student     = isset( $_POST['student'] ) ? sanitize_text_field( wp_unslash( $_POST['student'] ) ) : '';
	$parent      = isset( $_POST['parent'] ) ? sanitize_text_field( wp_unslash( $_POST['parent'] ) ) : '';
	$phone       = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$grade       = isset( $_POST['grade'] ) ? sanitize_text_field( wp_unslash( $_POST['grade'] ) ) : '';
	$area        = isset( $_POST['area'] ) ? sanitize_text_field( wp_unslash( $_POST['area'] ) ) : '';
	$prev_school = isset( $_POST['prevSchool'] ) ? sanitize_text_field( wp_unslash( $_POST['prevSchool'] ) ) : '';
	$msg         = isset( $_POST['msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['msg'] ) ) : '';

	if ( '' === $student || '' === $phone ) {
		wp_send_json_error( array( 'message' => 'Student name and mobile number are required.' ), 400 );
	}

	$ref_id = 'AHV-' . gmdate( 'Y' ) . '-' . wp_rand( 1000, 9999 );

	$post_content = sprintf(
		"Reference ID: %s\nStudent Name: %s\nParent Name: %s\nMobile: %s\nClass Seeking: %s\nResidential Area: %s\nPrevious School: %s\nMessage: %s",
		$ref_id,
		$student,
		$parent,
		$phone,
		$grade,
		$area,
		$prev_school ? $prev_school : 'N/A',
		$msg ? $msg : 'N/A'
	);

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'ahv_inquiry',
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s (%s) — %s', $student, $grade, $ref_id ),
			'post_content' => $post_content,
		)
	);

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_ahv_ref_id', $ref_id );
		update_post_meta( $post_id, '_ahv_parent', $parent );
		update_post_meta( $post_id, '_ahv_phone', $phone );
		update_post_meta( $post_id, '_ahv_grade', $grade );
		update_post_meta( $post_id, '_ahv_area', $area );
		update_post_meta( $post_id, '_ahv_prev_school', $prev_school );
	}

	// Send email notification to admin / configured inquiry email
	$to = ahv_get_option( 'ahv_inquiry_email', '' );
	if ( empty( $to ) || ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	if ( is_email( $to ) ) {
		$subject = sprintf( '[%s] New Admission Inquiry: %s (%s)', $ref_id, $student, $grade );
		wp_mail( $to, $subject, $post_content );
	}

	wp_send_json_success(
		array(
			'refId' => $ref_id,
		)
	);
}
add_action( 'wp_ajax_ahv_submit_inquiry', 'ahv_handle_ajax_inquiry' );
add_action( 'wp_ajax_nopriv_ahv_submit_inquiry', 'ahv_handle_ajax_inquiry' );
