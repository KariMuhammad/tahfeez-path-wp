<?php
/**
 * Template Name: Campaign · حملة
 */
namespace TahfeezPath\Theme;
defined( 'ABSPATH' ) || exit;
get_header( null, array( 'campaign' => true ) );
?>
<header class="tp-bar tp-bar--header">
	<a class="tp-bar__brand" href="<?php echo esc_url( apply_filters( 'tp_home_url', home_url( '/' ) ) ); ?>">
		<img width="24" height="24" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>">
		<?php echo esc_html( copy_text( 'brand_name' ) ); ?>
	</a>
	<div class="tp-bar__actions">
		<?php if ( $peer = apply_filters( 'tp_language_link', '' ) ) : ?>
			<a class="tp-bar__lang" href="<?php echo esc_url( $peer ); ?>"><?php echo arabic() ? 'English' : 'العربية'; ?></a>
		<?php endif; ?>
		<a class="tp-link" href="<?php echo esc_url( booking_url() ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
	</div>
</header>
<main class="container tp-campaign" id="main-content" tabindex="-1">
	<?php while ( have_posts() ) : the_post(); ?>
		<h1 class="tp-campaign__title"><?php the_title(); ?></h1>
		<?php the_content(); ?>
	<?php endwhile; ?>
</main>
<footer class="tp-bar tp-bar--footer">
	<?php foreach ( apply_filters( 'tp_policy_links', array() ) as $label => $url ) : ?>
		<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
	<?php endforeach; ?>
</footer>
<?php wp_footer(); ?>
</body></html>
