<?php
/**
 * Template Name: About
 *
 * @package EMN
 */
get_header();
$emn_leaders = function_exists( 'emn_dashboard_get_leaders' ) ? emn_dashboard_get_leaders() : array();
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero' ); ?>
	<section class="section">
		<div class="wrap entry-content">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
			<h2><?php esc_html_e( 'Our Vision', 'emn' ); ?></h2>
			<p><?php esc_html_e( 'To create a sense of urgency for evangelism among all believers.', 'emn' ); ?></p>
			<h2><?php esc_html_e( 'Our Mission', 'emn' ); ?></h2>
			<p><?php esc_html_e( 'To equip churches with the right tools to enhance the execution of the Great Commission, with the aim of achieving the ministry of reconciliation.', 'emn' ); ?></p>
			<h2><?php esc_html_e( 'Our Philosophy', 'emn' ); ?></h2>
			<p><?php esc_html_e( 'The Bible is very clear: the Church of Jesus Christ must return to God’s business with urgency and vigour — preaching the Word of God, winning souls, and making disciples.', 'emn' ); ?></p>
		</div>
	</section>
	<section class="section section-cream">
		<div class="wrap">
			<h2><?php esc_html_e( 'Leadership', 'emn' ); ?></h2>
			<?php if ( $emn_leaders ) : ?>
				<div class="leadership">
					<?php foreach ( $emn_leaders as $emn_leader ) : ?>
						<div class="leader reveal">
							<?php if ( ! empty( $emn_leader['photo_id'] ) ) : ?>
								<div class="leader-photo"><?php echo wp_get_attachment_image( (int) $emn_leader['photo_id'], 'large', false, array( 'alt' => esc_attr( $emn_leader['name'] ), 'loading' => 'lazy' ) ); ?></div>
							<?php endif; ?>
							<div class="leader-body">
								<h3><?php echo esc_html( $emn_leader['name'] ); ?></h3>
								<p><?php echo esc_html( $emn_leader['role'] ); ?></p>
								<?php if ( ! empty( $emn_leader['bio'] ) ) : ?>
									<p><?php echo esc_html( $emn_leader['bio'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="leadership">
					<div class="leader reveal">
						<?php
						$emn_hero_id = (int) emn_setting( 'hero_photo_id', 0 );
						if ( $emn_hero_id ) :
							?>
							<div class="leader-photo"><?php echo wp_get_attachment_image( $emn_hero_id, 'large', false, array( 'alt' => __( 'Paul Oha preaching', 'emn' ), 'loading' => 'lazy' ) ); ?></div>
							<?php
						endif;
						?>
						<div class="leader-body">
							<h3><?php esc_html_e( 'Paul Oha', 'emn' ); ?></h3>
							<p><?php esc_html_e( 'Visionary, EMN', 'emn' ); ?></p>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<section class="section partner-band">
		<div class="wrap">
			<h2><?php esc_html_e( 'Will You Go With Us?', 'emn' ); ?></h2>
			<p><?php esc_html_e( 'Join us in prayer, service, and partnership as we mobilize hearts for Christ.', 'emn' ); ?></p>
			<a class="btn btn-gold" href="<?php echo esc_url( emn_page_url( 'get-involved' ) ); ?>"><?php esc_html_e( 'Get Involved', 'emn' ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
