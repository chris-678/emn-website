<?php
/**
 * Generic page.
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
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
				}
				the_content();
			endwhile;
			?>
		</div>
	</section>
</main>
<?php
get_footer();
