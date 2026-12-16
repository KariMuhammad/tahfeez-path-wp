<?php
/** Plugin Name: Tahfeez Path native language routes */
defined( 'ABSPATH' ) || exit;
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	return;
}

// Must load before TranslatePress can strip the language prefix.
add_filter( 'option_active_plugins', static function ( $plugins ) {
	if ( 'tahfeez-path' !== get_option( 'stylesheet' ) || ! in_array( 'tahfeez-path-core/tahfeez-path-core.php', $plugins, true ) ) {
		return $plugins;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$slug = preg_replace( '~^(?:ar|en)(?:/|$)~', '', $path );
	$pages = get_option( 'tp_pages', array() );
	if ( '' !== $slug && ! isset( $pages['en'][ $slug ] ) && ! isset( $pages['ar'][ $slug ] )
		&& ! preg_match( '~^(programs|teachers)/[^/]+$~D', $slug ) ) {
		// Standard paired pages can use custom slugs.
		if ( str_starts_with( $slug, 'wp-' ) || str_contains( $slug, '.' ) ) {
			return $plugins;
		}
		$page = get_page_by_path( $path ) ?: get_page_by_path( $slug );
		if ( ! $page || ! get_post_meta( $page->ID, '_tp_pair', true ) ) {
			return $plugins;
		}
	}
	return array_values( array_diff( $plugins, array( 'translatepress-multilingual/index.php' ) ) );
} );
