<?php
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$prev = array();
		$campaign = is_page_template( 'page-templates/campaign.php' ) && ! homepage() && ! apply_filters( 'tp_managed_page', false );
		foreach ( array( 'tokens', 'base', 'layout', 'components', 'motion', 'wordpress', 'academy' ) as $file ) {
			$path = "css/$file.css";
			wp_enqueue_style( "tp-$file", get_theme_file_uri( $path ), $prev, filemtime( get_theme_file_path( $path ) ) );
			$prev = array( "tp-$file" );
		}
		if ( \TahfeezPath\Theme\homepage() ) {
			$home_css = 'css/home.css';
			if ( is_file( get_theme_file_path( $home_css ) ) ) {
				wp_enqueue_style( 'tp-home', get_theme_file_uri( $home_css ), $prev, filemtime( get_theme_file_path( $home_css ) ) );
				$prev = array( 'tp-home' );
			}
		}
		$is_blog_archive     = function_exists( 'TahfeezPath\\Core\\is_blog_archive' ) && \TahfeezPath\Core\is_blog_archive();
		$is_blog_single      = is_singular() && ! post_password_required() && function_exists( 'TahfeezPath\\Core\\is_blog_single' ) && \TahfeezPath\Core\is_blog_single();
		$is_study            = is_page_template( 'page-templates/study.php' )
			|| ( function_exists( 'TahfeezPath\\Core\\page_key' ) && in_array( \TahfeezPath\Core\page_key(), array( 'library', 'mushaf' ), true ) && ! get_page_template_slug( get_queried_object_id() ) );
		$is_specialized_page = defined( 'TahfeezPath\\Core\\VERSION' ) && is_page() && (
			apply_filters( 'tp_managed_page', false )
			|| ( get_page_template_slug( get_queried_object_id() ) && ! $campaign )
		);
		$is_specialized_cpt  = is_singular( array( 'tp_program', 'tp_teacher' ) ) && ! post_password_required() && defined( 'TahfeezPath\\Core\\VERSION' );
		$is_pages_template   = ! \TahfeezPath\Theme\homepage() && (
			is_404()
			|| $campaign
			|| ( is_singular() && post_password_required() && ! $is_study )
			|| ( ! $is_blog_archive && ! $is_blog_single && ! $is_study && ! $is_specialized_page && ! $is_specialized_cpt )
		);
		if ( $is_pages_template ) {
			$pages_css = 'css/pages.css';
			if ( is_file( get_theme_file_path( $pages_css ) ) ) {
				wp_enqueue_style( 'tp-pages', get_theme_file_uri( $pages_css ), $prev, filemtime( get_theme_file_path( $pages_css ) ) );
				$prev = array( 'tp-pages' );
			}
		}
		if ( $campaign || ( is_singular() && preg_match( '/<!-- wp:(tp\/|block |group)/', get_post_field( 'post_content', get_queried_object_id() ) ) ) ) {
			section_styles();
		}
		if ( $campaign ) {
			return;
		}
		$entry = \TahfeezPath\Theme\homepage() ? 'home' : 'site';
		$path  = "js/vendor/$entry.js";
		if ( is_file( get_theme_file_path( $path ) ) ) {
			wp_enqueue_script_module( "tp-$entry", get_theme_file_uri( $path ), array(), filemtime( get_theme_file_path( $path ) ) );
		}
	}
);

add_action(
	'wp_head',
	static function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/svg+xml">', esc_url( get_theme_file_uri( 'assets/favicon.svg' ) ) );
		}
		foreach ( array( 'fraunces-500-latin', 'manrope-400-latin' ) as $font ) {
			printf( '<link rel="preload" as="font" type="font/woff2" crossorigin href="%s">', esc_url( get_theme_file_uri( "assets/fonts/$font.woff2" ) ) );
		}
		if ( \TahfeezPath\Theme\homepage() ) {
			printf( '<link rel="preload" as="image" media="(min-width:768px)" href="%s" fetchpriority="high">', esc_url( media_url( 'hero_poster', 'assets/video/hero-poster.webp' ) ) );
		}
	},
	2
);

add_action( 'enqueue_block_assets', static function () {
	if ( is_admin() || ( is_singular() && preg_match( '~wp:(tp/(library|books|collection|mushaf)|block )|\[tahfeez_mushaf~', get_post_field( 'post_content', get_queried_object_id() ) ) ) ) {
		wp_enqueue_style( 'tp-study', get_theme_file_uri( 'css/study.css' ), array(), filemtime( get_theme_file_path( 'css/study.css' ) ) );
	}
} );

function section_styles() {
	wp_enqueue_style( 'tp-sections', get_theme_file_uri( 'css/sections.css' ), array(), filemtime( get_theme_file_path( 'css/sections.css' ) ) );
}

add_action( 'enqueue_block_assets', static function () {
	if ( ! is_admin() ) return;
	foreach ( array( 'tokens', 'academy' ) as $file ) {
		wp_enqueue_style( "tp-$file", get_theme_file_uri( "css/$file.css" ), array(), filemtime( get_theme_file_path( "css/$file.css" ) ) );
	}
	$css = '';
	foreach ( palette() as $key => $default ) {
		$color = sanitize_hex_color( get_theme_mod( 'tp_color_' . $key, $default ) ) ?: $default;
		$css .= "--$key:$color;";
	}
	wp_add_inline_style( 'tp-tokens', ':root{' . $css . '}' );
	section_styles();
} );
