<?php
/**
 * Inner-page hero with breadcrumbs. Pages keep exactly one H1.
 *
 * @package EMN
 */
?>
<section class="page-hero">
	<div class="wrap">
		<?php emn_breadcrumbs(); ?>
		<h1><?php echo esc_html( get_the_title() ); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</section>
