<?php get_header(); ?>
<main id="main-content" tabindex="-1">
	<?php get_template_part( 'template-parts/home/hero' ); ?>
	<div class="journey">
		<?php get_template_part( 'template-parts/home/journey-spine' ); ?>
		<?php get_template_part( 'template-parts/home/quick-access' ); ?>
		<?php get_template_part( 'template-parts/home/learn' ); ?>
		<?php get_template_part( 'template-parts/home/memorize' ); ?>
		<?php if ( get_theme_mod( 'tp_show_grow', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/grow' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_milestones', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/milestones' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_testimonials', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/testimonials' ); ?>
		<?php endif; ?>
	</div>
	<?php if ( get_theme_mod( 'tp_show_final-cta', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/final-cta' ); ?>
		<?php endif; ?>
	<?php if ( is_page() && get_post_field( 'post_content', get_queried_object_id() ) ) : ?>
		<section class="container step tp-editor-content"><?php the_content(); ?></section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
