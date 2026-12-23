<?php
/**
 * Footer. Contact details and social links come from one settings source;
 * empty social URLs are hidden so dead links are impossible.
 *
 * @package EMN
 */
$emn_email   = emn_setting( 'contact_email' );
$emn_phone   = emn_setting( 'contact_phone' );
$emn_address = emn_setting( 'contact_address' );
$emn_socials = array(
	'Facebook'  => emn_setting( 'facebook_url', '' ),
	'YouTube'   => emn_setting( 'youtube_url', '' ),
	'Instagram' => emn_setting( 'instagram_url', '' ),
	'X'         => emn_setting( 'x_url', '' ),
	'TikTok'    => emn_setting( 'tiktok_url', '' ),
);
?>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<h2><?php esc_html_e( 'Evangelism Mobilization Network', 'emn' ); ?></h2>
				<p><?php esc_html_e( 'Mobilizing Hearts for Christ — reaching the lost, equipping believers, and transforming lives through the gospel.', 'emn' ); ?></p>
				<?php
				$emn_has_social = false;
				foreach ( $emn_socials as $emn_url ) {
					if ( $emn_url ) {
						$emn_has_social = true;
						break;
					}
				}
				if ( $emn_has_social ) :
					?>
					<div class="social-links">
						<?php foreach ( $emn_socials as $emn_label => $emn_url ) : ?>
							<?php if ( $emn_url ) : ?>
								<a href="<?php echo esc_url( $emn_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $emn_label ); ?></a>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
					<?php
				endif;
				?>
			</div>
			<div>
				<h2><?php esc_html_e( 'Explore', 'emn' ); ?></h2>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( emn_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About EMN', 'emn' ); ?></a></li>
					<li><a href="<?php echo esc_url( emn_page_url( 'praise-and-worship-service' ) ); ?>"><?php esc_html_e( 'Sunday Service', 'emn' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'emn_event' ) ? get_post_type_archive_link( 'emn_event' ) : emn_page_url( 'events' ) ); ?>"><?php esc_html_e( 'Events', 'emn' ); ?></a></li>
					<li><a href="<?php echo esc_url( emn_page_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'emn' ); ?></a></li>
					<li><a href="<?php echo esc_url( emn_page_url( 'gallery' ) ); ?>"><?php esc_html_e( 'Gallery', 'emn' ); ?></a></li>
					<li><a href="<?php echo esc_url( emn_page_url( 'resources' ) ); ?>"><?php esc_html_e( 'Resources', 'emn' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2><?php esc_html_e( 'How You Can Help', 'emn' ); ?></h2>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( emn_donate_url() ); ?>"><?php esc_html_e( 'Donate', 'emn' ); ?></a></li>
					<li><a href="<?php echo esc_url( emn_page_url( 'get-involved' ) ); ?>"><?php esc_html_e( 'Get Involved', 'emn' ); ?></a></li>
					<li><a href="<?php echo esc_url( emn_page_url( 'praise-and-worship-service' ) ); ?>"><?php esc_html_e( 'Plan Your Visit', 'emn' ); ?></a></li>
					<li><a href="<?php echo esc_url( emn_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'emn' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2><?php esc_html_e( 'Contact', 'emn' ); ?></h2>
				<ul class="footer-links">
					<li><a href="mailto:<?php echo esc_attr( $emn_email ); ?>"><?php echo esc_html( $emn_email ); ?></a></li>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $emn_phone ) ); ?>"><?php echo esc_html( $emn_phone ); ?></a></li>
					<li><?php echo esc_html( $emn_address ); ?></li>
					<li><?php echo esc_html( emn_setting( 'service_time' ) ); ?></li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Evangelism Mobilization Network. All rights reserved.', 'emn' ); ?></span>
			<span>
				<a href="<?php echo esc_url( emn_page_url( 'privacy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'emn' ); ?></a>
				&nbsp;·&nbsp;
				<a href="<?php echo esc_url( emn_page_url( 'charity-status' ) ); ?>"><?php esc_html_e( 'Charity Status', 'emn' ); ?></a>
			</span>
		</div>
	</div>
</footer>
<nav class="mobile-bar" aria-label="<?php esc_attr_e( 'Quick actions', 'emn' ); ?>">
	<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $emn_phone ) ); ?>"><?php esc_html_e( 'Call', 'emn' ); ?></a>
	<a href="<?php echo esc_url( emn_page_url( 'praise-and-worship-service' ) ); ?>"><?php esc_html_e( 'Visit', 'emn' ); ?></a>
	<a class="give" href="<?php echo esc_url( emn_donate_url() ); ?>"><?php esc_html_e( 'Donate', 'emn' ); ?></a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
