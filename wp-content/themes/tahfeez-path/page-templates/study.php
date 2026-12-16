<?php
/** Template Name: Academy · Library or Mushaf */
get_header();
while ( have_posts() ) :
	the_post(); ?>
	<main id="main-content" tabindex="-1">
		<header class="tp-heading">
			<div class="container">
				<div><span class="eyebrow"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
				<h1><?php the_title(); ?></h1></div>
				<img class="tp-arch" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' ) ); ?>">
			</div>
		</header>
		<div class="container tp-academy-body"><?php the_content(); ?></div>
	</main>
<?php endwhile;
get_footer();
