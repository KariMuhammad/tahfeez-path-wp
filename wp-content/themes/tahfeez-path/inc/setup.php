<?php
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

function arabic() {
	if ( function_exists( 'pll_current_language' ) ) {
		return 'ar' === pll_current_language();
	}
	// Read-only language preview until translated pages are available.
	return apply_filters( 'tp_is_arabic', isset( $_GET['tp_lang'] ) ? 'ar' === $_GET['tp_lang'] : 'ar' === substr( get_locale(), 0, 2 ) );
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
	return apply_filters( 'tp_language_link', add_query_arg( 'tp_lang', $target ) );
}

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'tahfeez-path', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'custom-logo' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		register_nav_menus(
			array(
				'primary'    => 'Homepage navigation',
				'primary_ar' => 'Homepage navigation (Arabic)',
				'inner'      => 'Inner page navigation',
				'inner_ar'   => 'Inner page navigation (Arabic)',
				'path'       => 'Footer navigation',
				'path_ar'    => 'Footer navigation (Arabic)',
				'tracks'     => 'Footer tracks and policies',
				'tracks_ar'  => 'Footer tracks and policies (Arabic)',
			)
		);
	}
);

// Resolve theme strings after the page language is known, independently of the site locale.
add_action(
	'wp',
	static function () {
		if ( arabic() ) {
			load_textdomain( 'tahfeez-path', get_template_directory() . '/languages/ar.mo', determine_locale() );
		} else {
			// WordPress can automatically load ar.mo again on Arabic-default sites.
			add_filter( 'gettext_tahfeez-path', static fn( $translation, $source ) => $source, 10, 2 );
		}
	}
);

function contact_url() {
	return apply_filters( 'tp_trial_contact_url', 'https://wa.me/201020917670?text=Assalamu%20Alaikum%20Tahfeez%20Path%2C%20I%20would%20like%20to%20book%20a%20Free%20Session.' );
}

function homepage() {
	return apply_filters( 'tp_home_view', is_front_page() );
}

function booking_url() {
	return apply_filters( 'tp_booking_url', contact_url() );
}

function anchor( $id ) {
	return ( homepage() ? '' : apply_filters( 'tp_home_url', home_url( '/' ) ) ) . '#' . $id;
}

function location( $key ) {
	if ( 'primary' === $key && ! homepage() && ( has_nav_menu( 'inner' ) || ( arabic() && has_nav_menu( 'inner_ar' ) ) ) ) {
		$key = 'inner';
	}
	return arabic() && has_nav_menu( $key . '_ar' ) ? $key . '_ar' : $key;
}

function menu( $location ) {
	$location = location( $location );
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
