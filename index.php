<?php
/**
 * Main template: blog index, archives and fallback for everything else.
 */
get_header();
?>
<div class="sm-container sm-page">

<?php if ( have_posts() ) : ?>

	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<div class="entry-meta"><?php echo esc_html( get_the_date() ); ?></div>
			<?php if ( has_post_thumbnail() ) : ?>
				<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
			<?php endif; ?>
			<?php the_excerpt(); ?>
		</article>
	<?php endwhile; ?>

	<div class="pagination"><?php the_posts_pagination(); ?></div>

<?php else : ?>

	<p><?php esc_html_e( 'Nothing found.', 'selfmaid' ); ?></p>

<?php endif; ?>

</div>

<?php
get_footer();
