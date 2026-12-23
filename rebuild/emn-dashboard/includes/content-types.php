<?php
/**
 * Content types: emn_event, emn_message, emn_album taxonomy.
 *
 * @package EMN_Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function emn_dashboard_register_content_types() {
	register_post_type(
		'emn_event',
		array(
			'labels'        => array(
				'name'          => __( 'Events', 'emn-dashboard' ),
				'singular_name' => __( 'Event', 'emn-dashboard' ),
				'add_new_item'  => __( 'Add Event', 'emn-dashboard' ),
				'edit_item'     => __( 'Edit Event', 'emn-dashboard' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'events' ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'menu_icon'     => 'dashicons-calendar-alt',
			'show_in_rest'  => true,
			'capability_type' => 'post',
		)
	);
	register_post_type(
		'emn_message',
		array(
			'labels'        => array(
				'name'          => __( 'Messages', 'emn-dashboard' ),
				'singular_name' => __( 'Message', 'emn-dashboard' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => false,
			'supports'      => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'map_meta_cap'  => true,
		)
	);
	register_post_type(
		'emn_linked_media',
		array(
			'labels'              => array(
				'name'          => __( 'Linked Videos', 'emn-dashboard' ),
				'singular_name' => __( 'Linked Video', 'emn-dashboard' ),
				'add_new_item'  => __( 'Add Linked Video', 'emn-dashboard' ),
				'edit_item'     => __( 'Edit Linked Video', 'emn-dashboard' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => false,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'supports'            => array( 'title' ),
			'rewrite'             => false,
			'query_var'           => false,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		)
	);
	register_taxonomy(
		'emn_album',
		array( 'attachment', 'emn_linked_media' ),
		array(
			'labels'            => array(
				'name'          => __( 'Albums', 'emn-dashboard' ),
				'singular_name' => __( 'Album', 'emn-dashboard' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => false,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'emn_dashboard_register_content_types' );

/**
 * Seed default albums.
 */
function emn_dashboard_seed_albums() {
	foreach ( array( 'Outreach', 'Services', 'Youth', 'Tracts', 'Sermons' ) as $album ) {
		if ( ! term_exists( $album, 'emn_album' ) ) {
			wp_insert_term( $album, 'emn_album' );
		}
	}
}

/**
 * Event meta box (date/time, venue, RSVP).
 */
function emn_dashboard_event_metabox() {
	add_meta_box( 'emn_event_details', __( 'Event Details', 'emn-dashboard' ), 'emn_dashboard_event_metabox_html', 'emn_event', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'emn_dashboard_event_metabox' );

function emn_dashboard_event_metabox_html( $post ) {
	wp_nonce_field( 'emn_event_save', 'emn_event_nonce' );
	$start = get_post_meta( $post->ID, '_emn_event_start', true );
	$venue = get_post_meta( $post->ID, '_emn_event_venue', true );
	$rsvp  = get_post_meta( $post->ID, '_emn_event_rsvp', true );
	$dt    = $start ? gmdate( 'Y-m-d\TH:i', strtotime( $start ) ) : '';
	?>
	<p><label for="emn_event_start"><strong><?php esc_html_e( 'Date & time', 'emn-dashboard' ); ?></strong></label><br>
	<input type="datetime-local" id="emn_event_start" name="emn_event_start" value="<?php echo esc_attr( $dt ); ?>" style="width:100%"></p>
	<p><label for="emn_event_venue"><strong><?php esc_html_e( 'Venue', 'emn-dashboard' ); ?></strong></label><br>
	<input type="text" id="emn_event_venue" name="emn_event_venue" value="<?php echo esc_attr( $venue ); ?>" style="width:100%"></p>
	<p><label for="emn_event_rsvp"><strong><?php esc_html_e( 'RSVP / registration link', 'emn-dashboard' ); ?></strong></label><br>
	<input type="url" id="emn_event_rsvp" name="emn_event_rsvp" value="<?php echo esc_url( $rsvp ); ?>" style="width:100%"></p>
	<?php
}

function emn_dashboard_save_event_meta( $post_id ) {
	if ( ! isset( $_POST['emn_event_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['emn_event_nonce'] ) ), 'emn_event_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['emn_event_start'] ) ) {
		$raw = sanitize_text_field( wp_unslash( $_POST['emn_event_start'] ) );
		$ts  = strtotime( $raw );
		update_post_meta( $post_id, '_emn_event_start', $ts ? gmdate( 'Y-m-d H:i:s', $ts ) : '' );
	}
	if ( isset( $_POST['emn_event_venue'] ) ) {
		update_post_meta( $post_id, '_emn_event_venue', sanitize_text_field( wp_unslash( $_POST['emn_event_venue'] ) ) );
	}
	if ( isset( $_POST['emn_event_rsvp'] ) ) {
		update_post_meta( $post_id, '_emn_event_rsvp', esc_url_raw( wp_unslash( $_POST['emn_event_rsvp'] ) ) );
	}
}
add_action( 'save_post_emn_event', 'emn_dashboard_save_event_meta' );

/**
 * Unread message count for dashboard tiles.
 */
function emn_dashboard_unread_count() {
	$query = new WP_Query(
		array(
			'post_type'      => 'emn_message',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => '_emn_read',
					'value' => '0',
				),
			),
		)
	);
	return (int) $query->found_posts;
}
