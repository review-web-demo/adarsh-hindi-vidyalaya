<?php
/**
 * Dynamic Custom Post Types: Campus Activities, Parent FAQs, Achievers & Reviews
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register CPTs and Taxonomies.
 */
function ahv_register_dynamic_cpts() {
	// 1. Campus Activities (with category taxonomy: trip, seminar, sports, cultural)
	register_post_type(
		'ahv_activity',
		array(
			'labels'       => array(
				'name'          => __( 'Campus Activities', 'adarsh-hindi-vidyalaya' ),
				'singular_name' => __( 'Activity', 'adarsh-hindi-vidyalaya' ),
				'add_new_item'  => __( 'Add New Activity / Event', 'adarsh-hindi-vidyalaya' ),
				'edit_item'     => __( 'Edit Activity / Event', 'adarsh-hindi-vidyalaya' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-camera',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'ahv_activity_cat',
		'ahv_activity',
		array(
			'labels'       => array(
				'name'          => __( 'Activity Categories', 'adarsh-hindi-vidyalaya' ),
				'singular_name' => __( 'Activity Category', 'adarsh-hindi-vidyalaya' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'hierarchical' => true,
		)
	);

	// 2. Parent FAQs
	register_post_type(
		'ahv_faq',
		array(
			'labels'       => array(
				'name'          => __( 'School FAQs', 'adarsh-hindi-vidyalaya' ),
				'singular_name' => __( 'FAQ', 'adarsh-hindi-vidyalaya' ),
				'add_new_item'  => __( 'Add New FAQ', 'adarsh-hindi-vidyalaya' ),
				'edit_item'     => __( 'Edit FAQ', 'adarsh-hindi-vidyalaya' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-editor-help',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
		)
	);

	// 3. Student Achievers & Parent Reviews
	register_post_type(
		'ahv_review',
		array(
			'labels'       => array(
				'name'          => __( 'Achievers & Reviews', 'adarsh-hindi-vidyalaya' ),
				'singular_name' => __( 'Review / Achiever', 'adarsh-hindi-vidyalaya' ),
				'add_new_item'  => __( 'Add New Review / Achiever', 'adarsh-hindi-vidyalaya' ),
				'edit_item'     => __( 'Edit Review / Achiever', 'adarsh-hindi-vidyalaya' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-awards',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'ahv_register_dynamic_cpts' );

/**
 * Ensure default activity category terms exist on theme switch / init.
 */
function ahv_ensure_activity_terms() {
	if ( get_option( 'ahv_default_terms_created' ) ) {
		return;
	}
	$terms = array(
		'trip'     => 'School Trips & Picnics',
		'seminar'  => 'Seminars & Workshops',
		'sports'   => 'Sports & Yoga',
		'cultural' => 'Cultural & Science Expo',
	);
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'ahv_activity_cat' ) ) {
			wp_insert_term( $name, 'ahv_activity_cat', array( 'slug' => $slug ) );
		}
	}
	update_option( 'ahv_default_terms_created', 1 );
}
add_action( 'init', 'ahv_ensure_activity_terms', 20 );

/**
 * Add Meta Boxes for Activity Badge & Review Highlight/Author.
 */
function ahv_add_cpt_meta_boxes() {
	add_meta_box(
		'ahv_activity_meta',
		__( 'Activity Card Details', 'adarsh-hindi-vidyalaya' ),
		'ahv_render_activity_meta_box',
		'ahv_activity',
		'side'
	);

	add_meta_box(
		'ahv_review_meta',
		__( 'Review / Achiever Details', 'adarsh-hindi-vidyalaya' ),
		'ahv_render_review_meta_box',
		'ahv_review',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'ahv_add_cpt_meta_boxes' );

/**
 * Render Activity Meta Box.
 *
 * @param WP_Post $post Post object.
 */
function ahv_render_activity_meta_box( $post ) {
	wp_nonce_field( 'ahv_save_cpt_meta', 'ahv_cpt_meta_nonce' );
	$badge = get_post_meta( $post->ID, '_ahv_activity_badge', true );
	?>
	<p>
		<label for="ahv_activity_badge"><strong>Badge Label (e.g. 🚌 School Trip):</strong></label><br>
		<input type="text" id="ahv_activity_badge" name="ahv_activity_badge" value="<?php echo esc_attr( $badge ); ?>" class="widefat" placeholder="🚌 School Trip">
	</p>
	<?php
}

/**
 * Render Review / Achiever Meta Box.
 *
 * @param WP_Post $post Post object.
 */
function ahv_render_review_meta_box( $post ) {
	wp_nonce_field( 'ahv_save_cpt_meta', 'ahv_cpt_meta_nonce' );
	$rating_or_score = get_post_meta( $post->ID, '_ahv_review_score', true );
	$role_badge      = get_post_meta( $post->ID, '_ahv_review_badge', true );
	$author_name     = get_post_meta( $post->ID, '_ahv_review_author', true );
	?>
	<p>
		<label for="ahv_review_score"><strong>Top Left Highlight (e.g. ★★★★★ or 🏆 94.6% SSC):</strong></label><br>
		<input type="text" id="ahv_review_score" name="ahv_review_score" value="<?php echo esc_attr( $rating_or_score ); ?>" class="widefat" placeholder="★★★★★">
	</p>
	<p>
		<label for="ahv_review_badge"><strong>Top Right Pill (e.g. Parent Review or Board Topper):</strong></label><br>
		<input type="text" id="ahv_review_badge" name="ahv_review_badge" value="<?php echo esc_attr( $role_badge ); ?>" class="widefat" placeholder="Parent Review">
	</p>
	<p>
		<label for="ahv_review_author"><strong>Author / Student Name (e.g. — Mrs. Sunita Verma (Parent, Std 6)):</strong></label><br>
		<input type="text" id="ahv_review_author" name="ahv_review_author" value="<?php echo esc_attr( $author_name ); ?>" class="widefat" placeholder="— Mrs. Sunita Verma (Parent, Std 6)">
	</p>
	<?php
}

/**
 * Save CPT Meta Box values.
 *
 * @param int $post_id Post ID.
 */
function ahv_save_cpt_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['ahv_cpt_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ahv_cpt_meta_nonce'] ) ), 'ahv_save_cpt_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'ahv_activity_badge' => '_ahv_activity_badge',
		'ahv_review_score'   => '_ahv_review_score',
		'ahv_review_badge'   => '_ahv_review_badge',
		'ahv_review_author'  => '_ahv_review_author',
	);

	foreach ( $fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}
}
add_action( 'save_post', 'ahv_save_cpt_meta_boxes' );
