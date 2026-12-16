<?php
/**
 * School Content Manager Role & Direct Hero Slider Media Uploader
 *
 * Keeps Administrator access safe with the agency while allowing school staff
 * to upload/change Hero Slider images, Campus Activities, FAQs, Reviews, and view Inquiries.
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom School Content Manager role and slider capability.
 */
function ahv_register_school_manager_role() {
	$admin_role = get_role( 'administrator' );
	if ( $admin_role && ! $admin_role->has_cap( 'ahv_manage_slider' ) ) {
		$admin_role->add_cap( 'ahv_manage_slider' );
	}

	if ( ! get_role( 'ahv_school_manager' ) ) {
		add_role(
			'ahv_school_manager',
			__( 'School Content Manager', 'adarsh-hindi-vidyalaya' ),
			array(
				'read'                   => true,
				'upload_files'           => true,
				'edit_posts'             => true,
				'edit_others_posts'      => true,
				'edit_published_posts'   => true,
				'publish_posts'          => true,
				'delete_posts'           => true,
				'delete_published_posts' => true,
				'manage_categories'      => true,
				'ahv_manage_slider'      => true,
			)
		);
	}
}
add_action( 'init', 'ahv_register_school_manager_role' );

/**
 * Check if current user is School Content Manager (and not Administrator).
 *
 * @return bool
 */
function ahv_is_school_manager_only() {
	$user = wp_get_current_user();
	if ( ! $user || empty( $user->roles ) ) {
		return false;
	}
	return in_array( 'ahv_school_manager', (array) $user->roles, true ) && ! in_array( 'administrator', (array) $user->roles, true );
}

/**
 * Hide unrelated WordPress menus for School Content Manager.
 */
function ahv_restrict_school_manager_menus() {
	if ( ! ahv_is_school_manager_only() ) {
		return;
	}
	remove_menu_page( 'edit.php' );
	remove_menu_page( 'edit-comments.php' );
	remove_menu_page( 'tools.php' );
}
add_action( 'admin_menu', 'ahv_restrict_school_manager_menus', 999 );

/**
 * Block direct URL access to standard Posts or Tools for School Content Manager.
 */
function ahv_restrict_school_manager_screens() {
	if ( ! ahv_is_school_manager_only() ) {
		return;
	}
	global $pagenow;
	$allowed_cpts = array( 'ahv_activity', 'ahv_faq', 'ahv_review', 'ahv_inquiry' );
	if ( 'edit.php' === $pagenow || 'post-new.php' === $pagenow ) {
		$pt = isset( $_GET['post_type'] ) ? sanitize_key( $_GET['post_type'] ) : 'post';
		if ( ! in_array( $pt, $allowed_cpts, true ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=ahv-hero-slider' ) );
			exit;
		}
	}
	if ( 'tools.php' === $pagenow || 'edit-comments.php' === $pagenow ) {
		wp_safe_redirect( admin_url( 'index.php' ) );
		exit;
	}
}
add_action( 'admin_init', 'ahv_restrict_school_manager_screens' );

/**
 * Register Hero Slider Admin Page (Direct Media Uploader, no Customizer needed).
 */
function ahv_register_hero_slider_admin_page() {
	add_menu_page(
		__( 'Hero Slider', 'adarsh-hindi-vidyalaya' ),
		__( 'Hero Slider', 'adarsh-hindi-vidyalaya' ),
		'ahv_manage_slider',
		'ahv-hero-slider',
		'ahv_render_hero_slider_admin_page',
		'dashicons-images-alt2',
		21
	);
}
add_action( 'admin_menu', 'ahv_register_hero_slider_admin_page' );

/**
 * Enqueue WP Media Uploader on Hero Slider Admin Page.
 *
 * @param string $hook Current admin page hook.
 */
function ahv_enqueue_slider_admin_media( $hook ) {
	if ( 'toplevel_page_ahv-hero-slider' !== $hook ) {
		return;
	}
	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'ahv_enqueue_slider_admin_media' );

/**
 * Render and Save Hero Slider Admin Page.
 */
function ahv_render_hero_slider_admin_page() {
	if ( ! current_user_can( 'ahv_manage_slider' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'adarsh-hindi-vidyalaya' ) );
	}

	$saved = false;
	if ( isset( $_POST['ahv_save_slider_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ahv_save_slider_nonce'] ) ), 'ahv_save_slider_action' ) ) {
		for ( $i = 1; $i <= 3; $i++ ) {
			if ( isset( $_POST[ "ahv_slide{$i}_img" ] ) ) {
				set_theme_mod( "ahv_slide{$i}_img", esc_url_raw( wp_unslash( $_POST[ "ahv_slide{$i}_img" ] ) ) );
			}
			if ( isset( $_POST[ "ahv_slide{$i}_badge" ] ) ) {
				set_theme_mod( "ahv_slide{$i}_badge", sanitize_text_field( wp_unslash( $_POST[ "ahv_slide{$i}_badge" ] ) ) );
			}
			if ( isset( $_POST[ "ahv_slide{$i}_title" ] ) ) {
				set_theme_mod( "ahv_slide{$i}_title", sanitize_text_field( wp_unslash( $_POST[ "ahv_slide{$i}_title" ] ) ) );
			}
			if ( isset( $_POST[ "ahv_slide{$i}_desc" ] ) ) {
				set_theme_mod( "ahv_slide{$i}_desc", sanitize_textarea_field( wp_unslash( $_POST[ "ahv_slide{$i}_desc" ] ) ) );
			}
		}
		$saved = true;
	}

	$defaults = array(
		1 => array(
			'img'   => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1600&q=80',
			'badge' => 'Disciplined Campus',
			'title' => 'Inspiring Learning Environment',
			'desc'  => 'Morning prayer assemblies, bright airy classrooms, and values that shape confident future citizens.',
		),
		2 => array(
			'img'   => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80',
			'badge' => 'Smart Education',
			'title' => 'Interactive Classrooms & Caring Faculty',
			'desc'  => 'Personal attention to every student with modern audio-visual teaching aids and regular parent updates.',
		),
		3 => array(
			'img'   => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=80',
			'badge' => 'Practical Labs',
			'title' => 'Science, Computer & Activity Labs',
			'desc'  => 'Hands-on experiments, digital literacy, and creative co-curricular activities for all-round growth.',
		),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hero Campus Slider — Upload & Edit Slides', 'adarsh-hindi-vidyalaya' ); ?></h1>
		<p><?php esc_html_e( 'Click "Select / Upload Image" to choose a photo directly from Media Library (no URL copy-paste required).', 'adarsh-hindi-vidyalaya' ); ?></p>

		<?php if ( $saved ) : ?>
			<div class="notice notice-success is-dismissible"><p><strong><?php esc_html_e( 'Hero Slider updated successfully!', 'adarsh-hindi-vidyalaya' ); ?></strong></p></div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'ahv_save_slider_action', 'ahv_save_slider_nonce' ); ?>
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-top:16px;">
				<?php
				for ( $i = 1; $i <= 3; $i++ ) :
					$img   = ahv_get_option( "ahv_slide{$i}_img", $defaults[ $i ]['img'] );
					$badge = ahv_get_option( "ahv_slide{$i}_badge", $defaults[ $i ]['badge'] );
					$title = ahv_get_option( "ahv_slide{$i}_title", $defaults[ $i ]['title'] );
					$desc  = ahv_get_option( "ahv_slide{$i}_desc", $defaults[ $i ]['desc'] );
					?>
					<div style="background:#fff;border:1px solid #ccd0d4;border-radius:8px;padding:16px;">
						<h2 style="margin-top:0;">Slide <?php echo esc_html( $i ); ?></h2>
						<div style="margin-bottom:10px;">
							<img id="ahv_preview_<?php echo esc_attr( $i ); ?>" src="<?php echo esc_url( $img ); ?>" alt="Slide <?php echo esc_attr( $i ); ?>" style="width:100%;height:150px;object-fit:cover;border-radius:6px;border:1px solid #ddd;background:#f5f5f5;">
						</div>
						<p>
							<input type="hidden" id="ahv_slide<?php echo esc_attr( $i ); ?>_img" name="ahv_slide<?php echo esc_attr( $i ); ?>_img" value="<?php echo esc_url( $img ); ?>">
							<button type="button" class="button button-secondary ahv-upload-slide-btn" data-target="<?php echo esc_attr( $i ); ?>">
								<?php esc_html_e( 'Select / Upload Image', 'adarsh-hindi-vidyalaya' ); ?>
							</button>
						</p>
						<p>
							<label><strong>Badge Text:</strong></label><br>
							<input type="text" name="ahv_slide<?php echo esc_attr( $i ); ?>_badge" value="<?php echo esc_attr( $badge ); ?>" class="widefat">
						</p>
						<p>
							<label><strong>Slide Title:</strong></label><br>
							<input type="text" name="ahv_slide<?php echo esc_attr( $i ); ?>_title" value="<?php echo esc_attr( $title ); ?>" class="widefat">
						</p>
						<p>
							<label><strong>Slide Description:</strong></label><br>
							<textarea name="ahv_slide<?php echo esc_attr( $i ); ?>_desc" rows="3" class="widefat"><?php echo esc_textarea( $desc ); ?></textarea>
						</p>
					</div>
				<?php endfor; ?>
			</div>

			<p style="margin-top:20px;">
				<button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Save Hero Slider', 'adarsh-hindi-vidyalaya' ); ?></button>
			</p>
		</form>
	</div>

	<script>
	jQuery(document).ready(function($) {
		$('.ahv-upload-slide-btn').on('click', function(e) {
			e.preventDefault();
			var idx = $(this).data('target');
			var frame = wp.media({
				title: 'Select Slide ' + idx + ' Image',
				button: { text: 'Use This Image' },
				multiple: false
			});
			frame.on('select', function() {
				var attachment = frame.state().get('selection').first().toJSON();
				$('#ahv_slide' + idx + '_img').val(attachment.url);
				$('#ahv_preview_' + idx).attr('src', attachment.url);
			});
			frame.open();
		});
	});
	</script>
	<?php
}
