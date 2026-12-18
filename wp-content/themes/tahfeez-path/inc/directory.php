<?php
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

function faculty_highlights() {
	return array( 'qualification' => 'ijazah', 'years' => 'progress', 'individual' => 'live-halaqah', 'trial' => 'hifz-plan' );
}

function directory_icon( $key ) {
	static $paths = array(
		'award' => 'M18 8a6 6 0 1 1-12 0 6 6 0 1 1 12 0ZM8 13l-1 9 5-3 5 3-1-9',
		'clock' => 'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0ZM12 6v6l4 2',
		'user'  => 'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM5 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2',
		'gift'  => 'M3 8h18v4H3zM5 12v9h14v-9M12 21V8C2 8 6-3 12 8c6-11 10 0 0 0',
		'book'  => 'M12 6Q7 3 2 5v14q5-2 10 1 5-3 10-1V5q-5-2-10 1v14',
		'check' => 'M4 12l5 5L20 6',
		'globe' => 'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0ZM2 12h20M12 2q-9 10 0 20 9-10 0-20',
		'star'  => 'M12 2l3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z',
		'arrow' => 'M3 12h18m-7-7 7 7-7 7',
	);
	return sprintf( '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="%s"/></svg>', $paths[ $key ] ?? $paths['check'] );
}

add_action( 'wp_enqueue_scripts', static function () {
	$view = function_exists( 'TahfeezPath\\Core\\page_key' ) ? \TahfeezPath\Core\page_key() : '';
	if ( is_singular( 'tp_teacher' ) || 'teachers' === $view || is_page_template( 'page-templates/teachers.php' ) ) {
		$files = array( 'faculty', 'plans' );
	} elseif ( 'programs' === $view || is_page_template( 'page-templates/programs.php' ) ) {
		$files = array( 'catalog' );
	} else {
		return;
	}
	foreach ( $files as $file ) {
		$path = "css/$file.css";
		if ( is_file( get_theme_file_path( $path ) ) ) {
			wp_enqueue_style( "tp-$file", get_theme_file_uri( $path ), array( 'tp-academy' ), filemtime( get_theme_file_path( $path ) ) );
		}
	}
}, 12 );
