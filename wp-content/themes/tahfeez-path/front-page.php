<?php get_header(); ?>
<main id="main-content" tabindex="-1">
	<?php get_template_part( 'template-parts/home/hero' ); ?>
	<div class="journey">
		<?php get_template_part( 'template-parts/home/journey-spine' ); ?>
		<?php get_template_part( 'template-parts/home/quick-access' ); ?>
		<?php get_template_part( 'template-parts/home/learn' ); ?>
		<?php if ( get_theme_mod( 'tp_show_programs', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/programs' ); ?>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/home/memorize' ); ?>
		<?php if ( get_theme_mod( 'tp_show_onboarding', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/onboarding' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_teachers', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/teachers' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_grow', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/grow' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_milestones', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/milestones' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_testimonials', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/testimonials' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_articles', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/articles' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_pricing', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/pricing' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_placement', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/placement' ); ?>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'tp_show_faq', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/faq' ); ?>
		<?php endif; ?>
	</div>
	<?php if ( get_theme_mod( 'tp_show_final-cta', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/final-cta' ); ?>
		<?php endif; ?>
	<?php if ( is_page() && get_post_field( 'post_content', get_queried_object_id() ) ) : ?>
		<section class="container step tp-editor-content" data-nav-surface="cream"><?php the_content(); ?></section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
