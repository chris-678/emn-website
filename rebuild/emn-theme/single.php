<?php
/**
 * Single post.
 *
 * @package EMN
 */
get_header();
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero' ); ?>
	<section class="section">
		<div class="wrap entry-content">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<p class="meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( sprintf( __( '%d min read', 'emn' ), emn_reading_time( get_the_ID() ) ) ); ?> · <?php echo esc_html( get_the_author() ); ?></p>
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
				}
				the_content();
				$emn_cats = get_the_category_list( ', ' );
				if ( $emn_cats ) {
					echo '<p class="meta">' . esc_html__( 'Filed under:', 'emn' ) . ' ' . wp_kses_post( $emn_cats ) . '</p>';
				}
				$emn_url   = get_permalink();
				$emn_title = get_the_title();
				?>
				<div class="share-row" aria-label="<?php esc_attr_e( 'Share this post', 'emn' ); ?>">
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url( urlencode( $emn_url ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Share on Facebook', 'emn' ); ?></a>
					<a href="https://twitter.com/intent/tweet?text=<?php echo esc_url( urlencode( $emn_title ) ); ?>&url=<?php echo esc_url( urlencode( $emn_url ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Share on X', 'emn' ); ?></a>
					<a href="https://wa.me/?text=<?php echo esc_url( urlencode( $emn_title . ' ' . $emn_url ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Share on WhatsApp', 'emn' ); ?></a>
				</div>
				<?php
			endwhile;
			?>
		</div>
	</section>
</main>
<?php
get_footer();
