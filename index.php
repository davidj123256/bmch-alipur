<?php
/**
 * Post lists: the news page, categories, archives and search results.
 * WordPress also falls back to this file when no other template matches.
 *
 * @package bmch-alipur
 */

get_header();

if ( is_search() ) {
	/* translators: %s: search words. */
	$bmch_title = sprintf( __( 'Search results for “%s”', 'bmch-alipur' ), get_search_query( false ) );
} elseif ( is_home() ) {
	$bmch_title = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'News', 'bmch-alipur' );
} else {
	$bmch_title = wp_strip_all_tags( get_the_archive_title() );
}
?>

<main id="content">
	<header class="page-header alt">
		<div class="wrap">
			<h1><?php echo esc_html( $bmch_title ); ?></h1>
		</div>
	</header>
	<div class="wrap page-body">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content' );
			endwhile;
			the_posts_pagination();
		else :
			?>
			<p class="text"><?php esc_html_e( 'Nothing was found here. Try searching the site.', 'bmch-alipur' ); ?></p>
			<?php
			get_search_form();
		endif;
		?>
	</div>
</main>

<?php
get_footer();
