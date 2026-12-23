<?php
/**
 * Media & Files: album assignment, gallery flag, alt-text enforcement,
 * WebP generation where the server supports it.
 *
 * @package EMN_Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allow the file types EMN uses (images, video, audio, PDF).
 */
function emn_dashboard_upload_mimes( $mimes ) {
	$mimes['mp4']  = 'video/mp4';
	$mimes['mov']  = 'video/quicktime';
	$mimes['webm'] = 'video/webm';
	$mimes['mp3']  = 'audio/mpeg';
	$mimes['m4a']  = 'audio/x-m4a';
	$mimes['pdf']  = 'application/pdf';
	$mimes['webp'] = 'image/webp';
	return $mimes;
}
add_filter( 'upload_mimes', 'emn_dashboard_upload_mimes' );

/**
 * AJAX: save album + gallery flag + alt text for an attachment.
 * Capability + nonce checked; alt text required for gallery images
 * (returns a warning the UI surfaces instead of silently publishing).
 */
function emn_dashboard_save_attachment_meta() {
	check_ajax_referer( 'emn_dashboard_media', 'nonce' );
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_send_json_error( array( 'message' => __( 'You do not have permission to do this.', 'emn-dashboard' ) ), 403 );
	}
	$id = isset( $_POST['attachment_id'] ) ? absint( $_POST['attachment_id'] ) : 0;
	if ( ! $id || 'attachment' !== get_post_type( $id ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid file.', 'emn-dashboard' ) ), 400 );
	}
	$album   = isset( $_POST['album'] ) ? sanitize_title( wp_unslash( $_POST['album'] ) ) : '';
	$gallery = isset( $_POST['in_gallery'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['in_gallery'] ) );
	$alt     = isset( $_POST['alt'] ) ? sanitize_text_field( wp_unslash( $_POST['alt'] ) ) : '';
	if ( $gallery && 0 === strpos( (string) get_post_mime_type( $id ), 'image' ) && '' === $alt ) {
		wp_send_json_error( array( 'message' => __( 'Please add a short description (alt text) before this photo goes in the Gallery. It helps visitors using screen readers and improves search.', 'emn-dashboard' ) ), 422 );
	}
	if ( $album ) {
		wp_set_object_terms( $id, $album, 'emn_album', false );
	}
	update_post_meta( $id, '_emn_in_gallery', $gallery ? '1' : '0' );
	if ( '' !== $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	wp_send_json_success( array( 'message' => __( 'Saved.', 'emn-dashboard' ) ) );
}
add_action( 'wp_ajax_emn_save_attachment_meta', 'emn_dashboard_save_attachment_meta' );

/**
 * Generate a WebP copy for uploaded JPEG/PNG when GD/Imagick supports it.
 * The original is kept; the WebP path is stored in meta for the theme/CDN.
 * If unsupported, nothing breaks — the note is recorded for the owner.
 */
function emn_dashboard_generate_webp( $metadata, $attachment_id ) {
	$mime = get_post_mime_type( $attachment_id );
	if ( ! in_array( $mime, array( 'image/jpeg', 'image/png' ), true ) ) {
		return $metadata;
	}
	$file = get_attached_file( $attachment_id );
	if ( ! $file || ! file_exists( $file ) ) {
		return $metadata;
	}
	$editor = wp_get_image_editor( $file );
	if ( is_wp_error( $editor ) ) {
		update_post_meta( $attachment_id, '_emn_webp_note', 'Image editor unavailable on this server; original kept.' );
		return $metadata;
	}
	$webp_path = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $file );
	$saved     = $editor->save( $webp_path, 'image/webp' );
	if ( is_wp_error( $saved ) ) {
		update_post_meta( $attachment_id, '_emn_webp_note', 'WebP not supported on this server; original kept.' );
		return $metadata;
	}
	update_post_meta( $attachment_id, '_emn_webp_path', $webp_path );
	return $metadata;
}
add_filter( 'wp_generate_attachment_metadata', 'emn_dashboard_generate_webp', 10, 2 );

/**
 * Attachment fields in the media modal: album, gallery toggle, alt reminder.
 */
function emn_dashboard_attachment_fields( $fields, $post ) {
	$albums  = get_terms( array( 'taxonomy' => 'emn_album', 'hide_empty' => false ) );
	$current = wp_get_object_terms( $post->ID, 'emn_album', array( 'fields' => 'slugs' ) );
	$current = is_wp_error( $current ) ? array() : $current;
	$html    = '<select name="attachments[' . $post->ID . '][emn_album]"><option value="">' . esc_html__( 'Choose album…', 'emn-dashboard' ) . '</option>';
	if ( ! is_wp_error( $albums ) ) {
		foreach ( $albums as $album ) {
			$html .= '<option value="' . esc_attr( $album->slug ) . '"' . selected( in_array( $album->slug, $current, true ), true, false ) . '>' . esc_html( $album->name ) . '</option>';
		}
	}
	$html .= '</select>';
	$fields['emn_album'] = array(
		'label' => __( 'EMN Album', 'emn-dashboard' ),
		'input' => 'html',
		'html'  => $html,
	);
	$in_gallery = get_post_meta( $post->ID, '_emn_in_gallery', true );
	$fields['emn_in_gallery'] = array(
		'label' => __( 'Show in Gallery', 'emn-dashboard' ),
		'input' => 'html',
		'html'  => '<label><input type="checkbox" name="attachments[' . $post->ID . '][emn_in_gallery]" value="1"' . checked( $in_gallery, '1', false ) . '> ' . esc_html__( 'Add to Gallery', 'emn-dashboard' ) . '</label>',
	);
	return $fields;
}
add_filter( 'attachment_fields_to_edit', 'emn_dashboard_attachment_fields', 10, 2 );

function emn_dashboard_save_attachment_fields( $post, $attachment ) {
	if ( ! current_user_can( 'upload_files' ) ) {
		return $post;
	}
	if ( isset( $attachment['emn_album'] ) ) {
		$album = sanitize_title( $attachment['emn_album'] );
		if ( $album ) {
			wp_set_object_terms( $post['ID'], $album, 'emn_album', false );
		}
	}
	update_post_meta( $post['ID'], '_emn_in_gallery', isset( $attachment['emn_in_gallery'] ) ? '1' : '0' );
	return $post;
}
add_filter( 'attachment_fields_to_save', 'emn_dashboard_save_attachment_fields', 10, 2 );
