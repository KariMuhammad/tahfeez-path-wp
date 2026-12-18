<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? array(),
	array(
		'section'         => '',
		'tone'            => 'cream',
		'id'              => '',
		'eyebrow'         => '',
		'title'           => '',
		'body'            => '',
		'limit'           => 0,
		'compact'         => false,
		'level_ids'       => array(),
		'program_id'      => 0,
		'meta'            => '',
		'cta_url'         => '',
		'cta_label'       => '',
		'secondary_url'   => '',
		'secondary_label' => '',
		'banner_image'    => '',
	)
);

$section = sanitize_key( (string) $args['section'] );
if ( ! $section || ! defined( 'TahfeezPath\\Core\\VERSION' ) ) {
	return;
}

$is_ar   = arabic();
$tone    = in_array( $args['tone'], array( 'cream', 'muted', 'emerald' ), true ) ? $args['tone'] : 'cream';
$is_dark = 'emerald' === $tone;
$head_id = wp_unique_id( 'tp-support-' );
$star    = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch    = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );

$render_head = static function ( string $eyebrow, string $title, string $lead = '', bool $centered = true ) use ( $head_id, $is_dark, $star ) {
	?>
	<header class="tp-support-head<?php echo $centered ? ' tp-support-head--centered' : ''; ?>">
		<?php if ( $eyebrow ) : ?>
			<p class="section-eyebrow<?php echo $is_dark ? ' section-eyebrow--light' : ''; ?>">
				<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
				<span><?php echo esc_html( $eyebrow ); ?></span>
			</p>
		<?php endif; ?>
		<?php if ( $title ) : ?>
			<h2 id="<?php echo esc_attr( $head_id ); ?>" class="section-title<?php echo $is_dark ? ' section-title--light' : ''; ?>">
				<?php echo esc_html( $title ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( $lead ) : ?>
			<p class="section-lead<?php echo $is_dark ? ' section-lead--light' : ''; ?>">
				<?php echo esc_html( $lead ); ?>
			</p>
		<?php endif; ?>
	</header>
	<?php
};

$render_books = static function ( array $level_ids = array(), int $limit = 3 ) {
	$books = array();
	if ( function_exists( 'TahfeezPath\\Core\\book_catalog' ) ) {
		foreach ( $level_ids as $level_id ) {
			$catalog = Academy\book_catalog( array( 'level' => absint( $level_id ), 'limit' => $limit ) );
			if ( ! empty( $catalog['books'] ) ) {
				$books = $catalog['books'];
				break;
			}
		}
		if ( ! $books ) {
			$books = Academy\book_catalog( array( 'limit' => $limit ) )['books'] ?? array();
		}
	}
	return array_slice( $books, 0, $limit );
};

$mushaf_anchor = get_theme_mod( 'tp_show_grow', true ) ? 'grow' : 'quick-access';
$library_url   = page_destination( 'library', 'quick-access' );
$mushaf_url    = page_destination( 'mushaf', $mushaf_anchor );

if ( 'reviews' === $section ) {
	$stories = apply_filters( 'tp_home_stories', array() );
	if ( ! is_array( $stories ) || ! $stories ) {
		return;
	}
}

$section_classes = array(
	'tp-support',
	'tp-support--' . $tone,
	'tp-support-' . $section,
);
?>
<section
	<?php if ( $args['id'] ) : ?>id="<?php echo esc_attr( $args['id'] ); ?>"<?php endif; ?>
	class="<?php echo esc_attr( implode( ' ', $section_classes ) ); ?>"
	aria-labelledby="<?php echo esc_attr( $head_id ); ?>"
>
	<?php if ( $is_dark ) : ?>
		<img src="<?php echo esc_url( $arch ); ?>" alt="" width="420" height="532" loading="lazy" class="tp-support__ornament">
	<?php endif; ?>
	<div class="container tp-support__inner">
		<?php
		switch ( $section ) :
			case 'benefits':
				$eyebrow = $args['eyebrow'] ?: copy_text( 'learn_eyebrow' );
				$title   = $args['title'] ?: copy_text( 'learn_heading' );
				$body    = $args['body'] ?: copy_text( 'programs_description' );
				$render_head( $eyebrow, $title, $body );
				$items = array();
				for ( $i = 1; $i <= 3; $i++ ) {
					$items[] = copy_text( "onboarding_benefit_{$i}" );
				}
				?>
				<ul class="tp-support-grid tp-support-grid--three tp-benefit-list">
					<?php foreach ( array_filter( $items ) as $benefit ) : ?>
						<li class="tp-support-card tp-benefit-item">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
							</svg>
							<span><?php echo esc_html( $benefit ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php
				break;

			case 'resources':
				$eyebrow = $args['eyebrow'] ?: Academy\tr( 'Study Resources', 'المصادر التعليمية' );
				$title   = $args['title'] ?: Academy\tr( 'Workbooks & Digital Mushaf', 'الكراسات التعليمية والمصحف الرقمي' );
				$body    = $args['body'] ?: Academy\tr( 'Choose a reading or writing workbook, or find extra practice for your next lesson.', 'اختر كتابًا للقراءة أو الكتابة أو ابحث عن تدريبات إضافية لدرسك القادم.' );
				$render_head( $eyebrow, $title, $body );
				$books = $render_books( (array) $args['level_ids'], $args['limit'] > 0 ? (int) $args['limit'] : 3 );
				if ( ! empty( $args['banner_image'] ) ) :
					?>
					<figure class="tp-resources-banner">
						<img src="<?php echo esc_url( $args['banner_image'] ); ?>" alt="" width="1408" height="792" loading="lazy" class="tp-resources-banner__img">
					</figure>
					<?php
				endif;
				?>
				<div class="tp-support-grid tp-support-grid--two">
					<article class="tp-support-card tp-resource-card">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/icons-3d/noorani-qaida.webp' ) ); ?>" alt="" width="76" height="76" loading="lazy" class="tp-resource-card__icon">
						<div class="tp-resource-card__body">
							<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Educational Library', 'المكتبة التعليمية' ) ); ?></p>
							<h3><a href="<?php echo esc_url( $library_url ); ?>"><?php echo esc_html( Academy\tr( 'Reading & Writing Workbooks', 'كتب القراءة والكتابة والتجويد' ) ); ?></a></h3>
							<p><?php echo esc_html( Academy\tr( 'Browse reading and writing workbooks by category and level.', 'تصفح الكراسات والمواد المساندة حسب الفئة والمستوى.' ) ); ?></p>
							<a class="tp-more" href="<?php echo esc_url( $library_url ); ?>"><?php echo esc_html( Academy\tr( 'Browse books', 'تصفح الكتب' ) ); ?></a>
						</div>
					</article>
					<article class="tp-support-card tp-resource-card">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/icons-3d/recite.webp' ) ); ?>" alt="" width="76" height="76" loading="lazy" class="tp-resource-card__icon">
						<div class="tp-resource-card__body">
							<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Digital Mushaf', 'المصحف الرقمي' ) ); ?></p>
							<h3><a href="<?php echo esc_url( $mushaf_url ); ?>"><?php echo esc_html( Academy\tr( 'Read the Quran', 'اقرأ القرآن' ) ); ?></a></h3>
							<p><?php echo esc_html( copy_text( 'grow_description' ) ); ?></p>
							<a class="tp-more" href="<?php echo esc_url( $mushaf_url ); ?>"><?php echo esc_html( Academy\tr( 'Open Mushaf', 'افتح المصحف' ) ); ?></a>
						</div>
					</article>
				</div>
				<?php if ( $books ) : ?>
					<div class="tp-books-shelf">
						<p class="tp-books-shelf__label"><?php echo esc_html( Academy\tr( 'Featured library entries', 'إصدارات من المكتبة التعليمية' ) ); ?></p>
						<ul class="tp-support-grid tp-support-grid--three">
							<?php foreach ( $books as $book ) :
								$is_demo = (bool) Academy\meta( $book['id'], 'demo' );
								$terms   = implode( ' · ', array_merge( $book['categories'], $book['levels'] ) );
								?>
								<li class="tp-support-card tp-book-mini">
									<div class="tp-book-mini__meta">
										<?php if ( $is_demo ) : ?>
											<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
										<?php endif; ?>
										<?php if ( $terms ) : ?>
											<span><?php echo esc_html( $terms ); ?></span>
										<?php endif; ?>
									</div>
									<h3><a href="<?php echo esc_url( $library_url ); ?>"><?php echo esc_html( $book['title'] ); ?></a></h3>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
				<?php
				break;

			case 'teachers':
				$eyebrow  = $args['eyebrow'] ?: copy_text( 'teachers_eyebrow' );
				$title    = $args['title'] ?: copy_text( 'teachers_heading' );
				$body     = $args['body'] ?: copy_text( 'teachers_description' );
				$limit    = $args['limit'] > 0 ? (int) $args['limit'] : 3;
				$teachers = array_slice( Academy\records( 'tp_teacher' ), 0, $limit );
				$render_head( $eyebrow, $title, $body );
				if ( $teachers ) :
					?>
					<div class="tp-support-grid tp-support-grid--three">
						<?php foreach ( $teachers as $t_post ) :
							$teacher = Academy\profile( $t_post );
							?>
							<article class="tp-support-card tp-teacher-mini">
								<div class="tp-teacher-mini__media">
									<?php if ( has_post_thumbnail( $teacher['id'] ) ) : ?>
										<?php echo get_the_post_thumbnail( $teacher['id'], 'medium_large', array( 'class' => 'tp-teacher-mini__photo', 'loading' => 'lazy' ) ); ?>
									<?php else : ?>
										<img src="<?php echo esc_url( teacher_placeholder_uri( (int) $teacher['id'] ) ); ?>" alt="" width="1280" height="960" loading="lazy" class="tp-teacher-mini__photo tp-teacher-mini__photo--placeholder">
									<?php endif; ?>
									<?php if ( ! empty( $teacher['demo'] ) ) : ?>
										<span class="tp-teacher-badge tp-teacher-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $teacher['gender'] ) ) : ?>
										<span class="tp-teacher-badge tp-teacher-badge--gender"><?php echo esc_html( $teacher['gender'] ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $teacher['terms'] ) ) : ?>
										<span class="tp-teacher-badge tp-teacher-badge--langs"><?php echo esc_html( $teacher['terms'] ); ?></span>
									<?php endif; ?>
								</div>
								<div class="tp-teacher-mini__body">
									<h3><a href="<?php echo esc_url( $teacher['url'] ); ?>"><?php echo esc_html( $teacher['title'] ); ?></a></h3>
									<?php if ( ! empty( $teacher['credentials'] ) ) : ?>
										<p class="tp-teacher-mini__cred"><?php echo esc_html( $teacher['credentials'] ); ?></p>
									<?php endif; ?>
									<?php if ( ! $args['compact'] && ! empty( $teacher['body'] ) ) : ?>
										<p class="tp-teacher-mini__bio"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $teacher['body'] ), 18 ) ); ?></p>
									<?php endif; ?>
									<div class="tp-teacher-mini__foot">
										<a class="tp-more" href="<?php echo esc_url( $teacher['url'] ); ?>"><?php echo esc_html( Academy\tr( 'View profile', 'الملف الشخصي' ) ); ?></a>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="tp-support-empty"><?php echo esc_html( Academy\tr( 'Tell us your teacher preference when booking your free placement session.', 'حدّد تفضيلك للمعلم أو المعلمة عند حجز جلسة تحديد المستوى المجانية.' ) ); ?></p>
				<?php endif; ?>
				<div class="tp-support-foot">
					<a class="tp-about-link" href="<?php echo esc_url( page_destination( 'teachers', 'learn' ) ); ?>"><?php echo esc_html( copy_text( 'teachers_button' ) ); ?></a>
				</div>
				<?php
				break;

			case 'resources_faculty':
				$eyebrow  = $args['eyebrow'] ?: Academy\tr( 'Study Support & Faculty', 'المصادر التعليمية والمعلمون' );
				$title    = $args['title'] ?: Academy\tr( 'Resources & Teachers Supporting This Program', 'المصادر والمعلمون الداعمون لهذا المسار' );
				$render_head( $eyebrow, $title );
				$books    = $render_books( (array) $args['level_ids'], 3 );
				$teachers = array_slice( Academy\records( 'tp_teacher' ), 0, 4 );
				?>
				<div class="tp-support-grid tp-support-grid--two">
					<div class="tp-support-card tp-links-panel">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Resources', 'المصادر' ) ); ?></p>
						<h3><?php echo esc_html( Academy\tr( 'Library & Digital Mushaf', 'المكتبة التعليمية والمصحف الرقمي' ) ); ?></h3>
						<ul class="tp-link-list">
							<li>
								<a href="<?php echo esc_url( $library_url ); ?>">
									<strong><?php echo esc_html( Academy\tr( 'Educational Library', 'المكتبة التعليمية' ) ); ?></strong>
									<span><?php echo esc_html( Academy\tr( 'Reading and writing workbooks by level', 'كتب القراءة والكتابة مصنفة حسب المستوى' ) ); ?></span>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( $mushaf_url ); ?>">
									<strong><?php echo esc_html( Academy\tr( 'Digital Mushaf', 'المصحف الرقمي' ) ); ?></strong>
									<span><?php echo esc_html( copy_text( 'grow_description' ) ); ?></span>
								</a>
							</li>
						</ul>
						<?php if ( $books ) : ?>
							<div class="tp-mini-pills">
								<?php foreach ( $books as $book ) : ?>
									<a class="tp-mini-pill" href="<?php echo esc_url( $library_url ); ?>">
										<?php if ( Academy\meta( $book['id'], 'demo' ) ) : ?>
											<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
										<?php endif; ?>
										<span><?php echo esc_html( $book['title'] ); ?></span>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="tp-support-card tp-links-panel">
						<p class="section-eyebrow"><?php echo esc_html( copy_text( 'teachers_eyebrow' ) ); ?></p>
						<h3><?php echo esc_html( copy_text( 'teachers_heading' ) ); ?></h3>
						<?php if ( $teachers ) : ?>
							<ul class="tp-link-list">
								<?php foreach ( $teachers as $t_post ) :
									$teacher = Academy\profile( $t_post );
									$meta    = implode( ' · ', array_filter( array( $teacher['gender'], $teacher['terms'], $teacher['credentials'] ) ) );
									?>
									<li>
										<a href="<?php echo esc_url( $teacher['url'] ); ?>">
											<strong>
												<?php echo esc_html( $teacher['title'] ); ?>
												<?php if ( ! empty( $teacher['demo'] ) ) : ?>
													<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
												<?php endif; ?>
											</strong>
											<?php if ( $meta ) : ?><span><?php echo esc_html( $meta ); ?></span><?php endif; ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<p><?php echo esc_html( Academy\tr( 'Tell us your teacher preference when booking your free placement session.', 'حدّد تفضيلك للمعلم أو المعلمة عند حجز جلسة تحديد المستوى المجانية.' ) ); ?></p>
						<?php endif; ?>
						<a class="tp-more" href="<?php echo esc_url( page_destination( 'teachers', 'learn' ) ); ?>"><?php echo esc_html( copy_text( 'teachers_button' ) ); ?></a>
					</div>
				</div>
				<?php
				break;

			case 'pricing':
			case 'guarantee':
				$is_guarantee = 'guarantee' === $section;
				$eyebrow      = $args['eyebrow'] ?: ( $is_guarantee ? copy_text( 'pricing_guarantee_heading' ) : copy_text( 'pricing_eyebrow' ) );
				$title        = $args['title'] ?: ( $is_guarantee ? Academy\tr( 'Clear Rescheduling & Refund Terms', 'شروط واضحة لتغيير المواعيد والاسترداد' ) : copy_text( 'pricing_heading' ) );
				$body         = $args['body'] ?: copy_text( 'pricing_description' );
				$render_head( $eyebrow, $title, $body );
				$prices    = Academy\setting( $is_ar ? 'prices_ar' : 'prices' );
				$guarantee = Academy\setting( $is_ar ? 'guarantee_ar' : 'guarantee' );
				$durations = $is_ar ? array( '٣٠ دقيقة', '٤٥ دقيقة', '٦٠ دقيقة' ) : array( '30 min', '45 min', '60 min' );
				?>
				<div class="tp-support-grid tp-support-grid--two tp-pricing-pair">
					<?php if ( $is_guarantee ) : ?>
						<aside class="tp-support-guarantee">
							<p class="section-eyebrow section-eyebrow--light">
								<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
								<span><?php echo esc_html( Academy\tr( 'Promise & Policy', 'عهد الضمان والمرونة' ) ); ?></span>
							</p>
							<h3><?php echo esc_html( copy_text( 'pricing_guarantee_heading' ) ); ?></h3>
							<p><?php echo esc_html( $guarantee ); ?></p>
							<a class="tp-more tp-more--light" href="<?php echo esc_url( page_destination( 'refund-reschedule', 'pricing' ) ); ?>"><?php echo esc_html( copy_text( 'pricing_guarantee_link' ) ); ?></a>
						</aside>
					<?php endif; ?>

					<article class="tp-support-card tp-support-plan">
						<p class="section-eyebrow"><?php echo esc_html( copy_text( 'pricing_plan_eyebrow' ) ); ?></p>
						<h3><?php echo esc_html( $prices ); ?></h3>
						<ul class="tp-duration-pills" aria-label="<?php echo esc_attr( Academy\tr( 'Available lesson lengths', 'مدد الحصص المتاحة' ) ); ?>">
							<?php foreach ( $durations as $dur ) : ?>
								<li><?php echo esc_html( $dur ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p><?php echo esc_html( copy_text( 'pricing_plan_note' ) ); ?></p>
						<a class="tp-more" href="<?php echo esc_url( page_destination( 'pricing', 'quick-access' ) ); ?>"><?php echo esc_html( copy_text( 'pricing_plan_link' ) ); ?></a>
					</article>

					<?php if ( ! $is_guarantee ) : ?>
						<aside class="tp-support-guarantee">
							<p class="section-eyebrow section-eyebrow--light">
								<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
								<span><?php echo esc_html( Academy\tr( 'Promise & Policy', 'عهد الضمان والمرونة' ) ); ?></span>
							</p>
							<h3><?php echo esc_html( copy_text( 'pricing_guarantee_heading' ) ); ?></h3>
							<p><?php echo esc_html( $guarantee ); ?></p>
							<a class="tp-more tp-more--light" href="<?php echo esc_url( page_destination( 'refund-reschedule', 'pricing' ) ); ?>"><?php echo esc_html( copy_text( 'pricing_guarantee_link' ) ); ?></a>
						</aside>
					<?php endif; ?>
				</div>
				<?php
				break;

			case 'steps':
				$eyebrow = $args['eyebrow'] ?: copy_text( 'onboarding_eyebrow' );
				$title   = $args['title'] ?: copy_text( 'onboarding_heading' );
				$body    = $args['body'] ?: copy_text( 'onboarding_description' );
				$render_head( $eyebrow, $title, $body );
				$nums = $is_ar ? array( 1 => '٠١', 2 => '٠٢', 3 => '٠٣' ) : array( 1 => '01', 2 => '02', 3 => '03' );
				?>
				<ol class="tp-support-grid tp-support-grid--three">
					<?php for ( $step = 1; $step <= 3; $step++ ) : ?>
						<li class="tp-support-card tp-step-card">
							<span class="tp-step-card__num" aria-hidden="true"><?php echo esc_html( $nums[ $step ] ); ?></span>
							<h3><?php echo esc_html( copy_text( "onboarding_step_{$step}_title" ) ); ?></h3>
							<p><?php echo esc_html( copy_text( "onboarding_step_{$step}_summary" ) ); ?></p>
						</li>
					<?php endfor; ?>
				</ol>
				<?php
				break;

			case 'reviews':
				$eyebrow = $args['eyebrow'] ?: copy_text( 'testimonials_eyebrow' );
				$title   = $args['title'] ?: copy_text( 'testimonials_heading' );
				$render_head( $eyebrow, $title );
				$limit   = $args['limit'] > 0 ? (int) $args['limit'] : 4;
				$reviews = array_slice( $stories, 0, $limit );
				?>
				<div class="tp-support-grid tp-support-grid--two">
					<?php foreach ( $reviews as $story ) : ?>
						<article class="tp-support-card tp-review-card">
							<div class="tp-review-card__top">
								<p class="testimonial-stars" aria-hidden="true">★★★★★</p>
								<?php if ( ! empty( $story['demo'] ) ) : ?>
									<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
								<?php endif; ?>
							</div>
							<blockquote class="tp-review-card__quote"><?php echo esc_html( $story['quote'] ); ?></blockquote>
							<footer class="tp-review-card__author">
								<span class="author-crest" aria-hidden="true"><?php echo esc_html( wp_html_excerpt( $story['name'], 1 ) ); ?></span>
								<div>
									<p class="author-name"><?php echo esc_html( $story['name'] ); ?></p>
									<?php if ( ! empty( $story['byline'] ) ) : ?>
										<p class="author-meta"><?php echo esc_html( $story['byline'] ); ?></p>
									<?php endif; ?>
								</div>
							</footer>
						</article>
					<?php endforeach; ?>
				</div>
				<?php
				break;

			case 'faq':
				$eyebrow = $args['eyebrow'] ?: copy_text( 'faq_eyebrow' );
				$title   = $args['title'] ?: copy_text( 'faq_heading' );
				$body    = $args['body'] ?: copy_text( 'faq_description' );
				$limit   = $args['limit'] > 0 ? (int) $args['limit'] : 6;
				$faqs    = array_slice( Academy\records( 'tp_faq' ), 0, $limit );
				$render_head( $eyebrow, $title, $body );
				if ( $faqs ) :
					?>
					<div class="tp-support-faqs">
						<?php foreach ( $faqs as $faq ) :
							$is_demo = (bool) Academy\meta( $faq->ID, 'demo' );
							?>
							<details class="tp-faq-item">
								<summary class="tp-faq-item__summary">
									<span class="tp-faq-item__question">
										<?php if ( $is_demo ) : ?>
											<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
										<?php endif; ?>
										<span><?php echo esc_html( Academy\translated( $faq, 'title' ) ); ?></span>
									</span>
									<svg class="tp-faq-item__chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
										<path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
									</svg>
								</summary>
								<div class="tp-faq-item__body tp-prose">
									<?php echo wp_kses_post( wpautop( Academy\translated( $faq, 'body' ) ) ); ?>
								</div>
							</details>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="tp-support-empty"><?php echo esc_html( Academy\tr( 'Ask admissions about starting levels, male or female teachers, and scheduling.', 'تواصل مع القبول للاستفسار عن البداية واختيار المعلم والمواعيد.' ) ); ?></p>
				<?php endif; ?>
				<div class="tp-support-foot">
					<a class="tp-about-link" href="<?php echo esc_url( page_destination( 'faq', 'memorize' ) ); ?>"><?php echo esc_html( copy_text( 'faq_button' ) ); ?></a>
				</div>
				<?php
				break;

			case 'trial':
				$eyebrow = $args['eyebrow'] ?: copy_text( 'placement_eyebrow' );
				$title   = $args['title'] ?: copy_text( 'placement_heading' );
				$body    = $args['body'] ?: copy_text( 'placement_description' );
				?>
				<div class="tp-support-split">
					<div class="tp-support-split__copy">
						<?php $render_head( $eyebrow, $title, $body, false ); ?>
						<ul class="tp-support-checklist">
							<?php for ( $detail = 1; $detail <= 3; $detail++ ) : ?>
								<li>
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
										<path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
									</svg>
									<span><?php echo esc_html( copy_text( "placement_detail_{$detail}" ) ); ?></span>
								</li>
							<?php endfor; ?>
						</ul>
					</div>
					<div class="tp-placement tp-support-trial__card">
						<?php if ( has_action( 'tp_render_trial_form' ) ) : ?>
							<?php do_action( 'tp_render_trial_form', array( 'context' => 'block', 'program' => absint( $args['program_id'] ) ) ); ?>
						<?php else : ?>
							<a class="btn btn--gold" href="<?php echo esc_url( contact_url() ); ?>"><?php echo esc_html( copy_text( 'final-cta_whatsapp' ) ); ?></a>
						<?php endif; ?>
					</div>
				</div>
				<?php
				break;

			case 'closing_cta':
				$eyebrow = $args['eyebrow'] ?: copy_text( 'placement_eyebrow' );
				$title   = $args['title'] ?: copy_text( 'placement_heading' );
				$body    = $args['body'] ?: copy_text( 'placement_description' );
				?>
				<div class="tp-support-closing">
					<?php $render_head( $eyebrow, $title, $body ); ?>
					<?php if ( $args['meta'] ) : ?>
						<p class="tp-support-closing__meta"><?php echo esc_html( $args['meta'] ); ?></p>
					<?php endif; ?>
					<ul class="tp-support-checklist tp-support-checklist--inline">
						<?php for ( $detail = 1; $detail <= 3; $detail++ ) : ?>
							<li>
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
									<path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
								<span><?php echo esc_html( copy_text( "placement_detail_{$detail}" ) ); ?></span>
							</li>
						<?php endfor; ?>
					</ul>
					<div class="tp-support-closing__actions">
						<?php if ( $args['cta_url'] ) : ?>
							<a class="btn btn--gold btn--lg" href="<?php echo esc_url( $args['cta_url'] ); ?>">
								<?php echo esc_html( $args['cta_label'] ?: copy_text( 'brand_nav_button' ) ); ?>
							</a>
						<?php endif; ?>
						<?php if ( $args['secondary_url'] ) : ?>
							<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( $args['secondary_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $args['secondary_label'] ?: copy_text( 'placement_whatsapp' ) ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
				<?php
				break;
		endswitch;
		?>
	</div>
</section>
