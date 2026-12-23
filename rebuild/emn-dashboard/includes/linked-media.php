<?php
/**
 * Linked media: videos embedded by link (YouTube / Vimeo) instead of
 * uploaded files. Stored as emn_linked_media posts so they can join
 * the same albums and Gallery as uploaded attachments.
 *
 * Data model (post meta on emn_linked_media):
 *   _emn_embed_url     Original/canonical watch URL pasted by the admin.
 *   _emn_provider      youtube|vimeo
 *   _emn_video_id      Provider video ID.
 *   _emn_video_hash    Vimeo unlisted-video hash, when present.
 *   _emn_thumbnail_url Provider thumbnail URL.
 *   _emn_in_gallery    '1' when shown in the Gallery, else '0'.
 *   _emn_description   Admin description (used as accessible text).
 * Albums use the shared emn_album taxonomy.
 *
 * @package EMN_Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parse and validate a video URL against the provider whitelist.
 *
 * Supported: YouTube (watch, youtu.be, shorts, live, embed, nocookie)
 * and Vimeo (vimeo.com, player.vimeo.com, unlisted hash links).
 * Anything else is rejected — Facebook/Instagram embeds require app
 * tokens and are intentionally not supported.
 *
 * @param string $url Raw URL from the admin.
 * @return array|WP_Error {provider, video_id, video_hash, canonical_url}
 */
function emn_dashboard_parse_video_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return new WP_Error( 'emn_video_empty', __( 'Paste a YouTube or Vimeo video link first.', 'emn-dashboard' ) );
	}
	if ( ! preg_match( '#^https?://#i', $url ) ) {
		$url = 'https://' . ltrim( $url, '/' );
	}
	$url   = esc_url_raw( $url );
	$parts = wp_parse_url( $url );
	$host  = isset( $parts['host'] ) ? strtolower( $parts['host'] ) : '';
	$path  = isset( $parts['path'] ) ? $parts['path'] : '';
	parse_str( isset( $parts['query'] ) ? $parts['query'] : '', $query );

	$youtube_hosts = array( 'youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com' );
	$youtu_be      = array( 'youtu.be', 'www.youtu.be' );
	$vimeo_hosts   = array( 'vimeo.com', 'www.vimeo.com', 'player.vimeo.com' );

	if ( in_array( $host, $youtu_be, true ) ) {
		$id = trim( $path, '/' );
		$id = explode( '/', $id )[0];
		if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $id ) ) {
			return array(
				'provider'      => 'youtube',
				'video_id'      => $id,
				'video_hash'    => '',
				'canonical_url' => 'https://www.youtube.com/watch?v=' . $id,
			);
		}
		return new WP_Error( 'emn_video_invalid', __( 'That YouTube link does not contain a valid video ID. Copy the full link from the video page and try again.', 'emn-dashboard' ) );
	}

	if ( in_array( $host, $youtube_hosts, true ) ) {
		$id = '';
		if ( isset( $query['v'] ) ) {
			$id = sanitize_text_field( $query['v'] );
		} elseif ( preg_match( '#/(?:shorts|live|embed|v)/([A-Za-z0-9_-]{11})#', $path, $m ) ) {
			$id = $m[1];
		}
		if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $id ) ) {
			return array(
				'provider'      => 'youtube',
				'video_id'      => $id,
				'video_hash'    => '',
				'canonical_url' => 'https://www.youtube.com/watch?v=' . $id,
			);
		}
		return new WP_Error( 'emn_video_invalid', __( 'That YouTube link does not contain a valid video ID. Copy the full link from the video page and try again.', 'emn-dashboard' ) );
	}

	if ( in_array( $host, $vimeo_hosts, true ) ) {
		$id   = '';
		$hash = isset( $query['h'] ) ? sanitize_text_field( $query['h'] ) : '';
		if ( preg_match( '#/video/(\d+)#', $path, $m ) ) {
			$id = $m[1];
		} elseif ( preg_match( '#/(\d+)(?:/([A-Za-z0-9]+))?/?$#', $path, $m ) ) {
			$id = $m[1];
			if ( '' === $hash && ! empty( $m[2] ) ) {
				$hash = $m[2];
			}
		}
		if ( '' !== $id ) {
			$canonical = 'https://vimeo.com/' . $id . ( $hash ? '/' . $hash : '' );
			return array(
				'provider'      => 'vimeo',
				'video_id'      => $id,
				'video_hash'    => $hash,
				'canonical_url' => $canonical,
			);
		}
		return new WP_Error( 'emn_video_invalid', __( 'That Vimeo link does not contain a valid video ID. Copy the full link from the video page and try again.', 'emn-dashboard' ) );
	}

	return new WP_Error( 'emn_video_provider', __( 'That link is not a YouTube or Vimeo video. Paste a YouTube or Vimeo link — for example https://www.youtube.com/watch?v=VIDEOID or https://vimeo.com/123456789. Facebook and Instagram videos cannot be embedded this way: upload the video file instead, or share it on YouTube or Vimeo first and paste that link.', 'emn-dashboard' ) );
}

/**
 * Provider display label.
 *
 * @param string $provider youtube|vimeo.
 * @return string
 */
function emn_dashboard_video_provider_label( $provider ) {
	return 'vimeo' === $provider ? __( 'Vimeo', 'emn-dashboard' ) : __( 'YouTube', 'emn-dashboard' );
}

/**
 * Deterministic YouTube thumbnail; Vimeo thumbnails come from oEmbed.
 *
 * @param string $provider youtube|vimeo.
 * @param string $video_id Provider video ID.
 * @return string
 */
function emn_dashboard_video_thumbnail_url( $provider, $video_id ) {
	if ( 'youtube' === $provider && $video_id ) {
		return 'https://i.ytimg.com/vi/' . $video_id . '/hqdefault.jpg';
	}
	return '';
}

/**
 * Privacy-friendly embed URL (loaded by the theme only after a click).
 *
 * @param string $provider   youtube|vimeo.
 * @param string $video_id   Provider video ID.
 * @param string $video_hash Vimeo unlisted hash, when present.
 * @return string
 */
function emn_linked_media_embed_url( $provider, $video_id, $video_hash = '' ) {
	if ( 'vimeo' === $provider ) {
		$url = 'https://player.vimeo.com/video/' . rawurlencode( $video_id ) . '?autoplay=1&dnt=1';
		if ( $video_hash ) {
			$url .= '&h=' . rawurlencode( $video_hash );
		}
		return $url;
	}
	return 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $video_id ) . '?autoplay=1&rel=0';
}

/**
 * Fetch title/thumbnail for a validated video via the provider oEmbed
 * endpoint (server-side). Falls back gracefully when the provider is
 * unreachable: YouTube thumbnails are deterministic either way.
 *
 * @param array $parsed Result of emn_dashboard_parse_video_url().
 * @return array {title, thumbnail_url, author, fetched} — fetched is
 *               true only when the provider oEmbed request succeeded.
 */
function emn_dashboard_fetch_video_details( $parsed ) {
	$details = array(
		'title'         => '',
		'thumbnail_url' => emn_dashboard_video_thumbnail_url( $parsed['provider'], $parsed['video_id'] ),
		'author'        => '',
		'fetched'       => false,
	);
	$endpoint = 'vimeo' === $parsed['provider']
		? 'https://vimeo.com/api/oembed.json?url=' . rawurlencode( $parsed['canonical_url'] )
		: 'https://www.youtube.com/oembed?url=' . rawurlencode( $parsed['canonical_url'] ) . '&format=json';
	$response = wp_remote_get( $endpoint, array( 'timeout' => 8 ) );
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return $details;
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) ) {
		return $details;
	}
	$details['fetched'] = true;
	if ( ! empty( $data['title'] ) ) {
		$details['title'] = sanitize_text_field( $data['title'] );
	}
	if ( ! empty( $data['thumbnail_url'] ) ) {
		$details['thumbnail_url'] = esc_url_raw( $data['thumbnail_url'] );
	}
	if ( ! empty( $data['author_name'] ) ) {
		$details['author'] = sanitize_text_field( $data['author_name'] );
	}
	return $details;
}

/**
 * WP_Query args for linked media (theme/plugin contract).
 *
 * @param string $album        Album slug or empty for all.
 * @param int    $count        Max items; -1 for all.
 * @param bool   $gallery_only Only items flagged for the Gallery.
 * @return array
 */
function emn_linked_media_query_args( $album = '', $count = 120, $gallery_only = true ) {
	$args = array(
		'post_type'      => 'emn_linked_media',
		'post_status'    => 'publish',
		'posts_per_page' => $count,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $gallery_only ) {
		$args['meta_query'] = array(
			array(
				'key'   => '_emn_in_gallery',
				'value' => '1',
			),
		);
	}
	if ( $album ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'emn_album',
				'field'    => 'slug',
				'terms'    => $album,
			),
		);
	}
	return $args;
}

/**
 * Normalize one linked-media post to the shape the theme gallery uses.
 *
 * @param WP_Post $post Linked media post.
 * @return array
 */
function emn_linked_media_normalize( $post ) {
	$provider = (string) get_post_meta( $post->ID, '_emn_provider', true );
	$video_id = (string) get_post_meta( $post->ID, '_emn_video_id', true );
	$hash     = (string) get_post_meta( $post->ID, '_emn_video_hash', true );
	$thumb    = (string) get_post_meta( $post->ID, '_emn_thumbnail_url', true );
	if ( '' === $thumb ) {
		$thumb = emn_dashboard_video_thumbnail_url( $provider, $video_id );
	}
	$description = (string) get_post_meta( $post->ID, '_emn_description', true );
	$title       = get_the_title( $post );
	$slugs       = wp_get_post_terms( $post->ID, 'emn_album', array( 'fields' => 'slugs' ) );
	$names       = wp_get_post_terms( $post->ID, 'emn_album', array( 'fields' => 'names' ) );
	return array(
		'id'             => (int) $post->ID,
		'source'         => 'linked',
		'kind'           => 'video',
		'provider'       => $provider,
		'provider_label' => emn_dashboard_video_provider_label( $provider ),
		'video_id'       => $video_id,
		'video_hash'     => $hash,
		'embed_url'      => (string) get_post_meta( $post->ID, '_emn_embed_url', true ),
		'embed_src'      => emn_linked_media_embed_url( $provider, $video_id, $hash ),
		'thumbnail_url'  => $thumb,
		'title'          => $title,
		'description'    => $description,
		'alt'            => $description ? $description : $title,
		'album_slugs'    => is_wp_error( $slugs ) ? array() : $slugs,
		'album_names'    => is_wp_error( $names ) ? array() : $names,
		'in_gallery'     => '1' === get_post_meta( $post->ID, '_emn_in_gallery', true ),
		'date'           => strtotime( $post->post_date_gmt . ' UTC' ),
		'date_mysql'     => $post->post_date,
	);
}

/**
 * Linked media items, normalized for the theme.
 *
 * @param string $album        Album slug or empty for all.
 * @param int    $count        Max items; -1 for all.
 * @param bool   $gallery_only Only items flagged for the Gallery.
 * @return array[]
 */
function emn_linked_media_items( $album = '', $count = 120, $gallery_only = true ) {
	$query = new WP_Query( emn_linked_media_query_args( $album, $count, $gallery_only ) );
	$items = array();
	foreach ( $query->posts as $post ) {
		$items[] = emn_linked_media_normalize( $post );
	}
	return $items;
}

/**
 * Shared AJAX guard: nonce + capability.
 */
function emn_dashboard_linked_media_guard() {
	check_ajax_referer( 'emn_dashboard_media', 'nonce' );
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_send_json_error( array( 'message' => __( 'You do not have permission to do this.', 'emn-dashboard' ) ), 403 );
	}
}

/**
 * AJAX: fetch title + thumbnail for a pasted link ("Fetch details").
 */
function emn_dashboard_ajax_fetch_linked_video() {
	emn_dashboard_linked_media_guard();
	$url = isset( $_POST['url'] ) ? esc_url_raw( wp_unslash( $_POST['url'] ) ) : '';
	// Whitelist parser first: an unsupported link returns the parser's
	// plain-English guidance verbatim. The generic fetch error is
	// reserved for a valid link whose oEmbed request itself fails
	// (reported via the fetched flag below).
	$parsed = emn_dashboard_parse_video_url( $url );
	if ( is_wp_error( $parsed ) ) {
		wp_send_json_error( array( 'message' => $parsed->get_error_message() ), 422 );
	}
	$details = emn_dashboard_fetch_video_details( $parsed );
	wp_send_json_success(
		array(
			'provider'       => $parsed['provider'],
			'provider_label' => emn_dashboard_video_provider_label( $parsed['provider'] ),
			'video_id'       => $parsed['video_id'],
			'canonical_url'  => $parsed['canonical_url'],
			'title'          => $details['title'],
			'thumbnail_url'  => $details['thumbnail_url'],
			'author'         => $details['author'],
			'fetched'        => ! empty( $details['fetched'] ),
		)
	);
}
add_action( 'wp_ajax_emn_fetch_linked_video', 'emn_dashboard_ajax_fetch_linked_video' );

/**
 * AJAX: create or update a linked video.
 */
function emn_dashboard_ajax_save_linked_video() {
	emn_dashboard_linked_media_guard();
	$id          = isset( $_POST['linked_id'] ) ? absint( $_POST['linked_id'] ) : 0;
	$url         = isset( $_POST['url'] ) ? esc_url_raw( wp_unslash( $_POST['url'] ) ) : '';
	$title       = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
	$album       = isset( $_POST['album'] ) ? sanitize_title( wp_unslash( $_POST['album'] ) ) : '';
	$description = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';
	$gallery     = isset( $_POST['in_gallery'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['in_gallery'] ) );

	// Whitelist parser first: surface its rejection message verbatim
	// instead of a generic save error.
	$parsed = emn_dashboard_parse_video_url( $url );
	if ( is_wp_error( $parsed ) ) {
		wp_send_json_error( array( 'message' => $parsed->get_error_message() ), 422 );
	}
	if ( $id && ( 'emn_linked_media' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) ) {
		wp_send_json_error( array( 'message' => __( 'That video could not be edited.', 'emn-dashboard' ) ), 403 );
	}

	// Prevent the same video being added twice.
	$dupes = get_posts(
		array(
			'post_type'      => 'emn_linked_media',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'exclude'        => $id ? array( $id ) : array(),
			'meta_query'     => array(
				array( 'key' => '_emn_provider', 'value' => $parsed['provider'] ),
				array( 'key' => '_emn_video_id', 'value' => $parsed['video_id'] ),
			),
		)
	);
	if ( $dupes ) {
		wp_send_json_error( array( 'message' => __( 'This video is already in your library. Edit the existing entry instead of adding it again.', 'emn-dashboard' ) ), 409 );
	}

	$details = emn_dashboard_fetch_video_details( $parsed );
	if ( '' === $title ) {
		$title = $details['title'] ? $details['title'] : sprintf( __( '%s video', 'emn-dashboard' ), emn_dashboard_video_provider_label( $parsed['provider'] ) );
	}
	if ( $gallery && '' === $description && '' === $details['title'] ) {
		// Title exists either way; description stays optional for linked
		// videos because the provider title provides accessible text.
		$description = $title;
	}

	$postarr = array(
		'post_type'   => 'emn_linked_media',
		'post_status' => 'publish',
		'post_title'  => $title,
	);
	if ( $id ) {
		$postarr['ID'] = $id;
		$saved         = wp_update_post( $postarr, true );
	} else {
		$saved = wp_insert_post( $postarr, true );
	}
	if ( is_wp_error( $saved ) ) {
		wp_send_json_error( array( 'message' => __( 'The video could not be saved. Please try again.', 'emn-dashboard' ) ), 500 );
	}
	$saved = (int) $saved;

	update_post_meta( $saved, '_emn_embed_url', $parsed['canonical_url'] );
	update_post_meta( $saved, '_emn_provider', $parsed['provider'] );
	update_post_meta( $saved, '_emn_video_id', $parsed['video_id'] );
	update_post_meta( $saved, '_emn_video_hash', $parsed['video_hash'] );
	update_post_meta( $saved, '_emn_thumbnail_url', $details['thumbnail_url'] );
	update_post_meta( $saved, '_emn_description', $description );
	update_post_meta( $saved, '_emn_in_gallery', $gallery ? '1' : '0' );
	wp_set_object_terms( $saved, $album ? $album : array(), 'emn_album', false );

	wp_send_json_success(
		array(
			'message' => $gallery
				? __( 'Video added. It is now in the Gallery.', 'emn-dashboard' )
				: __( 'Video saved. Tick “Add to Gallery” when you are ready to publish it.', 'emn-dashboard' ),
			'id'      => $saved,
			'item'    => emn_linked_media_normalize( get_post( $saved ) ),
		)
	);
}
add_action( 'wp_ajax_emn_save_linked_video', 'emn_dashboard_ajax_save_linked_video' );

/**
 * AJAX: toggle a linked video in/out of the Gallery from the list.
 */
function emn_dashboard_ajax_toggle_linked_video() {
	emn_dashboard_linked_media_guard();
	$id = isset( $_POST['linked_id'] ) ? absint( $_POST['linked_id'] ) : 0;
	if ( ! $id || 'emn_linked_media' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		wp_send_json_error( array( 'message' => __( 'That video could not be edited.', 'emn-dashboard' ) ), 403 );
	}
	$gallery = isset( $_POST['in_gallery'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['in_gallery'] ) );
	update_post_meta( $id, '_emn_in_gallery', $gallery ? '1' : '0' );
	wp_send_json_success( array( 'message' => $gallery ? __( 'Added to the Gallery.', 'emn-dashboard' ) : __( 'Removed from the Gallery.', 'emn-dashboard' ) ) );
}
add_action( 'wp_ajax_emn_toggle_linked_video', 'emn_dashboard_ajax_toggle_linked_video' );

/**
 * AJAX: delete a linked video (the provider video itself is untouched).
 */
function emn_dashboard_ajax_delete_linked_video() {
	emn_dashboard_linked_media_guard();
	$id = isset( $_POST['linked_id'] ) ? absint( $_POST['linked_id'] ) : 0;
	if ( ! $id || 'emn_linked_media' !== get_post_type( $id ) || ! current_user_can( 'delete_post', $id ) ) {
		wp_send_json_error( array( 'message' => __( 'That video could not be deleted.', 'emn-dashboard' ) ), 403 );
	}
	$deleted = wp_delete_post( $id, true );
	if ( ! $deleted ) {
		wp_send_json_error( array( 'message' => __( 'The video could not be deleted. Please try again.', 'emn-dashboard' ) ), 500 );
	}
	wp_send_json_success( array( 'message' => __( 'Video removed from the website. The original on YouTube/Vimeo is untouched.', 'emn-dashboard' ) ) );
}
add_action( 'wp_ajax_emn_delete_linked_video', 'emn_dashboard_ajax_delete_linked_video' );
