<?php
/**
 * Template Name: Praise & Worship Service
 *
 * @package EMN
 */
get_header();
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero' ); ?>
	<section class="section">
		<div class="wrap grid-2">
			<div>
				<h2><?php esc_html_e( 'Join Us This Sunday', 'emn' ); ?></h2>
				<p><strong><?php esc_html_e( 'When:', 'emn' ); ?></strong> <?php echo esc_html( emn_setting( 'service_time' ) ); ?><br>
				<strong><?php esc_html_e( 'Where:', 'emn' ); ?></strong> <?php echo esc_html( emn_setting( 'service_venue' ) ); ?><br>
				<strong><?php esc_html_e( 'Contact:', 'emn' ); ?></strong> <a href="mailto:<?php echo esc_attr( emn_setting( 'contact_email' ) ); ?>"><?php echo esc_html( emn_setting( 'contact_email' ) ); ?></a> · <?php echo esc_html( emn_setting( 'contact_phone' ) ); ?></p>
				<h3><?php esc_html_e( 'What to Expect', 'emn' ); ?></h3>
				<ul>
					<li><?php esc_html_e( 'Heartfelt praise and worship', 'emn' ); ?></li>
					<li><?php esc_html_e( 'Teaching from the Word of God', 'emn' ); ?></li>
					<li><?php esc_html_e( 'Prayer and ministry time', 'emn' ); ?></li>
					<li><?php esc_html_e( 'A warm welcome — come as you are', 'emn' ); ?></li>
				</ul>
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
			<div>
				<h2><?php esc_html_e( 'Plan Your Visit', 'emn' ); ?></h2>
				<p><?php esc_html_e( 'Tell us you are coming and we will be ready to welcome you.', 'emn' ); ?></p>
				<?php emn_render_form( 'visit' ); ?>
			</div>
		</div>
	</section>
	<section class="section partner-band">
		<div class="wrap">
			<h2><?php esc_html_e( 'Want to Support Our Cause?', 'emn' ); ?></h2>
			<p><?php esc_html_e( 'Partner with EMN to reach more souls with the gospel.', 'emn' ); ?></p>
			<a class="btn btn-gold" href="<?php echo esc_url( emn_donate_url() ); ?>"><?php esc_html_e( 'Donate', 'emn' ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
