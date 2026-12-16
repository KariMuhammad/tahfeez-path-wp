<?php
namespace TahfeezPath\Core;
defined( 'ABSPATH' ) || exit;

function library() {
	$items = array(
		'hero' => array( 'Simple hero', 'مقدمة بسيطة', 'cover-image' ),
		'cinema' => array( 'Cinematic hero', 'مقدمة سينمائية', 'format-image' ),
		'cards' => array( 'Quick access', 'وصول سريع', 'grid-view' ),
		'feature' => array( 'Text with image', 'نص وصورة', 'align-pull-right' ),
		'steps' => array( 'Learning steps', 'خطوات التعلم', 'editor-ol' ),
		'pricing' => array( 'Pricing', 'الأسعار', 'money-alt' ),
		'statistics' => array( 'Statistics', 'الإحصاءات', 'chart-bar' ),
		'testimonials' => array( 'Testimonials', 'آراء الطلاب', 'format-quote' ),
		'faq' => array( 'FAQ', 'أسئلة شائعة', 'editor-help' ),
		'whatsapp' => array( 'WhatsApp', 'واتساب', 'format-chat' ),
		'booking' => array( 'Book a free trial', 'احجز تجربة مجانية', 'calendar-alt' ),
		'guarantee' => array( 'Our guarantee', 'ضماننا', 'yes-alt' ),
		'divider' => array( 'Golden divider', 'فاصل ذهبي', 'minus' ),
		'programs' => array( 'Programs', 'البرامج', 'welcome-learn-more' ),
		'teachers' => array( 'Teachers', 'المعلمون', 'groups' ),
		'library' => array( 'Library catalog', 'فهرس المكتبة', 'book' ),
		'books' => array( 'Selected books', 'كتب مختارة', 'book-alt' ),
		'collection' => array( 'Book collection', 'مجموعة كتب', 'category' ),
		'library-link' => array( 'Explore the library', 'تصفح المكتبة', 'welcome-learn-more' ),
		'mushaf' => array( 'Digital Mushaf', 'المصحف الرقمي', 'book-alt' ),
		'mushaf-link' => array( 'Read the Quran', 'اقرأ القرآن', 'book' ),
		'trial' => array( 'Trial form', 'نموذج الحجز', 'forms' ),
	);
	return array_map( static fn( $item ) => array_combine( array( 'en', 'ar', 'icon' ), $item ), $items );
}

add_filter( 'block_categories_all', static function ( $categories ) {
	array_unshift( $categories, array( 'slug' => 'tahfeez-path', 'title' => 'Tahfeez Path' ) );
	return $categories;
} );

add_action( 'init', static function () {
	$attrs = array();
	foreach ( explode( ' ', 'title titleAr body bodyAr label labelAr url urlAr tone motion order' ) as $key ) {
		$attrs[ $key ] = array( 'type' => 'string' );
	}
	foreach ( array( 'category'=>'integer', 'level'=>'integer', 'image'=>'integer', 'program'=>'integer', 'items'=>'array', 'ids'=>'array', 'compact'=>'boolean' ) as $key => $type ) {
		$attrs[ $key ] = array( 'type' => $type );
	}
	foreach ( library() as $slug => $info ) {
		register_block_type( "tp/$slug", array(
			'api_version' => 3, 'title' => $info['en'], 'category' => 'tahfeez-path',
			'attributes' => $attrs, 'supports' => array( 'html' => false, 'customClassName' => false ),
			'render_callback' => static fn( $attrs ) => section_html( $slug, $attrs ),
		) );
	}
	register_block_pattern_category( 'tahfeez-path', array( 'label' => 'Tahfeez Path' ) );
	foreach ( array(
		'Placement campaign · حملة' => 'cinema programs guarantee trial faq',
		'Academy overview · الأكاديمية' => 'hero cards feature steps teachers testimonials booking',
		'Admissions · القبول' => 'pricing guarantee whatsapp',
		'Meet your teacher · تعرّف على معلمك' => 'teachers divider booking',
	) as $title => $layout ) {
		$content = '';
		foreach ( explode( ' ', $layout ) as $slug ) {
			$content .= "<!-- wp:tp/$slug /-->\n";
		}
		register_block_pattern( 'tp/' . sanitize_title( strstr( $title, ' ·', true ) ), array(
			'title' => $title, 'categories' => array( 'tahfeez-path' ), 'content' => $content,
		) );
	}
} );

add_action( 'enqueue_block_editor_assets', static function () {
	$choices = array();
	foreach ( array( 'programs'=>'tp_program', 'teachers'=>'tp_teacher', 'books'=>'tp_book' ) as $key => $type ) {
		$choices[ $key ] = array_map( static fn( $post ) => array(
			'id' => $post->ID, 'title' => $post->post_title . ' ' . meta( $post->ID, 'ar_title' ),
		), records( $type ) );
	}
	wp_enqueue_script( 'tp-editor', plugins_url( 'assets/blocks.js', FILE ),
		array( 'wp-blocks','wp-block-editor','wp-element','wp-components','wp-server-side-render','wp-data','wp-i18n' ),
		filemtime( dirname( FILE ) . '/assets/blocks.js' ), true );
	wp_localize_script( 'tp-editor', 'tpLibrary', array(
		'categories'=>get_terms( array( 'taxonomy'=>'tp_book_category', 'hide_empty'=>false, 'fields'=>'id=>name' ) ),
		'levels'=>get_terms( array( 'taxonomy'=>'tp_level', 'hide_empty'=>false, 'fields'=>'id=>name' ) ),
		'blocks' => library(), 'records' => $choices, 'arabic' => 'ar' === meta( get_the_ID(), 'language' ),
	) );
} );

function block_text( $attrs, $key, $default = '' ) {
	$value = $attrs[ $key . tr( '', 'Ar' ) ] ?? '';
	return is_string( $value ) && trim( $value ) !== '' ? $value : $default;
}

function directory_items( $slug, $attrs ) {
	$items = records( 'teachers' === $slug ? 'tp_teacher' : 'tp_program' );
	$ids = array_map( 'absint', $attrs['ids'] ?? array() );
	if ( $ids ) {
		$items = array_filter( $items, static fn( $post ) => in_array( $post->ID, $ids, true ) );
	}
	$order = $attrs['order'] ?? 'menu';
	if ( 'selected' === $order && $ids ) {
		usort( $items, static fn( $a, $b ) => array_search( $a->ID, $ids, true ) <=> array_search( $b->ID, $ids, true ) );
	} elseif ( 'title' === $order ) {
		usort( $items, static fn( $a, $b ) => strnatcasecmp( translated( $a, 'title' ), translated( $b, 'title' ) ) );
	}
	return array_map( __NAMESPACE__ . '\\profile', $items );
}

function section_html( $slug, $attrs ) {
	$info = library()[ $slug ];
	// Keep the animation contract consistent across editor and public views.
	$attrs['motion'] = in_array( $attrs['motion'] ?? '', array( 'off','reduced' ), true ) ? $attrs['motion'] : 'default';
	$title = match ( $slug ) {
		'hero', 'cinema' => tr( 'Learn Quran and Arabic, one step at a time', 'تعلّم القرآن والعربية خطوة بخطوة' ),
		'feature' => tr( 'One-to-one lessons', 'دروس فردية' ),
		'trial' => '',
		default => $info[ tr( 'en', 'ar' ) ],
	};
	$args = array(
		'slug' => $slug, 'attrs' => $attrs, 'title' => block_text( $attrs, 'title', $title ),
		'body' => block_text( $attrs, 'body' ), 'preview' => defined( 'REST_REQUEST' ) && REST_REQUEST,
	);
	if ( in_array( $slug, array( 'library','books','collection','mushaf','library-link','mushaf-link' ), true ) ) {
		return study_section( $args );
	}
	if ( in_array( $slug, array( 'teachers', 'programs' ), true ) ) {
		$args['profiles'] = directory_items( $slug, $attrs );
	}
	ob_start();
	get_template_part( 'template-parts/section', null, $args );
	return ob_get_clean();
}
