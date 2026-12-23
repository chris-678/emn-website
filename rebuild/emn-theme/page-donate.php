<?php
/**
 * Template Name: Donate
 *
 * Donation settings come from the EMN Dashboard plugin. Receipt wording is
 * safe by default: tax receipts are promised only in charity mode with a
 * charity number present.
 *
 * @package EMN
 */
get_header();
$emn_zeffy_url   = emn_setting( 'zeffy_embed_url', '' );
$emn_interac     = emn_setting( 'interac_email', '' );
$emn_charity     = emn_setting( 'receipt_mode', 'non_charity' );
$emn_charity_no  = emn_setting( 'charity_number', '' );
$emn_is_charity  = ( 'charity' === $emn_charity && $emn_charity_no );
$emn_amounts     = array( 10, 25, 50, 100, 250 );
$emn_email       = emn_setting( 'contact_email' );
$emn_designations = array(
	__( 'Where Needed Most', 'emn' ),
	__( 'Outreach & Evangelism', 'emn' ),
	__( 'Youth Conference', 'emn' ),
	__( 'Discipleship & Training', 'emn' ),
	__( 'Media & Online Ministry', 'emn' ),
);
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero' ); ?>
	<section class="section">
		<div class="wrap grid-2">
			<div>
				<h2><?php esc_html_e( 'Your Giving Helps Us Go Further With the Gospel', 'emn' ); ?></h2>
				<p><?php esc_html_e( 'Evangelism Mobilization Network exists to create urgency for evangelism among believers and equip churches for the Great Commission. Your gift helps fund outreach, discipleship, youth conferences, media ministry, and the practical work of taking the gospel to more people. Give once or become a monthly partner.', 'emn' ); ?></p>
				<h3><?php esc_html_e( 'Suggested Amounts (CAD)', 'emn' ); ?></h3>
				<?php if ( $emn_zeffy_url ) : ?>
					<div class="amounts" aria-label="<?php esc_attr_e( 'Suggested donation amounts', 'emn' ); ?>">
						<?php foreach ( $emn_amounts as $emn_amt ) : ?>
							<span class="amount">$<?php echo esc_html( number_format_i18n( $emn_amt ) ); ?></span>
						<?php endforeach; ?>
						<span class="amount"><?php esc_html_e( 'Custom', 'emn' ); ?></span>
					</div>
				<?php else : ?>
					<p class="suggested-amounts-text"><?php echo esc_html( sprintf( __( 'Suggested amounts: %s (CAD) — or any amount you choose. Online giving is opening soon; see how to give today on this page.', 'emn' ), '$' . implode( ', $', array_map( 'number_format_i18n', $emn_amounts ) ) ) ); ?></p>
				<?php endif; ?>
				<h3><?php esc_html_e( 'Designations', 'emn' ); ?></h3>
				<ul class="designations">
					<?php foreach ( $emn_designations as $emn_des ) : ?>
						<li><?php echo esc_html( $emn_des ); ?></li>
					<?php endforeach; ?>
				</ul>
				<?php // Receipt wording lives in the Giving Questions accordion below — one source, mode-driven. ?>
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
			<div>
				<?php if ( $emn_zeffy_url ) : ?>
					<div class="zeffy-embed">
						<iframe src="<?php echo esc_url( $emn_zeffy_url ); ?>" title="<?php esc_attr_e( 'Donate to Evangelism Mobilization Network', 'emn' ); ?>" loading="lazy"></iframe>
					</div>
				<?php else : ?>
					<div class="empty-state">
						<h3><?php esc_html_e( 'Online Giving Opens Soon', 'emn' ); ?></h3>
						<p><?php esc_html_e( 'Our secure online donation form is being finalized.', 'emn' ); ?></p>
						<p><?php echo wp_kses( sprintf( __( 'To give today, email <a href="mailto:%1$s">%1$s</a> and we will arrange Interac e-Transfer giving with you.', 'emn' ), esc_attr( $emn_email ) ), array( 'a' => array( 'href' => array() ) ) ); ?></p>
						<p><?php esc_html_e( 'Cheque giving can be arranged by email — write to us and we will share the mailing details.', 'emn' ); ?></p>
						<p><?php echo esc_html( sprintf( __( 'You can also give in person at our Sunday service (%1$s · %2$s).', 'emn' ), emn_setting( 'service_time' ), emn_setting( 'service_venue' ) ) ); ?></p>
					</div>
				<?php endif; ?>
				<?php if ( $emn_interac ) : ?>
					<div class="note" style="margin-top:16px">
						<h3><?php esc_html_e( 'Prefer Interac e-Transfer?', 'emn' ); ?></h3>
						<p><?php echo esc_html( sprintf( __( 'Send your gift to %s and include your name, phone number, and gift designation in the message. Please contact EMN after sending so we can acknowledge your gift.', 'emn' ), $emn_interac ) ); ?></p>
					</div>
				<?php endif; ?>
				<p style="margin-top:16px"><?php esc_html_e( 'Questions about giving? Email us at', 'emn' ); ?> <a href="mailto:<?php echo esc_attr( emn_setting( 'contact_email' ) ); ?>"><?php echo esc_html( emn_setting( 'contact_email' ) ); ?></a>.</p>
			</div>
		</div>
	</section>
	<section class="section section-cream">
		<div class="wrap">
			<h2><?php esc_html_e( 'Giving Questions', 'emn' ); ?></h2>
			<div class="faq">
				<details>
					<summary><?php esc_html_e( 'Does EMN receive my full gift?', 'emn' ); ?></summary>
					<p><?php esc_html_e( 'Yes. Our giving platform, Zeffy, charges EMN no platform or card-processing fees, so 100% of your gift reaches the ministry. At checkout you may see an optional contribution to Zeffy itself — you can set it to $0, and EMN still receives your full gift either way.', 'emn' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'Can I give monthly?', 'emn' ); ?></summary>
					<p><?php esc_html_e( 'Yes. Monthly partnership helps us plan outreach and discipleship with confidence. You can change or cancel a monthly gift at any time through the giving platform or by contacting EMN.', 'emn' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'Can I designate my gift?', 'emn' ); ?></summary>
					<p><?php esc_html_e( 'Yes — choose a designation in the giving form, or note it in your Interac e-Transfer message. Undesignated gifts go where needed most.', 'emn' ); ?></p>
				</details>
				<details>
					<summary><?php esc_html_e( 'Will I receive a tax receipt?', 'emn' ); ?></summary>
					<?php if ( $emn_is_charity ) : ?>
						<p><?php esc_html_e( 'Yes — EMN is a CRA-registered charity (charity number shown on our Charity Status page) and issues official tax receipts for eligible gifts.', 'emn' ); ?></p>
					<?php else : ?>
						<p><?php esc_html_e( 'Tax receipts are not available at this time. Evangelism Mobilization Network is a Canadian non-profit corporation. If our status changes, we will update this page.', 'emn' ); ?></p>
					<?php endif; ?>
				</details>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
