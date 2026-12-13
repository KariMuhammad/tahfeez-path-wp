<?php
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

function arabic() {
	if ( function_exists( 'pll_current_language' ) ) {
		return 'ar' === pll_current_language();
	}
	// Read-only language preview until translated pages are available.
	return isset( $_GET['tp_lang'] ) ? 'ar' === $_GET['tp_lang'] : 'ar' === substr( get_locale(), 0, 2 );
}

function language_link() {
	$target = arabic() ? 'en' : 'ar';
	if ( function_exists( 'pll_the_languages' ) ) {
		foreach ( (array) pll_the_languages( array( 'raw' => 1 ) ) as $lang ) {
			if ( $target === $lang['slug'] && ! empty( $lang['url'] ) ) {
				return $lang['url'];
			}
		}
	}
	return add_query_arg( 'tp_lang', $target );
}

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'tahfeez-path', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Primary', 'tahfeez-path' ),
				'path'    => __( 'The Path', 'tahfeez-path' ),
				'tracks'  => __( 'Tracks', 'tahfeez-path' ),
			)
		);
	}
);

// Keep the language preview scoped to this theme, including on English-only installs.
add_action(
	'wp',
	static function () {
		if ( arabic() ) {
			load_textdomain( 'tahfeez-path', get_template_directory() . '/languages/ar.mo', determine_locale() );
		}
	}
);

function contact_url() {
	return apply_filters( 'tp_trial_contact_url', 'https://wa.me/201020917670?text=Assalamu%20Alaikum%20Tahfeez%20Path%2C%20I%20would%20like%20to%20book%20a%20Free%20Session.' );
}

function menu( $location ) {
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'items_wrap'     => '%3$s',
			'depth'          => 1,
			'fallback_cb'    => false,
		)
	);
}
