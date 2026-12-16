<?php
namespace TahfeezPath\Core;

defined( 'ABSPATH' ) || exit;

/** Page definitions are separate from the optional fictional examples. */
function page_list() {
	return array(
		'home' => array( 'Home', 'الرئيسية', '', '' ),
		'library' => array( 'Educational Library', 'المكتبة التعليمية', '<!-- wp:tp/library /-->', '<!-- wp:tp/library /-->' ),
		'mushaf' => array( 'Digital Mushaf', 'المصحف الرقمي', '<!-- wp:tp/mushaf /-->', '<!-- wp:tp/mushaf /-->' ),
		'programs' => array( 'Programs', 'البرامج', 'Choose where to begin. Your teacher will help you set a goal at your free placement session.', 'اختر نقطة البداية. يساعدك معلمك في تحديد أهدافك خلال جلسة تحديد المستوى المجانية.' ),
		'teachers' => array( 'Our teachers', 'المعلمون والمعلمات', 'Meet the people behind your one-to-one lessons. Tell us your teacher preference when you book.', 'تعرف إلى معلمك قبل الدرس الفردي وحدد تفضيلك عند الحجز.' ),
		'about' => array( 'About the academy', 'عن الأكاديمية',
			'<p>At Tahfeez Path, children and adults learn to read Arabic, recite with care and build lasting memorization in private online lessons. Teachers explain new sounds in English and give you time to practise.</p><h2>How to join</h2><ol><li>Request a free placement session in your time zone.</li><li>Read with a teacher and agree on a starting point.</li><li>Choose a lesson length and arrange your individual schedule with admissions.</li></ol>',
			'<p>في مسار التحفيظ يتعلم الأطفال والكبار القراءة والتلاوة والحفظ في دروس فردية عبر الإنترنت مع شرح واضح باللغة الإنجليزية ووقت كافٍ للتدريب.</p><h2>خطوات الالتحاق</h2><ol><li>اطلب جلسة تحديد مستوى مجانية حسب توقيتك.</li><li>اقرأ مع معلمك وحددا نقطة البداية.</li><li>اختر مدة الحصة ورتب جدولك مع فريق القبول.</li></ol>' ),
		'pricing' => array( 'Lesson plans', 'خطط الدراسة', 'Choose 30, 45 or 60 minutes for regular lessons. Our team will confirm availability and payment arrangements with you directly. No card is needed for the free trial.', 'اختر ٣٠ أو ٤٥ أو ٦٠ دقيقة للدروس المنتظمة. يؤكد فريقنا المواعيد والدفع معك مباشرة. لا تحتاج إلى بطاقة بنكية للتجربة المجانية.' ),
		'book-free-trial' => array( 'Book a free trial', 'احجز جلسة مجانية', 'Request a free 30-minute placement session. We will email you to arrange a time.', 'اطلب جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة. سنتواصل معك بالبريد الإلكتروني لترتيب الموعد.' ),
		'contact' => array( 'Contact admissions', 'تواصل مع القبول', 'Tell us your learning goals and the time zone you live in. You can reach us by email or WhatsApp.', 'أخبرنا بأهدافك والمنطقة الزمنية التي تعيش فيها عبر البريد الإلكتروني أو واتساب.' ),
		'faq' => array( 'Frequently asked questions', 'الأسئلة الشائعة', 'Find answers about your first lesson, teachers and scheduling.', 'إجابات عن الدرس الأول والمعلمين والمواعيد.' ),
		'privacy-policy' => array( 'Privacy policy', 'سياسة الخصوصية', 'Draft for academy review. We use your name, contact details, time zone and learning preferences to handle your trial request and arrange lessons. A parent or guardian should submit requests for a child. Contact admissions about your information.', 'مسودة للمراجعة. نستخدم الاسم وبيانات الاتصال والتوقيت وتفضيلات التعلم لتنظيم الحصص. يُرجى تقديم طلب الطفل عن طريق ولي الأمر. تواصل معنا للاستفسار عن بياناتك.' ),
		'terms' => array( 'Terms and conditions', 'الشروط والأحكام', 'Draft for academy review. All lessons are individual. A requested time is provisional until admissions confirms it. Fees and payment are arranged directly with the academy.', 'مسودة للمراجعة. جميع الحصص فردية ولا يصبح الموعد نهائيًا إلا بعد تأكيد القبول. تُرتّب الرسوم والدفع مباشرة مع الأكاديمية.' ),
		'refund-reschedule' => array( 'Refund and reschedule guarantee', 'ضمان الاسترداد وتغيير الموعد', 'Contact admissions with your lesson date and time zone to arrange a change or request a refund.', 'تواصل مع القبول وأرسل تاريخ الدرس وتوقيتك لتغيير الموعد أو طلب الاسترداد.' ),
	);
}

function seed_record( $ref, $args, $meta, $terms = array() ) {
	$index = get_option( 'tp_seed_records', array() );
	$id = $index[ $ref ] ?? 0;
	if ( $id && get_post( $id ) ) {
		return $id;
	}
	$args['meta_input'] = array( '_tp_seed' => $ref );
	foreach ( $meta as $key => $v ) {
		$args['meta_input'][ '_tp_' . $key ] = $v;
	}
	$id = wp_insert_post( wp_slash( $args + array( 'post_status' => 'publish' ) ), true );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	foreach ( $terms as $taxonomy => $labels ) {
		wp_set_object_terms( $id, $labels, $taxonomy );
	}
	$index[ $ref ] = $id;
	update_option( 'tp_seed_records', $index, false );
	return $id;
}

function setup_pages() {
	$pages = get_option( 'tp_pages', array() );
	foreach ( array( 'en', 'ar' ) as $i => $lang ) {
		foreach ( page_list() as $key => $label ) {
			if ( ! empty( $pages[ $lang ][ $key ] ) && get_post( $pages[ $lang ][ $key ] ) ) {
				continue;
			}
			$slug = 'home' === $key ? ( $i ? 'ar' : 'home' ) : $key;
			$parent = $i && 'home' !== $key ? ( $pages['ar']['home'] ?? 0 ) : 0;
			$existing = get_page_by_path( $parent ? "ar/$slug" : $slug );
			if ( $existing && 'publish' === $existing->post_status ) {
				// Existing pages need explicit assignment in the editor.
				continue;
			}
			$id = seed_record( "page-$lang-$key", array(
				'post_type' => 'page', 'post_title' => $label[ $i ], 'post_content' => $label[ $i + 2 ],
				'post_name' => $slug, 'post_parent' => $parent,
			), array( 'page' => $key, 'language' => $lang ) );
			if ( $id ) {
				$pages[ $lang ][ $key ] = $id;
			}
		}
	}
	update_option( 'tp_pages', $pages );
	if ( ! get_option( 'page_on_front' ) && ! empty( $pages['en']['home'] ) ) {
		update_option( 'page_on_front', $pages['en']['home'] );
		update_option( 'show_on_front', 'page' );
	}
	$short = array( 'teachers' => 'Teachers', 'pricing' => 'Pricing', 'about' => 'About', 'faq' => 'FAQ', 'contact' => 'Contact' );
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( array( 'en', 'ar' ) as $i => $lang ) {
		foreach ( array(
			'inner' => array( 'programs', 'teachers', 'pricing', 'about', 'faq', 'contact' ),
			'path' => array( 'about', 'teachers', 'faq', 'contact', 'book-free-trial' ),
			'tracks' => array( 'programs', 'pricing', 'privacy-policy', 'terms', 'refund-reschedule' ),
		) as $slot => $keys ) {
			$location = $slot . ( $i ? '_ar' : '' );
			if ( ! empty( $locations[ $location ] ) || wp_get_nav_menu_object( "Academy $location" ) ) {
				continue;
			}
			$menu = wp_create_nav_menu( "Academy $location" );
			if ( is_wp_error( $menu ) ) {
				continue;
			}
			foreach ( $keys as $key ) {
				if ( ! empty( $pages[ $lang ][ $key ] ) ) {
					wp_update_nav_menu_item( $menu, 0, array(
						'menu-item-type' => 'post_type', 'menu-item-object' => 'page',
						'menu-item-object-id' => $pages[ $lang ][ $key ], 'menu-item-status' => 'publish',
						'menu-item-title' => 'inner' === $slot && ! $i && isset( $short[ $key ] ) ? $short[ $key ] : page_list()[ $key ][ $i ],
					) );
				}
			}
			$locations[ $location ] = $menu;
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

function seed_examples() {
	$examples = require __DIR__ . '/../resources/examples.php';
	foreach ( $examples as $type => $items ) {
		foreach ( $items as $n => $item ) {
			[ $title, $body, $ar_title, $ar_body ] = $item;
			$metadata = array( 'ar_title' => $ar_title, 'ar_body' => $ar_body, 'demo' => 1 ) + ( $item[4] ?? array() );
			seed_record( "$type-$n", array(
				'post_type' => $type, 'post_title' => $title, 'post_content' => $body, 'menu_order' => $n + 1,
			), $metadata, $item[5] ?? array() );
		}
	}
}

function demo_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap"><h1>Set up Tahfeez Path</h1>
	<?php if ( isset( $_GET['updated'] ) ) : ?><div class="notice notice-success"><p>Setup finished. Review your pages and records below.</p></div><?php endif; ?>
	<p>Set up bilingual pages and menus. Existing pages and assigned menus are preserved. Review legal drafts before launch.</p>
	<p>The optional examples are fictional. No email is sent. Only add examples on a development site.</p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<input type="hidden" name="action" value="tp_seed"><?php wp_nonce_field( 'tp_seed' ); ?>
	<button class="button" name="operation" value="pages">Create pages and menus only</button>
	<button class="button button-primary" name="operation" value="all">Populate demo academy</button>
	</form>
	<h2>Page assignments</h2>
	<table class="widefat striped"><thead><tr><th>Page</th><th>English</th><th>Arabic</th></tr></thead><tbody>
	<?php foreach ( page_list() as $key => $names ) : ?>
	<tr><th><?php echo esc_html( $names[0] ); ?></th>
	<?php foreach ( array( 'en', 'ar' ) as $lang ) : ?>
	<td><?php $id = get_option( 'tp_pages', array() )[ $lang ][ $key ] ?? 0; ?>
	<?php if ( $id && 'publish' === get_post_status( $id ) ) : ?><a href="<?php echo esc_url( get_edit_post_link( $id ) ); ?>">Edit page</a><?php else : ?>Unassigned. Choose the page role in Pages.<?php endif; ?></td>
	<?php endforeach; ?></tr><?php endforeach; ?></tbody></table>
	<h2>Remove selected examples</h2><p>Only checked examples will move to Trash. Your pages, menus and personal records stay in place.</p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<input type="hidden" name="action" value="tp_seed"><?php wp_nonce_field( 'tp_seed' ); ?>
	<?php foreach ( get_option( 'tp_seed_records', array() ) as $ref => $id ) :
		if ( ! meta( $id, 'demo' ) || 'publish' !== get_post_status( $id ) ) {
			continue;
		} ?>
	<label><input type="checkbox" name="ids[]" value="<?php echo (int) $id; ?>"> <?php echo esc_html( get_the_title( $id ) ); ?></label><br>
	<?php endforeach; ?>
	<p><button class="button" name="operation" value="cleanup">Move selected examples to Trash</button></p>
	</form></div>
	<?php
}

add_action( 'admin_post_tp_seed', static function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Forbidden', '', 403 );
	}
	check_admin_referer( 'tp_seed' );
	$op = field( 'operation' );
	add_filter( 'pre_wp_mail', '__return_true', PHP_INT_MAX );
	if ( in_array( $op, array( 'pages', 'all' ), true ) ) {
		setup_pages();
		if ( 'all' === $op ) {
			seed_examples();
		}
	} elseif ( 'cleanup' === $op ) {
		$ids = array_map( 'absint', (array) ( $_POST['ids'] ?? array() ) );
		foreach ( get_option( 'tp_seed_records', array() ) as $ref => $id ) {
			if ( in_array( $id, $ids, true ) && meta( $id, 'demo' ) && $ref === meta( $id, 'seed' ) && current_user_can( 'delete_post', $id ) ) {
				wp_trash_post( $id );
			}
		}
	}
	wp_safe_redirect( admin_url( 'admin.php?page=tp-demo&updated=1' ) );
	exit;
} );
