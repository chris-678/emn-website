<?php
/**
 * Front page.
 *
 * @package EMN
 */
get_header();
$emn_hero_id   = (int) emn_setting( 'hero_photo_id', 0 );
$emn_hero_name = emn_setting( 'hero_name', 'Paul Oha' );
$emn_hero_role = emn_setting( 'hero_role', 'Visionary, EMN' );
?>
<main id="main">
	<section class="hero">
		<div class="wrap hero-grid">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Evangelism Mobilization Network', 'emn' ); ?></p>
				<h1><?php esc_html_e( 'Mobilizing Hearts for Christ', 'emn' ); ?></h1>
				<p class="lede"><?php esc_html_e( 'Evangelism is our heartbeat, soul winning is our passion, and discipleship is our commitment. We reach the lost, equip believers, and transform lives through the gospel.', 'emn' ); ?></p>
				<div class="hero-ctas">
					<a class="btn btn-gold" href="<?php echo esc_url( emn_page_url( 'praise-and-worship-service' ) ); ?>"><?php esc_html_e( 'Plan Your Visit', 'emn' ); ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( emn_donate_url() ); ?>"><?php esc_html_e( 'Partner With Us', 'emn' ); ?></a>
				</div>
			</div>
			<div class="hero-photo">
				<?php if ( $emn_hero_id ) : ?>
					<span class="hero-arch"><?php echo wp_get_attachment_image( $emn_hero_id, 'emn-hero', false, array( 'alt' => sprintf( __( '%s preaching', 'emn' ), $emn_hero_name ) ) ); ?></span>
					<p class="hero-nameplate"><?php echo esc_html( $emn_hero_name ); ?><span><?php echo esc_html( $emn_hero_role ); ?></span></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="service-strip" aria-label="<?php esc_attr_e( 'Service information', 'emn' ); ?>">
		<div class="wrap strip-grid">
			<h2 class="visually-hidden"><?php esc_html_e( 'Service information', 'emn' ); ?></h2>
			<div class="card reveal">
				<h3><?php esc_html_e( 'Sunday Service', 'emn' ); ?></h3>
				<p><?php echo esc_html( emn_setting( 'service_time' ) ); ?> · <?php echo esc_html( emn_setting( 'service_venue' ) ); ?></p>
			</div>
			<div class="card reveal">
				<h3><?php esc_html_e( 'New Here?', 'emn' ); ?></h3>
				<p><?php esc_html_e( 'Warm worship, the Word of God, and a community ready to welcome you. Come as you are.', 'emn' ); ?></p>
			</div>
			<div class="card reveal">
				<h3><?php esc_html_e( 'Get Involved', 'emn' ); ?></h3>
				<p><?php esc_html_e( 'Serve, pray, and partner with us in the Great Commission.', 'emn' ); ?> <a href="<?php echo esc_url( emn_page_url( 'get-involved' ) ); ?>"><?php esc_html_e( 'Start here', 'emn' ); ?></a></p>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap grid-2">
			<div class="reveal">
				<p class="eyebrow"><?php esc_html_e( 'Who We Are', 'emn' ); ?></p>
				<h2><?php esc_html_e( 'Carriers of the Gospel, Ambassadors of Christ', 'emn' ); ?></h2>
				<p><?php esc_html_e( 'EMN exists to create a sense of urgency for evangelism among all believers and to equip churches with the right tools to fulfil the Great Commission — the ministry of reconciliation.', 'emn' ); ?></p>
				<p><?php esc_html_e( 'Through prayer, outreach, and discipleship, we are trusting God to heal hearts, restore families, and call the lost back to Him.', 'emn' ); ?></p>
				<a class="btn btn-navy" href="<?php echo esc_url( emn_page_url( 'about' ) ); ?>"><?php esc_html_e( 'Our Story', 'emn' ); ?></a>
			</div>
			<div class="reveal">
				<?php
				$emn_intro_img = (int) emn_setting( 'about_photo_id', 0 );
				if ( $emn_intro_img ) {
					echo wp_get_attachment_image( $emn_intro_img, 'large', false, array( 'alt' => emn_attachment_alt( $emn_intro_img ), 'loading' => 'lazy' ) );
				} else {
					echo '<div class="empty-state"><p>' . esc_html__( 'Photos from our outreach and services are in the Gallery.', 'emn' ) . '</p><a class="btn btn-outline-navy" href="' . esc_url( emn_page_url( 'gallery' ) ) . '">' . esc_html__( 'View Gallery', 'emn' ) . '</a></div>';
				}
				?>
			</div>
		</div>
	</section>

	<section class="section section-cream">
		<div class="wrap">
			<p class="eyebrow"><?php esc_html_e( 'Gather With Us', 'emn' ); ?></p>
			<h2><?php esc_html_e( 'Upcoming Events', 'emn' ); ?></h2>
			<?php
			$emn_events = emn_upcoming_events( 3 );
			if ( $emn_events->have_posts() ) :
				?>
				<div class="grid-3">
					<?php
					while ( $emn_events->have_posts() ) :
						$emn_events->the_post();
						get_template_part( 'template-parts/event-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php
			else :
				?>
				<div class="empty-state">
					<p><?php esc_html_e( 'No upcoming events right now — check back soon for the next EMN gathering. You are warmly invited to Sunday service.', 'emn' ); ?></p>
					<a class="btn btn-gold" href="<?php echo esc_url( emn_page_url( 'praise-and-worship-service' ) ); ?>"><?php esc_html_e( 'Plan Your Visit', 'emn' ); ?></a>
				</div>
				<?php
			endif;
			?>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<p class="eyebrow"><?php esc_html_e( 'Grow in the Word', 'emn' ); ?></p>
			<h2><?php esc_html_e( 'Latest from the Blog', 'emn' ); ?></h2>
			<?php
			$emn_posts = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3 ) );
			if ( $emn_posts->have_posts() ) :
				?>
				<div class="grid-3">
					<?php
					while ( $emn_posts->have_posts() ) :
						$emn_posts->the_post();
						get_template_part( 'template-parts/post-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php
			else :
				?>
				<div class="empty-state"><p><?php esc_html_e( 'New teachings and stories are on the way.', 'emn' ); ?></p></div>
				<?php
			endif;
			?>
		</div>
	</section>

	<section class="section section-cream">
		<div class="wrap">
			<p class="eyebrow"><?php esc_html_e( 'Moments of Ministry', 'emn' ); ?></p>
			<h2><?php esc_html_e( 'From the Gallery', 'emn' ); ?></h2>
			<?php
			$emn_gallery = emn_gallery_teaser_items( 6 );
			if ( $emn_gallery ) :
				?>
				<div class="gallery-grid">
					<?php foreach ( $emn_gallery as $emn_item ) : ?>
						<?php $emn_item_title = $emn_item['caption']; ?>
						<figure class="gallery-item">
							<a href="<?php echo esc_url( emn_page_url( 'gallery' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View in gallery: %s', 'emn' ), $emn_item_title ) ); ?>">
								<?php if ( 'linked' === $emn_item['source'] ) : ?>
									<?php echo emn_linked_video_artwork_html( $emn_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								<?php elseif ( 'image' === $emn_item['kind'] ) : ?>
									<?php echo wp_get_attachment_image( $emn_item['attachment_id'], 'emn-gallery', false, array( 'loading' => 'lazy', 'alt' => $emn_item['alt'] ) ); ?>
								<?php else : ?>
									<?php echo emn_media_artwork_html( $emn_item['attachment_id'], $emn_item_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								<?php endif; ?>
							</a>
							<figcaption><?php echo esc_html( $emn_item_title ); ?></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
				<?php
			else :
				?>
				<div class="empty-state"><p><?php esc_html_e( 'Outreach photos and videos will appear here.', 'emn' ); ?></p></div>
				<?php
			endif;
			?>
		</div>
	</section>

	<section class="section partner-band">
		<div class="wrap">
			<h2><?php esc_html_e( 'Partner With Us', 'emn' ); ?></h2>
			<p><?php esc_html_e( 'Your giving helps us preach Christ, equip believers, and reach more lives. Give once or become a monthly partner.', 'emn' ); ?></p>
			<a class="btn btn-gold" href="<?php echo esc_url( emn_donate_url() ); ?>"><?php esc_html_e( 'Donate', 'emn' ); ?></a>
		</div>
	</section>

	<section class="section">
		<div class="wrap grid-2">
			<div>
				<h2><?php esc_html_e( 'Stay Connected', 'emn' ); ?></h2>
				<p><?php esc_html_e( 'Receive ministry updates, event invitations, and encouragement from EMN.', 'emn' ); ?></p>
			</div>
			<div>
				<?php emn_render_form( 'newsletter' ); ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
