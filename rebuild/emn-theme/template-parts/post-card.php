<?php
/**
 * Post card. Heading level is passed by the caller so archives
 * (H1 → card titles) use H2 and sectioned pages (H2 → cards) use H3.
 *
 * @package EMN
 */
$emn_card_heading = ( isset( $args['heading'] ) && 'h2' === $args['heading'] ) ? 'h2' : 'h3';
?>
<article class="post-card reveal">
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'emn-card', array( 'loading' => 'lazy' ) ); ?></a>
	<?php endif; ?>
	<div class="pad">
		<p class="meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( sprintf( __( '%d min read', 'emn' ), emn_reading_time( get_the_ID() ) ) ); ?></p>
		<<?php echo esc_html( $emn_card_heading ); ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $emn_card_heading ); ?>>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'emn' ); ?></a>
	</div>
</article>
