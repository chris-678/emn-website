<?php
/**
 * Blog index / fallback archive.
 *
 * @package EMN
 */
get_header();
?>
<main id="main">
	<section class="page-hero">
		<div class="wrap">
			<?php emn_breadcrumbs(); ?>
			<h1><?php echo esc_html( is_home() ? emn_blog_label() : emn_archive_label() ); ?></h1>
			<p><?php esc_html_e( 'Teachings, stories, and encouragement from EMN.', 'emn' ); ?></p>
		</div>
	</section>
	<section class="section">
		<div class="wrap">
			<?php if ( have_posts() ) : ?>
				<div class="grid-3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/post-card', null, array( 'heading' => 'h2' ) );
					endwhile;
					?>
				</div>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Blog pages', 'emn' ); ?>">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'prev_text' => __( 'Previous', 'emn' ),
								'next_text' => __( 'Next', 'emn' ),
							)
						)
					);
					?>
				</nav>
			<?php else : ?>
				<div class="empty-state"><p><?php esc_html_e( 'New teachings and stories are on the way.', 'emn' ); ?></p></div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
