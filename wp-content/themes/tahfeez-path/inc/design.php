<?php
/**
 * Block editor design tokens sync and block style registrations.
 */
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Sync Customizer palette overrides into theme.json presets.
 */
add_filter(
	'wp_theme_json_data_theme',
	static function ( $theme_json ) {
		$defaults        = palette();
		$data            = $theme_json->get_data();
		$version         = isset( $data['version'] ) ? (int) $data['version'] : ( defined( 'WP_Theme_JSON::LATEST_SCHEMA' ) ? \WP_Theme_JSON::LATEST_SCHEMA : 2 );
		$raw_palette     = $data['settings']['color']['palette'] ?? array();
		$current_palette = isset( $raw_palette['theme'] ) && is_array( $raw_palette['theme'] )
			? $raw_palette['theme']
			: ( is_array( $raw_palette ) ? $raw_palette : array() );

		$updated_palette = array();
		$changed         = false;

		foreach ( $current_palette as $entry ) {
			if ( ! is_array( $entry ) || empty( $entry['slug'] ) ) {
				continue;
			}
			$slug = $entry['slug'];
			if ( isset( $defaults[ $slug ] ) ) {
				$custom = sanitize_hex_color( get_theme_mod( 'tp_color_' . $slug, $defaults[ $slug ] ) );
				if ( $custom && 0 !== strcasecmp( $custom, (string) ( $entry['color'] ?? '' ) ) ) {
					$entry['color'] = $custom;
					$changed        = true;
				}
			}
			$updated_palette[] = $entry;
		}

		if ( ! $changed ) {
			return $theme_json;
		}

		return $theme_json->update_with(
			array(
				'version'  => $version,
				'settings' => array(
					'color' => array(
						'palette' => $updated_palette,
					),
				),
			)
		);
	}
);

/**
 * Clear compiled global styles cache when Customizer settings are saved.
 */
add_action(
	'customize_save_after',
	static function () {
		if ( function_exists( 'wp_clean_theme_json_cache' ) ) {
			wp_clean_theme_json_cache();
		}
	}
);

/**
 * Register core/group surface styles (styled via CSS .is-style-* classes).
 */
add_action(
	'init',
	static function () {
		if ( ! function_exists( 'register_block_style' ) ) {
			return;
		}

		foreach (
			array(
				'emerald' => __( 'Emerald', 'tahfeez-path' ),
				'cream'   => __( 'Cream', 'tahfeez-path' ),
				'gold'    => __( 'Gold', 'tahfeez-path' ),
			) as $name => $label
		) {
			register_block_style(
				'core/group',
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
);
