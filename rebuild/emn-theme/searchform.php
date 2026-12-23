<?php
/**
 * Search form.
 *
 * @package EMN
 */
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="emn-search-field"><?php esc_html_e( 'Search EMN', 'emn' ); ?></label>
	<input type="search" id="emn-search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search teachings, events…', 'emn' ); ?>">
	<button class="btn btn-navy" type="submit"><?php esc_html_e( 'Search', 'emn' ); ?></button>
</form>
