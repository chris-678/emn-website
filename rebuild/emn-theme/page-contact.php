<?php
/**
 * Template Name: Contact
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
				<h2><?php esc_html_e( 'We Would Love to Hear From You', 'emn' ); ?></h2>
				<p><strong><?php esc_html_e( 'Email:', 'emn' ); ?></strong> <a href="mailto:<?php echo esc_attr( emn_setting( 'contact_email' ) ); ?>"><?php echo esc_html( emn_setting( 'contact_email' ) ); ?></a><br>
				<strong><?php esc_html_e( 'Phone:', 'emn' ); ?></strong> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', emn_setting( 'contact_phone' ) ) ); ?>"><?php echo esc_html( emn_setting( 'contact_phone' ) ); ?></a><br>
				<strong><?php esc_html_e( 'Location:', 'emn' ); ?></strong> <?php echo esc_html( emn_setting( 'contact_address' ) ); ?><br>
				<strong><?php esc_html_e( 'Sunday Service:', 'emn' ); ?></strong> <?php echo esc_html( emn_setting( 'service_time' ) ); ?></p>
				<?php
				$emn_map = emn_setting( 'map_embed_url', '' );
				if ( $emn_map ) :
					?>
					<iframe class="map-frame" src="<?php echo esc_url( $emn_map ); ?>" title="<?php esc_attr_e( 'Map to EMN in North York, Toronto', 'emn' ); ?>" loading="lazy"></iframe>
					<?php
				endif;
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
			<div>
				<h2><?php esc_html_e( 'Send a Message', 'emn' ); ?></h2>
				<?php emn_render_form( 'contact' ); ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
