<?php
/**
 * Event card. Heading level is passed by the caller so archives
 * (H1 → card titles) use H2 and sectioned pages (H2 → cards) use H3.
 *
 * @package EMN
 */
$emn_venue        = get_post_meta( get_the_ID(), '_emn_event_venue', true );
$emn_card_heading = ( isset( $args['heading'] ) && 'h2' === $args['heading'] ) ? 'h2' : 'h3';
?>
<article class="event-card reveal">
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'emn-card', array( 'loading' => 'lazy' ) ); ?></a>
	<?php endif; ?>
	<div class="pad">
		<span class="event-date"><?php echo esc_html( emn_event_date_label( get_the_ID() ) ); ?></span>
		<<?php echo esc_html( $emn_card_heading ); ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $emn_card_heading ); ?>>
		<?php if ( $emn_venue ) : ?>
			<p class="meta"><?php echo esc_html( $emn_venue ); ?></p>
		<?php endif; ?>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Event details', 'emn' ); ?></a>
	</div>
</article>
