<?php
/**
 * Single post (news, announcements).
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
				<p class="post-date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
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
			<?php
			the_post_navigation();

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
endwhile;
?>
</main>

<?php
get_footer();
