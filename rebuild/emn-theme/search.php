<?php
/**
 * Search results.
 *
 * @package EMN
 */
get_header();
?>
<main id="main">
	<section class="page-hero">
		<div class="wrap">
			<?php emn_breadcrumbs(); ?>
			<h1><?php echo esc_html( sprintf( __( 'Search Results for: %s', 'emn' ), get_search_query() ) ); ?></h1>
		</div>
	</section>
	<section class="section">
		<div class="wrap">
			<?php get_search_form(); ?>
			<?php if ( have_posts() ) : ?>
				<div class="grid-3" style="margin-top:28px">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/post-card', null, array( 'heading' => 'h2' ) );
					endwhile;
					?>
				</div>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Search result pages', 'emn' ); ?>">
					<?php echo wp_kses_post( paginate_links() ); ?>
				</nav>
			<?php else : ?>
				<div class="empty-state" style="margin-top:28px"><p><?php esc_html_e( 'No results found. Try different words, or contact EMN for help.', 'emn' ); ?></p></div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
