<?php
/**
 * One post in a list.
 *
 * @package bmch-alipur
 */

?>
<article <?php post_class( 'post-item' ); ?>>
	<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<?php if ( 'post' === get_post_type() ) : ?>
		<p class="post-date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
	<?php endif; ?>
	<?php the_excerpt(); ?>
</article>
