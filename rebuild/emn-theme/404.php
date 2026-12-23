<?php
/**
 * 404 page.
 *
 * @package EMN
 */
get_header();
?>
<main id="main">
	<section class="page-hero">
		<div class="wrap">
			<h1><?php esc_html_e( 'Page Not Found', 'emn' ); ?></h1>
			<p><?php esc_html_e( 'The page you are looking for may have moved. Let us help you find your way.', 'emn' ); ?></p>
		</div>
	</section>
	<section class="section">
		<div class="wrap entry-content">
			<?php get_search_form(); ?>
			<p style="margin-top:20px">
				<a class="btn btn-gold" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go Home', 'emn' ); ?></a>
				<a class="btn btn-outline-navy" href="<?php echo esc_url( emn_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact EMN', 'emn' ); ?></a>
			</p>
		</div>
	</section>
</main>
<?php
get_footer();
