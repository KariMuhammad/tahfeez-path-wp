<?php
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$prev = array();
		foreach ( array( 'tokens', 'base', 'layout', 'components', 'motion', 'wordpress', 'academy' ) as $file ) {
			$path = "css/$file.css";
			wp_enqueue_style( "tp-$file", get_theme_file_uri( $path ), $prev, filemtime( get_theme_file_path( $path ) ) );
			$prev = array( "tp-$file" );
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
