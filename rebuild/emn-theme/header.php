<?php
/**
 * Header.
 *
 * @package EMN
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'emn' ); ?></a>
<?php
$emn_banner_on   = emn_setting( 'banner_enabled', '' );
$emn_banner_text = emn_setting( 'banner_text', '' );
if ( $emn_banner_on && $emn_banner_text ) :
	?>
	<div class="announcement"><?php echo esc_html( $emn_banner_text ); ?></div>
	<?php
endif;
?>
<header class="site-header">
	<div class="wrap header-inner">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Evangelism Mobilization Network — home', 'emn' ); ?>">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				echo esc_html__( 'EMN', 'emn' );
			}
			?>
		</a>
		<button class="menu-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Open menu', 'emn' ); ?>">&#9776;</button>
		<nav class="main-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'emn' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'emn_fallback_menu',
				)
			);
			?>
		</nav>
		<a class="btn btn-gold header-donate" href="<?php echo esc_url( emn_donate_url() ); ?>"><?php esc_html_e( 'Donate', 'emn' ); ?></a>
	</div>
</header>
<?php
/**
 * Fallback menu used before menus are assigned in the dashboard.
 */
function emn_fallback_menu() {
	$items = array(
		__( 'Home', 'emn' )     => home_url( '/' ),
		__( 'About', 'emn' )    => emn_page_url( 'about' ),
		__( 'Services', 'emn' ) => emn_page_url( 'praise-and-worship-service' ),
		__( 'Events', 'emn' )   => get_post_type_archive_link( 'emn_event' ) ? get_post_type_archive_link( 'emn_event' ) : emn_page_url( 'events' ),
		__( 'Blog', 'emn' )     => emn_page_url( 'blog' ),
		__( 'Gallery', 'emn' )  => emn_page_url( 'gallery' ),
		__( 'Contact', 'emn' )  => emn_page_url( 'contact' ),
	);
	echo '<ul>';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
