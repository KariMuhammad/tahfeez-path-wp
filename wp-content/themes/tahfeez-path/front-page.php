<?php get_header(); ?>
<main id="main-content" tabindex="-1">
	<?php get_template_part( 'template-parts/home/hero' ); ?>
	<div class="journey">
		<?php get_template_part( 'template-parts/home/journey-spine' ); ?>
		<?php get_template_part( 'template-parts/home/quick-access' ); ?>
		<?php get_template_part( 'template-parts/home/learn' ); ?>
		<?php get_template_part( 'template-parts/home/memorize' ); ?>
		<?php get_template_part( 'template-parts/home/grow' ); ?>
		<?php get_template_part( 'template-parts/home/milestones' ); ?>
		<?php get_template_part( 'template-parts/home/testimonials' ); ?>
	</div>
	<?php get_template_part( 'template-parts/home/final-cta' ); ?>
</main>
<?php get_footer(); ?>
