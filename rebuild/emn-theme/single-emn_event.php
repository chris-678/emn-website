<?php
/**
 * Single event.
 *
 * @package EMN
 */
get_header();
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero' ); ?>
	<section class="section">
		<div class="wrap grid-2">
			<div class="entry-content">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
					}
					the_content();
				endwhile;
				?>
			</div>
			<div>
				<div class="card">
					<h2><?php esc_html_e( 'Event Details', 'emn' ); ?></h2>
					<p><strong><?php esc_html_e( 'When:', 'emn' ); ?></strong> <?php echo esc_html( emn_event_date_label( get_the_ID() ) ); ?></p>
					<?php $emn_venue = get_post_meta( get_the_ID(), '_emn_event_venue', true ); ?>
					<?php if ( $emn_venue ) : ?>
						<p><strong><?php esc_html_e( 'Where:', 'emn' ); ?></strong> <?php echo esc_html( $emn_venue ); ?></p>
					<?php endif; ?>
					<?php $emn_rsvp = get_post_meta( get_the_ID(), '_emn_event_rsvp', true ); ?>
					<?php if ( $emn_rsvp ) : ?>
						<p><a class="btn btn-gold" href="<?php echo esc_url( $emn_rsvp ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Register / RSVP', 'emn' ); ?></a></p>
					<?php else : ?>
						<p><a class="btn btn-navy" href="<?php echo esc_url( emn_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact EMN', 'emn' ); ?></a></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
