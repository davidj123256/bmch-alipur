<?php
/**
 * Standard page.
 *
 * @package bmch-alipur
 */

get_header();
?>

<main id="content">
<?php
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<header class="page-header alt">
			<div class="wrap">
				<?php the_title( '<h1>', '</h1>' ); ?>
			</div>
		</header>
		<div class="wrap page-body">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="page-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
	</article>
	<?php
endwhile;
?>
</main>

<?php
get_footer();
