<?php
/**
 * DB-free bilingual /en/blog/ and /ar/blog/ routing, post language controls, and SEO metadata.
 */

namespace TahfeezPath\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Returns a normalized post language ('en' or 'ar'), or empty string if unassigned.
 */
function post_language( int $post_id ): string {
	$lang = (string) meta( $post_id, 'language' );
	return in_array( $lang, array( 'en', 'ar' ), true ) ? $lang : '';
}

/**
 * Returns true when a WP post is a published, non-password-protected bilingual article.
 */
function is_blog_post( $post, ?string $lang = null ): bool {
	if ( ! $post instanceof \WP_Post || 'post' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password ) {
		return false;
	}
	$post_lang = post_language( (int) $post->ID );
	if ( '' === $post_lang ) {
		return false;
	}
	return null === $lang || $post_lang === $lang;
}

/**
 * Returns true when the current main request targets a resolved bilingual blog route.
 */
function is_blog_route(): bool {
	global $wp_query;
	return ! is_admin()
		&& $wp_query instanceof \WP_Query
		&& $wp_query->is_main_query()
		&& '1' === (string) $wp_query->get( 'tp_blog' )
		&& ! $wp_query->is_404();
}

/**
 * Returns true when the current main request is the bilingual blog archive.
 */
function is_blog_archive(): bool {
	global $wp_query;
	return is_blog_route() && 'archive' === (string) $wp_query->get( 'tp_blog_view' );
}

/**
 * Returns true when the current main request is a bilingual blog post detail.
 */
function is_blog_single(): bool {
	global $wp_query;
	if ( ! is_blog_route() || 'single' !== (string) $wp_query->get( 'tp_blog_view' ) ) {
		return false;
	}
	$lang = (string) $wp_query->get( 'tp_blog_lang' );
	return is_blog_post( get_queried_object(), $lang );
}

/**
 * Returns the canonical URL for the bilingual blog archive or paginated page.
 */
function blog_url( ?bool $ar = null, int $paged = 1 ): string {
	$is_ar = $ar ?? ( is_blog_route() ? ( 'ar' === (string) get_query_var( 'tp_blog_lang' ) ) : arabic() );
	$path  = $paged > 1 ? 'blog/page/' . $paged : 'blog';
	return academy_url( $is_ar ? 'ar' : 'en', $path );
}

/**
 * Encodes any raw non-ASCII bytes in a slug to WordPress lowercase percent-encoding.
 */
function encode_slug( string $slug ): string {
	return preg_replace_callback(
		'/[^\x21-\x7E]/',
		static fn( array $m ): string => strtolower( rawurlencode( $m[0] ) ),
		$slug
	) ?? $slug;
}

/**
 * Returns the canonical URL for a language-assigned blog post.
 */
function blog_post_url( \WP_Post $post, ?string $lang = null ): string {
	$resolved_lang = $lang ?? post_language( (int) $post->ID );
	if ( ! in_array( $resolved_lang, array( 'en', 'ar' ), true ) ) {
		return (string) get_permalink( $post );
	}
	return academy_url( $resolved_lang, 'blog/' . encode_slug( (string) $post->post_name ) );
}

/**
 * Resolves a valid reciprocal published non-password-protected paired article.
 */
function paired_blog_post( \WP_Post $post ): ?\WP_Post {
	if ( ! is_blog_post( $post ) ) {
		return null;
	}
	$post_lang = post_language( (int) $post->ID );
	$peer_id   = absint( meta( (int) $post->ID, 'pair' ) );
	if ( ! $peer_id || $peer_id === (int) $post->ID ) {
		return null;
	}
	$peer = get_post( $peer_id );
	if ( ! $peer instanceof \WP_Post || ! is_blog_post( $peer ) ) {
		return null;
	}
	if ( absint( meta( $peer_id, 'pair' ) ) !== (int) $post->ID ) {
		return null;
	}
	if ( post_language( $peer_id ) === $post_lang ) {
		return null;
	}
	return $peer;
}

/**
 * Returns the hreflang/canonical target URL for the current blog route in the requested language.
 */
function blog_alternate_url( bool $ar ): string {
	if ( is_blog_archive() ) {
		$current_ar = ( 'ar' === (string) get_query_var( 'tp_blog_lang' ) );
		$paged      = max( 1, (int) get_query_var( 'paged' ) );
		return $ar === $current_ar ? blog_url( $ar, $paged ) : blog_url( $ar, 1 );
	}
	if ( is_blog_single() ) {
		$post = get_queried_object();
		if ( ! $post instanceof \WP_Post || ! is_blog_post( $post ) ) {
			return '';
		}
		$post_ar = ( 'ar' === post_language( (int) $post->ID ) );
		if ( $ar === $post_ar ) {
			return blog_post_url( $post );
		}
		$peer = paired_blog_post( $post );
		return $peer ? blog_post_url( $peer ) : '';
	}
	return '';
}

/**
 * Converts HTML/entity-encoded post text to clean plain text for cards and meta descriptions.
 */
function blog_plain_text( string $text ): string {
	return trim( html_entity_decode( wp_strip_all_tags( strip_shortcodes( $text ) ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Formats a post publication date in English or Arabic.
 */
function blog_post_date( \WP_Post $post, ?bool $ar = null ): string {
	$is_ar = $ar ?? arabic();
	if ( ! $is_ar ) {
		return (string) get_the_date( '', $post );
	}
	$ts = get_post_timestamp( $post );
	if ( ! $ts ) {
		return (string) get_the_date( '', $post );
	}
	$months = array(
		1  => 'يناير',
		2  => 'فبراير',
		3  => 'مارس',
		4  => 'أبريل',
		5  => 'مايو',
		6  => 'يونيو',
		7  => 'يوليو',
		8  => 'أغسطس',
		9  => 'سبتمبر',
		10 => 'أكتوبر',
		11 => 'نوفمبر',
		12 => 'ديسمبر',
	);
	$tz     = wp_timezone();
	$dt     = ( new \DateTimeImmutable( '@' . $ts ) )->setTimezone( $tz );
	$digits = static fn( string $value ): string => strtr(
		$value,
		array( '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩' )
	);
	$day    = $digits( $dt->format( 'j' ) );
	$month  = $months[ (int) $dt->format( 'n' ) ] ?? $dt->format( 'F' );
	$year   = $digits( $dt->format( 'Y' ) );
	return $day . ' ' . $month . ' ' . $year;
}

/**
 * Returns non-default category names for a post.
 *
 * @return list<string>
 */
function blog_post_categories( int $post_id ): array {
	$terms = get_the_terms( $post_id, 'category' );
	if ( ! is_array( $terms ) ) {
		return array();
	}
	$names = array();
	foreach ( $terms as $term ) {
		if ( $term instanceof \WP_Term && 'uncategorized' !== $term->slug ) {
			$names[] = blog_plain_text( $term->name );
		}
	}
	return array_values( array_filter( $names ) );
}

/**
 * Returns up to $limit related published, non-password-protected posts in the same language.
 *
 * @return list<\WP_Post>
 */
function blog_related_posts( \WP_Post $post, int $limit = 3 ): array {
	$lang = post_language( (int) $post->ID );
	if ( '' === $lang || $limit <= 0 ) {
		return array();
	}
	$base = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'has_password'        => false,
		'posts_per_page'      => $limit,
		'post__not_in'        => array( (int) $post->ID ),
		'orderby'             => array( 'date' => 'DESC', 'ID' => 'DESC' ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'meta_query'          => array(
			array(
				'key'   => '_tp_language',
				'value' => $lang,
			),
		),
	);

	$related = array();
	$terms   = get_the_terms( $post->ID, 'category' );
	$cat_ids = array();
	if ( is_array( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( $term instanceof \WP_Term && 'uncategorized' !== $term->slug ) {
				$cat_ids[] = (int) $term->term_id;
			}
		}
	}
	if ( $cat_ids ) {
		$related = get_posts( $base + array( 'category__in' => $cat_ids ) );
	}
	if ( count( $related ) < $limit ) {
		$exclude = array_merge( array( (int) $post->ID ), array_map( static fn( $item ) => (int) $item->ID, $related ) );
		$extra   = get_posts(
			array(
				'post__not_in'   => $exclude,
				'posts_per_page' => $limit - count( $related ),
			) + $base
		);
		$related = array_merge( $related, $extra );
	}
	return array_slice(
		array_values( array_filter( $related, static fn( $item ) => is_blog_post( $item, $lang ) ) ),
		0,
		$limit
	);
}

// Intercept only /blog/, /en/blog/, /ar/blog/, pagination, and /{lang}/blog/{slug}/ via internal request vars (never public query_vars).
add_filter(
	'request',
	static function ( $vars ) {
		global $wp;
		if ( ! is_array( $vars ) ) {
			return $vars;
		}
		unset( $vars['tp_blog'], $vars['tp_blog_view'], $vars['tp_blog_lang'], $vars['tp_blog_redirect'] );
		if (
			is_admin()
			|| ! empty( $vars['preview'] )
			|| ! empty( $vars['feed'] )
			|| ! empty( $vars['embed'] )
			|| ! empty( $vars['tb'] )
			|| ! empty( $vars['page_id'] )
			|| ! isset( $wp->request )
			|| ! is_string( $wp->request )
		) {
			return $vars;
		}

		if ( preg_match( '~^(?:(en|ar)/)?blog(?:/page/([1-9]\d*))?$~D', $wp->request, $match ) ) {
			$prefix         = $match[1] ?? '';
			$needs_redirect = '' === $prefix;
			$lang           = 'ar' === $prefix ? 'ar' : 'en';
			$paged          = isset( $match[2] ) ? max( 1, (int) $match[2] ) : 1;
			if ( 1 === $paged ) {
				$query_paged = ! empty( $vars['paged'] ) ? absint( $vars['paged'] ) : absint( field( 'paged', $_GET ) );
				if ( $query_paged > 1 ) {
					$paged          = $query_paged;
					$needs_redirect = true;
				}
			}
			unset(
				$vars['error'],
				$vars['pagename'],
				$vars['name'],
				$vars['p'],
				$vars['post_type'],
				$vars['attachment'],
				$vars['attachment_id'],
				$vars['category_name'],
				$vars['page'],
				$vars['paged']
			);
			$vars['post_type']    = 'post';
			$vars['paged']        = $paged;
			$vars['tp_blog']      = 1;
			$vars['tp_blog_view'] = 'archive';
			$vars['tp_blog_lang'] = $lang;
			$vars['tp_ar']        = 'ar' === $lang ? 1 : 0;
			if ( $needs_redirect ) {
				$vars['tp_blog_redirect'] = 1;
			}
			return $vars;
		}

		if ( preg_match( '~^(en|ar)/blog/([^/]+)$~D', $wp->request, $match ) ) {
			$lang = $match[1];
			$slug = rawurldecode( $match[2] );
			unset(
				$vars['error'],
				$vars['pagename'],
				$vars['name'],
				$vars['p'],
				$vars['post_type'],
				$vars['attachment'],
				$vars['attachment_id'],
				$vars['category_name'],
				$vars['page'],
				$vars['paged']
			);
			$vars['post_type']    = 'post';
			$vars['name']         = $slug;
			$vars['tp_blog']      = 1;
			$vars['tp_blog_view'] = 'single';
			$vars['tp_blog_lang'] = $lang;
			$vars['tp_ar']        = 'ar' === $lang ? 1 : 0;
			return $vars;
		}

		return $vars;
	},
	20
);

add_action(
	'parse_query',
	static function ( \WP_Query $query ): void {
		if ( ! $query->is_main_query() || '1' !== (string) $query->get( 'tp_blog' ) ) {
			return;
		}
		if ( 'archive' === $query->get( 'tp_blog_view' ) ) {
			$query->is_home              = false;
			$query->is_archive           = true;
			$query->is_post_type_archive = true;
			$query->is_singular          = false;
			$query->is_single            = false;
			$query->is_page              = false;
			$query->is_404               = false;
		} elseif ( 'single' === $query->get( 'tp_blog_view' ) ) {
			$query->is_home     = false;
			$query->is_archive  = false;
			$query->is_singular = true;
			$query->is_single   = true;
			$query->is_page     = false;
			$query->is_404      = false;
		}
	}
);

add_action(
	'pre_get_posts',
	static function ( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || '1' !== (string) $query->get( 'tp_blog' ) ) {
			return;
		}
		$lang = (string) $query->get( 'tp_blog_lang' );
		if ( ! in_array( $lang, array( 'en', 'ar' ), true ) ) {
			return;
		}
		$query->set( 'post_type', 'post' );
		$query->set( 'post_status', 'publish' );
		$query->set( 'has_password', false );
		$query->set( 'ignore_sticky_posts', true );

		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => '_tp_language',
			'value' => $lang,
		);
		$query->set( 'meta_query', $meta_query );

		if ( 'archive' === $query->get( 'tp_blog_view' ) ) {
			$query->set( 'orderby', array( 'date' => 'DESC', 'ID' => 'DESC' ) );
		}
	}
);

add_filter(
	'pre_handle_404',
	static function ( $preempt, $query ) {
		if ( ! ( $query instanceof \WP_Query ) || ! $query->is_main_query() || '1' !== (string) $query->get( 'tp_blog' ) ) {
			return $preempt;
		}
		if ( 'archive' === $query->get( 'tp_blog_view' ) ) {
			$paged = max( 1, (int) $query->get( 'paged' ) );
			if ( 1 === $paged || $query->have_posts() || '1' === (string) $query->get( 'tp_blog_redirect' ) ) {
				status_header( 200 );
				return true;
			}
		}
		return $preempt;
	},
	10,
	2
);

add_action(
	'template_redirect',
	static function (): void {
		if ( '1' === (string) get_query_var( 'tp_blog' ) && is_404() ) {
			remove_action( 'template_redirect', 'wp_old_slug_redirect' );
		}
	},
	1
);

add_action(
	'template_redirect',
	static function (): void {
		if (
			is_404()
			|| is_preview()
			|| is_customize_preview()
			|| is_feed()
			|| is_embed()
			|| is_trackback()
			|| ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true )
		) {
			return;
		}

		$url        = '';
		$strip_keys = array( 'tp_blog', 'tp_blog_view', 'tp_blog_lang', 'tp_blog_redirect', 'paged' );

		if ( is_blog_archive() || ( '1' === (string) get_query_var( 'tp_blog_redirect' ) && 'archive' === (string) get_query_var( 'tp_blog_view' ) ) ) {
			$url = blog_url( 'ar' === (string) get_query_var( 'tp_blog_lang' ), max( 1, (int) get_query_var( 'paged' ) ) );
		} elseif ( is_blog_single() || is_singular( 'post' ) ) {
			$post = get_queried_object();
			if ( $post instanceof \WP_Post && is_blog_post( $post ) ) {
				$url          = blog_post_url( $post );
				$strip_keys[] = 'p';
			}
		}

		if ( ! $url ) {
			return;
		}

		remove_action( 'template_redirect', 'redirect_canonical' );
		$normalize_percent = static fn( string $path ): string => preg_replace_callback(
			'/%[0-9a-fA-F]{2}/',
			static fn( array $m ): string => strtolower( $m[0] ),
			$path
		) ?? $path;
		$req_path          = $normalize_percent( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) );
		$can_path          = $normalize_percent( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		if ( $req_path !== $can_path ) {
			$query = wp_unslash( $_SERVER['QUERY_STRING'] ?? '' );
			if ( '' !== $query ) {
				parse_str( $query, $params );
				foreach ( $strip_keys as $key ) {
					unset( $params[ $key ] );
				}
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
	static fn( $url ) => is_blog_route() ? false : $url
);

add_filter(
	'post_link',
	static function ( $url, $post, $leavename = false ) {
		if ( ! $post instanceof \WP_Post || ! is_blog_post( $post ) ) {
			return $url;
		}
		$lang = post_language( (int) $post->ID );
		if ( $leavename ) {
			return academy_url( $lang, 'blog/%postname%' );
		}
		return blog_post_url( $post, $lang );
	},
	10,
	3
);

add_filter(
	'tp_is_arabic',
	static function ( $fallback ) {
		if ( ! is_admin() && '1' === (string) get_query_var( 'tp_blog' ) ) {
			return 'ar' === (string) get_query_var( 'tp_blog_lang' );
		}
		return $fallback;
	},
	20
);

add_filter(
	'tp_language_link',
	static function ( $link ) {
		if ( is_blog_archive() ) {
			return blog_url( 'ar' !== (string) get_query_var( 'tp_blog_lang' ) );
		}
		if ( is_blog_single() ) {
			$post = get_queried_object();
			if ( $post instanceof \WP_Post && is_blog_post( $post ) ) {
				$target_ar = 'ar' !== post_language( (int) $post->ID );
				$peer      = paired_blog_post( $post );
				return $peer ? blog_post_url( $peer ) : blog_url( $target_ar );
			}
		}
		return $link;
	},
	20
);

add_filter(
	'tp_articles_url',
	static function ( $url = '', $lang = null ): string {
		if ( 'ar' === $lang ) {
			return blog_url( true );
		}
		if ( 'en' === $lang ) {
			return blog_url( false );
		}
		return blog_url();
	},
	10,
	2
);

add_filter(
	'tp_home_articles',
	static function ( $articles, $lang = null ): array {
		$target = in_array( $lang, array( 'en', 'ar' ), true ) ? $lang : ( arabic() ? 'ar' : 'en' );
		$posts  = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'has_password'        => false,
				'posts_per_page'      => 3,
				'orderby'             => array( 'date' => 'DESC', 'ID' => 'DESC' ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'meta_query'          => array(
					array(
						'key'   => '_tp_language',
						'value' => $target,
					),
				),
			)
		);
		$items = array();
		foreach ( $posts as $post ) {
			if ( ! $post instanceof \WP_Post || ! is_blog_post( $post, $target ) ) {
				continue;
			}
			$cats    = blog_post_categories( (int) $post->ID );
			$raw_txt = $post->post_excerpt ?: $post->post_content;
			$items[] = array(
				'id'       => (int) $post->ID,
				'title'    => blog_plain_text( get_the_title( $post ) ) ?: tr( 'Untitled article', 'مقال بدون عنوان' ),
				'url'      => blog_post_url( $post, $target ),
				'excerpt'  => wp_trim_words( blog_plain_text( $raw_txt ), 22 ),
				'category' => $cats[0] ?? '',
				'date'     => blog_post_date( $post, 'ar' === $target ),
			);
		}
		return $items;
	},
	10,
	2
);

add_filter(
	'tp_academy_view',
	static function ( $view ) {
		if ( '' !== $view ) {
			return $view;
		}
		if ( is_blog_archive() ) {
			return 'blog';
		}
		if ( is_blog_single() ) {
			return 'blog-single';
		}
		return $view;
	}
);

add_filter(
	'pre_get_document_title',
	static function ( $title ) {
		if ( is_blog_archive() ) {
			$paged = max( 1, (int) get_query_var( 'paged' ) );
			$label = $paged > 1
				? sprintf( tr( 'Blog · Page %d', 'المدونة · صفحة %d' ), $paged )
				: tr( 'Blog', 'المدونة' );
			return $label . ' · ' . get_bloginfo( 'name' );
		}
		if ( is_blog_single() ) {
			$post_title = blog_plain_text( get_the_title( get_queried_object_id() ) );
			if ( $post_title ) {
				return $post_title . ' · ' . get_bloginfo( 'name' );
			}
		}
		return $title;
	}
);

add_filter(
	'get_canonical_url',
	static function ( $url, $post ) {
		if ( is_blog_single() && $post instanceof \WP_Post && (int) get_queried_object_id() === (int) $post->ID ) {
			return blog_post_url( $post );
		}
		return $url;
	},
	10,
	2
);

add_action(
	'wp_head',
	static function (): void {
		if ( is_blog_archive() ) {
			$paged     = max( 1, (int) get_query_var( 'paged' ) );
			$canonical = blog_url( 'ar' === (string) get_query_var( 'tp_blog_lang' ), $paged );
			if ( 1 === $paged ) {
				$en = blog_url( false );
				$ar = blog_url( true );
				foreach ( array( 'en' => $en, 'ar' => $ar, 'x-default' => $en ) as $lang => $url ) {
					printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $lang ), esc_url( $url ) );
				}
			}
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
			$description = tr(
				'Read articles and practical study guidance on Quran recitation, memorization, and Arabic reading from Tahfeez Path.',
				'اقرأ مقالات وإرشادات عملية لتلاوة القرآن وحفظه وتعلّم العربية من مسار التحفيظ.'
			);
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
			return;
		}

		if ( is_blog_single() && ! post_password_required() ) {
			$post = get_queried_object();
			if ( ! $post instanceof \WP_Post ) {
				return;
			}
			$en = blog_alternate_url( false );
			$ar = blog_alternate_url( true );
			if ( $en && $ar ) {
				foreach ( array( 'en' => $en, 'ar' => $ar, 'x-default' => $en ) as $lang => $url ) {
					printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $lang ), esc_url( $url ) );
				}
			}
			$description = wp_trim_words( blog_plain_text( $post->post_excerpt ?: $post->post_content ), 28 );
			if ( ! $description ) {
				$description = blog_plain_text( get_the_title( $post ) );
			}
			if ( $description ) {
				printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
			}
		}
	},
	4
);

add_action(
	'add_meta_boxes_post',
	static function ( $post ): void {
		if ( $post instanceof \WP_Post && current_user_can( 'edit_post', $post->ID ) ) {
			add_meta_box( 'tp-blog-post', 'Academy blog language', __NAMESPACE__ . '\\blog_meta_box', 'post', 'side' );
		}
	}
);

function blog_meta_box( \WP_Post $post ): void {
	wp_nonce_field( 'tp_blog_post_' . $post->ID, 'tp_blog_nonce' );
	$lang = post_language( (int) $post->ID );
	$pair = absint( meta( (int) $post->ID, 'pair' ) );

	$candidates = get_posts(
		array(
			'post_type'              => 'post',
			'post_status'            => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'exclude'                => array( (int) $post->ID ),
			'numberposts'            => 200,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'ignore_sticky_posts'    => true,
			'update_post_term_cache' => false,
		)
	);
	if ( $pair && ! in_array( $pair, array_map( static fn( $item ) => (int) $item->ID, $candidates ), true ) ) {
		$current_peer = get_post( $pair );
		if ( $current_peer instanceof \WP_Post && 'post' === $current_peer->post_type && 'trash' !== $current_peer->post_status ) {
			array_unshift( $candidates, $current_peer );
		}
	}
	?>
	<p><label for="tp_blog_language">Language / اللغة</label></p>
	<select id="tp_blog_language" name="tp_blog_language" class="widefat">
		<option value="" <?php selected( $lang, '' ); ?>>Unassigned (normal WordPress post)</option>
		<option value="en" <?php selected( $lang, 'en' ); ?>>English (EN)</option>
		<option value="ar" <?php selected( $lang, 'ar' ); ?>>Arabic (AR · RTL)</option>
	</select>
	<p><label for="tp_blog_pair">Paired translation / المقال المقابل</label></p>
	<select id="tp_blog_pair" name="tp_blog_pair" class="widefat">
		<option value="0">—</option>
		<?php foreach ( $candidates as $candidate ) :
			if ( 'publish' !== $candidate->post_status && ! current_user_can( 'edit_post', $candidate->ID ) ) {
				continue;
			}
			$c_lang  = post_language( (int) $candidate->ID );
			$tag     = $c_lang ? strtoupper( $c_lang ) : 'Unassigned';
			$status  = 'publish' !== $candidate->post_status ? ' · ' . $candidate->post_status : '';
			$c_title = blog_plain_text( get_the_title( $candidate ) ) ?: '#' . $candidate->ID;
			?>
			<option value="<?php echo (int) $candidate->ID; ?>" <?php selected( $pair, (int) $candidate->ID ); ?>>
				<?php echo esc_html( $c_title . ' (' . $tag . $status . ')' ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<p class="description">Assign English or Arabic to publish in the bilingual blog. Unassigned posts remain normal WordPress posts.</p>
	<?php
}

add_action(
	'save_post_post',
	static function ( int $id ): void {
		if (
			( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			|| wp_is_post_autosave( $id )
			|| wp_is_post_revision( $id )
			|| ! current_user_can( 'edit_post', $id )
			|| ! wp_verify_nonce( field( 'tp_blog_nonce' ), 'tp_blog_post_' . $id )
			|| ! isset( $_POST['tp_blog_language'] )
		) {
			return;
		}

		$raw_lang = field( 'tp_blog_language' );
		$lang     = in_array( $raw_lang, array( 'en', 'ar' ), true ) ? $raw_lang : '';
		if ( '' !== $lang ) {
			update_post_meta( $id, '_tp_language', $lang );
		} else {
			delete_post_meta( $id, '_tp_language' );
		}

		$old_pair = absint( get_post_meta( $id, '_tp_pair', true ) );
		$new_pair = absint( field( 'tp_blog_pair' ) );

		if ( '' === $lang || $new_pair === $id ) {
			$new_pair = 0;
		}

		if ( $new_pair > 0 ) {
			$peer = get_post( $new_pair );
			if (
				! $peer instanceof \WP_Post
				|| 'post' !== $peer->post_type
				|| 'trash' === $peer->post_status
				|| '' === post_language( $new_pair )
				|| post_language( $new_pair ) === $lang
			) {
				$new_pair = 0;
			}
		}

		if ( $old_pair > 0 && $old_pair !== $new_pair ) {
			if ( absint( get_post_meta( $old_pair, '_tp_pair', true ) ) === $id && current_user_can( 'edit_post', $old_pair ) ) {
				delete_post_meta( $old_pair, '_tp_pair' );
			}
		}

		if ( $new_pair > 0 ) {
			if ( ! current_user_can( 'edit_post', $new_pair ) ) {
				$new_pair = 0;
			} else {
				$peer_old_pair = absint( get_post_meta( $new_pair, '_tp_pair', true ) );
				if ( $peer_old_pair > 0 && $peer_old_pair !== $id ) {
					if ( absint( get_post_meta( $peer_old_pair, '_tp_pair', true ) ) === $new_pair && current_user_can( 'edit_post', $peer_old_pair ) ) {
						delete_post_meta( $peer_old_pair, '_tp_pair' );
					}
				}
				update_post_meta( $id, '_tp_pair', $new_pair );
				update_post_meta( $new_pair, '_tp_pair', $id );
			}
		}
		if ( 0 === $new_pair ) {
			delete_post_meta( $id, '_tp_pair' );
		}
	}
);
