<?php
/**
 * Template Name: Gallery
 *
 * Each item renders once — uploaded attachments and linked
 * YouTube/Vimeo videos share one grid; filters operate on the
 * album taxonomy. Linked videos load their player only after a
 * visitor clicks play (no third-party requests before that).
 *
 * @package EMN
 */
get_header();
// Albums computed from actual gallery items (term counts are not
// maintained for attachments, so hide_empty would drop albums).
$emn_albums = emn_gallery_albums();
$emn_items  = emn_gallery_items( '', 120 );
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero' ); ?>
	<section class="section">
		<div class="wrap">
			<?php if ( $emn_items ) : ?>
				<div class="gallery-filters" role="group" aria-label="<?php esc_attr_e( 'Filter gallery by album', 'emn' ); ?>">
					<button type="button" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'emn' ); ?> (<?php echo esc_html( number_format_i18n( emn_gallery_total() ) ); ?>)</button>
					<?php foreach ( $emn_albums as $emn_album ) : ?>
						<button type="button" data-filter="<?php echo esc_attr( $emn_album['slug'] ); ?>" aria-pressed="false"><?php echo esc_html( $emn_album['name'] ); ?> (<?php echo esc_html( number_format_i18n( $emn_album['count'] ) ); ?>)</button>
					<?php endforeach; ?>
				</div>
				<div class="gallery-grid" id="emn-gallery-grid">
					<?php
					foreach ( $emn_items as $emn_item ) :
						$emn_slugs = implode( ' ', $emn_item['album_slugs'] );
						$emn_cap   = $emn_item['caption'];
						?>
						<figure class="gallery-item" data-albums="<?php echo esc_attr( $emn_slugs ); ?>">
							<?php if ( 'linked' === $emn_item['source'] ) : ?>
								<button type="button" data-full="<?php echo esc_url( $emn_item['full_url'] ); ?>" data-type="linked-video" data-embed-src="<?php echo esc_url( $emn_item['embed_src'] ); ?>" data-thumbnail="<?php echo esc_url( $emn_item['thumbnail_url'] ); ?>" data-provider="<?php echo esc_attr( $emn_item['provider_label'] ); ?>" data-caption="<?php echo esc_attr( $emn_cap ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Play video: %s', 'emn' ), $emn_cap ) ); ?>">
									<?php echo emn_linked_video_artwork_html( $emn_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</button>
							<?php else : ?>
								<button type="button" data-full="<?php echo esc_url( $emn_item['full_url'] ); ?>" data-type="<?php echo esc_attr( $emn_item['mime'] ); ?>" data-caption="<?php echo esc_attr( $emn_cap ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Open: %s', 'emn' ), $emn_cap ) ); ?>">
									<?php if ( 'video' === $emn_item['kind'] || 'audio' === $emn_item['kind'] ) : ?>
										<?php echo emn_media_artwork_html( $emn_item['attachment_id'], $emn_cap ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
									<?php else : ?>
										<?php echo wp_get_attachment_image( $emn_item['attachment_id'], 'emn-gallery', false, array( 'loading' => 'lazy', 'alt' => $emn_item['alt'] ) ); ?>
									<?php endif; ?>
								</button>
							<?php endif; ?>
							<figcaption><?php echo esc_html( $emn_cap ); ?></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="empty-state"><p><?php esc_html_e( 'Outreach photos and videos will appear here soon.', 'emn' ); ?></p></div>
			<?php endif; ?>
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</section>
	<div class="lightbox" id="emn-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Media viewer', 'emn' ); ?>">
		<button class="close" type="button" aria-label="<?php esc_attr_e( 'Close viewer', 'emn' ); ?>">&times;</button>
		<figure><div id="emn-lightbox-media"></div><figcaption id="emn-lightbox-caption"></figcaption></figure>
	</div>
</main>
<?php
get_footer();
