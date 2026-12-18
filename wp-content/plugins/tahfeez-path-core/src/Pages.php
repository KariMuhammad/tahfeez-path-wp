<?php
namespace TahfeezPath\Core;
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/Reviews.php';
require_once __DIR__ . '/Blog.php';

function arabic() {
	global $wp;
	if ( isset( $wp->request ) && preg_match( '~^(en|ar)(/|$)~', $wp->request, $prefix ) ) {
		return 'ar' === $prefix[1];
	}
	if ( 'ar' === field( 'tp_lang', $_GET ) || get_query_var( 'tp_ar' ) ) {
		return true;
	}
	return is_page() && 'ar' === meta( get_queried_object_id(), 'language' );
}

function tr( $english, $arabic ) {
	return arabic() ? $arabic : $english;
}

function page_key() {
	if ( ! is_page() ) {
		return '';
	}
	$id = get_queried_object_id();
	return meta( $id, 'page' ) ?: ( in_array( get_post_field( 'post_name', $id ), excluded(), true ) ? get_post_field( 'post_name', $id ) : '' );
}

function academy_url( $lang, $path = '' ) {
	return home_url( '/' . $lang . '/' . ( $path ? trim( $path, '/' ) . '/' : '' ) );
}

function page_url( $key, $ar = null ) {
	$lang = ( $ar ?? arabic() ) ? 'ar' : 'en';
	return academy_url( $lang, 'home' === $key ? '' : $key );
}

function local_url( $post, $ar ) {
	return academy_url( $ar ? 'ar' : 'en', ( 'tp_program' === $post->post_type ? 'programs/' : 'teachers/' ) . $post->post_name );
}

// Resolve assigned pages by ID, including existing pages without role metadata.
function academy_page_path( $id ) {
	foreach ( get_option( 'tp_pages', array() ) as $lang => $map ) {
		$key = array_search( (int) $id, array_map( 'intval', $map ), true );
		if ( false !== $key ) {
			return array( $lang, $key );
		}
	}
	if ( meta( $id, 'pair' ) ) {
		return array( 'ar' === meta( $id, 'language' ) ? 'ar' : 'en', preg_replace( '~^(en|ar)/~', '', get_page_uri( $id ) ) );
	}
	return null;
}

add_filter( 'page_link', static function ( $url, $id ) {
	$route = academy_page_path( $id );
	return $route && 'publish' === get_post_status( $id ) ? academy_url( $route[0], 'home' === $route[1] ? '' : $route[1] ) : $url;
}, 10, 2 );

add_filter( 'post_type_link', static function ( $url, $post ) {
	return in_array( $post->post_type, array( 'tp_program', 'tp_teacher' ), true ) && 'publish' === $post->post_status ? local_url( $post, false ) : $url;
}, 10, 2 );

// Resolve only academy routes. Leave WooCommerce, WordPress endpoints and unrelated pages alone.
add_filter( 'request', static function ( $vars ) {
	global $wp;
	if ( is_admin() || ! empty( $vars['preview'] ) || ! preg_match( '~^(en|ar)(?:/(.*))?$~D', $wp->request, $match ) ) {
		return $vars;
	}
	$lang = $match[1];
	$path = $match[2] ?? '';
	$key = '' === $path ? 'home' : $path;
	$id = get_option( 'tp_pages', array() )[ $lang ][ $key ] ?? 0;
	if ( ! $id && $path ) {
		foreach ( array( $wp->request, $path ) as $candidate ) {
			$page = get_page_by_path( $candidate );
			if ( $page && academy_page_path( $page->ID ) === array( $lang, $path ) ) {
				$id = $page->ID;
				break;
			}
		}
	}
	if ( $id && 'publish' !== get_post_status( $id ) ) {
		return array( 'error' => '404' );
	}
	if ( $id ) {
		unset( $vars['error'], $vars['pagename'], $vars['name'], $vars['p'], $vars['post_type'], $vars['attachment'], $vars['attachment_id'] );
		$vars['page_id'] = $id;
		$vars['tp_ar'] = 'ar' === $lang ? 1 : 0;
	}
	return $vars;
} );

add_action( 'template_redirect', static function () {
	global $wp;
	if ( is_preview() || is_customize_preview() || is_feed() || is_embed() || is_trackback() || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
		return;
	}
	$url = '';
	if ( is_page() && academy_page_path( get_queried_object_id() ) ) {
		$url = get_permalink();
	} elseif ( is_singular( array( 'tp_program', 'tp_teacher' ) ) ) {
		$url = local_url( get_queried_object(), arabic() );
	} elseif ( is_front_page() && '' === $wp->request ) {
		$url = page_url( 'home', false );
	}
	if ( ! $url ) {
		return;
	}
	remove_action( 'template_redirect', 'redirect_canonical' );
	if ( wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) !== wp_parse_url( $url, PHP_URL_PATH ) ) {
		$query = wp_unslash( $_SERVER['QUERY_STRING'] ?? '' );
		wp_safe_redirect( $url . ( $query ? '?' . $query : '' ), 301 );
		exit;
	}
}, 2 );

function alternate( $ar ) {
	if ( is_reviews_route() ) {
		return reviews_url( $ar );
	}
	if ( is_blog_route() ) {
		return blog_alternate_url( $ar );
	}
	if ( is_singular( array( 'tp_program', 'tp_teacher' ) ) ) {
		return local_url( get_queried_object(), $ar );
	}
	$key = is_front_page() ? 'home' : page_key();
	if ( ! $key && is_page() && ! meta( get_queried_object_id(), 'pair' ) ) {
		$key = academy_page_path( get_queried_object_id() )[1] ?? '';
	}
	if ( ! $key ) {
		return is_page() ? paired_url( get_queried_object_id(), $ar ) : '';
	}
	$pages = get_option( 'tp_pages', array() );
	$id = $pages[ $ar ? 'ar' : 'en' ][ $key ] ?? 0;
	return ( 'home' === $key && ! $ar ) || ( $id && 'publish' === get_post_status( $id ) ) ? page_url( $key, $ar ) : '';
}

function paired_url( $id, $ar ) {
	$peer = absint( meta( $id, 'pair' ) );
	if ( ! $peer || 'page' !== get_post_type( $peer ) || 'publish' !== get_post_status( $peer )
		|| get_post_field( 'post_password', $peer ) || absint( meta( $peer, 'pair' ) ) !== $id
		|| meta( $peer, 'page' ) || get_post_field( 'post_password', $id ) || 'publish' !== get_post_status( $id )
		|| ( 'ar' === meta( $peer, 'language' ) ) === ( 'ar' === meta( $id, 'language' ) ) ) {
		return '';
	}
	return get_permalink( $ar === ( 'ar' === meta( $id, 'language' ) ) ? $id : $peer );
}

add_filter( 'tp_managed_page', static fn() => (bool) page_key() && ! in_array( page_key(), array( 'library', 'mushaf' ), true ) );
add_filter( 'wp_nav_menu_objects', static function ( $items ) {
	return array_filter( $items, static fn( $item ) => 'page' !== $item->object
		|| ! academy_page_path( $item->object_id ) || 'publish' === get_post_status( $item->object_id ) );
} );

add_filter( 'tp_policy_links', static function () {
	$pages = get_option( 'tp_pages', array() )[ arabic() ? 'ar' : 'en' ] ?? array();
	$labels = array(
		'privacy-policy' => tr( 'Privacy', 'الخصوصية' ),
		'terms' => tr( 'Terms', 'الشروط' ),
		'refund-reschedule' => tr( 'Refunds and rescheduling', 'الاسترداد وتغيير الموعد' ),
	);
	$links = array();
	foreach ( $labels as $key => $label ) {
		if ( ! empty( $pages[ $key ] ) && 'publish' === get_post_status( $pages[ $key ] ) ) {
			$links[ $label ] = page_url( $key );
		}
	}
	return $links;
} );

function routes() {
	foreach ( array( 'programs' => 'tp_program', 'teachers' => 'tp_teacher' ) as $slug => $type ) {
		add_rewrite_rule( '^en/' . $slug . '/([^/]+)/?$', 'index.php?post_type=' . $type . '&name=$matches[1]', 'top' );
		add_rewrite_rule( '^ar/' . $slug . '/([^/]+)/?$', 'index.php?post_type=' . $type . '&name=$matches[1]&tp_ar=1', 'top' );
	}
}
add_action( 'init', __NAMESPACE__ . '\\routes' );
add_filter( 'query_vars', static fn( $vars ) => array_merge( $vars, array( 'tp_ar' ) ) );
add_filter( 'redirect_canonical', static fn( $url ) => get_query_var( 'tp_ar' ) && is_singular( array( 'tp_teacher', 'tp_program' ) ) ? false : $url );
add_filter( 'tp_is_arabic', static fn( $fallback ) => ( is_page() && academy_page_path( get_queried_object_id() ) ) || page_key() || is_singular( array( 'tp_program', 'tp_teacher' ) ) ? arabic() : ( arabic() || $fallback ) );
add_filter( 'tp_home_view', static fn( $front ) => $front || 'home' === page_key() );
add_filter( 'tp_language_link', static function ( $link ) {
	if ( is_page() && academy_page_path( get_queried_object_id() ) ) {
		return alternate( ! arabic() ) ?: page_url( 'home', ! arabic() );
	}
	return alternate( ! arabic() ) ?: $link;
} );
add_filter( 'tp_home_url', static fn( $url ) => alternate_home() ?: $url );
function alternate_home() {
	return page_url( 'home', arabic() );
}
add_filter( 'tp_booking_url', static function ( $fallback ) {
	$pages = get_option( 'tp_pages', array() );
	$id = $pages[ arabic() ? 'ar' : 'en' ]['book-free-trial'] ?? 0;
	return $id && 'publish' === get_post_status( $id ) ? page_url( 'book-free-trial' ) : $fallback;
} );

add_filter( 'template_include', static function ( $template ) {
	$key = page_key();
	if ( in_array( $key, array( 'library', 'mushaf' ), true ) && ! get_page_template_slug( get_queried_object_id() ) ) {
		return locate_template( 'page-templates/study.php' ) ?: $template;
	}
	if ( ! $key ) {
		return $template;
	}
	$file = match ( $key ) {
		'home' => 'front-page.php',
		'privacy-policy', 'terms', 'refund-reschedule' => 'page-templates/legal.php',
		default => 'page-templates/' . sanitize_key( $key ) . '.php',
	};
	return locate_template( $file ) ?: $template;
} );

add_filter( 'pre_get_document_title', static function ( $title ) {
	if ( is_singular( array( 'tp_program', 'tp_teacher' ) ) ) {
		return translated( get_queried_object(), 'title' ) . ' · ' . get_bloginfo( 'name' );
	}
	return $title;
} );

add_filter( 'get_canonical_url', static function ( $url, $post ) {
	if ( get_queried_object_id() === $post->ID && ( page_key() || is_singular( array( 'tp_program', 'tp_teacher' ) ) ) ) {
		return alternate( arabic() ) ?: $url;
	}
	return $url;
}, 10, 2 );

add_action( 'wp_head', static function () {
	if ( ( is_singular() && post_password_required() ) || ( ! is_front_page() && ! is_page() && ! is_singular( array( 'tp_program', 'tp_teacher' ) ) ) ) {
		return;
	}
	$en = alternate( false );
	$ar = alternate( true );
	if ( $en && $ar && ( ! is_page() || ( ! meta( get_queried_object_id(), 'noindex' ) && ! meta( absint( meta( get_queried_object_id(), 'pair' ) ), 'noindex' ) ) ) ) {
		foreach ( array( 'en' => $en, 'ar' => $ar, 'x-default' => $en ) as $lang => $url ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $lang ), esc_url( $url ) );
		}
	}
	if ( is_front_page() && ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $en ) );
	}
	if ( is_front_page() || 'home' === page_key() ) {
		$description = apply_filters( 'tp_home_description', tr( 'Live one-to-one Quran, Tajweed and Arabic literacy classes. Book a free placement session.', 'تعليم القرآن والتجويد واللغة العربية في حصص فردية مباشرة. احجز جلسة مجانية لتحديد المستوى.' ) );
	} else {
		$p = get_queried_object();
		$description = is_page() ? ( meta( $p->ID, 'description' ) ?: ( $p->post_excerpt ?: $p->post_content ) ) : translated( $p, 'body' );
	}
	$description = trim( wp_strip_all_tags( strip_shortcodes( $description ) ) );
	if ( ! $description && is_page() ) {
		$description = get_the_title( get_queried_object_id() );
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( is_page() && meta( get_queried_object_id(), 'description' ) ? $description : wp_trim_words( $description, 28 ) ) );
}, 4 );

function excluded() {
	return array( 'login', 'register', 'forgot-password', 'account-status', 'student-dashboard', 'teacher-portal' );
}

add_filter( 'wp_robots', static function ( $robots ) {
	if ( ( is_page() && meta( get_queried_object_id(), 'noindex' ) ) || in_array( page_key(), excluded(), true ) || isset( $_GET['tp_result'] ) || ( is_singular() && meta( get_queried_object_id(), 'demo' ) ) ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
	}
	return $robots;
} );

add_filter( 'wp_sitemaps_posts_query_args', static function ( $args, $type ) {
	if ( in_array( $type, array( 'page', 'tp_program', 'tp_teacher' ), true ) ) {
		$args['meta_query'][] = array( 'key' => '_tp_demo', 'compare' => 'NOT EXISTS' );
		if ( 'page' === $type ) {
			$args['meta_query'][] = array( 'key'=>'_tp_noindex', 'compare'=>'NOT EXISTS' );
			$hidden = get_posts( array(
				'post_type' => 'page', 'post_name__in' => excluded(), 'fields' => 'ids',
				'numberposts' => -1, 'suppress_filters' => true,
			) );
			$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $hidden );
		}
		$args['meta_query'][] = array( 'relation' => 'OR',
			array( 'key' => '_tp_page', 'compare' => 'NOT EXISTS' ),
			array( 'key' => '_tp_page', 'compare' => 'NOT IN', 'value' => excluded() ),
		);
	}
	return $args;
}, 10, 2 );

add_action( 'add_meta_boxes_page', static function () {
	if ( current_user_can( 'manage_options' ) ) {
		add_meta_box( 'tp-page-role', 'Academy page', __NAMESPACE__ . '\\role_box', 'page', 'side' );
	}
} );

function role_box( $post ) {
	wp_nonce_field( 'tp_page_' . $post->ID, 'tp_role_nonce' );
	?>
	<p><label for="tp_role">Display as</label></p>
	<select id="tp_role" name="tp_role" class="widefat">
	<option value="">Standard page</option>
	<?php foreach ( page_list() as $key => $names ) : ?>
		<option value="<?php echo esc_attr( $key ); ?>" <?php selected( meta( $post->ID, 'page' ), $key ); ?>><?php echo esc_html( $names[0] ); ?></option>
	<?php endforeach; ?>
	</select>
	<p><label><input type="checkbox" id="tp_ar_page" name="tp_ar_page" value="1" <?php checked( meta( $post->ID, 'language' ), 'ar' ); ?>> Arabic (RTL)</label></p>
	<p><label>Search description / وصف البحث
	<textarea name="tp_description" class="widefat"><?php echo esc_textarea( meta( $post->ID, 'description' ) ); ?></textarea></label></p>
	<p><label><input type="checkbox" name="tp_noindex" value="1" <?php checked( meta( $post->ID, 'noindex' ), '1' ); ?>> No indexing / منع الفهرسة</label></p>
	<p><label>Other language / الترجمة
	<?php wp_dropdown_pages( array( 'name'=>'tp_pair', 'exclude'=>$post->ID, 'selected'=>absint( meta( $post->ID, 'pair' ) ), 'show_option_none'=>'—', 'class'=>'widefat' ) ); ?></label> Select each standard page on its translation.</p>
	<p>One page per language and role. Assigning a new page replaces the previous assignment. Set the front page under Settings → Reading.</p>
	<?php
}

add_action( 'save_post_page', static function ( $id ) {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_post', $id )
		|| wp_is_post_autosave( $id ) || ! wp_verify_nonce( field( 'tp_role_nonce' ), 'tp_page_' . $id ) ) {
		return;
	}
	if ( isset( $_POST['tp_description'] ) ) {
		update_post_meta( $id, '_tp_description', sanitize_text_field( field( 'tp_description' ) ) );
		update_post_meta( $id, '_tp_pair', absint( field( 'tp_pair' ) ) );
		if ( field( 'tp_noindex' ) ) {
			update_post_meta( $id, '_tp_noindex', '1' );
		} else {
			delete_post_meta( $id, '_tp_noindex' );
		}
	}
	$role = sanitize_key( field( 'tp_role' ) );
	$lang = field( 'tp_ar_page' ) ? 'ar' : 'en';
	$pages = get_option( 'tp_pages', array() );
	foreach ( $pages as $code => $map ) {
		$pages[ $code ] = array_diff( $map, array( $id ) );
	}
	if ( isset( page_list()[ $role ] ) ) {
		$previous = $pages[ $lang ][ $role ] ?? 0;
		if ( $previous && ! current_user_can( 'edit_post', $previous ) ) {
			return;
		}
		if ( $previous ) {
			delete_post_meta( $previous, '_tp_page' );
		}
		$pages[ $lang ][ $role ] = $id;
		update_post_meta( $id, '_tp_page', $role );
	} else {
		delete_post_meta( $id, '_tp_page' );
	}
	update_post_meta( $id, '_tp_language', $lang );
	update_option( 'tp_pages', $pages );
} );

add_filter( 'tp_card_destination', static function ( $url, $n ) {
	$key = match ( $n ) {
		1 => 'library',
		4 => 'mushaf',
		2, 3 => 'programs',
		8 => 'teachers',
		default => '',
	};
	$id = get_option( 'tp_pages', array() )[ arabic() ? 'ar' : 'en' ][ $key ] ?? 0;
	return $id && 'publish' === get_post_status( $id ) ? page_url( $key ) : $url;
}, 10, 2 );

/** A draft from WordPress setup can reserve the plain slug. Avoid a fuzzy redirect to Arabic. */
add_action( 'template_redirect', static function () {
	global $wp;
	if ( isset( $_GET['tp_result'] ) ) {
		nocache_headers();
	}
	if ( is_404() && 'privacy-policy' === trim( $wp->request, '/' ) ) {
		$id = get_option( 'tp_pages', array() )['en']['privacy-policy'] ?? 0;
		if ( $id && 'publish' === get_post_status( $id ) && 'privacy-policy' !== get_post_field( 'post_name', $id ) ) {
			wp_safe_redirect( get_permalink( $id ), 301 );
			exit;
		}
	}
}, 1 );

// WordPress provides English permalinks. Include the Arabic versions in a separate sitemap.
add_action( 'wp_sitemaps_init', static function ( $server ) {
	$server->registry->add_provider( 'tpar', new class extends \WP_Sitemaps_Posts {
		public function __construct() {
			parent::__construct();
			$this->name = 'tpar';
		}

		public function get_object_subtypes() {
			return array_intersect_key( parent::get_object_subtypes(), array_flip( array( 'tp_teacher', 'tp_program' ) ) );
		}

		public function get_url_list( $page_num, $object_subtype = '' ) {
			if ( ! isset( $this->get_object_subtypes()[ $object_subtype ] ) ) {
				return array();
			}
			$query = new \WP_Query( array( 'paged' => max( 1, absint( $page_num ) ) ) + $this->get_posts_query_args( $object_subtype ) );
			return array_map( static fn( $post ) => array( 'loc' => local_url( $post, true ) ), $query->posts );
		}
	} );
} );
