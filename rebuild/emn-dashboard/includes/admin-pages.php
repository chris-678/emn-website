<?php
/**
 * EMN Dashboard admin screens.
 *
 * @package EMN_Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function emn_dashboard_menus() {
	add_menu_page( __( 'EMN Dashboard', 'emn-dashboard' ), __( 'EMN Dashboard', 'emn-dashboard' ), 'emn_manage_content', 'emn-dashboard', 'emn_dashboard_home_page', 'dashicons-heart', 3 );
	add_submenu_page( 'emn-dashboard', __( 'Dashboard Home', 'emn-dashboard' ), __( 'Home', 'emn-dashboard' ), 'emn_manage_content', 'emn-dashboard', 'emn_dashboard_home_page' );
	add_submenu_page( 'emn-dashboard', __( 'Media & Files', 'emn-dashboard' ), __( 'Media & Files', 'emn-dashboard' ), 'upload_files', 'emn-media', 'emn_dashboard_media_page' );
	add_submenu_page( 'emn-dashboard', __( 'Events', 'emn-dashboard' ), __( 'Events', 'emn-dashboard' ), 'emn_manage_content', 'emn-events', 'emn_dashboard_events_page' );
	add_submenu_page( 'emn-dashboard', __( 'Posts', 'emn-dashboard' ), __( 'Posts', 'emn-dashboard' ), 'emn_manage_content', 'emn-posts', 'emn_dashboard_posts_page' );
	add_submenu_page( 'emn-dashboard', __( 'Pages', 'emn-dashboard' ), __( 'Pages', 'emn-dashboard' ), 'emn_manage_content', 'emn-pages', 'emn_dashboard_pages_page' );
	$unread = emn_dashboard_unread_count();
	$label  = $unread ? sprintf( __( 'Messages (%d new)', 'emn-dashboard' ), $unread ) : __( 'Messages', 'emn-dashboard' );
	add_submenu_page( 'emn-dashboard', __( 'Messages', 'emn-dashboard' ), $label, 'emn_view_messages', 'emn-messages', 'emn_dashboard_messages_page' );
	add_submenu_page( 'emn-dashboard', __( 'Donations', 'emn-dashboard' ), __( 'Donations', 'emn-dashboard' ), 'emn_manage_donations', 'emn-donations', 'emn_dashboard_donations_page' );
	add_submenu_page( 'emn-dashboard', __( 'Settings', 'emn-dashboard' ), __( 'Settings', 'emn-dashboard' ), 'emn_manage_settings', 'emn-settings', 'emn_dashboard_settings_page' );
}
add_action( 'admin_menu', 'emn_dashboard_menus' );

/**
 * Shared screen header.
 *
 * @param string $title Screen title.
 */
function emn_dashboard_header( $title ) {
	echo '<div class="wrap emn-dash">';
	echo '<h1>' . esc_html( $title ) . '</h1>';
	if ( isset( $_GET['emn_saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display flag only.
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Saved.', 'emn-dashboard' ) . '</p></div>';
	}
}

function emn_dashboard_footer() {
	echo '</div>';
}

/**
 * Dashboard home with tiles and quick stats.
 */
function emn_dashboard_home_page() {
	if ( ! current_user_can( 'emn_manage_content' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'emn-dashboard' ) );
	}
	$user     = wp_get_current_user();
	$unread   = emn_dashboard_unread_count();
	$upcoming = new WP_Query(
		array(
			'post_type'      => 'emn_event',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => '_emn_event_start', 'value' => current_time( 'mysql' ), 'compare' => '>=', 'type' => 'DATETIME' ),
			),
		)
	);
	emn_dashboard_header( sprintf( __( 'Welcome back, %s', 'emn-dashboard' ), $user->display_name ) );
	?>
	<p class="emn-dash-lede"><?php esc_html_e( 'Manage the EMN website from here — uploads, events, posts, messages, donations and settings, all in plain English.', 'emn-dashboard' ); ?></p>
	<div class="emn-tiles">
		<a class="emn-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=emn-media' ) ); ?>"><strong><?php esc_html_e( 'Add Photos / Videos', 'emn-dashboard' ); ?></strong><span><?php esc_html_e( 'Upload media or add a YouTube/Vimeo link', 'emn-dashboard' ); ?></span></a>
		<a class="emn-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=emn-events' ) ); ?>"><strong><?php esc_html_e( 'Events', 'emn-dashboard' ); ?></strong><span><?php echo esc_html( sprintf( __( '%d upcoming', 'emn-dashboard' ), (int) $upcoming->found_posts ) ); ?></span></a>
		<a class="emn-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=emn-posts' ) ); ?>"><strong><?php esc_html_e( 'Write a Post', 'emn-dashboard' ); ?></strong><span><?php esc_html_e( 'Teachings, stories and updates', 'emn-dashboard' ); ?></span></a>
		<a class="emn-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=emn-pages' ) ); ?>"><strong><?php esc_html_e( 'Edit Pages', 'emn-dashboard' ); ?></strong><span><?php esc_html_e( 'About, service details and more', 'emn-dashboard' ); ?></span></a>
		<a class="emn-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=emn-messages' ) ); ?>"><strong><?php esc_html_e( 'Messages', 'emn-dashboard' ); ?><?php echo $unread ? ' <span class="emn-badge">' . esc_html( $unread ) . '</span>' : ''; ?></strong><span><?php esc_html_e( 'Visit, contact and volunteer requests', 'emn-dashboard' ); ?></span></a>
		<a class="emn-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=emn-donations' ) ); ?>"><strong><?php esc_html_e( 'Donations', 'emn-dashboard' ); ?></strong><span><?php esc_html_e( 'Giving settings and Zeffy link', 'emn-dashboard' ); ?></span></a>
		<a class="emn-tile" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><strong><?php esc_html_e( 'View Website', 'emn-dashboard' ); ?></strong><span><?php esc_html_e( 'See the live site', 'emn-dashboard' ); ?></span></a>
		<a class="emn-tile" href="<?php echo esc_url( admin_url( 'admin.php?page=emn-settings' ) ); ?>"><strong><?php esc_html_e( 'Settings', 'emn-dashboard' ); ?></strong><span><?php esc_html_e( 'Contact details, service times, social links', 'emn-dashboard' ); ?></span></a>
	</div>
	<?php
	emn_dashboard_footer();
}

/**
 * Media & Files screen: drag-and-drop uploader + album browser.
 */
function emn_dashboard_media_page() {
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'emn-dashboard' ) );
	}
	emn_dashboard_header( __( 'Media & Files', 'emn-dashboard' ) );
	$albums = get_terms( array( 'taxonomy' => 'emn_album', 'hide_empty' => false ) );
	?>
	<p class="emn-dash-lede"><?php esc_html_e( 'Upload photos, videos, sermon audio and PDF flyers. Choose an album, add a short description, and tick “Add to Gallery” to publish.', 'emn-dashboard' ); ?></p>
	<div class="emn-card">
		<div id="emn-dropzone" class="emn-dropzone" tabindex="0">
			<p><strong><?php esc_html_e( 'Drag files here', 'emn-dashboard' ); ?></strong> <?php esc_html_e( 'or', 'emn-dashboard' ); ?> <button type="button" class="button button-primary" id="emn-open-uploader"><?php esc_html_e( 'Choose Files', 'emn-dashboard' ); ?></button></p>
			<p class="description"><?php esc_html_e( 'Images, MP4/MOV/WebM video, MP3/M4A audio and PDF flyers are welcome.', 'emn-dashboard' ); ?></p>
		</div>
		<div class="emn-upload-meta">
			<label><?php esc_html_e( 'Album', 'emn-dashboard' ); ?>
				<select id="emn-upload-album">
					<option value=""><?php esc_html_e( 'Choose album…', 'emn-dashboard' ); ?></option>
					<?php if ( ! is_wp_error( $albums ) ) : ?>
						<?php foreach ( $albums as $album ) : ?>
							<option value="<?php echo esc_attr( $album->slug ); ?>"><?php echo esc_html( $album->name ); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</label>
			<label><input type="checkbox" id="emn-upload-gallery" checked> <?php esc_html_e( 'Add to Gallery', 'emn-dashboard' ); ?></label>
			<label><?php esc_html_e( 'Description (alt text)', 'emn-dashboard' ); ?>
				<input type="text" id="emn-upload-alt" placeholder="<?php esc_attr_e( 'e.g. EMN outreach team praying with community members', 'emn-dashboard' ); ?>">
			</label>
			<p class="description"><?php esc_html_e( 'A description is required before a photo appears in the Gallery — it helps screen-reader visitors and search.', 'emn-dashboard' ); ?></p>
			<div id="emn-upload-result" role="status"></div>
		</div>
	</div>
	<h2><?php esc_html_e( 'Add Video by Link', 'emn-dashboard' ); ?></h2>
	<div class="emn-card" id="emn-linked-card">
		<p class="emn-dash-lede"><?php esc_html_e( 'Paste a YouTube or Vimeo link instead of uploading a large video file. The video stays on YouTube/Vimeo and plays in the Gallery when a visitor presses play — nothing loads from YouTube/Vimeo before that click.', 'emn-dashboard' ); ?></p>
		<div class="emn-upload-meta emn-linked-form">
			<input type="hidden" id="emn-linked-id" value="0">
			<label><?php esc_html_e( 'Video link (YouTube or Vimeo)', 'emn-dashboard' ); ?>
				<input type="url" id="emn-linked-url" placeholder="https://www.youtube.com/watch?v=…">
			</label>
			<div class="emn-linked-actions">
				<button type="button" class="button" id="emn-linked-fetch"><?php esc_html_e( 'Fetch details', 'emn-dashboard' ); ?></button>
				<span class="description"><?php esc_html_e( 'Fills in the title and thumbnail from the video page.', 'emn-dashboard' ); ?></span>
			</div>
			<div id="emn-linked-preview" class="emn-linked-preview" hidden>
				<img id="emn-linked-thumb" src="" alt="">
				<p><strong id="emn-linked-provider"></strong><br><span id="emn-linked-author" class="description"></span></p>
			</div>
			<label><?php esc_html_e( 'Title', 'emn-dashboard' ); ?>
				<input type="text" id="emn-linked-title" placeholder="<?php esc_attr_e( 'e.g. Sunday Praise & Worship — Full Service', 'emn-dashboard' ); ?>">
			</label>
			<label><?php esc_html_e( 'Album', 'emn-dashboard' ); ?>
				<select id="emn-linked-album">
					<option value=""><?php esc_html_e( 'Choose album…', 'emn-dashboard' ); ?></option>
					<?php if ( ! is_wp_error( $albums ) ) : ?>
						<?php foreach ( $albums as $album ) : ?>
							<option value="<?php echo esc_attr( $album->slug ); ?>"><?php echo esc_html( $album->name ); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</label>
			<label><?php esc_html_e( 'Description', 'emn-dashboard' ); ?>
				<textarea id="emn-linked-description" rows="3" placeholder="<?php esc_attr_e( 'e.g. EMN Sunday service recording with worship and the Word', 'emn-dashboard' ); ?>"></textarea>
			</label>
			<p class="description"><?php esc_html_e( 'The description helps screen-reader visitors and search. Facebook and Instagram links cannot be embedded here (they need special app access) — upload those videos to YouTube or Vimeo first, then paste that link.', 'emn-dashboard' ); ?></p>
			<label class="emn-check"><input type="checkbox" id="emn-linked-gallery" checked> <?php esc_html_e( 'Add to Gallery', 'emn-dashboard' ); ?></label>
			<div class="emn-linked-actions">
				<button type="button" class="button button-primary" id="emn-linked-save"><?php esc_html_e( 'Add Video', 'emn-dashboard' ); ?></button>
				<button type="button" class="button" id="emn-linked-cancel" hidden><?php esc_html_e( 'Cancel editing', 'emn-dashboard' ); ?></button>
			</div>
			<div id="emn-linked-result" role="status"></div>
		</div>
	</div>
	<h2><?php esc_html_e( 'Linked Videos', 'emn-dashboard' ); ?></h2>
	<?php
	$linked_items = function_exists( 'emn_linked_media_items' ) ? emn_linked_media_items( '', 100, false ) : array();
	if ( $linked_items ) :
		?>
		<div class="emn-linked-list">
			<?php foreach ( $linked_items as $linked ) : ?>
				<div class="emn-linked-item" data-linked-row="<?php echo esc_attr( $linked['id'] ); ?>">
					<?php if ( $linked['thumbnail_url'] ) : ?>
						<img src="<?php echo esc_url( $linked['thumbnail_url'] ); ?>" alt="<?php echo esc_attr( $linked['alt'] ); ?>" loading="lazy">
					<?php else : ?>
						<span class="emn-linked-nothumb" aria-hidden="true">▶</span>
					<?php endif; ?>
					<div class="emn-linked-body">
						<p><strong><?php echo esc_html( $linked['title'] ); ?></strong> <span class="emn-provider-badge"><?php echo esc_html( $linked['provider_label'] ); ?></span><br>
						<?php echo esc_html( $linked['album_names'] ? implode( ', ', $linked['album_names'] ) : __( 'No album', 'emn-dashboard' ) ); ?> ·
						<span data-linked-status><?php echo $linked['in_gallery'] ? esc_html__( 'In Gallery', 'emn-dashboard' ) : esc_html__( 'Not in Gallery', 'emn-dashboard' ); ?></span></p>
						<?php if ( $linked['description'] ) : ?>
							<p class="description"><?php echo esc_html( $linked['description'] ); ?></p>
						<?php endif; ?>
						<div class="emn-linked-actions">
							<label class="emn-check"><input type="checkbox" class="emn-linked-toggle" data-linked-id="<?php echo esc_attr( $linked['id'] ); ?>" <?php checked( $linked['in_gallery'] ); ?>> <?php esc_html_e( 'Add to Gallery', 'emn-dashboard' ); ?></label>
							<button type="button" class="button emn-linked-edit"
								data-linked-id="<?php echo esc_attr( $linked['id'] ); ?>"
								data-url="<?php echo esc_url( $linked['embed_url'] ); ?>"
								data-title="<?php echo esc_attr( $linked['title'] ); ?>"
								data-album="<?php echo esc_attr( $linked['album_slugs'] ? $linked['album_slugs'][0] : '' ); ?>"
								data-description="<?php echo esc_attr( $linked['description'] ); ?>"
								data-in-gallery="<?php echo $linked['in_gallery'] ? '1' : '0'; ?>"
								data-thumbnail="<?php echo esc_url( $linked['thumbnail_url'] ); ?>"
								data-provider-label="<?php echo esc_attr( $linked['provider_label'] ); ?>"><?php esc_html_e( 'Edit', 'emn-dashboard' ); ?></button>
							<button type="button" class="button emn-linked-delete" data-linked-id="<?php echo esc_attr( $linked['id'] ); ?>" data-title="<?php echo esc_attr( $linked['title'] ); ?>"><?php esc_html_e( 'Delete', 'emn-dashboard' ); ?></button>
							<a class="button" href="<?php echo esc_url( $linked['embed_url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View original', 'emn-dashboard' ); ?></a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	else :
		echo '<p>' . esc_html__( 'No linked videos yet. Paste a YouTube or Vimeo link above to add your first one.', 'emn-dashboard' ) . '</p>';
	endif;
	?>
	<h2><?php esc_html_e( 'Recent Uploads', 'emn-dashboard' ); ?></h2>
	<?php
	$recent = new WP_Query( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 24, 'orderby' => 'date', 'order' => 'DESC' ) );
	if ( $recent->have_posts() ) :
		?>
		<div class="emn-media-grid">
			<?php
			while ( $recent->have_posts() ) :
				$recent->the_post();
				$id        = get_the_ID();
				$in_gallery = get_post_meta( $id, '_emn_in_gallery', true );
				$terms     = wp_get_object_terms( $id, 'emn_album', array( 'fields' => 'names' ) );
				?>
				<div class="emn-media-item">
					<?php echo wp_get_attachment_image( $id, 'thumbnail', true, array( 'loading' => 'lazy' ) ); ?>
					<p><strong><?php the_title(); ?></strong><br>
					<?php echo esc_html( $terms && ! is_wp_error( $terms ) ? implode( ', ', $terms ) : __( 'No album', 'emn-dashboard' ) ); ?> ·
					<?php echo '1' === $in_gallery ? esc_html__( 'In Gallery', 'emn-dashboard' ) : esc_html__( 'Not in Gallery', 'emn-dashboard' ); ?></p>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
		<?php
	else :
		echo '<p>' . esc_html__( 'No files yet. Upload your first outreach photos above.', 'emn-dashboard' ) . '</p>';
	endif;
	emn_dashboard_footer();
}

/**
 * Events manager: list + simplified add form (full edit via native editor).
 */
function emn_dashboard_events_page() {
	if ( ! current_user_can( 'emn_manage_content' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'emn-dashboard' ) );
	}
	emn_dashboard_header( __( 'Events', 'emn-dashboard' ) );
	?>
	<p><a class="button button-primary button-hero" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=emn_event' ) ); ?>"><?php esc_html_e( 'Add Event', 'emn-dashboard' ); ?></a></p>
	<?php
	$events = new WP_Query( array( 'post_type' => 'emn_event', 'posts_per_page' => 30, 'meta_key' => '_emn_event_start', 'orderby' => 'meta_value', 'order' => 'DESC' ) );
	if ( $events->have_posts() ) :
		?>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Event', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Date', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Venue', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Status', 'emn-dashboard' ); ?></th><th></th></tr></thead>
			<tbody>
			<?php
			while ( $events->have_posts() ) :
				$events->the_post();
				$start = get_post_meta( get_the_ID(), '_emn_event_start', true );
				$past  = $start && strtotime( $start ) < current_time( 'timestamp' );
				?>
				<tr>
					<td><strong><?php the_title(); ?></strong></td>
					<td><?php echo esc_html( $start ? date_i18n( 'M j, Y g:i A', strtotime( $start ) ) : '—' ); ?></td>
					<td><?php echo esc_html( get_post_meta( get_the_ID(), '_emn_event_venue', true ) ); ?></td>
					<td><?php echo $past ? esc_html__( 'Past (archived)', 'emn-dashboard' ) : esc_html__( 'Upcoming', 'emn-dashboard' ); ?></td>
					<td><a class="button" href="<?php echo esc_url( get_edit_post_link() ); ?>"><?php esc_html_e( 'Edit', 'emn-dashboard' ); ?></a></td>
				</tr>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
			</tbody>
		</table>
		<?php
	else :
		echo '<p>' . esc_html__( 'No events yet. Add your first event — it will appear on the homepage and Events page automatically.', 'emn-dashboard' ) . '</p>';
	endif;
	emn_dashboard_footer();
}

/**
 * Posts entry screen.
 */
function emn_dashboard_posts_page() {
	if ( ! current_user_can( 'emn_manage_content' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'emn-dashboard' ) );
	}
	emn_dashboard_header( __( 'Posts', 'emn-dashboard' ) );
	?>
	<p><a class="button button-primary button-hero" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Write a Post', 'emn-dashboard' ); ?></a></p>
	<p class="description"><?php esc_html_e( 'Use ministry categories only (Teachings, Outreach, Youth, Announcements). Add a cover image and a short excerpt for the blog listing.', 'emn-dashboard' ); ?></p>
	<?php
	$posts = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 20 ) );
	if ( $posts->have_posts() ) :
		?>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Post', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Date', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Status', 'emn-dashboard' ); ?></th><th></th></tr></thead>
			<tbody>
			<?php
			while ( $posts->have_posts() ) :
				$posts->the_post();
				?>
				<tr><td><strong><?php the_title(); ?></strong></td><td><?php echo esc_html( get_the_date() ); ?></td><td><?php echo esc_html( get_post_status() ); ?></td><td><a class="button" href="<?php echo esc_url( get_edit_post_link() ); ?>"><?php esc_html_e( 'Edit', 'emn-dashboard' ); ?></a></td></tr>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
			</tbody>
		</table>
		<?php
	endif;
	emn_dashboard_footer();
}

/**
 * Pages: labelled field editor for key blocks + page list.
 */
function emn_dashboard_pages_page() {
	if ( ! current_user_can( 'emn_manage_content' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'emn-dashboard' ) );
	}
	emn_dashboard_header( __( 'Pages', 'emn-dashboard' ) );
	?>
	<h2><?php esc_html_e( 'Key Page Details', 'emn-dashboard' ); ?></h2>
	<p class="description"><?php esc_html_e( 'These fields feed the homepage hero, service strip, About leadership and contact blocks. Save once — the whole site updates.', 'emn-dashboard' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="emn-settings-form">
		<input type="hidden" name="action" value="emn_save_settings">
		<?php wp_nonce_field( 'emn_dashboard_settings' ); ?>
		<?php emn_dashboard_settings_fields( array( 'hero_name', 'hero_role', 'hero_photo_id', 'about_photo_id', 'service_time', 'service_venue' ) ); ?>
		<h3><?php esc_html_e( 'Leadership (About page)', 'emn-dashboard' ); ?></h3>
		<?php emn_dashboard_leaders_fields(); ?>
		<?php submit_button( __( 'Save Page Details', 'emn-dashboard' ) ); ?>
	</form>
	<h2><?php esc_html_e( 'All Pages', 'emn-dashboard' ); ?></h2>
	<?php
	$pages = get_pages();
	if ( $pages ) :
		?>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Page', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Status', 'emn-dashboard' ); ?></th><th></th></tr></thead>
			<tbody>
			<?php foreach ( $pages as $page ) : ?>
				<tr><td><strong><?php echo esc_html( get_the_title( $page ) ); ?></strong></td><td><?php echo esc_html( $page->post_status ); ?></td><td><a class="button" href="<?php echo esc_url( get_edit_post_link( $page->ID ) ); ?>"><?php esc_html_e( 'Edit', 'emn-dashboard' ); ?></a> <a class="button" href="<?php echo esc_url( get_permalink( $page ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View', 'emn-dashboard' ); ?></a></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php
	endif;
	emn_dashboard_footer();
}

/**
 * Leaders repeater fields (3 rows).
 */
function emn_dashboard_leaders_fields() {
	$leaders = emn_dashboard_get_leaders();
	for ( $i = 0; $i < 3; $i++ ) {
		$leader = isset( $leaders[ $i ] ) ? $leaders[ $i ] : array( 'name' => '', 'role' => '', 'bio' => '', 'photo_id' => 0 );
		?>
		<fieldset class="emn-fieldset">
			<legend><?php echo esc_html( sprintf( __( 'Leader %d', 'emn-dashboard' ), $i + 1 ) ); ?></legend>
			<label><?php esc_html_e( 'Name', 'emn-dashboard' ); ?><input type="text" name="emn_settings[leaders][<?php echo esc_attr( $i ); ?>][name]" value="<?php echo esc_attr( $leader['name'] ); ?>"></label>
			<label><?php esc_html_e( 'Role', 'emn-dashboard' ); ?><input type="text" name="emn_settings[leaders][<?php echo esc_attr( $i ); ?>][role]" value="<?php echo esc_attr( $leader['role'] ); ?>"></label>
			<label><?php esc_html_e( 'Short bio', 'emn-dashboard' ); ?><textarea name="emn_settings[leaders][<?php echo esc_attr( $i ); ?>][bio]" rows="2"><?php echo esc_textarea( $leader['bio'] ); ?></textarea></label>
			<label><?php esc_html_e( 'Photo (media ID)', 'emn-dashboard' ); ?><input type="number" name="emn_settings[leaders][<?php echo esc_attr( $i ); ?>][photo_id]" value="<?php echo esc_attr( $leader['photo_id'] ); ?>"></label>
		</fieldset>
		<?php
	}
}

/**
 * Messages inbox.
 */
function emn_dashboard_messages_page() {
	if ( ! current_user_can( 'emn_view_messages' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'emn-dashboard' ) );
	}
	// Mark-read action.
	if ( isset( $_GET['emn_mark_read'] ) && isset( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'emn_mark_read' ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- nonce verified.
		$mid = absint( $_GET['emn_mark_read'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- absint.
		if ( $mid && 'emn_message' === get_post_type( $mid ) ) {
			update_post_meta( $mid, '_emn_read', '1' );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=emn-messages' ) );
		exit;
	}
	emn_dashboard_header( __( 'Messages', 'emn-dashboard' ) );
	$messages = new WP_Query( array( 'post_type' => 'emn_message', 'post_status' => 'publish', 'posts_per_page' => 50 ) );
	if ( $messages->have_posts() ) :
		?>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'From', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Type', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Date', 'emn-dashboard' ); ?></th><th><?php esc_html_e( 'Message', 'emn-dashboard' ); ?></th><th></th></tr></thead>
			<tbody>
			<?php
			while ( $messages->have_posts() ) :
				$messages->the_post();
				$read  = get_post_meta( get_the_ID(), '_emn_read', true );
				$email = get_post_meta( get_the_ID(), '_emn_email', true );
				?>
				<tr<?php echo '0' === $read ? ' class="emn-unread"' : ''; ?>>
					<td><strong><?php the_title(); ?></strong><?php echo $email ? '<br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : ''; ?></td>
					<td><?php echo esc_html( get_post_meta( get_the_ID(), '_emn_form_type', true ) ); ?></td>
					<td><?php echo esc_html( get_the_date( 'M j, Y g:i A' ) ); ?></td>
					<td><?php echo esc_html( wp_trim_words( get_the_content(), 30 ) ); ?></td>
					<td><?php if ( '0' === $read ) : ?><a class="button" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'emn_mark_read', get_the_ID(), admin_url( 'admin.php?page=emn-messages' ) ), 'emn_mark_read' ) ); ?>"><?php esc_html_e( 'Mark read', 'emn-dashboard' ); ?></a><?php endif; ?></td>
				</tr>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
			</tbody>
		</table>
		<?php
	else :
		echo '<p>' . esc_html__( 'No messages yet. Contact, visit and volunteer submissions will appear here.', 'emn-dashboard' ) . '</p>';
	endif;
	emn_dashboard_footer();
}

/**
 * Donations screen.
 */
function emn_dashboard_donations_page() {
	if ( ! current_user_can( 'emn_manage_donations' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'emn-dashboard' ) );
	}
	emn_dashboard_header( __( 'Donations', 'emn-dashboard' ) );
	?>
	<p class="emn-dash-lede"><?php esc_html_e( 'EMN uses Zeffy for online giving — no platform or card fees. Paste your Zeffy form embed URL below and the Donate page goes live.', 'emn-dashboard' ); ?></p>
	<p><a class="button" href="https://www.zeffy.com" target="_blank" rel="noopener"><?php esc_html_e( 'Open Zeffy Dashboard', 'emn-dashboard' ); ?></a>
	<a class="button" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View Donate Page', 'emn-dashboard' ); ?></a></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="emn-settings-form">
		<input type="hidden" name="action" value="emn_save_settings">
		<?php wp_nonce_field( 'emn_dashboard_settings' ); ?>
		<?php emn_dashboard_settings_fields( array( 'zeffy_embed_url', 'interac_email', 'receipt_mode', 'charity_number' ) ); ?>
		<p class="description"><?php esc_html_e( 'Receipt safety: tax receipts are promised on the site only when Receipt Mode is “Registered charity” AND a charity number is entered. Otherwise the site uses non-charity wording automatically.', 'emn-dashboard' ); ?></p>
		<?php submit_button( __( 'Save Donation Settings', 'emn-dashboard' ) ); ?>
	</form>
	<?php
	emn_dashboard_footer();
}

/**
 * Settings screen.
 */
function emn_dashboard_settings_page() {
	if ( ! current_user_can( 'emn_manage_settings' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'emn-dashboard' ) );
	}
	emn_dashboard_header( __( 'Settings', 'emn-dashboard' ) );
	?>
	<p class="emn-dash-lede"><?php esc_html_e( 'One source of truth: contact details, service times and social links entered here appear in the header, footer, contact page and forms automatically. Leave a social link empty to hide it — dead links are impossible.', 'emn-dashboard' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="emn-settings-form">
		<input type="hidden" name="action" value="emn_save_settings">
		<?php wp_nonce_field( 'emn_dashboard_settings' ); ?>
		<?php emn_dashboard_settings_fields( array( 'contact_email', 'contact_phone', 'contact_address', 'service_time', 'service_venue', 'facebook_url', 'youtube_url', 'instagram_url', 'x_url', 'tiktok_url', 'map_embed_url', 'notification_email', 'banner_enabled', 'banner_text' ) ); ?>
		<?php submit_button( __( 'Save Settings', 'emn-dashboard' ) ); ?>
	</form>
	<?php
	emn_dashboard_footer();
}

/**
 * Render a subset of settings fields by key.
 *
 * @param string[] $keys Setting keys to render.
 */
function emn_dashboard_settings_fields( $keys ) {
	$defs = array(
		'contact_email'      => array( __( 'Contact email', 'emn-dashboard' ), 'email' ),
		'contact_phone'      => array( __( 'Contact phone', 'emn-dashboard' ), 'tel' ),
		'contact_address'    => array( __( 'Address shown on site', 'emn-dashboard' ), 'text' ),
		'service_time'       => array( __( 'Service time', 'emn-dashboard' ), 'text' ),
		'service_venue'      => array( __( 'Service venue', 'emn-dashboard' ), 'text' ),
		'facebook_url'       => array( __( 'Facebook URL', 'emn-dashboard' ), 'url' ),
		'youtube_url'        => array( __( 'YouTube URL', 'emn-dashboard' ), 'url' ),
		'instagram_url'      => array( __( 'Instagram URL', 'emn-dashboard' ), 'url' ),
		'x_url'              => array( __( 'X (Twitter) URL', 'emn-dashboard' ), 'url' ),
		'tiktok_url'         => array( __( 'TikTok URL', 'emn-dashboard' ), 'url' ),
		'map_embed_url'      => array( __( 'Google Maps embed URL', 'emn-dashboard' ), 'url' ),
		'notification_email' => array( __( 'Email for new-message alerts', 'emn-dashboard' ), 'email' ),
		'banner_text'        => array( __( 'Announcement banner text', 'emn-dashboard' ), 'text' ),
		'hero_name'          => array( __( 'Hero name (owner)', 'emn-dashboard' ), 'text' ),
		'hero_role'          => array( __( 'Hero role line', 'emn-dashboard' ), 'text' ),
		'hero_photo_id'      => array( __( 'Hero photo (media ID)', 'emn-dashboard' ), 'number' ),
		'about_photo_id'     => array( __( 'About photo (media ID)', 'emn-dashboard' ), 'number' ),
		'zeffy_embed_url'    => array( __( 'Zeffy form embed URL', 'emn-dashboard' ), 'url' ),
		'interac_email'      => array( __( 'Interac e-Transfer email', 'emn-dashboard' ), 'email' ),
		'charity_number'     => array( __( 'CRA charity number', 'emn-dashboard' ), 'text' ),
	);
	foreach ( $keys as $key ) {
		if ( 'banner_enabled' === $key ) {
			?>
			<label class="emn-check"><input type="checkbox" name="emn_settings[banner_enabled]" value="1" <?php checked( emn_dashboard_get_setting( 'banner_enabled' ), '1' ); ?>> <?php esc_html_e( 'Show announcement banner', 'emn-dashboard' ); ?></label>
			<?php
			continue;
		}
		if ( 'receipt_mode' === $key ) {
			$mode = emn_dashboard_get_setting( 'receipt_mode', 'non_charity' );
			?>
			<label><?php esc_html_e( 'Receipt mode', 'emn-dashboard' ); ?>
				<select name="emn_settings[receipt_mode]">
					<option value="non_charity" <?php selected( $mode, 'non_charity' ); ?>><?php esc_html_e( 'Non-profit (no tax-receipt promise)', 'emn-dashboard' ); ?></option>
					<option value="charity" <?php selected( $mode, 'charity' ); ?>><?php esc_html_e( 'Registered charity (issue tax receipts)', 'emn-dashboard' ); ?></option>
				</select>
			</label>
			<?php
			continue;
		}
		if ( ! isset( $defs[ $key ] ) ) {
			continue;
		}
		list( $label, $type ) = $defs[ $key ];
		?>
		<label><?php echo esc_html( $label ); ?>
			<input type="<?php echo esc_attr( $type ); ?>" name="emn_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( emn_dashboard_get_setting( $key ) ); ?>">
		</label>
		<?php
	}
}
