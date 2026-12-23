<?php
/**
 * Plugin Name: EMN Dashboard
 * Description: Simplified owner dashboard for Evangelism Mobilization Network — media uploads, videos by link (YouTube/Vimeo), events, posts, pages, messages, donations and site settings without raw wp-admin complexity.
 * Version: 1.1.1
 * Author: Skillzversity
 * Text Domain: emn-dashboard
 * Requires at least: 6.0
 * Requires PHP: 7.4
 *
 * @package EMN_Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EMN_DASH_VERSION', '1.1.1' );
define( 'EMN_DASH_DIR', plugin_dir_path( __FILE__ ) );
define( 'EMN_DASH_URL', plugin_dir_url( __FILE__ ) );
define( 'EMN_DASH_OPTION', 'emn_dashboard_settings' );

require_once EMN_DASH_DIR . 'includes/settings.php';
require_once EMN_DASH_DIR . 'includes/roles.php';
require_once EMN_DASH_DIR . 'includes/content-types.php';
require_once EMN_DASH_DIR . 'includes/forms.php';
require_once EMN_DASH_DIR . 'includes/admin-pages.php';
require_once EMN_DASH_DIR . 'includes/media.php';
require_once EMN_DASH_DIR . 'includes/linked-media.php';

/**
 * Activation: roles, content types, default settings, album terms, login page note.
 */
function emn_dashboard_activate() {
	emn_dashboard_register_roles();
	emn_dashboard_register_content_types();
	emn_dashboard_seed_albums();
	if ( false === get_option( EMN_DASH_OPTION ) ) {
		add_option( EMN_DASH_OPTION, emn_dashboard_default_settings() );
	}
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'emn_dashboard_activate' );

function emn_dashboard_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'emn_dashboard_deactivate' );

/**
 * Friendly login URL: /emn-login/ redirects to the standard login,
 * then EMN roles land on the EMN Dashboard home.
 */
function emn_dashboard_login_rewrite() {
	add_rewrite_rule( '^emn-login/?$', 'wp-login.php', 'top' );
}
add_action( 'init', 'emn_dashboard_login_rewrite' );

function emn_dashboard_login_redirect( $redirect_to, $requested, $user ) {
	if ( $user instanceof WP_User ) {
		if ( in_array( 'emn_owner', $user->roles, true ) || in_array( 'emn_editor', $user->roles, true ) ) {
			return admin_url( 'admin.php?page=emn-dashboard' );
		}
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'emn_dashboard_login_redirect', 10, 3 );

/**
 * Admin assets on EMN Dashboard screens only.
 */
function emn_dashboard_admin_assets( $hook ) {
	if ( false === strpos( (string) $hook, 'emn' ) ) {
		return;
	}
	wp_enqueue_style( 'emn-dashboard', EMN_DASH_URL . 'assets/css/dashboard.css', array(), EMN_DASH_VERSION );
	wp_enqueue_script( 'emn-dashboard', EMN_DASH_URL . 'assets/js/dashboard.js', array( 'jquery' ), EMN_DASH_VERSION, true );
	wp_enqueue_media();
	wp_localize_script(
		'emn-dashboard',
		'emnDash',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'emn_dashboard_media' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'emn_dashboard_admin_assets' );
