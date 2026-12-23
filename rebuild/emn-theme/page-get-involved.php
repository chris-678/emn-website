<?php
/**
 * Template Name: Get Involved
 *
 * @package EMN
 */
get_header();
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero' ); ?>
	<section class="section">
		<div class="wrap">
			<h2><?php esc_html_e( 'Ways to Get Involved', 'emn' ); ?></h2>
			<div class="grid-3">
				<div class="card reveal">
					<h3><?php esc_html_e( 'Visit', 'emn' ); ?></h3>
					<p><?php esc_html_e( 'Join us for Sunday praise and worship. We will be ready to welcome you.', 'emn' ); ?></p>
					<p><a class="btn btn-navy" href="<?php echo esc_url( emn_page_url( 'praise-and-worship-service' ) ); ?>"><?php esc_html_e( 'Plan Your Visit', 'emn' ); ?></a></p>
				</div>
				<div class="card reveal">
					<h3><?php esc_html_e( 'Volunteer', 'emn' ); ?></h3>
					<p><?php esc_html_e( 'Serve with outreach, media, hospitality, prayer, and youth ministry teams.', 'emn' ); ?></p>
					<p><a class="btn btn-navy" href="#volunteer"><?php esc_html_e( 'Volunteer', 'emn' ); ?></a></p>
				</div>
				<div class="card reveal">
					<h3><?php esc_html_e( 'Partner', 'emn' ); ?></h3>
					<p><?php esc_html_e( 'Partner in prayer and giving so more hearts are mobilized for Christ.', 'emn' ); ?></p>
					<p><a class="btn btn-gold" href="<?php echo esc_url( emn_donate_url() ); ?>"><?php esc_html_e( 'Donate', 'emn' ); ?></a></p>
				</div>
			</div>
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</section>
	<section class="section section-cream" id="volunteer">
		<div class="wrap grid-2">
			<div>
				<h2><?php esc_html_e( 'Volunteer With EMN', 'emn' ); ?></h2>
				<p><?php esc_html_e( 'Tell us where you would like to serve and our team will follow up.', 'emn' ); ?></p>
			</div>
			<div>
				<?php emn_render_form( 'volunteer' ); ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
