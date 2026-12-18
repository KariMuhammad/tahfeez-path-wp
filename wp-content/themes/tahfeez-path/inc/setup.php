<?php
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

function arabic() {
	if ( function_exists( 'pll_current_language' ) ) {
		return 'ar' === pll_current_language();
	}
	global $wp;
	if ( is_404() && isset( $wp->request ) && is_string( $wp->request ) && preg_match( '~^(en|ar)(?:/|$)~', $wp->request, $prefix ) ) {
		return apply_filters( 'tp_is_arabic', 'ar' === $prefix[1] );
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
	if ( is_404() ) {
		$fallback = function_exists( 'TahfeezPath\\Core\\page_url' )
			? \TahfeezPath\Core\page_url( 'home', 'ar' === $target )
			: add_query_arg( 'tp_lang', $target, home_url( '/' ) );
		return apply_filters( 'tp_language_link', $fallback );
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

function text( $english, $arabic ) {
	return arabic() ? $arabic : $english;
}

function teacher_placeholder_uri( int $post_id ): string {
	$gender = function_exists( 'TahfeezPath\\Core\\meta' ) ? (string) \TahfeezPath\Core\meta( $post_id, 'gender' ) : '';
	$file   = ( 'Female' === $gender ) ? 'assets/images/teacher-placeholder-female.png' : 'assets/images/teacher-placeholder-male.png';
	return get_theme_file_uri( $file );
}

function program_placeholder_uri(): string {
	return get_theme_file_uri( 'assets/images/program-placeholder.png' );
}

function home_link() {
	$lang  = arabic() ? 'ar' : 'en';
	$pages = get_option( 'tp_pages', array() );
	$id    = absint( $pages[ $lang ]['home'] ?? 0 );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return function_exists( 'TahfeezPath\\Core\\page_url' )
			? \TahfeezPath\Core\page_url( 'home', arabic() )
			: get_permalink( $id );
	}
	if ( ! arabic() && get_option( 'page_on_front' ) ) {
		return home_url( '/' );
	}
	return arabic() ? add_query_arg( 'tp_lang', 'ar', home_url( '/' ) ) : home_url( '/' );
}

function page_destination( $key, $fallback_anchor = '' ) {
	if ( 'home' === $key ) {
		return home_link();
	}
	$lang  = arabic() ? 'ar' : 'en';
	$pages = get_option( 'tp_pages', array() );
	$id    = absint( $pages[ $lang ][ $key ] ?? 0 );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return function_exists( 'TahfeezPath\\Core\\page_url' )
			? \TahfeezPath\Core\page_url( $key, arabic() )
			: get_permalink( $id );
	}
	if ( 'book-free-trial' === $key ) {
		return booking_url();
	}
	if ( 'footer-contact' === $fallback_anchor ) {
		return '#footer-contact';
	}
	if ( $fallback_anchor ) {
		return ( homepage() ? '' : home_link() ) . '#' . $fallback_anchor;
	}
	return home_link();
}

function is_current_role( $role ) {
	if ( 'home' === $role ) {
		return homepage();
	}
	if ( ! is_page() ) {
		return false;
	}
	if ( function_exists( 'TahfeezPath\\Core\\page_key' ) ) {
		$key = \TahfeezPath\Core\page_key();
		if ( $key ) {
			return $role === $key;
		}
	}
	$id   = get_queried_object_id();
	$meta = get_post_meta( $id, '_tp_page', true );
	if ( $meta ) {
		return $role === $meta;
	}
	$lang  = arabic() ? 'ar' : 'en';
	$pages = get_option( 'tp_pages', array() );
	return (int) ( $pages[ $lang ][ $role ] ?? 0 ) === (int) $id;
}

function program_links() {
	if ( function_exists( 'TahfeezPath\\Core\\records' ) ) {
		$posts = \TahfeezPath\Core\records( 'tp_program' );
	} elseif ( post_type_exists( 'tp_program' ) ) {
		$posts = get_posts(
			array(
				'post_type'    => 'tp_program',
				'post_status'  => 'publish',
				'numberposts'  => -1,
				'orderby'      => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
				'has_password' => false,
			)
		);
	} else {
		return array();
	}
	$items = array();
	foreach ( $posts as $post ) {
		$title = function_exists( 'TahfeezPath\\Core\\translated' )
			? \TahfeezPath\Core\translated( $post, 'title' )
			: ( arabic() && get_post_meta( $post->ID, '_tp_ar_title', true ) ? get_post_meta( $post->ID, '_tp_ar_title', true ) : get_the_title( $post ) );
		$url = function_exists( 'TahfeezPath\\Core\\local_url' )
			? \TahfeezPath\Core\local_url( $post, arabic() )
			: get_permalink( $post );
		$items[] = array(
			'id'      => $post->ID,
			'title'   => $title,
			'url'     => $url,
			'current' => is_singular( 'tp_program' ) && (int) get_queried_object_id() === (int) $post->ID,
		);
	}
	return $items;
}

function location( $key ) {
	if ( 'primary' === $key && ! homepage() && ( has_nav_menu( 'inner' ) || ( arabic() && has_nav_menu( 'inner_ar' ) ) ) ) {
		$key = 'inner';
	}
	return arabic() && has_nav_menu( $key . '_ar' ) ? $key . '_ar' : $key;
}

function is_unchanged_seeded_inner_menu( $loc ) {
	if ( ! in_array( $loc, array( 'inner', 'inner_ar' ), true ) ) {
		return false;
	}
	$locations = get_nav_menu_locations();
	$menu_id   = absint( $locations[ $loc ] ?? 0 );
	if ( ! $menu_id ) {
		return false;
	}
	$items = wp_get_nav_menu_items( $menu_id, array( 'update_post_term_cache' => false ) );
	if ( ! is_array( $items ) || 6 !== count( $items ) ) {
		return false;
	}
	$items     = array_values( $items );
	$is_ar     = ( 'inner_ar' === $loc );
	$lang      = $is_ar ? 'ar' : 'en';
	$pages     = get_option( 'tp_pages', array() );
	$keys      = array( 'programs', 'teachers', 'pricing', 'about', 'faq', 'contact' );
	$short     = array( 'teachers' => 'Teachers', 'pricing' => 'Pricing', 'about' => 'About', 'faq' => 'FAQ', 'contact' => 'Contact' );
	$page_defs = function_exists( 'TahfeezPath\\Core\\page_list' ) ? \TahfeezPath\Core\page_list() : array(
		'programs' => array( 'Programs', 'البرامج' ),
		'teachers' => array( 'Our teachers', 'المعلمون والمعلمات' ),
		'pricing'  => array( 'Lesson plans', 'خطط الدراسة' ),
		'about'    => array( 'About the academy', 'عن الأكاديمية' ),
		'faq'      => array( 'Frequently asked questions', 'الأسئلة الشائعة' ),
		'contact'  => array( 'Contact admissions', 'تواصل مع القبول' ),
	);

	foreach ( $keys as $index => $key ) {
		$item        = $items[ $index ];
		$expected_id = absint( $pages[ $lang ][ $key ] ?? 0 );
		if ( ! $expected_id ) {
			return false;
		}
		$expected_title = ( ! $is_ar && isset( $short[ $key ] ) )
			? $short[ $key ]
			: ( $page_defs[ $key ][ $is_ar ? 1 : 0 ] ?? '' );
		if (
			'post_type' !== ( $item->type ?? '' )
			|| 'page' !== ( $item->object ?? '' )
			|| (int) ( $item->object_id ?? 0 ) !== $expected_id
			|| 0 !== (int) ( $item->menu_item_parent ?? 0 )
			|| trim( (string) ( $item->title ?? '' ) ) !== trim( (string) $expected_title )
		) {
			return false;
		}
	}

	return true;
}

function has_custom_primary_menu() {
	$loc = location( 'primary' );
	if ( ! has_nav_menu( $loc ) ) {
		return false;
	}
	return ! is_unchanged_seeded_inner_menu( $loc );
}

class Primary_Menu_Walker extends \Walker_Nav_Menu {
	private bool $open_disclosure = false;
	private ?object $overview_item = null;

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== $depth ) {
			return;
		}
		$output .= '<ul class="nav-submenu">';
		if ( $this->overview_item ) {
			$item        = $this->overview_item;
			$classes     = empty( $item->classes ) ? array() : (array) $item->classes;
			$is_current  = in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true );
			$atts        = array(
				'class'        => 'nav-submenu__link',
				'title'        => ! empty( $item->attr_title ) ? $item->attr_title : '',
				'target'       => ! empty( $item->target ) ? $item->target : '',
				'rel'          => ! empty( $item->xfn ) ? $item->xfn : ( '_blank' === ( $item->target ?? '' ) ? 'noopener' : '' ),
				'href'         => ! empty( $item->url ) ? $item->url : '',
				'aria-current' => $is_current ? 'page' : '',
			);
			$atts        = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, 1 );
			$attr_string = '';
			foreach ( $atts as $attr => $value ) {
				if ( '' !== (string) $value && null !== $value && is_scalar( $value ) ) {
					$value        = 'href' === $attr ? esc_url( $value ) : esc_attr( $value );
					$attr_string .= ' ' . $attr . '="' . $value . '"';
				}
			}
			$title   = apply_filters( 'the_title', $item->title, $item->ID );
			$title   = apply_filters( 'nav_menu_item_title', $title, $item, $args, 1 );
			$output .= '<li class="nav-submenu__overview"><a' . $attr_string . '>' . esc_html( $title ) . '</a></li>';
			$this->overview_item = null;
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== $depth ) {
			return;
		}
		$output .= '</ul>';
		if ( $this->open_disclosure ) {
			$output .= '</details>';
			$this->open_disclosure = false;
		}
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$menu_item    = $data_object;
		$has_children = 0 === $depth && is_object( $args ) && ! empty( $args->walker->has_children );
		$classes      = empty( $menu_item->classes ) ? array() : (array) $menu_item->classes;
		$classes[]    = 'menu-item-' . $menu_item->ID;
		if ( $has_children ) {
			$classes[] = 'nav-item';
			$classes[] = 'nav-item--has-children';
		}
		$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $menu_item, $args, $depth ) );
		$id          = apply_filters( 'nav_menu_item_id', 'menu-item-' . $menu_item->ID, $menu_item, $args, $depth );
		$id_attr     = $id ? ' id="' . esc_attr( $id ) . '"' : '';
		$output     .= '<li' . $id_attr . ' class="' . esc_attr( $class_names ) . '">';

		$title = apply_filters( 'the_title', $menu_item->title, $menu_item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $menu_item, $args, $depth );

		if ( $has_children ) {
			$this->open_disclosure = true;
			$url                   = trim( (string) $menu_item->url );
			$this->overview_item   = ( '' !== $url && '#' !== $url ) ? $menu_item : null;
			$is_active             = (bool) array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_item' ), $classes );
			$item_output           = '<details class="nav-disclosure' . ( $is_active ? ' is-current' : '' ) . '" name="tp-nav-menu">'
				. '<summary class="nav-disclosure__trigger"><span>' . esc_html( $title ) . '</span>'
				. '<svg class="nav-disclosure__chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">'
				. '<path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" /></svg></summary>';
			$output               .= apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );
			return;
		}

		$is_current = in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true );
		$atts       = array(
			'class'        => $depth > 0 ? 'nav-submenu__link' : 'nav-link',
			'title'        => ! empty( $menu_item->attr_title ) ? $menu_item->attr_title : '',
			'target'       => ! empty( $menu_item->target ) ? $menu_item->target : '',
			'rel'          => ! empty( $menu_item->xfn ) ? $menu_item->xfn : ( '_blank' === ( $menu_item->target ?? '' ) ? 'noopener' : '' ),
			'href'         => ! empty( $menu_item->url ) ? $menu_item->url : '',
			'aria-current' => $is_current ? 'page' : '',
		);
		$atts        = apply_filters( 'nav_menu_link_attributes', $atts, $menu_item, $args, $depth );
		$attr_string = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' !== (string) $value && null !== $value && is_scalar( $value ) ) {
				$value        = 'href' === $attr ? esc_url( $value ) : esc_attr( $value );
				$attr_string .= ' ' . $attr . '="' . $value . '"';
			}
		}
		$item_output  = ( $args->before ?? '' ) . '<a' . $attr_string . '>' . ( $args->link_before ?? '' ) . esc_html( $title ) . ( $args->link_after ?? '' ) . '</a>' . ( $args->after ?? '' );
		$output      .= apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		if ( 0 === $depth && $this->open_disclosure ) {
			$output               .= '</details>';
			$this->open_disclosure = false;
			$this->overview_item   = null;
		}
		$output .= '</li>';
	}
}

function menu( $location ) {
	$base     = $location;
	$location = location( $location );
	$args     = array(
		'theme_location' => $location,
		'container'      => false,
		'items_wrap'     => '%3$s',
		'depth'          => 'primary' === $base ? 2 : 1,
		'fallback_cb'    => false,
	);
	if ( 'primary' === $base ) {
		$args['walker'] = new Primary_Menu_Walker();
	}
	wp_nav_menu( $args );
}

function normalize_nav_url( $url ) {
	return untrailingslashit( (string) $url );
}

function footer_buckets() {
	$link_li = static function ( $url, $label, $attrs = '' ) {
		return '<li><a href="' . esc_url( $url ) . '"' . $attrs . '>' . esc_html( $label ) . '</a></li>';
	};

	if ( has_nav_menu( location( 'path' ) ) ) {
		ob_start();
		menu( 'path' );
		$academy_html = ob_get_clean();
	} else {
		$academy_html = implode(
			"\n",
			array(
				$link_li( home_link(), text( 'Home', 'الرئيسية' ) ),
				$link_li( page_destination( 'about', 'learn' ), text( 'About', 'عن الأكاديمية' ) ),
				$link_li( page_destination( 'teachers', 'learn' ), text( 'Teachers', 'المعلمون' ) ),
				$link_li( page_destination( 'pricing', 'quick-access' ), text( 'Pricing', 'الأسعار' ) ),
				$link_li( page_destination( 'contact', 'footer-contact' ), text( 'Contact', 'تواصل معنا' ) ),
			)
		);
	}

	$programs_url   = page_destination( 'programs', 'quick-access' );
	$programs_items = array( $link_li( $programs_url, text( 'All Programs', 'جميع البرامج' ) ) );
	$live_programs  = program_links();
	if ( $live_programs ) {
		foreach ( $live_programs as $program ) {
			$programs_items[] = $link_li( $program['url'], $program['title'] );
		}
	} else {
		$programs_items[] = $link_li( ( homepage() ? '' : home_link() ) . '#quick-access', text( 'Eight Gateways', 'ثماني بوابات' ) );
		$programs_items[] = $link_li( ( homepage() ? '' : home_link() ) . '#learn', text( 'Learn Face-to-Face', 'تعلّم مباشرة' ) );
		$programs_items[] = $link_li( ( homepage() ? '' : home_link() ) . '#memorize', text( '4-Beat Hifz Cycle', 'دورة الحفظ الرباعية' ) );
	}

	$mushaf_anchor = get_theme_mod( 'tp_show_grow', true ) ? 'grow' : 'quick-access';
	$library_url   = page_destination( 'library', 'quick-access' );
	$mushaf_url    = page_destination( 'mushaf', $mushaf_anchor );
	$reviews_url   = apply_filters( 'tp_reviews_url', '' );
	if ( ! $reviews_url ) {
		$reviews_anchor = get_theme_mod( 'tp_show_testimonials', true ) ? 'stories' : 'quick-access';
		$reviews_url    = ( homepage() ? '' : home_link() ) . '#' . $reviews_anchor;
	}
	$faq_url       = page_destination( 'faq', 'memorize' );
	$blog_url      = apply_filters( 'tp_articles_url', '', arabic() ? 'ar' : 'en' ) ?: home_link();

	$resources_items = array(
		normalize_nav_url( $library_url ) => $link_li( $library_url, text( 'Educational Library', 'المكتبة التعليمية' ) ),
		normalize_nav_url( $mushaf_url )  => $link_li( $mushaf_url, text( 'Digital Mushaf', 'المصحف الرقمي' ) ),
		normalize_nav_url( $reviews_url ) => $link_li( $reviews_url, text( 'Reviews', 'آراء الطلاب' ) ),
		normalize_nav_url( $faq_url )     => $link_li( $faq_url, text( 'FAQ', 'الأسئلة الشائعة' ) ),
		normalize_nav_url( $blog_url )    => $link_li( $blog_url, text( 'Blog', 'المدونة' ) ),
	);

	$policy_links   = (array) apply_filters( 'tp_policy_links', array() );
	$policies_items = array();
	foreach ( $policy_links as $label => $url ) {
		$policies_items[ normalize_nav_url( $url ) ] = $link_li( $url, $label );
	}

	$policy_urls = array_keys( $policies_items );
	foreach ( array( 'privacy-policy', 'terms', 'refund-reschedule' ) as $policy_key ) {
		$candidate = normalize_nav_url( page_destination( $policy_key ) );
		if ( $candidate && ! in_array( $candidate, $policy_urls, true ) ) {
			$policy_urls[] = $candidate;
		}
	}

	$resource_urls = array_keys( $resources_items );
	$programs_norm = normalize_nav_url( $programs_url );
	$extra_tracks  = array();

	if ( has_nav_menu( location( 'tracks' ) ) ) {
		ob_start();
		menu( 'tracks' );
		$tracks_html = ob_get_clean();
		if ( preg_match_all( '~<li\b[^>]*>.*?</li>~is', $tracks_html, $matches ) ) {
			foreach ( $matches[0] as $li ) {
				$href = '';
				if ( preg_match( '~\bhref=(["\'])(.*?)\1~i', $li, $href_match ) ) {
					$href = html_entity_decode( $href_match[2], ENT_QUOTES, 'UTF-8' );
				}
				$norm = normalize_nav_url( $href );
				if ( $norm && in_array( $norm, $policy_urls, true ) ) {
					$policies_items[ $norm ] = $li;
				} elseif ( $norm && in_array( $norm, $resource_urls, true ) ) {
					$resources_items[ $norm ] = $li;
				} elseif ( $norm && $norm === $programs_norm ) {
					continue;
				} else {
					$extra_tracks[] = $li;
				}
			}
		}
	}

	if ( ! $policies_items ) {
		$policies_items['booking'] = $link_li( booking_url(), text( 'Placement & Rescheduling', 'تحديد المستوى وتغيير الموعد' ), ' data-open-trial' );
		$policies_items['support'] = $link_li( contact_url(), text( 'Admissions Support', 'دعم القبول' ), ' target="_blank" rel="noopener noreferrer"' );
	}

	return array(
		'academy'   => $academy_html,
		'programs'  => implode( "\n", array_merge( $programs_items, $extra_tracks ) ),
		'resources' => implode( "\n", $resources_items ),
		'policies'  => implode( "\n", $policies_items ),
	);
}
