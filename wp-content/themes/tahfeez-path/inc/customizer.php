<?php
namespace TahfeezPath\Theme;
defined( 'ABSPATH' ) || exit;

function copy_schema() {
	static $schema;
	return $schema ??= require __DIR__ . '/home-defaults.php';
}

function copy_text( $id ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( copy_schema() as $section => $fields ) {
			foreach ( $fields as $key => $pair ) {
				$defaults[ $section . '_' . $key ] = $pair;
			}
		}
	}
	$values = get_option( 'tp_home_copy', array() );
	$ar = arabic();
	$value = $values[ $ar ? 'ar' : 'en' ][ $id ] ?? '';
	if ( '' !== trim( $value ) ) {
		return $value;
	}
	if ( 'brand_name' === $id && ! $ar ) {
		return get_bloginfo( 'name' );
	}
	return $defaults[ $id ][ (int) $ar ] ?? '';
}

function stat_defaults() {
	return array( 1 => array( 500, '+' ), 2 => array( 20, '+' ), 3 => array( 15, '+' ), 4 => array( 24, '/7' ) );
}

function statistic( $n ) {
	$stats = get_option( 'tp_home_numbers', array() );
	[ $value, $suffix ] = stat_defaults()[ $n ];
	$value = absint( $stats[ 'value_' . $n ] ?? $value );
	$suffix = $stats[ 'suffix_' . $n ] ?? $suffix;
	printf( '<span class="stat-value" data-count-to="%d" data-count-suffix="%s">%d%s</span>', $value, esc_attr( $suffix ), $value, esc_html( $suffix ) );
}

function media_url( $key, $fallback ) {
	$id = absint( get_theme_mod( 'tp_media_' . $key ) );
	return ( $id ? wp_get_attachment_url( $id ) : '' ) ?: get_theme_file_uri( $fallback );
}

function palette() {
	return array( 'emerald-950' => '#04100C', 'emerald-900' => '#071611', 'gold-500' => '#C9A24A', 'gold-300' => '#E8CC84', 'cream' => '#F6F0DE', 'cream-surface' => '#FCF9EF' );
}

add_action( 'customize_register', static function ( $manager ) {
	$manager->add_panel( 'tp_home', array(
		'title' => 'Tahfeez Path · Homepage', 'priority' => 21,
		'description' => 'Edit a section, preview the result and publish. Clear a text field to restore the supplied wording. Use the language switch in the preview for Arabic.',
	) );
	foreach ( copy_schema() as $section => $fields ) {
		$group = 'tp_' . $section;
		$manager->add_section( $group, array( 'panel' => 'tp_home', 'title' => ucwords( str_replace( '-', ' ', $section ) ) ) );
		foreach ( $fields as $key => $pair ) {
			foreach ( array( 'en', 'ar' ) as $index => $lang ) {
				$id = "tp_home_copy[$lang][{$section}_{$key}]";
				$manager->add_setting( $id, array( 'type' => 'option', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
				$manager->add_control( $id, array(
					'section' => $group, 'label' => ucwords( str_replace( '_', ' ', $key ) ) . ' · ' . strtoupper( $lang ),
					'type' => strlen( $pair[0] ) > 45 ? 'textarea' : 'text',
					'input_attrs' => array( 'placeholder' => $pair[ $index ], 'dir' => $index ? 'rtl' : 'ltr' ),
				) );
			}
		}
	}
	if ( function_exists( 'TahfeezPath\\Core\\icon_choices' ) ) {
		$art = array( 'ijazah' => 'Diploma', 'progress' => 'Steps', 'live-halaqah' => 'Lantern', 'hifz-plan' => 'Compass' );
		foreach ( faculty_highlights() as $key => $default ) {
			$id = 'faculty_icon_' . $key;
			$manager->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => 'sanitize_key' ) );
			$manager->add_control( $id, array(
				'section' => 'tp_faculty', 'label' => ucfirst( $key ) . ' icon',
				'type' => 'select', 'choices' => $art + \TahfeezPath\Core\icon_choices(),
			) );
		}
	}
	$manager->add_section( 'tp_card_links', array(
		'panel' => 'tp_home', 'title' => 'Quick access destinations',
		'description' => 'Paste a page or program link to make a card clickable. Clear to restore its default destination.',
	) );
	for ( $card = 1; $card <= 8; $card++ ) {
		foreach ( array( 'en', 'ar' ) as $index => $lang ) {
			$id = "tp_card_url_{$lang}_{$card}";
			$manager->add_setting( $id, array( 'sanitize_callback' => 'esc_url_raw' ) );
			$manager->add_control( $id, array(
				'section' => 'tp_card_links', 'type' => 'url',
				'label' => $card . ' · ' . copy_schema()['quick-access'][ "card_{$card}_title" ][ $index ] . ' · ' . strtoupper( $lang ),
			) );
		}
	}
	foreach ( array( 'hero' => 'Secondary button', 'learn' => 'Learn button' ) as $key => $label ) {
		foreach ( array( 'en', 'ar' ) as $lang ) {
			$id = "tp_button_url_{$key}_{$lang}";
			$manager->add_setting( $id, array( 'sanitize_callback' => 'esc_url_raw' ) );
			$manager->add_control( $id, array(
				'section' => "tp_$key", 'type' => 'url', 'label' => $label . ' destination · ' . strtoupper( $lang ),
				'description' => 'Leave empty to open the trial dialog or paste the link to a different page.',
			) );
		}
	}
	foreach ( stat_defaults() as $n => $values ) {
		foreach ( array( 'value', 'suffix' ) as $index => $field ) {
			$id = "tp_home_numbers[{$field}_{$n}]";
			$manager->add_setting( $id, array( 'type' => 'option', 'sanitize_callback' => $index ? 'sanitize_text_field' : 'absint', 'default' => $values[ $index ] ) );
			$manager->add_control( $id, array( 'section' => 'tp_milestones', 'type' => $index ? 'text' : 'number', 'label' => "Figure $n · $field" ) );
		}
	}
	$manager->add_section( 'tp_style', array( 'panel' => 'tp_home', 'title' => 'Colors and layout' ) );
	foreach ( palette() as $key => $hex ) {
		$id = 'tp_color_' . $key;
		$manager->add_setting( $id, array( 'sanitize_callback' => 'sanitize_hex_color', 'default' => $hex ) );
		$manager->add_control( new \WP_Customize_Color_Control( $manager, $id, array( 'section' => 'tp_style', 'label' => ucfirst( str_replace( '-', ' ', $key ) ) ) ) );
	}
	foreach ( array( 'programs', 'onboarding', 'teachers', 'grow', 'milestones', 'testimonials', 'articles', 'pricing', 'placement', 'faq', 'final-cta' ) as $key ) {
		$id = 'tp_show_' . $key;
		$manager->add_setting( $id, array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
		$manager->add_control( $id, array( 'section' => 'tp_style', 'label' => 'Show ' . str_replace( '-', ' ', $key ), 'type' => 'checkbox' ) );
	}
	$manager->add_section( 'tp_media', array( 'panel' => 'tp_home', 'title' => 'Art and video' ) );
	$media = array( 'hero_video', 'hero_poster', 'mobile_poster', 'final_door', 'learn_arch', 'learn_teacher', 'learn_student', 'traveler' );
	foreach ( array( 'noorani-qaida', 'tajweed', 'hifz-plan', 'revision', 'live-halaqah', 'ask-ai-tutor', 'progress', 'ijazah', 'plan', 'recite', 'revise', 'test' ) as $icon ) {
		$media[] = 'icon_' . $icon;
	}
	foreach ( $media as $key ) {
		$id = 'tp_media_' . $key;
		$kind = 'hero_video' === $key ? 'video' : 'image';
		$manager->add_setting( $id, array( 'sanitize_callback' => static fn( $v ) => $v && wp_attachment_is( $kind, absint( $v ) ) ? absint( $v ) : 0 ) );
		$manager->add_control( new \WP_Customize_Media_Control( $manager, $id, array( 'section' => 'tp_media', 'mime_type' => $kind, 'label' => ucwords( str_replace( array( '_', '-' ), ' ', $key ) ) ) ) );
	}
} );

add_action( 'wp_enqueue_scripts', static function () {
	$css = '';
	foreach ( palette() as $key => $default ) {
		$color = sanitize_hex_color( get_theme_mod( 'tp_color_' . $key, $default ) );
		if ( $color && $default !== $color ) {
			$css .= "--$key:$color;";
		}
	}
	if ( $css ) {
		wp_add_inline_style( 'tp-wordpress', ':root{' . $css . '}' );
	}
}, 20 );

add_filter( 'tp_home_description', static fn() => copy_text( 'hero_description' ) );

// Navigation shortcuts only load for editors using the live Customizer.
add_action( 'customize_controls_enqueue_scripts', static function () {
	wp_enqueue_script( 'tp-edit-controls', get_theme_file_uri( 'js/edit-controls.js' ), array( 'customize-controls' ), filemtime( get_theme_file_path( 'js/edit-controls.js' ) ), true );
} );

add_action( 'customize_preview_init', static function () {
	wp_enqueue_script( 'tp-edit-preview', get_theme_file_uri( 'js/edit-preview.js' ), array( 'customize-preview' ), filemtime( get_theme_file_path( 'js/edit-preview.js' ) ), true );
} );

add_action( 'admin_bar_menu', static function ( $bar ) {
	if ( is_admin() || ! homepage() || ! current_user_can( 'customize' ) || is_customize_preview() ) {
		return;
	}
	$bar->add_node( array(
		'id' => 'tp-edit-home', 'title' => arabic() ? 'تخصيص الصفحة الرئيسية' : 'Edit homepage design',
		'href' => add_query_arg( array(
			'autofocus[panel]' => 'tp_home',
			'url' => rawurlencode( apply_filters( 'tp_home_url', home_url( '/' ) ) ),
		), wp_customize_url() ),
	) );
}, 90 );
