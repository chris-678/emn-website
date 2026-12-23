<?php
/**
 * Roles: emn_owner (content + settings + limited users) and emn_editor
 * (content only). Default wp-admin menus are hidden for these roles;
 * administrators keep full access.
 *
 * @package EMN_Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function emn_dashboard_register_roles() {
	$editor_caps = array(
		'read'                   => true,
		'upload_files'           => true,
		'edit_posts'             => true,
		'edit_published_posts'   => true,
		'publish_posts'          => true,
		'delete_posts'           => true,
		'edit_pages'             => true,
		'edit_published_pages'   => true,
		'publish_pages'          => true,
		'edit_others_posts'      => true,
		'edit_others_pages'      => true,
		'emn_manage_content'     => true,
		'emn_view_messages'      => true,
	);
	add_role( 'emn_editor', __( 'EMN Editor', 'emn-dashboard' ), $editor_caps );
	$owner_caps = array_merge(
		$editor_caps,
		array(
			'emn_manage_settings'  => true,
			'emn_manage_donations' => true,
			'list_users'           => true,
			'create_users'         => true,
			'edit_users'           => true,
			'delete_users'         => false,
			'promote_users'        => false,
			'remove_users'         => false,
		)
	);
	add_role( 'emn_owner', __( 'EMN Owner', 'emn-dashboard' ), $owner_caps );
	// Administrators get the custom caps too.
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		$admin->add_cap( 'emn_manage_content' );
		$admin->add_cap( 'emn_manage_settings' );
		$admin->add_cap( 'emn_manage_donations' );
		$admin->add_cap( 'emn_view_messages' );
	}
}

/**
 * Is the current user an EMN role (not a full administrator)?
 */
function emn_dashboard_is_emn_role() {
	$user = wp_get_current_user();
	if ( ! $user || ! $user->exists() ) {
		return false;
	}
	if ( in_array( 'administrator', $user->roles, true ) ) {
		return false;
	}
	return in_array( 'emn_owner', $user->roles, true ) || in_array( 'emn_editor', $user->roles, true );
}

/**
 * Hide default admin menus for EMN roles; the EMN Dashboard replaces them.
 */
function emn_dashboard_hide_menus() {
	if ( ! emn_dashboard_is_emn_role() ) {
		return;
	}
	$hide = array(
		'index.php',
		'edit-comments.php',
		'themes.php',
		'plugins.php',
		'tools.php',
		'options-general.php',
		'edit.php?post_type=page',
		'edit.php',
		'upload.php',
		'edit.php?post_type=emn_message',
		'edit.php?post_type=emn_event',
		'edit.php?post_type=emn_linked_media',
	);
	foreach ( $hide as $slug ) {
		remove_menu_page( $slug );
	}
	if ( ! current_user_can( 'emn_manage_settings' ) ) {
		remove_menu_page( 'users.php' );
	}
}
add_action( 'admin_menu', 'emn_dashboard_hide_menus', 999 );

/**
 * Keep EMN roles out of plugin/theme screens entirely.
 */
function emn_dashboard_block_screens() {
	if ( ! emn_dashboard_is_emn_role() ) {
		return;
	}
	global $pagenow;
	$blocked = array( 'plugins.php', 'plugin-install.php', 'themes.php', 'theme-install.php', 'options-general.php', 'tools.php' );
	if ( in_array( $pagenow, $blocked, true ) ) {
		wp_safe_redirect( admin_url( 'admin.php?page=emn-dashboard' ) );
		exit;
	}
}
add_action( 'admin_init', 'emn_dashboard_block_screens' );
