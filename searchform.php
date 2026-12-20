<?php
/**
 * Search form.
 *
 * @package bmch-alipur
 */

$bmch_search_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $bmch_search_id ); ?>"><?php esc_html_e( 'Search the site', 'bmch-alipur' ); ?></label>
	<div class="search-row">
		<input type="search" id="<?php echo esc_attr( $bmch_search_id ); ?>" name="s" value="<?php echo get_search_query(); ?>">
		<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Search', 'bmch-alipur' ); ?></button>
	</div>
</form>
