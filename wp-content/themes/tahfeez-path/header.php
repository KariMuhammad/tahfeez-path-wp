<!doctype html>
<html lang="<?php echo \TahfeezPath\Theme\arabic() ? 'ar' : 'en'; ?>" dir="<?php echo \TahfeezPath\Theme\arabic() ? 'rtl' : 'ltr'; ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#04100C">
	<?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#main-content" class="skip-link"><?php esc_html_e( 'Skip to main content', 'tahfeez-path' ); ?></a>
<?php if ( ! empty( $args['campaign'] ) ) return; ?>
<?php if ( \TahfeezPath\Theme\homepage() ) : ?>
<?php get_template_part( 'template-parts/global/preloader' ); ?>
<?php endif; ?>
<div class="nav-shell">
<?php get_template_part( 'template-parts/global/utility-bar' ); ?>
<?php get_template_part( 'template-parts/global/navigation' ); ?>
</div>
