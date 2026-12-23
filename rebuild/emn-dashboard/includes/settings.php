<?php
/**
 * Settings: single source of truth for contact details, service info,
 * social links, donations and page fields. The theme reads these values.
 *
 * @package EMN_Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings (verified EMN values from the current site).
 */
function emn_dashboard_default_settings() {
	return array(
		'contact_email'    => 'info@evangelismmobilizationnetwork.org',
		'contact_phone'    => '+1 (416) 605-9959',
		'contact_address'  => 'North York, Toronto, ON, Canada',
		'service_time'     => 'Sundays at 10:00 AM',
		'service_venue'    => 'North York, Toronto',
		'facebook_url'     => 'https://www.facebook.com/profile.php?id=61573185400857',
		'youtube_url'      => '',
		'instagram_url'    => '',
		'x_url'            => '',
		'tiktok_url'       => '',
		'map_embed_url'    => '',
		'banner_enabled'   => '',
		'banner_text'      => '',
		'hero_photo_id'    => 0,
		'hero_name'        => 'Paul Oha',
		'hero_role'        => 'Visionary, EMN',
		'about_photo_id'   => 0,
		'zeffy_embed_url'  => '',
		'interac_email'    => '',
		'receipt_mode'     => 'non_charity',
		'charity_number'   => '',
		'notification_email' => 'info@evangelismmobilizationnetwork.org',
		'leaders'          => array(),
	);
}

/**
 * Get one setting.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function emn_dashboard_get_setting( $key, $default = '' ) {
	$settings = get_option( EMN_DASH_OPTION, array() );
	if ( is_array( $settings ) && array_key_exists( $key, $settings ) ) {
		return $settings[ $key ];
	}
	$defaults = emn_dashboard_default_settings();
	return array_key_exists( $key, $defaults ) ? $defaults[ $key ] : $default;
}

/**
 * Save settings from a sanitized array (capability + nonce checked by caller).
 *
 * @param array $input Raw input.
 * @return array Sanitized settings.
 */
function emn_dashboard_sanitize_settings( $input ) {
	// Start from currently saved values so partial form saves (Pages,
	// Donations screens) never wipe unrelated settings.
	$saved = get_option( EMN_DASH_OPTION, array() );
	$out   = array_merge( emn_dashboard_default_settings(), is_array( $saved ) ? $saved : array() );
	$out['contact_email']      = isset( $input['contact_email'] ) ? sanitize_email( $input['contact_email'] ) : $out['contact_email'];
	$out['notification_email'] = isset( $input['notification_email'] ) ? sanitize_email( $input['notification_email'] ) : $out['notification_email'];
	$out['interac_email']      = isset( $input['interac_email'] ) ? sanitize_email( $input['interac_email'] ) : $out['interac_email'];
	$out['contact_phone']      = isset( $input['contact_phone'] ) ? sanitize_text_field( $input['contact_phone'] ) : $out['contact_phone'];
	$out['contact_address']    = isset( $input['contact_address'] ) ? sanitize_text_field( $input['contact_address'] ) : $out['contact_address'];
	$out['service_time']       = isset( $input['service_time'] ) ? sanitize_text_field( $input['service_time'] ) : $out['service_time'];
	$out['service_venue']      = isset( $input['service_venue'] ) ? sanitize_text_field( $input['service_venue'] ) : $out['service_venue'];
	$out['hero_name']          = isset( $input['hero_name'] ) ? sanitize_text_field( $input['hero_name'] ) : $out['hero_name'];
	$out['hero_role']          = isset( $input['hero_role'] ) ? sanitize_text_field( $input['hero_role'] ) : $out['hero_role'];
	$out['banner_text']        = isset( $input['banner_text'] ) ? sanitize_text_field( $input['banner_text'] ) : $out['banner_text'];
	if ( array_key_exists( 'banner_text', $input ) ) {
		$out['banner_enabled'] = ! empty( $input['banner_enabled'] ) ? '1' : '';
	}
	$out['hero_photo_id']      = isset( $input['hero_photo_id'] ) ? absint( $input['hero_photo_id'] ) : $out['hero_photo_id'];
	$out['about_photo_id']     = isset( $input['about_photo_id'] ) ? absint( $input['about_photo_id'] ) : $out['about_photo_id'];
	foreach ( array( 'facebook_url', 'youtube_url', 'instagram_url', 'x_url', 'tiktok_url', 'map_embed_url', 'zeffy_embed_url' ) as $url_key ) {
		if ( isset( $input[ $url_key ] ) ) {
			$out[ $url_key ] = esc_url_raw( $input[ $url_key ] );
		}
	}
	if ( isset( $input['receipt_mode'] ) ) {
		$mode = sanitize_key( $input['receipt_mode'] );
		$out['receipt_mode'] = in_array( $mode, array( 'charity', 'non_charity' ), true ) ? $mode : 'non_charity';
	}
	$out['charity_number'] = isset( $input['charity_number'] ) ? sanitize_text_field( $input['charity_number'] ) : $out['charity_number'];
	// Safety: charity mode without a number falls back to non-charity wording.
	if ( 'charity' === $out['receipt_mode'] && '' === $out['charity_number'] ) {
		$out['receipt_mode'] = 'non_charity';
	}
	if ( isset( $input['leaders'] ) ) {
		$out['leaders'] = emn_dashboard_sanitize_leaders( $input['leaders'] );
	}
	return $out;
}

/**
 * Sanitize leaders repeater (name, role, bio, photo_id).
 *
 * @param mixed $leaders Raw leaders.
 * @return array
 */
function emn_dashboard_sanitize_leaders( $leaders ) {
	$out = array();
	if ( ! is_array( $leaders ) ) {
		return $out;
	}
	foreach ( $leaders as $leader ) {
		if ( ! is_array( $leader ) || empty( $leader['name'] ) ) {
			continue;
		}
		$out[] = array(
			'name'     => sanitize_text_field( $leader['name'] ),
			'role'     => isset( $leader['role'] ) ? sanitize_text_field( $leader['role'] ) : '',
			'bio'      => isset( $leader['bio'] ) ? sanitize_textarea_field( $leader['bio'] ) : '',
			'photo_id' => isset( $leader['photo_id'] ) ? absint( $leader['photo_id'] ) : 0,
		);
	}
	return $out;
}

/**
 * Leaders for the theme.
 */
function emn_dashboard_get_leaders() {
	$leaders = emn_dashboard_get_setting( 'leaders', array() );
	return is_array( $leaders ) ? $leaders : array();
}

/**
 * Handle settings save (admin-post).
 */
function emn_dashboard_handle_settings_save() {
	if ( ! current_user_can( 'emn_manage_settings' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'emn-dashboard' ) );
	}
	check_admin_referer( 'emn_dashboard_settings' );
	$input = isset( $_POST['emn_settings'] ) && is_array( $_POST['emn_settings'] ) ? wp_unslash( $_POST['emn_settings'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized in emn_dashboard_sanitize_settings().
	update_option( EMN_DASH_OPTION, emn_dashboard_sanitize_settings( $input ) );
	wp_safe_redirect( add_query_arg( 'emn_saved', '1', admin_url( 'admin.php?page=emn-settings' ) ) );
	exit;
}
add_action( 'admin_post_emn_save_settings', 'emn_dashboard_handle_settings_save' );
