<?php
/**
 * Page not found.
 *
 * @package bmch-alipur
 */

get_header();
?>

<main id="content">
	<header class="page-header alt">
		<div class="wrap">
			<h1><?php esc_html_e( 'Page not found', 'bmch-alipur' ); ?></h1>
		</div>
	</header>
	<div class="wrap page-body">
		<p class="text"><?php esc_html_e( 'This page may have moved. Search the site, or go back to the homepage.', 'bmch-alipur' ); ?></p>
		<?php get_search_form(); ?>
		<p><a class="link-strong" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the homepage', 'bmch-alipur' ); ?></a></p>
	</div>
</main>

<?php
get_footer();
