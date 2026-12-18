<?php
defined( 'ABSPATH' ) || exit;

if ( function_exists( 'TahfeezPath\\Core\\is_blog_archive' ) && \TahfeezPath\Core\is_blog_archive() ) {
	get_header();
	get_template_part( 'template-parts/academy/blog', null, array( 'view' => 'archive' ) );
	get_footer();
	return;
}

get_template_part( 'index' );
