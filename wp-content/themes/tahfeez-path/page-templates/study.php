<?php
/** Template Name: Academy · Library or Mushaf */
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'tp-study',
			get_theme_file_uri( 'css/study.css' ),
			array( 'tp-academy' ),
			filemtime( get_theme_file_path( 'css/study.css' ) )
		);
	},
	20
);

get_header();

$page_id     = get_queried_object_id();
$key         = function_exists( 'TahfeezPath\\Core\\page_key' )
	? (string) \TahfeezPath\Core\page_key()
	: ( $page_id ? (string) get_post_meta( $page_id, '_tp_page', true ) : '' );
$raw_content = $page_id ? (string) get_post_field( 'post_content', $page_id ) : '';
$has_mushaf  = 'mushaf' === $key || ( '' === $key && (bool) preg_match( '~wp:tp/mushaf\b|\[tahfeez_mushaf\b~', $raw_content ) );
$has_library = 'library' === $key || ( '' === $key && (bool) preg_match( '~wp:tp/(?:library|books|collection)\b~', $raw_content ) );

if ( 'library' === $key ) {
	$view = 'library';
} elseif ( 'mushaf' === $key ) {
	$view = 'mushaf';
} elseif ( $has_mushaf && ! $has_library ) {
	$view = 'mushaf';
} elseif ( $has_library && ! $has_mushaf ) {
	$view = 'library';
} else {
	$view = 'study';
}

$heading = $page_id ? get_the_title( $page_id ) : '';
if ( '' === trim( (string) $heading ) ) {
	$heading = copy_text( 'brand_name' );
}

$star          = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch          = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );
$mushaf_anchor = get_theme_mod( 'tp_show_grow', true ) ? 'grow' : 'quick-access';
$library_url   = page_destination( 'library', 'quick-access' );
$mushaf_url    = page_destination( 'mushaf', $mushaf_anchor );
$programs_url  = page_destination( 'programs', 'quick-access' );
$booking_url   = page_destination( 'book-free-trial' );
$protected     = post_password_required();

if ( $page_id && has_excerpt( $page_id ) ) {
	$header_lead = (string) get_the_excerpt( $page_id );
} elseif ( 'mushaf' === $view ) {
	$header_lead = text(
		'Read the Uthmani Mushaf in a calm, uncluttered view with Surah selection and adjustable text size.',
		'اقرأ المصحف بالرسم العثماني في صفحة هادئة غير مزدحمة مع اختيار السورة وتعديل حجم الخط.'
	);
} elseif ( 'library' === $view ) {
	$header_lead = text(
		'Arabic reading, writing, and study workbooks organized by category and learning level.',
		'كراسات القراءة والكتابة العربية ومواد الدراسة مصنّفة حسب الفئة والمستوى.'
	);
} else {
	$header_lead = '';
}

$eyebrow_text = match ( $view ) {
	'mushaf'  => text( 'Sacred Reading', 'تلاوة القرآن' ),
	'library' => text( 'Study Resources', 'المصادر التعليمية' ),
	default   => copy_text( 'brand_name' ),
};

$reciprocal = null;
if ( ! $protected ) {
	if ( 'library' === $view || ( 'study' === $view && ! $has_mushaf ) ) {
		$reciprocal = array(
			'url'   => $mushaf_url,
			'label' => text( 'Open Digital Mushaf', 'افتح المصحف الرقمي' ),
			'kind'  => 'mushaf',
		);
	} elseif ( 'mushaf' === $view || ( 'study' === $view && ! $has_library ) ) {
		$reciprocal = array(
			'url'   => $library_url,
			'label' => text( 'Educational Library', 'المكتبة التعليمية' ),
			'kind'  => 'library',
		);
	}
}

$has_thumb = $page_id && has_post_thumbnail( $page_id );

ob_start();
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
$study_content = trim( ob_get_clean() );
?>
<main id="main-content" tabindex="-1" class="tp-academy tp-study-page tp-study-page--<?php echo esc_attr( $view ); ?>">
	<header class="tp-heading tp-heading--programs tp-heading--study tp-heading--<?php echo esc_attr( $view ); ?>">
		<div class="container">
			<div class="tp-heading__content">
				<nav class="tp-breadcrumb" aria-label="<?php echo esc_attr( text( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
					<ol>
						<li><a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( text( 'Home', 'الرئيسية' ) ); ?></a></li>
						<li aria-current="page"><span><?php echo esc_html( $heading ); ?></span></li>
					</ol>
				</nav>
				<p class="section-eyebrow section-eyebrow--light">
					<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
					<span><?php echo esc_html( $eyebrow_text ); ?></span>
				</p>
				<h1><?php echo esc_html( $heading ); ?></h1>
				<?php if ( '' !== trim( $header_lead ) ) : ?>
					<p class="tp-heading__lead"><?php echo esc_html( $header_lead ); ?></p>
				<?php endif; ?>
				<?php if ( $has_thumb && $reciprocal ) : ?>
					<div class="tp-study-header__actions">
						<a class="tp-study-header__btn" href="<?php echo esc_url( $reciprocal['url'] ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
								<path d="M2 6.5A2.5 2.5 0 0 1 4.5 4H12v16H4.5A2.5 2.5 0 0 0 2 22V6.5Zm20 0A2.5 2.5 0 0 0 19.5 4H12v16h7.5a2.5 2.5 0 0 1 2.5 2V6.5Z" stroke-linejoin="round" />
							</svg>
							<span><?php echo esc_html( $reciprocal['label'] ); ?></span>
						</a>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $has_thumb ) : ?>
				<?php echo get_the_post_thumbnail( $page_id, 'large', array( 'class' => 'tp-feature' ) ); ?>
			<?php else : ?>
				<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
				<?php if ( $reciprocal ) : ?>
					<div class="tp-study-header__aside">
						<a class="tp-study-header__btn" href="<?php echo esc_url( $reciprocal['url'] ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
								<path d="M2 6.5A2.5 2.5 0 0 1 4.5 4H12v16H4.5A2.5 2.5 0 0 0 2 22V6.5Zm20 0A2.5 2.5 0 0 0 19.5 4H12v16h7.5a2.5 2.5 0 0 1 2.5 2V6.5Z" stroke-linejoin="round" />
							</svg>
							<span><?php echo esc_html( $reciprocal['label'] ); ?></span>
						</a>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</header>

	<section class="tp-study-band tp-study-band--<?php echo esc_attr( $view ); ?>" aria-label="<?php echo esc_attr( $heading ); ?>">
		<div class="container tp-study-band__inner">
			<?php if ( $protected ) : ?>
				<div class="tp-study-protected">
					<?php echo $study_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php else : ?>
				<?php if ( 'library' === $view ) : ?>
					<div class="tp-study-intro" role="region" aria-labelledby="library-intro-heading">
						<div class="tp-study-intro__copy">
							<p class="section-eyebrow">
								<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
								<span><?php echo esc_html( text( 'Reading & Practice Collection', 'مجموعة القراءة والتدريب' ) ); ?></span>
							</p>
							<h2 id="library-intro-heading"><?php echo esc_html( text( 'Workbooks by Category & Level', 'كراسات مصنّفة حسب الفئة والمستوى' ) ); ?></h2>
							<p class="tp-study-intro__lead">
								<?php echo esc_html( text( 'Filter by topic or proficiency level. Each card shows whether a preview or complete PDF is open to visitors or reserved for enrolled students.', 'صفّ الكتب حسب الفئة أو المستوى الدراسي. وتبيّن كل بطاقة إتاحة المعاينة أو الملف الكامل للزوار أو للطلاب المسجلين.' ) ); ?>
							</p>
						</div>
						<ul class="tp-study-access-guide" aria-label="<?php echo esc_attr( text( 'Document access guide', 'دليل صلاحيات الملفات' ) ); ?>">
							<li>
								<span class="tp-study-access-badge"><?php echo esc_html( text( 'Public PDF', 'ملف متاح للجميع' ) ); ?></span>
								<span><?php echo esc_html( text( 'Preview and full PDF open directly.', 'المعاينة والملف الكامل متاحان مباشرة.' ) ); ?></span>
							</li>
							<li>
								<span class="tp-study-access-badge"><?php echo esc_html( text( 'Preview only', 'معاينة فقط' ) ); ?></span>
								<span><?php echo esc_html( text( 'Short sample preview open to visitors.', 'معاينة قصيرة متاحة للزوار.' ) ); ?></span>
							</li>
							<li>
								<span class="tp-study-access-badge"><?php echo esc_html( text( 'Enrolled students', 'للطلاب المسجلين' ) ); ?></span>
								<span><?php echo esc_html( text( 'Complete PDFs reserved for enrolled students.', 'الملفات الكاملة مخصصة للطلاب المسجلين.' ) ); ?></span>
							</li>
						</ul>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $study_content ) : ?>
					<div class="tp-study-content">
						<?php echo $study_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! $protected && 'mushaf' === $view ) : ?>
		<section class="tp-study-band tp-study-band--muted tp-study-band--reciprocal" aria-labelledby="mushaf-reciprocal-heading">
			<div class="container">
				<div class="tp-study-reciprocal">
					<div class="tp-study-reciprocal__copy">
						<p class="section-eyebrow">
							<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
							<span><?php echo esc_html( text( 'Study Companion', 'رفيق التلاوة' ) ); ?></span>
						</p>
						<h2 id="mushaf-reciprocal-heading"><?php echo esc_html( text( 'Continue in the Educational Library', 'تابع التصفح في المكتبة التعليمية' ) ); ?></h2>
						<p><?php echo esc_html( text( 'Explore Arabic reading, handwriting, and Tajweed practice workbooks alongside your daily recitation.', 'تصفح كراسات القراءة والكتابة العربية وتدريبات التجويد المساندة لتلاوتك اليومية.' ) ); ?></p>
					</div>
					<div class="tp-study-reciprocal__actions">
						<a class="btn btn--emerald" href="<?php echo esc_url( $library_url ); ?>">
							<?php echo esc_html( text( 'Browse Educational Library', 'تصفح المكتبة التعليمية' ) ); ?>
						</a>
					</div>
				</div>
			</div>
		</section>
	<?php elseif ( ! $protected && 'library' === $view ) : ?>
		<section class="tp-study-band tp-study-band--muted tp-study-band--companion" aria-labelledby="library-companion-heading">
			<div class="container">
				<div class="tp-study-companion-grid">
					<article class="tp-study-card">
						<p class="section-eyebrow">
							<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
							<span><?php echo esc_html( text( 'Digital Mushaf', 'المصحف الرقمي' ) ); ?></span>
						</p>
						<h2 id="library-companion-heading"><?php echo esc_html( text( 'Read in the Digital Mushaf', 'اقرأ في المصحف الرقمي' ) ); ?></h2>
						<p><?php echo esc_html( text( 'Open the Uthmani Mushaf reader in a quiet, uncluttered layout with Surah navigation and adjustable Arabic text size.', 'افتح المصحف الرقمي بالرسم العثماني في واجهة هادئة غير مزدحمة مع التنقل بين السور والتحكم بحجم الخط.' ) ); ?></p>
						<div class="tp-study-card__actions">
							<a class="btn btn--emerald" href="<?php echo esc_url( $mushaf_url ); ?>">
								<?php echo esc_html( text( 'Open Digital Mushaf', 'افتح المصحف الرقمي' ) ); ?>
							</a>
						</div>
					</article>

					<article class="tp-study-card tp-study-card--emerald">
						<p class="section-eyebrow section-eyebrow--light">
							<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
							<span><?php echo esc_html( text( 'One-to-One Guidance', 'تعليم فردي مباشر' ) ); ?></span>
						</p>
						<h2><?php echo esc_html( text( 'Pair Workbooks with Live Lessons', 'ادرس هذه الكراسات في دروس فردية مباشرة' ) ); ?></h2>
						<p><?php echo esc_html( text( 'Request a free 30-minute placement session; staff confirm availability by email. Regular lessons include free rescheduling with at least 24 hours’ notice and a 100% first-week satisfaction refund.', 'اطلب جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة بتأكيد الموعد عبر فريق القبول. تشمل الدروس المنتظمة تغيير الموعد مجانًا بإشعار مسبق لا يقل عن ٢٤ ساعة واسترداد ١٠٠٪ خلال الأسبوع الأول عند عدم الرضا.' ) ); ?></p>
						<div class="tp-study-card__actions">
							<a class="btn btn--gold" href="<?php echo esc_url( $booking_url ); ?>">
								<?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?>
							</a>
							<a class="tp-more tp-more--light" href="<?php echo esc_url( $programs_url ); ?>">
								<?php echo esc_html( text( 'Explore Programs', 'تصفح البرامج' ) ); ?>
							</a>
						</div>
					</article>
				</div>
			</div>
		</section>
	<?php elseif ( ! $protected && 'study' === $view && ! $has_mushaf ) : ?>
		<section class="tp-study-band tp-study-band--muted tp-study-band--reciprocal" aria-labelledby="study-reciprocal-heading">
			<div class="container">
				<div class="tp-study-reciprocal">
					<div class="tp-study-reciprocal__copy">
						<p class="section-eyebrow">
							<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
							<span><?php echo esc_html( text( 'Study Resources', 'المصادر التعليمية' ) ); ?></span>
						</p>
						<h2 id="study-reciprocal-heading"><?php echo esc_html( text( 'Library & Digital Mushaf', 'المكتبة التعليمية والمصحف الرقمي' ) ); ?></h2>
						<p><?php echo esc_html( text( 'Move between the workbook catalog and the uncluttered Digital Mushaf reader.', 'انتقل بسهولة بين فهرس الكراسات التعليمية والمصحف الرقمي.' ) ); ?></p>
					</div>
					<div class="tp-study-reciprocal__actions">
						<a class="btn btn--emerald" href="<?php echo esc_url( $library_url ); ?>"><?php echo esc_html( text( 'Educational Library', 'المكتبة التعليمية' ) ); ?></a>
						<a class="tp-about-link" href="<?php echo esc_url( $mushaf_url ); ?>"><?php echo esc_html( text( 'Digital Mushaf', 'المصحف الرقمي' ) ); ?></a>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php get_footer();
