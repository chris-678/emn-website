<?php
/**
 * Template Name: Charity Status
 *
 * @package EMN
 */
get_header();
$emn_charity_no = emn_setting( 'charity_number', '' );
$emn_is_charity = ( 'charity' === emn_setting( 'receipt_mode', 'non_charity' ) && $emn_charity_no );
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero' ); ?>
	<section class="section">
		<div class="wrap entry-content">
			<?php if ( $emn_is_charity ) : ?>
				<p><?php echo esc_html( sprintf( __( 'Evangelism Mobilization Network is a registered Canadian charity (Charity No. %s). Official tax receipts are issued for eligible gifts.', 'emn' ), $emn_charity_no ) ); ?></p>
			<?php else : ?>
				<p><?php esc_html_e( 'Evangelism Mobilization Network is a Canadian non-profit ministry. Gifts support our evangelism, discipleship, and outreach work. Please contact us if you need a record of your gift or have questions about giving.', 'emn' ); ?></p>
			<?php endif; ?>
			<p><?php esc_html_e( 'Questions about our status or your gift? Email', 'emn' ); ?> <a href="mailto:<?php echo esc_attr( emn_setting( 'contact_email' ) ); ?>"><?php echo esc_html( emn_setting( 'contact_email' ) ); ?></a>.</p>
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</section>
</main>
<?php
get_footer();
