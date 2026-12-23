<?php
/**
 * Events archive. Upcoming events first; past events listed separately.
 *
 * @package EMN
 */
get_header();
?>
<main id="main">
	<section class="page-hero">
		<div class="wrap">
			<?php emn_breadcrumbs(); ?>
			<h1><?php esc_html_e( 'Events', 'emn' ); ?></h1>
			<p><?php esc_html_e( 'Gather with us for worship, outreach, and youth conferences.', 'emn' ); ?></p>
		</div>
	</section>
	<section class="section">
		<div class="wrap">
			<h2><?php esc_html_e( 'Upcoming Events', 'emn' ); ?></h2>
			<?php
			$emn_upcoming = emn_upcoming_events( 12 );
			if ( $emn_upcoming->have_posts() ) :
				?>
				<div class="grid-3">
					<?php
					while ( $emn_upcoming->have_posts() ) :
						$emn_upcoming->the_post();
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
			$emn_past = new WP_Query(
				array(
					'post_type'      => 'emn_event',
					'posts_per_page' => 6,
					'meta_key'       => '_emn_event_start',
					'orderby'        => 'meta_value',
					'order'          => 'DESC',
					'meta_query'     => array(
						array(
							'key'     => '_emn_event_start',
							'value'   => current_time( 'mysql' ),
							'compare' => '<',
							'type'    => 'DATETIME',
						),
					),
				)
			);
			if ( $emn_past->have_posts() ) :
				?>
				<h2 style="margin-top:48px"><?php esc_html_e( 'Past Events', 'emn' ); ?></h2>
				<div class="grid-3">
					<?php
					while ( $emn_past->have_posts() ) :
						$emn_past->the_post();
						get_template_part( 'template-parts/event-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php
			endif;
			?>
		</div>
	</section>
</main>
<?php
get_footer();
