<?php
/**
 * EMN theme functions.
 *
 * @package EMN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EMN_THEME_VERSION', '1.0.7' );

/**
 * Theme setup.
 */
function emn_setup() {
	load_theme_textdomain( 'emn', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 104, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'emn' ),
			'footer'  => __( 'Footer Menu', 'emn' ),
		)
	);
	add_image_size( 'emn-card', 800, 450, true );
	add_image_size( 'emn-gallery', 800, 600, true );
	add_image_size( 'emn-hero', 900, 1100, false );
}
add_action( 'after_setup_theme', 'emn_setup' );

/**
 * Enqueue front-end assets. Fonts are the only external request.
 */
function emn_assets() {
	wp_enqueue_style( 'emn-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'emn-style', get_stylesheet_uri(), array( 'emn-fonts' ), EMN_THEME_VERSION );
	wp_enqueue_script( 'emn-main', get_template_directory_uri() . '/assets/js/main.js', array(), EMN_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'emn_assets' );

/**
 * Settings accessor. Values come from the EMN Dashboard plugin when active;
 * sensible ministry defaults otherwise so the theme never breaks standalone.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function emn_setting( $key, $default = '' ) {
	if ( function_exists( 'emn_dashboard_get_setting' ) ) {
		$value = emn_dashboard_get_setting( $key, null );
		if ( null !== $value && '' !== $value ) {
			return $value;
		}
	}
	$defaults = array(
		'contact_email'   => 'info@evangelismmobilizationnetwork.org',
		'contact_phone'   => '+1 (416) 605-9959',
		'contact_address' => 'North York, Toronto, ON, Canada',
		'service_time'    => 'Sundays at 10:00 AM',
		'service_venue'   => 'North York, Toronto',
		'facebook_url'    => 'https://www.facebook.com/profile.php?id=61573185400857',
		'hero_photo_id'   => 0,
		'hero_name'       => 'Paul Oha',
		'hero_role'       => 'Visionary, EMN',
	);
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : $default;
}

/**
 * Donation URL: the Donate page if it exists, else the homepage partner band.
 */
function emn_donate_url() {
	return emn_page_url( 'donate' );
}

/**
 * Page URL by slug with a safe fallback.
 *
 * @param string $slug Page slug.
 * @return string
 */
function emn_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Reading time in minutes.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function emn_reading_time( $post_id ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Upcoming events query (past events auto-archived by date comparison).
 *
 * @param int $count Number of events.
 * @return WP_Query
 */
function emn_upcoming_events( $count = 3 ) {
	return new WP_Query(
		array(
			'post_type'      => 'emn_event',
			'posts_per_page' => $count,
			'meta_key'       => '_emn_event_start',
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array(
				array(
					'key'     => '_emn_event_start',
					'value'   => current_time( 'mysql' ),
					'compare' => '>=',
					'type'    => 'DATETIME',
				),
			),
		)
	);
}

/**
 * Event date label.
 *
 * @param int $post_id Event ID.
 * @return string
 */
function emn_event_date_label( $post_id ) {
	$start = get_post_meta( $post_id, '_emn_event_start', true );
	if ( ! $start ) {
		return '';
	}
	$ts = strtotime( $start );
	return $ts ? date_i18n( 'l, F j, Y · g:i A', $ts ) : '';
}

/**
 * Raw gallery attachments (WP_Post objects), optionally by album.
 * Internal helper — templates use the normalized emn_gallery_items().
 *
 * @param string $album Album slug or empty for all.
 * @param int    $count Max items.
 * @return WP_Post[]
 */
function emn_gallery_attachment_posts( $album = '', $count = 60 ) {
	$args = array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => $count,
		'meta_query'     => array(
			array(
				'key'   => '_emn_in_gallery',
				'value' => '1',
			),
		),
	);
	if ( $album ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'emn_album',
				'field'    => 'slug',
				'terms'    => $album,
			),
		);
	}
	$query = new WP_Query( $args );
	return $query->posts;
}

/**
 * Normalize an attachment to the shared gallery-item shape.
 *
 * @param WP_Post $post Attachment post.
 * @return array
 */
function emn_gallery_normalize_attachment( $post ) {
	$mime    = (string) get_post_mime_type( $post );
	$kind    = 'file';
	if ( 0 === strpos( $mime, 'image' ) ) {
		$kind = 'image';
	} elseif ( 0 === strpos( $mime, 'video' ) ) {
		$kind = 'video';
	} elseif ( 0 === strpos( $mime, 'audio' ) ) {
		$kind = 'audio';
	}
	$slugs = wp_get_post_terms( $post->ID, 'emn_album', array( 'fields' => 'slugs' ) );
	$names = wp_get_post_terms( $post->ID, 'emn_album', array( 'fields' => 'names' ) );
	return array(
		'id'             => (int) $post->ID,
		'attachment_id'  => (int) $post->ID,
		'source'         => 'attachment',
		'kind'           => $kind,
		'mime'           => $mime,
		'title'          => emn_attachment_caption( $post->ID ),
		'caption'        => emn_attachment_caption( $post->ID ),
		'alt'            => emn_attachment_alt( $post->ID ),
		'album_slugs'    => is_wp_error( $slugs ) ? array() : $slugs,
		'album_names'    => is_wp_error( $names ) ? array() : $names,
		'full_url'       => (string) wp_get_attachment_url( $post->ID ),
		'thumbnail_url'  => '',
		'provider'       => '',
		'provider_label' => '',
		'video_id'       => '',
		'video_hash'     => '',
		'embed_src'      => '',
		'date'           => strtotime( $post->post_date_gmt . ' UTC' ),
	);
}

/**
 * Caption for a linked video: its (curated or provider) title,
 * trimmed; description next; never a filename-like string.
 *
 * @param array $item Normalized linked item from the plugin.
 * @return string
 */
function emn_linked_caption( $item ) {
	$title = emn_clean_caption_title( isset( $item['title'] ) ? $item['title'] : '' );
	if ( $title && ! emn_caption_is_filename_like( $title ) ) {
		return emn_trim_caption_text( $title, 90 );
	}
	$description = trim( (string) ( isset( $item['description'] ) ? $item['description'] : '' ) );
	if ( $description && ! emn_caption_is_filename_like( $description ) ) {
		return emn_trim_caption_text( $description, 90 );
	}
	$label = isset( $item['provider_label'] ) && $item['provider_label'] ? $item['provider_label'] : __( 'Video', 'emn' );
	return sprintf( __( '%s video', 'emn' ), $label );
}

/**
 * Normalize a plugin linked-media item to the shared gallery shape.
 *
 * @param array $item Item from emn_linked_media_items().
 * @return array
 */
function emn_gallery_normalize_linked( $item ) {
	$caption = emn_linked_caption( $item );
	$alt     = trim( (string) ( isset( $item['alt'] ) ? $item['alt'] : '' ) );
	if ( '' === $alt || emn_caption_is_filename_like( $alt ) ) {
		$alt = $caption;
	}
	return array(
		'id'             => (int) $item['id'],
		'attachment_id'  => 0,
		'source'         => 'linked',
		'kind'           => 'video',
		'mime'           => 'video/linked',
		'title'          => $caption,
		'caption'        => $caption,
		'alt'            => $alt,
		'album_slugs'    => isset( $item['album_slugs'] ) ? $item['album_slugs'] : array(),
		'album_names'    => isset( $item['album_names'] ) ? $item['album_names'] : array(),
		'full_url'       => isset( $item['embed_url'] ) ? (string) $item['embed_url'] : '',
		'thumbnail_url'  => isset( $item['thumbnail_url'] ) ? (string) $item['thumbnail_url'] : '',
		'provider'       => isset( $item['provider'] ) ? (string) $item['provider'] : '',
		'provider_label' => isset( $item['provider_label'] ) ? (string) $item['provider_label'] : '',
		'video_id'       => isset( $item['video_id'] ) ? (string) $item['video_id'] : '',
		'video_hash'     => isset( $item['video_hash'] ) ? (string) $item['video_hash'] : '',
		'embed_src'      => isset( $item['embed_src'] ) ? (string) $item['embed_src'] : '',
		'date'           => isset( $item['date'] ) ? (int) $item['date'] : 0,
	);
}

/**
 * Gallery items: flagged attachments + flagged linked videos
 * (YouTube/Vimeo, via the EMN Dashboard plugin when active),
 * merged and sorted newest first. Each item appears once.
 * Without the plugin, attachments alone are returned.
 *
 * @param string $album Album slug or empty for all.
 * @param int    $count Max items.
 * @return array[] Normalized gallery items.
 */
function emn_gallery_items( $album = '', $count = 60 ) {
	$items = array();
	foreach ( emn_gallery_attachment_posts( $album, $count ) as $post ) {
		$items[] = emn_gallery_normalize_attachment( $post );
	}
	if ( function_exists( 'emn_linked_media_items' ) ) {
		foreach ( emn_linked_media_items( $album, $count, true ) as $linked ) {
			$items[] = emn_gallery_normalize_linked( $linked );
		}
	}
	usort(
		$items,
		static function ( $a, $b ) {
			return $b['date'] <=> $a['date'];
		}
	);
	return array_slice( $items, 0, $count );
}

/**
 * IDs of every gallery item across both sources (for album counts).
 *
 * @return int[]
 */
function emn_gallery_all_ids() {
	$ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => '_emn_in_gallery',
					'value' => '1',
				),
			),
		)
	);
	$ids = $ids ? $ids : array();
	if ( function_exists( 'emn_linked_media_items' ) ) {
		foreach ( emn_linked_media_items( '', -1, true ) as $linked ) {
			$ids[] = (int) $linked['id'];
		}
	}
	return $ids;
}

/**
 * Albums that actually have gallery items, with counts.
 *
 * WordPress does not maintain term counts for attachments, so a
 * hide_empty term query silently drops albums whose items are all
 * attachments. Count from the flagged items instead — attachments
 * and linked videos alike: every album with at least one gallery
 * item is returned, with the number of gallery items in it.
 *
 * @return array<int, array{slug:string, name:string, count:int}> Sorted by album name.
 */
function emn_gallery_albums() {
	$ids = emn_gallery_all_ids();
	if ( ! $ids ) {
		return array();
	}
	// One row per item–album relationship, so counts are exact.
	$rows = wp_get_object_terms( $ids, 'emn_album', array( 'fields' => 'all_with_object_id' ) );
	if ( is_wp_error( $rows ) || ! $rows ) {
		return array();
	}
	$albums = array();
	foreach ( $rows as $row ) {
		$slug = $row->slug;
		if ( ! isset( $albums[ $slug ] ) ) {
			$albums[ $slug ] = array(
				'slug'  => $slug,
				'name'  => $row->name,
				'count' => 0,
			);
		}
		$albums[ $slug ]['count']++;
	}
	$albums = array_values( $albums );
	usort(
		$albums,
		static function ( $a, $b ) {
			return strcasecmp( $a['name'], $b['name'] );
		}
	);
	return $albums;
}

/**
 * Total number of gallery items (attachments + linked videos).
 *
 * @return int
 */
function emn_gallery_total() {
	return count( emn_gallery_all_ids() );
}

/**
 * Alt text for an attachment: its own alt text, else its title.
 * Never a generic description that could mismatch the actual item.
 *
 * @param int $attachment_id Attachment ID.
 * @return string
 */
function emn_attachment_alt( $attachment_id ) {
	$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	if ( $alt && ! emn_caption_is_filename_like( $alt ) ) {
		return $alt;
	}
	return emn_attachment_caption( $attachment_id );
}

/**
 * Whether a string looks like a raw camera/phone filename rather than
 * a human caption (e.g. WhatsApp_Image_2025-02-17..., IMG_2041,
 * record_20251201_093015). Such strings must never render as captions.
 *
 * @param string $text Candidate caption text.
 * @return bool
 */
function emn_caption_is_filename_like( $text ) {
	$text = trim( (string) $text );
	if ( '' === $text ) {
		return true;
	}
	if ( preg_match( '/^(img|vid|whatsapp|record_|dsc|pxl|mov_)/i', $text ) ) {
		return true;
	}
	if ( preg_match( '/\.(jpe?g|png|gif|webp|mp4|mov|mp3|m4a|wav|ogg)$/i', $text ) ) {
		return true;
	}
	// Date/time stamps embedded with separators: 2025-02-17, 20251201_093015, 14.14.06.
	if ( preg_match( '/\d{4}[-_]\d{2}[-_]\d{2}/', $text ) || preg_match( '/\d{8}[_-]\d{4,}/', $text ) || preg_match( '/\d{2}\.\d{2}\.\d{2}/', $text ) ) {
		return true;
	}
	// Underscore-joined tokens carrying long digit runs (camera naming).
	if ( false !== strpos( $text, '_' ) && preg_match( '/_\d{3,}/', $text ) ) {
		return true;
	}
	return false;
}

/**
 * Clean an attachment title for caption use: drop any file extension,
 * turn separators into spaces, collapse whitespace. Returns empty
 * when nothing human-readable remains.
 *
 * @param string $title Raw attachment title.
 * @return string
 */
function emn_clean_caption_title( $title ) {
	$title = trim( (string) $title );
	$title = preg_replace( '/\.(jpe?g|png|gif|webp|mp4|mov|mp3|m4a|wav|ogg)$/i', '', $title );
	$title = str_replace( array( '_', '-' ), ' ', $title );
	$title = preg_replace( '/\s+/', ' ', $title );
	$title = trim( $title );
	// A cleaned title that is mostly digits/timestamps is still a filename.
	if ( '' === $title || preg_match( '/^[\d\s.:]+$/', $title ) ) {
		return '';
	}
	return $title;
}

/**
 * Trim a caption candidate to about $max characters at a word
 * boundary, adding an ellipsis when shortened.
 *
 * @param string $text Text to trim.
 * @param int    $max  Maximum length in characters.
 * @return string
 */
function emn_trim_caption_text( $text, $max = 90 ) {
	$text = trim( (string) $text );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $max );
	$space = mb_strrpos( $cut, ' ' );
	if ( false !== $space && $space > 0 ) {
		$cut = mb_substr( $cut, 0, $space );
	}
	return rtrim( $cut, " \t\n\r\0\x0B.,;:" ) . '…';
}

/**
 * Display caption for a gallery attachment.
 *
 * Priority: attachment caption → descriptive title → alt text
 * (trimmed to ~90 characters). Titles are curated on the site, so
 * captions read as short titles rather than full alt sentences.
 * A filename-like value is never rendered; when only filename-like
 * values exist, fall back to album + kind (e.g. "Outreach photo",
 * "Sermon audio").
 *
 * @param int $attachment_id Attachment ID.
 * @return string
 */
function emn_attachment_caption( $attachment_id ) {
	$post = get_post( $attachment_id );
	if ( $post ) {
		$caption = trim( (string) $post->post_excerpt );
		if ( $caption && ! emn_caption_is_filename_like( $caption ) ) {
			return $caption;
		}
		$title = emn_clean_caption_title( $post->post_title );
		if ( $title && ! emn_caption_is_filename_like( $title ) && ! emn_caption_is_filename_like( $post->post_title ) ) {
			return $title;
		}
	}
	$alt = trim( (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) );
	if ( $alt && ! emn_caption_is_filename_like( $alt ) ) {
		return emn_trim_caption_text( $alt, 90 );
	}
	// Fallback: album name + media kind.
	$album = '';
	$terms = wp_get_post_terms( $attachment_id, 'emn_album', array( 'fields' => 'names' ) );
	if ( ! is_wp_error( $terms ) && $terms ) {
		$album = (string) $terms[0];
	}
	$mime = (string) get_post_mime_type( $attachment_id );
	if ( 0 === strpos( $mime, 'audio' ) ) {
		$kind = __( 'audio', 'emn' );
	} elseif ( 0 === strpos( $mime, 'video' ) ) {
		$kind = __( 'video', 'emn' );
	} elseif ( 0 === strpos( $mime, 'image' ) ) {
		$kind = __( 'photo', 'emn' );
	} else {
		$kind = __( 'media', 'emn' );
	}
	if ( $album ) {
		$singular = array(
			'Sermons'  => 'Sermon',
			'Tracts'   => 'Tract',
			'Services' => 'Service',
		);
		$base = isset( $singular[ $album ] ) ? $singular[ $album ] : $album;
		return sprintf( '%s %s', $base, $kind );
	}
	return sprintf( __( 'Ministry %s', 'emn' ), $kind );
}

/**
 * Media duration label from attachment metadata, when available.
 *
 * @param int $attachment_id Attachment ID.
 * @return string e.g. "24:10", or empty when unknown.
 */
function emn_media_duration_label( $attachment_id ) {
	$meta = wp_get_attachment_metadata( $attachment_id );
	if ( ! empty( $meta['length_formatted'] ) ) {
		return (string) $meta['length_formatted'];
	}
	if ( ! empty( $meta['length'] ) ) {
		$seconds = (int) $meta['length'];
		return sprintf( '%d:%02d', intdiv( $seconds, 60 ), $seconds % 60 );
	}
	return '';
}

/**
 * Designed artwork for audio/video tiles: navy/gold panel with a play
 * affordance, media kind, duration and title. Replaces blank or
 * grey placeholder tiles. Decorative — the wrapping link/button
 * carries the accessible name.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $title         Item title.
 * @return string HTML.
 */
function emn_media_artwork_html( $attachment_id, $title ) {
	$mime     = (string) get_post_mime_type( $attachment_id );
	$kind     = ( 0 === strpos( $mime, 'video' ) ) ? __( 'Video', 'emn' ) : __( 'Sermon audio', 'emn' );
	$duration = emn_media_duration_label( $attachment_id );
	ob_start();
	?>
	<span class="media-art" aria-hidden="true">
		<span class="media-art-icon"><svg viewBox="0 0 64 64" width="54" height="54" focusable="false"><circle cx="32" cy="32" r="30" fill="#C9A227"/><path d="M26 20 L46 32 L26 44 Z" fill="#0F2A43"/></svg></span>
		<span class="media-art-kind"><?php echo esc_html( $kind ); ?><?php echo $duration ? ' · ' . esc_html( $duration ) : ''; ?></span>
		<span class="media-art-title"><?php echo esc_html( $title ); ?></span>
	</span>
	<?php
	return (string) ob_get_clean();
}

/**
 * Homepage gallery teaser items: image attachments first, so tiles
 * show real photos; linked videos and other media fill remaining
 * slots (linked tiles render their provider thumbnail artwork).
 *
 * @param int $count Number of teaser tiles.
 * @return array[] Normalized gallery items.
 */
function emn_gallery_teaser_items( $count = 6 ) {
	$items = emn_gallery_items( '', max( $count * 4, 24 ) );
	if ( ! $items ) {
		return array();
	}
	$images = array();
	$others = array();
	foreach ( $items as $item ) {
		if ( 'image' === $item['kind'] ) {
			$images[] = $item;
		} else {
			$others[] = $item;
		}
	}
	return array_slice( array_merge( $images, $others ), 0, $count );
}

/**
 * Tile artwork for a linked (YouTube/Vimeo) video: provider
 * thumbnail (lazy-loaded) with a play badge and provider label.
 * Falls back to the designed navy/gold panel when no thumbnail
 * is available. Decorative badge/label are aria-hidden; the
 * wrapping button/link carries the accessible name, and the
 * thumbnail keeps its descriptive alt text.
 *
 * @param array $item Normalized gallery item (source = linked).
 * @return string HTML.
 */
function emn_linked_video_artwork_html( $item ) {
	$label = $item['provider_label'] ? $item['provider_label'] : __( 'Video', 'emn' );
	ob_start();
	if ( $item['thumbnail_url'] ) :
		?>
		<span class="linked-video-art">
			<img src="<?php echo esc_url( $item['thumbnail_url'] ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>" loading="lazy">
			<span class="linked-video-play" aria-hidden="true"><svg viewBox="0 0 64 64" width="54" height="54" focusable="false"><circle cx="32" cy="32" r="30" fill="#C9A227"/><path d="M26 20 L46 32 L26 44 Z" fill="#0F2A43"/></svg></span>
			<span class="linked-video-provider" aria-hidden="true"><?php echo esc_html( $label ); ?></span>
		</span>
		<?php
	else :
		?>
		<span class="media-art" aria-hidden="true">
			<span class="media-art-icon"><svg viewBox="0 0 64 64" width="54" height="54" focusable="false"><circle cx="32" cy="32" r="30" fill="#C9A227"/><path d="M26 20 L46 32 L26 44 Z" fill="#0F2A43"/></svg></span>
			<span class="media-art-kind"><?php echo esc_html( $label ); ?></span>
			<span class="media-art-title"><?php echo esc_html( $item['caption'] ); ?></span>
		</span>
		<?php
	endif;
	return (string) ob_get_clean();
}

/**
 * Render a form via the dashboard plugin when available.
 *
 * @param string $type Form type: visit|contact|volunteer|newsletter.
 */
function emn_render_form( $type ) {
	if ( function_exists( 'emn_dashboard_render_form' ) ) {
		emn_dashboard_render_form( $type );
		return;
	}
	// Standalone fallback: mailto-free notice (never a dead form).
	printf(
		'<p class="form-note">%s <a href="mailto:%s">%s</a></p>',
		esc_html__( 'Please email us at', 'emn' ),
		esc_attr( emn_setting( 'contact_email' ) ),
		esc_html( emn_setting( 'contact_email' ) )
	);
}

/**
 * Open Graph + schema output.
 */
function emn_head_meta() {
	$description = is_singular() ? wp_strip_all_tags( get_the_excerpt() ) : get_bloginfo( 'description' );
	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_trim_words( $description, 30 ) ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( wp_trim_words( $description, 30 ) ) );
	}
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) ) );
	if ( is_singular() && has_post_thumbnail() ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( get_the_post_thumbnail_url( null, 'large' ) ) );
	}
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Church',
		'name'     => 'Evangelism Mobilization Network',
		'url'      => home_url( '/' ),
		'email'    => emn_setting( 'contact_email' ),
		'telephone' => emn_setting( 'contact_phone' ),
		'address'  => array(
			'@type'          => 'PostalAddress',
			'addressLocality' => 'North York',
			'addressRegion'  => 'ON',
			'addressCountry' => 'CA',
		),
	);
	if ( is_singular( 'emn_event' ) ) {
		$start = get_post_meta( get_the_ID(), '_emn_event_start', true );
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Event',
			'name'        => get_the_title(),
			'startDate'   => $start ? gmdate( 'c', strtotime( $start ) ) : '',
			'location'    => array( '@type' => 'Place', 'name' => (string) get_post_meta( get_the_ID(), '_emn_event_venue', true ) ),
			'organizer'   => array( '@type' => 'Organization', 'name' => 'Evangelism Mobilization Network', 'url' => home_url( '/' ) ),
			'description' => wp_strip_all_tags( get_the_excerpt() ),
		);
	}
	printf( '<script type="application/ld+json">%s</script>' . "\n", wp_json_encode( $schema ) );
}
add_action( 'wp_head', 'emn_head_meta', 5 );

/**
 * Plain-text title: strip any markup a title source may carry
 * (archive titles can include <span> wrappers) before escaping.
 *
 * @param string $title Raw title.
 * @return string
 */
function emn_plain_title( $title ) {
	return trim( wp_strip_all_tags( (string) $title ) );
}

/**
 * Blog label: the posts page title when one is set, else "Blog".
 *
 * @return string
 */
function emn_blog_label() {
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page ) {
		$label = emn_plain_title( get_the_title( $posts_page ) );
		if ( '' !== $label ) {
			return $label;
		}
	}
	return __( 'Blog', 'emn' );
}

/**
 * Archive label as plain text, without markup or "Category:"-style prefixes.
 *
 * @return string
 */
function emn_archive_label() {
	if ( is_post_type_archive( 'emn_event' ) ) {
		return __( 'Events', 'emn' );
	}
	if ( is_category() ) {
		return emn_plain_title( single_cat_title( '', false ) );
	}
	if ( is_tag() ) {
		return emn_plain_title( single_tag_title( '', false ) );
	}
	if ( is_tax() ) {
		return emn_plain_title( single_term_title( '', false ) );
	}
	if ( is_author() ) {
		$author = get_queried_object();
		return $author ? emn_plain_title( $author->display_name ) : __( 'Author', 'emn' );
	}
	if ( is_day() ) {
		return get_the_date( 'F j, Y' );
	}
	if ( is_month() ) {
		return get_the_date( 'F Y' );
	}
	if ( is_year() ) {
		return get_the_date( 'Y' );
	}
	if ( is_post_type_archive() ) {
		return emn_plain_title( post_type_archive_title( '', false ) );
	}
	return emn_plain_title( get_the_archive_title() );
}

/**
 * Breadcrumbs (single H1 pages keep clean hierarchy).
 * Trails: Home / Events, Home / Blog, Home / Blog / Post title,
 * Home / Events / Event title, Home / Page title.
 */
function emn_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$crumbs = array(
		array(
			'label' => __( 'Home', 'emn' ),
			'url'   => home_url( '/' ),
		),
	);
	$current = '';
	if ( is_home() ) {
		$current = emn_blog_label();
	} elseif ( is_post_type_archive( 'emn_event' ) ) {
		$current = __( 'Events', 'emn' );
	} elseif ( is_singular( 'post' ) ) {
		$crumbs[] = array(
			'label' => emn_blog_label(),
			'url'   => emn_page_url( 'blog' ),
		);
		$current = emn_plain_title( get_the_title( get_queried_object_id() ) );
	} elseif ( is_singular( 'emn_event' ) ) {
		$archive  = get_post_type_archive_link( 'emn_event' );
		$crumbs[] = array(
			'label' => __( 'Events', 'emn' ),
			'url'   => $archive ? $archive : emn_page_url( 'events' ),
		);
		$current = emn_plain_title( get_the_title( get_queried_object_id() ) );
	} elseif ( is_singular() ) {
		$post_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$crumbs[] = array(
				'label' => emn_plain_title( get_the_title( $ancestor_id ) ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$current = emn_plain_title( get_the_title( $post_id ) );
	} elseif ( is_search() ) {
		$current = __( 'Search Results', 'emn' );
	} elseif ( is_404() ) {
		$current = __( 'Page Not Found', 'emn' );
	} elseif ( is_archive() ) {
		if ( is_category() || is_tag() || is_author() || is_date() ) {
			$crumbs[] = array(
				'label' => emn_blog_label(),
				'url'   => emn_page_url( 'blog' ),
			);
		}
		$current = emn_archive_label();
	}
	if ( '' === $current ) {
		$current = emn_plain_title( get_the_title( get_queried_object_id() ) );
	}
	if ( '' === $current ) {
		return;
	}
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'emn' ) . '"><ol>';
	foreach ( $crumbs as $crumb ) {
		echo '<li><a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['label'] ) . '</a></li>';
	}
	echo '<li><span aria-current="page">' . esc_html( $current ) . '</span></li>';
	echo '</ol></nav>';
}

/**
 * Excerpt length.
 */
add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/**
 * Editor styles file placeholder is generated at build time (assets/css/editor.css).
 */
