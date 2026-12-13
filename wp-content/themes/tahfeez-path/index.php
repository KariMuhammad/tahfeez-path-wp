<?php get_header(); ?>
<main id="main-content" class="container tp-page" tabindex="-1">
	<?php if ( is_archive() ) : ?>
		<h1><?php the_archive_title(); ?></h1>
	<?php endif; ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<?php if ( is_singular() ) : ?>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			<?php else : ?>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
	<?php the_posts_pagination(); ?>
</main>
<?php get_footer(); ?>
