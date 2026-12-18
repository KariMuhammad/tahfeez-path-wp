<?php
/**
 * DB-free bilingual /en/reviews/ and /ar/reviews/ virtual routing and SEO metadata.
 */

namespace TahfeezPath\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Returns true when the current main request targets the virtual reviews route.
 */
function is_reviews_route(): bool {
	global $wp_query;
	return ! is_admin() && $wp_query instanceof \WP_Query && '1' === (string) $wp_query->get( 'tp_reviews' );
}

/**
 * Returns the canonical URL for the bilingual reviews archive.
 */
function reviews_url( ?bool $ar = null ): string {
	$is_ar = $ar ?? ( is_reviews_route() ? (bool) get_query_var( 'tp_ar' ) : arabic() );
	return academy_url( $is_ar ? 'ar' : 'en', 'reviews' );
}

// Intercept only /reviews/, /en/reviews/, and /ar/reviews/ via an internal request var (never public query_vars).
add_filter(
	'request',
	static function ( $vars ) {
		global $wp;
		if ( ! is_array( $vars ) ) {
			return $vars;
		}
		unset( $vars['tp_reviews'] );
		if (
			is_admin()
			|| ! empty( $vars['preview'] )
			|| ! empty( $vars['feed'] )
			|| ! empty( $vars['page_id'] )
			|| ! isset( $wp->request )
			|| ! is_string( $wp->request )
			|| ! preg_match( '~^(?:(en|ar)/)?reviews$~D', $wp->request, $match )
		) {
			return $vars;
		}
		$lang = $match[1] ?? '';
		unset(
			$vars['error'],
			$vars['pagename'],
			$vars['name'],
			$vars['p'],
			$vars['post_type'],
			$vars['attachment'],
			$vars['attachment_id'],
			$vars['category_name'],
			$vars['page']
		);
		$vars['tp_reviews'] = 1;
		$vars['tp_ar']      = 'ar' === $lang ? 1 : 0;
		return $vars;
	},
	20
);

add_action(
	'parse_query',
	static function ( \WP_Query $query ): void {
		if ( ! $query->is_main_query() || '1' !== (string) $query->get( 'tp_reviews' ) ) {
			return;
		}
		$query->is_home     = false;
		$query->is_archive  = false;
		$query->is_singular = false;
		$query->is_page     = false;
		$query->is_404      = false;
	}
);

add_filter(
	'posts_pre_query',
	static function ( $posts, \WP_Query $query ) {
		if ( $query->is_main_query() && '1' === (string) $query->get( 'tp_reviews' ) ) {
			$query->found_posts   = 0;
			$query->max_num_pages = 0;
			return array();
		}
		return $posts;
	},
	10,
	2
);

add_filter(
	'pre_handle_404',
	static function ( $preempt, $query ) {
		if ( $query instanceof \WP_Query && $query->is_main_query() && '1' === (string) $query->get( 'tp_reviews' ) ) {
			status_header( 200 );
			return true;
		}
		return $preempt;
	},
	10,
	2
);

add_action(
	'template_redirect',
	static function (): void {
		if (
			! is_reviews_route()
			|| is_preview()
			|| is_customize_preview()
			|| is_feed()
			|| is_embed()
			|| is_trackback()
			|| ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true )
		) {
			return;
		}
		$url = reviews_url( (bool) get_query_var( 'tp_ar' ) );
		remove_action( 'template_redirect', 'redirect_canonical' );
		$req_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
		$can_path = wp_parse_url( $url, PHP_URL_PATH );
		if ( $req_path !== $can_path ) {
			$query = wp_unslash( $_SERVER['QUERY_STRING'] ?? '' );
			if ( '' !== $query && preg_match( '/(?:^|&)tp_reviews(?:=|&|$)/', $query ) ) {
				parse_str( $query, $params );
				unset( $params['tp_reviews'] );
				$query = http_build_query( $params, '', '&', PHP_QUERY_RFC3986 );
			}
			wp_safe_redirect( $url . ( $query ? '?' . $query : '' ), 301 );
			exit;
		}
	},
	2
);

add_filter(
	'redirect_canonical',
	static fn( $url ) => is_reviews_route() ? false : $url
);

add_filter(
	'tp_is_arabic',
	static fn( $fallback ) => is_reviews_route() ? (bool) get_query_var( 'tp_ar' ) : $fallback,
	20
);

add_filter(
	'tp_reviews_url',
	static fn(): string => reviews_url()
);

add_filter(
	'tp_academy_view',
	static fn( $view ) => ( '' === $view && is_reviews_route() ) ? 'reviews' : $view
);

add_filter(
	'template_include',
	static function ( $template ) {
		if ( ! is_reviews_route() ) {
			return $template;
		}
		return locate_template( 'template-parts/academy/page.php' ) ?: $template;
	},
	20
);

add_filter(
	'pre_get_document_title',
	static function ( $title ) {
		if ( ! is_reviews_route() ) {
			return $title;
		}
		return tr( 'Student Reviews', 'آراء الطلاب والطالبات' ) . ' · ' . get_bloginfo( 'name' );
	}
);

add_action(
	'wp_head',
	static function (): void {
		if ( ! is_reviews_route() ) {
			return;
		}
		$en        = reviews_url( false );
		$ar        = reviews_url( true );
		$canonical = reviews_url( (bool) get_query_var( 'tp_ar' ) );
		foreach ( array( 'en' => $en, 'ar' => $ar, 'x-default' => $en ) as $lang => $url ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $lang ), esc_url( $url ) );
		}
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
		$description = tr(
			'Read published student and parent reviews of Tahfeez Path one-to-one Quran, Tajweed and Arabic lessons.',
			'اطّلع على آراء الطلاب وأولياء الأمور حول دروس القرآن والتجويد واللغة العربية الفردية في مسار التحفيظ.'
		);
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	},
	4
);
