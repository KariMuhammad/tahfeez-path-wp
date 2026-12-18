<?php
namespace TahfeezPath\Theme;

if ( post_password_required() || ! defined( 'TahfeezPath\\Core\\VERSION' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();
$view = apply_filters( 'tp_academy_view', $args['view'] ?? '' );
if ( in_array( $view, array( 'programs', 'program' ), true ) ) {
	get_template_part( 'template-parts/academy/programs', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( in_array( $view, array( 'teachers', 'teacher' ), true ) ) {
	get_template_part( 'template-parts/academy/teachers', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( 'pricing' === $view ) {
	get_template_part( 'template-parts/academy/pricing', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( in_array( $view, array( 'about', 'faq', 'reviews' ), true ) ) {
	get_template_part( 'template-parts/academy/trust', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( in_array( $view, array( 'book-free-trial', 'contact' ), true ) ) {
	get_template_part( 'template-parts/academy/admissions', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( 'legal' === $view ) {
	get_template_part( 'template-parts/academy/legal', null, array( 'view' => $view ) );
	get_footer();
	return;
}
$page_id = get_queried_object_id();
$heading = $page_id ? get_the_title( $page_id ) : '';
if ( '' === trim( (string) $heading ) ) {
	$heading = copy_text( 'brand_name' );
}
?>
<main id="main-content" tabindex="-1" class="tp-academy">
	<header class="tp-heading">
		<div class="container">
			<div>
				<a class="section-eyebrow section-eyebrow--light" href="<?php echo esc_url( home_link() ); ?>">
					<img width="18" height="18" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>">
					<?php echo esc_html( copy_text( 'brand_name' ) ); ?>
				</a>
				<h1><?php echo esc_html( $heading ); ?></h1>
				<?php if ( $page_id && has_excerpt( $page_id ) ) : ?><p><?php echo esc_html( get_the_excerpt( $page_id ) ); ?></p><?php endif; ?>
			</div>
			<?php if ( $page_id && has_post_thumbnail( $page_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $page_id, 'large', array( 'class' => 'tp-feature' ) ); ?>
			<?php else : ?>
				<img class="tp-arch" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' ) ); ?>">
			<?php endif; ?>
		</div>
	</header>
	<div class="container tp-academy-body">
		<div class="tp-prose"><?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?></div>
		<a class="btn btn--emerald" href="<?php echo esc_url( page_destination( 'book-free-trial' ) ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
	</div>
</main>
<?php get_footer(); ?>
