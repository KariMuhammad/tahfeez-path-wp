<?php
defined( 'ABSPATH' ) || exit;

if ( ! post_password_required() && function_exists( 'TahfeezPath\\Core\\is_blog_single' ) && \TahfeezPath\Core\is_blog_single() ) {
	get_header();
	get_template_part( 'template-parts/academy/blog', null, array( 'view' => 'single' ) );
	get_footer();
	return;
}

get_template_part( 'index' );
