<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

defined( 'ABSPATH' ) || exit;

$args   = wp_parse_args( $args ?? array(), array( 'view' => 'programs' ) );
$view   = $args['view'];
$single = ( 'program' === $view );
$is_ar  = arabic();
$star   = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch   = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );

if ( $single ) :
	$post   = get_queried_object();
	$record = $post instanceof \WP_Post ? Academy\profile( $post ) : null;
	if ( ! $record ) {
		return;
	}
	$level_terms = get_the_terms( $record['id'], 'tp_level' );
	$level_ids   = is_array( $level_terms ) ? array_map( 'absint', wp_list_pluck( $level_terms, 'term_id' ) ) : array();
	$track_terms = get_the_terms( $record['id'], 'tp_track' );
	$track_slugs = is_array( $track_terms ) ? wp_list_pluck( $track_terms, 'slug' ) : array();
	$is_hifz     = in_array( 'hifz', $track_slugs, true ) || false !== stripos( $record['title'], 'memoriz' ) || false !== mb_stripos( $record['title'], 'حفظ' );
	$header_meta = implode( ' · ', array_filter( array( $record['terms'], $record['minutes'] ) ) );
	$wa_url      = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
		? Academy\trial_whatsapp_url( $record['title'], 'any', $is_ar )
		: contact_url();
	$to_digits   = static fn( string $value ): string => $is_ar
		? strtr( $value, array( '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩' ) )
		: $value;
	$hero_lead   = ! $is_ar && has_excerpt( $record['id'] )
		? get_the_excerpt( $record['id'] )
		: wp_trim_words( wp_strip_all_tags( $record['body'] ), 26 );

	$plan_stages = $is_hifz
		? array(
			array( Academy\tr( 'New lesson', 'الدرس الجديد' ), Academy\tr( 'Memorize new ayat with your teacher', 'حفظ آيات جديدة مع معلمك' ), 'سَبَق', 'gold' ),
			array( Academy\tr( 'Recent revision', 'المراجعة القريبة' ), Academy\tr( 'Review recently memorized verses', 'تثبيت المحفوظ القريب' ), 'سَبْقِي', 'emerald' ),
			array( Academy\tr( 'Long-term revision', 'المراجعة البعيدة' ), Academy\tr( 'Murajaah of earlier surahs and juz', 'مراجعة السور والأجزاء السابقة' ), 'مَنْزِل', 'emerald' ),
		)
		: array(
			array( Academy\tr( 'Guided recitation', 'القراءة الموجهة' ), Academy\tr( 'Read and practise directly with your teacher', 'تطبيق عملي مباشر مع المعلم' ), 'قِرَاءَة', 'gold' ),
			array( Academy\tr( 'Applied practice', 'التدريب والتصحيح' ), Academy\tr( 'Refine rules, articulation, and fluency', 'ضبط المخارج والأحكام بدقة' ), 'تَطْبِيق', 'emerald' ),
			array( Academy\tr( 'Review & next target', 'المراجعة والورد القادم' ), Academy\tr( 'Reinforce progress and set home goals', 'تثبيت الدرس وتحديد هدف الحصة القادمة' ), 'مُرَاجَعَة', 'emerald' ),
		);

	$trust_strip = array(
		array(
			'title' => Academy\tr( 'Live 1-to-1 Classes', 'حصص فردية مباشرة' ),
			'sub'   => Academy\tr( 'Private one-student sessions', 'درس خاص لطالب واحد' ),
		),
		array(
			'title' => Academy\tr( 'Qualified Teachers', 'معلمون ومعلمات مؤهلون' ),
			'sub'   => Academy\tr( 'Male & female teachers available', 'اختيار معلم أو معلمة' ),
		),
		array(
			'title' => Academy\tr( 'Personal Study Plan', 'خطة دراسية مخصصة' ),
			'sub'   => Academy\tr( '30, 45, or 60-minute pace', '٣٠ أو ٤٥ أو ٦٠ دقيقة' ),
		),
		array(
			'title' => Academy\tr( 'Free 30-Min Placement', 'تحديد مستوى مجاني' ),
			'sub'   => Academy\tr( 'No card needed to begin', '٣٠ دقيقة دون بطاقة بنكية' ),
		),
	);

	$audiences = array(
		array(
			'title' => Academy\tr( 'Complete Beginners', 'المبتدئون من الصفر' ),
			'body'  => Academy\tr( 'Start from foundational reading, short surahs, and clear letter articulation without feeling rushed.', 'ابدأ من الأساسيات أو قصار السور مع شرح هادئ وتدريب متدرج يناسب خطوتك الأولى.' ),
			'icon'  => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title' => Academy\tr( 'Adults & Professionals', 'الكبار وأصحاب الأعمال' ),
			'body'  => Academy\tr( 'Balance full work or university schedules with structured 30, 45, or 60-minute lessons in your local time zone.', 'نظّم تعلمك حول دوامك أو دراستك بحصص مرنة مدتها ٣٠ أو ٤٥ أو ٦٠ دقيقة حسب توقيتك.' ),
			'icon'  => '<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16M4 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title' => Academy\tr( 'Children & Youth', 'الأطفال والناشئة' ),
			'body'  => Academy\tr( 'Patient, encouraging one-to-one sessions designed to keep young learners engaged and consistent.', 'جلسات فردية مشجعة تمنح الأطفال ثقة في القراءة والحفظ مع متابعة لطيفة ومستمرة.' ),
			'icon'  => '<path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 16.8l-6.2 4.5 2.4-7.4L2 9.4h7.6L12 2Z" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title' => Academy\tr( 'Busy Mothers & Parents', 'الأمهات وأولياء الأمور' ),
			'body'  => Academy\tr( 'Request a female or male teacher during quieter hours of the day, with flexible 24-hour rescheduling.', 'اطلب معلمة أو معلمًا في الأوقات المناسبة للأسرة، مع إمكانية تعديل الموعد قبل ٢٤ ساعة.' ),
			'icon'  => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title' => Academy\tr( 'Returning Learners', 'العائدون بعد انقطاع' ),
			'body'  => Academy\tr( 'Refresh previous portions and rebuild steady momentum with a realistic revision plan before adding new material.', 'استعد ما تعلمته سابقًا بخطة مراجعة واقعية تعيد إليك الثبات قبل الانتقال إلى دروس جديدة.' ),
			'icon'  => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title' => Academy\tr( 'Non-Arabic Speakers', 'الناطقون بغير العربية' ),
			'body'  => Academy\tr( 'Teachers explain sounds, pronunciation points, and revision steps clearly in English—no prior Arabic fluency required.', 'يشرح المعلمون المخارج والخطوات بوضوح باللغة الإنجليزية دون اشتراط إتقان العربية مسبقًا.' ),
			'icon'  => '<path d="M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20ZM2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z" stroke-linecap="round" stroke-linejoin="round"/>',
		),
	);

	$curriculum_rows = array();
	$objectives      = ! empty( $record['objectives'] ) ? (array) $record['objectives'] : array();
	$default_rows    = $is_hifz
		? array(
			array(
				'title' => Academy\tr( 'Reading & Makharij Readiness', 'ضبط القراءة ومخارج الحروف' ),
				'body'  => Academy\tr( 'Confirm accurate pronunciation and steady Mushaf reading before locking in new memorization targets.', 'التأكد من سلامة النطق ومخارج الحروف والقراءة المنضبطة قبل تثبيت أوراد الحفظ الجديدة.' ),
				'tags'  => array(),
			),
			array(
				'title' => Academy\tr( 'New Verse Memorization & Repetition', 'حفظ الآيات الجديدة وتثبيتها' ),
				'body'  => Academy\tr( 'Memorize manageable daily portions through guided listening, careful repetition, and verse-by-verse recall.', 'حفظ ورد يومي متوازن عبر الاستماع الموجه والتكرار المنظم واسترجاع الآيات بدقة.' ),
				'tags'  => array(),
			),
			array(
				'title' => Academy\tr( 'Connecting Verses for Smooth Flow', 'الربط بين الآيات والسور' ),
				'body'  => Academy\tr( 'Link the ending of each ayah to the opening of the next so recitation flows naturally without hesitation.', 'ربط نهاية كل آية ببداية الآية التالية لتتصل التلاوة بسلاسة وثبات.' ),
				'tags'  => array(),
			),
			array(
				'title' => Academy\tr( 'Sabaq, Sabqi & Manzil Revision', 'منهجية السبق والسبقي والمنزل' ),
				'body'  => Academy\tr( 'Balance new memorization (Sabaq), recent review (Sabqi), and long-term retention (Manzil) in every weekly cycle.', 'الموازنة بين الحفظ الجديد (السبق) والمراجعة القريبة (السبقي) والمراجعة البعيدة (المنزل) أسبوعيًا.' ),
				'tags'  => $is_ar ? array( 'السبق', 'السبقي', 'المنزل' ) : array( 'Sabaq', 'Sabqi', 'Manzil' ),
			),
			array(
				'title' => Academy\tr( 'Regular Mastery & Progress Checks', 'تقييمات دورية لمتابعة الإتقان' ),
				'body'  => Academy\tr( 'Periodic assessments confirm retention across completed surahs and adjust daily targets as your pace grows.', 'اختبارات مراجعة منتظمة للتأكد من ثبات المحفوظ وتعديل الخطة وفق تقدمك.' ),
				'tags'  => array(),
			),
		)
		: array(
			array(
				'title' => Academy\tr( 'Assessment & Clear Starting Point', 'تحديد المستوى ونقطة البداية' ),
				'body'  => Academy\tr( 'Your teacher checks current reading, familiarity, and goals during placement to set a practical first milestone.', 'يقيّم معلمك مستوى القراءة الحالي والأهداف لتحديد نقطة بداية مناسبة ومريحة.' ),
				'tags'  => array(),
			),
			array(
				'title' => Academy\tr( 'Core Concepts & Articulation', 'إتقان الأساسيات والمخارج' ),
				'body'  => Academy\tr( 'Build accurate letter recognition, pronunciation, and foundational rules step by step with immediate feedback.', 'ترسيخ نطق الحروف والقواعد الأساسية خطوة بخطوة مع تصحيح فوري أثناء الدرس.' ),
				'tags'  => array(),
			),
			array(
				'title' => Academy\tr( 'Guided Live Application', 'التطبيق العملي المباشر' ),
				'body'  => Academy\tr( 'Apply every lesson directly in guided reading or recitation rather than memorizing theory in isolation.', 'تطبيق القواعد مباشرة في القراءة والتلاوة بدل الاكتفاء بالشرح النظري.' ),
				'tags'  => array(),
			),
			array(
				'title' => Academy\tr( 'Reading, Practice & Review Cycle', 'دورة القراءة والتدريب والمراجعة' ),
				'body'  => Academy\tr( 'Each week balances guided reading, targeted drills, and structured review so skills stay sharp between classes.', 'توازن كل حصة بين القراءة الموجهة والتدريب العملي والمراجعة لتثبيت المهارة.' ),
				'tags'  => $is_ar ? array( 'قراءة', 'تطبيق', 'مراجعة' ) : array( 'Reading', 'Practice', 'Review' ),
			),
			array(
				'title' => Academy\tr( 'Weekly Milestones & Progress Notes', 'متابعة التقدم والأهداف الأسبوعية' ),
				'body'  => Academy\tr( 'Finish every session knowing exactly what to practise at home and how close you are to your next goal.', 'تنتهي كل حصة بتحديد تمرين واضح للمنزل وخطوة محددة للحصة التالية.' ),
				'tags'  => array(),
			),
		);

	foreach ( $objectives as $idx => $obj_text ) {
		$curriculum_rows[] = array(
			'title' => sprintf( Academy\tr( 'Learning Goal %s', 'الهدف التعليمي %s' ), $to_digits( (string) ( $idx + 1 ) ) ),
			'body'  => $obj_text,
			'tags'  => array(),
		);
	}
	foreach ( $default_rows as $row ) {
		if ( count( $curriculum_rows ) >= 6 ) {
			break;
		}
		$curriculum_rows[] = $row;
	}

	$class_steps = $is_hifz
		? array(
			array( Academy\tr( 'Review Earlier Verses', 'مراجعة المحفوظ السابق' ), Academy\tr( 'Begin by reciting your recent and long-term revision portions to strengthen retention.', 'تبدأ الحصة بتسميع المراجعة القريبة والبعيدة لترسيخ الثبات.' ) ),
			array( Academy\tr( 'Learn New Ayat With Your Teacher', 'حفظ الآيات الجديدة مع المعلم' ), Academy\tr( 'Listen to accurate model recitation and repeat new verses until your pronunciation is steady.', 'الاستماع إلى التلاوة النموذجية وتكرار الآيات الجديدة حتى تستقيم قراءتها.' ) ),
			array( Academy\tr( 'Live Tajweed & Pronunciation Correction', 'تصحيح التجويد والنطق مباشرة' ), Academy\tr( 'Receive calm, immediate guidance on letter articulation, vowels, and stops.', 'تصحيح فوري ولطيف لمخارج الحروف والحركات ومواضع الوقف.' ) ),
			array( Academy\tr( 'Guided Recall Without Looking', 'الاسترجاع والتثبيت دون نظر' ), Academy\tr( 'Practise connecting verses from memory while your teacher checks accuracy and flow.', 'تسميع الآيات وربطها غيبًا تحت إشراف المعلم للتأكد من دقة الحفظ.' ) ),
			array( Academy\tr( 'Set Your Next Home Target', 'تحديد ورد المنزل للحصة القادمة' ), Academy\tr( 'Leave with a clear, achievable portion to review and prepare before your next class.', 'تحديد ورد واضح وقابل للإنجاز للمراجعة والاستعداد قبل الدرس القادم.' ) ),
		)
		: array(
			array( Academy\tr( 'Warm-Up & Previous Lesson Check', 'مراجعة الدرس السابق' ), Academy\tr( 'Recap key points from your last session so every new skill builds on a firm foundation.', 'استرجاع ما سبق في الدرس الماضي ليكون البناء مترابطًا ومستقرًا.' ) ),
			array( Academy\tr( 'Step-by-Step New Material', 'شرح وتطبيق الدرس الجديد' ), Academy\tr( 'Your teacher introduces one clear concept or passage at a pace matched to your level.', 'عرض نقطة جديدة أو مقطع جديد بأسلوب مبسط يناسب مستواك.' ) ),
			array( Academy\tr( 'Immediate Teacher Feedback', 'ملاحظات وتصحيح فوري' ), Academy\tr( 'Practise aloud with real-time corrections on pronunciation, rhythm, and rule application.', 'تطبيق صوتي مباشر مع تصحيح دقيق للنطق والقراءة والأحكام.' ) ),
			array( Academy\tr( 'Guided Repetition & Mastery Drills', 'تدريبات مركزة لتثبيت المهارة' ), Academy\tr( 'Reinforce challenging words or rules through focused examples and Mushaf reading.', 'تدريبات عملية على الكلمات أو القواعد المهمة حتى تتقنها بثقة.' ) ),
			array( Academy\tr( 'Clear Home Practice Plan', 'خطة تدريب واضحة للمنزل' ), Academy\tr( 'Finish with specific workbook pages or passages to practise before your next lesson.', 'تختم الحصة بتحديد التمارين أو المقاطع المطلوبة قبل اللقاء التالي.' ) ),
		);
	?>
	<main id="main-content" tabindex="-1" class="tp-academy tp-programs-page tp-programs-page--detail">
		<header class="tp-heading tp-heading--programs tp-heading--program-detail">
			<div class="container">
				<div class="tp-program-hero__grid">
					<div class="tp-program-hero__copy">
						<nav class="tp-breadcrumb" aria-label="<?php echo esc_attr( Academy\tr( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
							<ol>
								<li><a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( Academy\tr( 'Home', 'الرئيسية' ) ); ?></a></li>
								<li><a href="<?php echo esc_url( page_destination( 'programs', 'quick-access' ) ); ?>"><?php echo esc_html( Academy\tr( 'Programs', 'البرامج' ) ); ?></a></li>
								<li aria-current="page"><span><?php echo esc_html( $record['title'] ); ?></span></li>
							</ol>
						</nav>
						<div class="tp-heading__meta">
							<?php if ( ! empty( $record['demo'] ) ) : ?>
								<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
							<?php endif; ?>
							<?php if ( $header_meta ) : ?>
								<p class="section-eyebrow section-eyebrow--light">
									<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
									<span><?php echo esc_html( $header_meta ); ?></span>
								</p>
							<?php endif; ?>
						</div>
						<h1><?php echo esc_html( $record['title'] ); ?></h1>
						<?php if ( $hero_lead ) : ?>
							<p class="tp-program-hero__lead"><?php echo esc_html( $hero_lead ); ?></p>
						<?php endif; ?>
						<div class="tp-program-hero__actions">
							<a class="btn btn--gold btn--lg" href="<?php echo esc_url( $record['trial'] ); ?>">
								<?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?>
							</a>
							<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( copy_text( 'placement_whatsapp' ) ); ?>
							</a>
						</div>
					</div>

					<aside class="tp-program-hero-plan" aria-label="<?php echo esc_attr( Academy\tr( 'Sample lesson structure', 'نموذج خطة الحصة' ) ); ?>">
						<div class="tp-program-hero-plan__badge tp-program-hero-plan__badge--top">
							<img width="14" height="14" alt="" src="<?php echo esc_url( $star ); ?>">
							<span><?php echo esc_html( Academy\tr( '1-on-1 Live Lessons · Male & Female Teachers', 'دروس فردية مباشرة · معلمون ومعلمات' ) ); ?></span>
						</div>

						<div class="tp-program-hero-plan__card">
							<div class="tp-program-hero-plan__header">
								<span class="tp-program-hero-plan__title"><?php echo esc_html( Academy\tr( "Today's lesson plan", 'خطة الحصة اليومية' ) ); ?></span>
								<span class="tp-program-hero-plan__pill"><?php echo esc_html( $record['minutes'] ); ?></span>
							</div>

							<ul class="tp-program-hero-plan__list">
								<?php foreach ( $plan_stages as [ $stage_title, $stage_desc, $stage_tag, $stage_tone ] ) : ?>
									<li class="tp-program-hero-plan__row">
										<span class="tp-program-hero-plan__dot tp-program-hero-plan__dot--<?php echo esc_attr( $stage_tone ); ?>" aria-hidden="true"></span>
										<div class="tp-program-hero-plan__row-copy">
											<strong><?php echo esc_html( $stage_title ); ?></strong>
											<span><?php echo esc_html( $stage_desc ); ?></span>
										</div>
										<span class="tp-program-hero-plan__ar" lang="ar" dir="rtl"><?php echo esc_html( $stage_tag ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>

							<div class="tp-program-hero-plan__footer">
								<div class="tp-program-hero-plan__footer-meta">
									<span><?php echo esc_html( Academy\tr( 'Tracked after every lesson', 'توثيق التقدم بعد كل حصة' ) ); ?></span>
									<strong><?php echo esc_html( Academy\tr( '1-to-1', 'فردي ١-١' ) ); ?></strong>
								</div>
								<span class="tp-program-hero-plan__bar" aria-hidden="true"><span></span></span>
							</div>
						</div>

						<div class="tp-program-hero-plan__badge tp-program-hero-plan__badge--bottom">
							<span><?php echo esc_html( Academy\setting( $is_ar ? 'trial_ar' : 'trial_title' ) ); ?></span>
						</div>
					</aside>
				</div>

				<ul class="tp-program-trust-strip" aria-label="<?php echo esc_attr( Academy\tr( 'Program highlights', 'أبرز مميزات البرنامج' ) ); ?>">
					<?php foreach ( $trust_strip as $trust_item ) : ?>
						<li>
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
							</svg>
							<div>
								<strong><?php echo esc_html( $trust_item['title'] ); ?></strong>
								<span><?php echo esc_html( $trust_item['sub'] ); ?></span>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</header>

		<section class="tp-support tp-support--cream tp-programs-detail-band" aria-label="<?php echo esc_attr( $record['title'] ); ?>">
			<div class="container">
				<?php get_template_part( 'template-parts/academy/profile', null, array( 'item' => $record, 'teacher' => false, 'detail' => true ) ); ?>
			</div>
		</section>

		<section id="program-audience" class="tp-support tp-support--muted tp-program-audience" aria-labelledby="program-audience-heading">
			<div class="container tp-support__inner">
				<header class="tp-support-head tp-support-head--centered">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( Academy\tr( 'Who It Is For', 'لمن هذا البرنامج' ) ); ?></span>
					</p>
					<h2 id="program-audience-heading" class="section-title">
						<?php echo esc_html( sprintf( Academy\tr( 'Who Can Join %s?', 'من يناسب برنامج %s؟' ), $record['title'] ) ); ?>
					</h2>
					<p class="section-lead">
						<?php echo esc_html( Academy\tr( 'Every student receives an individual starting point and pacing matched to their age, schedule, and fluency.', 'يحصل كل طالب على خطة بداية ووتيرة تعليمية مخصصة تناسب عمره ووقته ومستواه.' ) ); ?>
					</p>
				</header>

				<div class="tp-support-grid tp-support-grid--three">
					<?php foreach ( $audiences as $audience ) : ?>
						<article class="tp-support-card tp-audience-card">
							<span class="tp-audience-card__icon" aria-hidden="true">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
									<?php echo $audience['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</svg>
							</span>
							<h3><?php echo esc_html( $audience['title'] ); ?></h3>
							<p><?php echo esc_html( $audience['body'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section id="program-curriculum" class="tp-support tp-support--cream tp-program-curriculum" aria-labelledby="program-curriculum-heading">
			<div class="container tp-support__inner">
				<header class="tp-support-head tp-support-head--centered">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( Academy\tr( 'Structured Syllabus', 'المنهج ومراحل التقدم' ) ); ?></span>
					</p>
					<h2 id="program-curriculum-heading" class="section-title">
						<?php echo esc_html( Academy\tr( 'Curriculum & Learning Outcomes', 'المنهج ومخرجات التعلم' ) ); ?>
					</h2>
					<p class="section-lead">
						<?php echo esc_html( Academy\tr( 'Clear milestones guide your progress from your first placement session to steady independent mastery.', 'خطوات واضحة تقودك من جلسة تحديد المستوى الأولى حتى التمكّن والثبات.' ) ); ?>
					</p>
				</header>

				<ol class="tp-curriculum-rows">
					<?php foreach ( $curriculum_rows as $idx => $row ) : ?>
						<li class="tp-curriculum-row">
							<span class="tp-curriculum-row__num" aria-hidden="true"><?php echo esc_html( $to_digits( str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
							<div class="tp-curriculum-row__title">
								<h3><?php echo esc_html( $row['title'] ); ?></h3>
								<?php if ( ! empty( $row['tags'] ) ) : ?>
									<div class="tp-curriculum-row__tags">
										<?php foreach ( $row['tags'] as $tag ) : ?>
											<span><?php echo esc_html( $tag ); ?></span>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
							<p class="tp-curriculum-row__body"><?php echo esc_html( $row['body'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<section id="program-class-flow" class="tp-support tp-support--muted tp-program-class-flow" aria-labelledby="program-class-flow-heading">
			<div class="container tp-support__inner">
				<div class="tp-class-flow__grid">
					<div class="tp-class-flow__media-wrap">
						<figure class="tp-class-flow__media">
							<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/program-class-preview.png' ) ); ?>" alt="" width="1408" height="792" loading="lazy" class="tp-class-flow__img">
						</figure>
						<div class="tp-class-flow__pill">
							<img width="14" height="14" alt="" src="<?php echo esc_url( $star ); ?>">
							<span><?php echo esc_html( $record['minutes'] . ' · ' . Academy\tr( 'Live 1-to-1', 'مباشر ١-١' ) ); ?></span>
						</div>
					</div>

					<div class="tp-class-flow__copy">
						<header class="tp-support-head">
							<p class="section-eyebrow">
								<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
								<span><?php echo esc_html( Academy\tr( 'Inside Every Session', 'داخل كل حصة' ) ); ?></span>
							</p>
							<h2 id="program-class-flow-heading" class="section-title">
								<?php echo esc_html( Academy\tr( 'What Happens in a Live Online Class?', 'ماذا يحدث خلال الحصة المباشرة؟' ) ); ?>
							</h2>
						</header>

						<ol class="tp-class-flow__steps">
							<?php foreach ( $class_steps as $idx => [ $step_title, $step_body ] ) : ?>
								<li class="tp-class-flow__step">
									<span class="tp-class-flow__num" aria-hidden="true"><?php echo esc_html( $to_digits( str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
									<div>
										<h3><?php echo esc_html( $step_title ); ?></h3>
										<p><?php echo esc_html( $step_body ); ?></p>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				</div>
			</div>
		</section>

		<?php
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'teachers',
				'tone'    => 'emerald',
				'id'      => 'program-teachers',
				'limit'   => 3,
			)
		);
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section'      => 'resources',
				'tone'         => 'cream',
				'id'           => 'program-resources',
				'level_ids'    => $level_ids,
				'limit'        => 3,
				'banner_image' => get_theme_file_uri( 'assets/images/program-journey-art.png' ),
			)
		);
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'pricing',
				'tone'    => 'muted',
				'id'      => 'program-pricing',
			)
		);
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'faq',
				'tone'    => 'cream',
				'id'      => 'program-faq',
				'limit'   => 6,
			)
		);
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section'         => 'closing_cta',
				'tone'            => 'emerald',
				'id'              => 'program-booking',
				'eyebrow'         => copy_text( 'placement_eyebrow' ),
				'title'           => sprintf(
					Academy\tr( 'Begin %s with a Free 30-Minute Placement', 'ابدأ برنامج %s بجلسة تحديد مستوى مجانية (٣٠ دقيقة)' ),
					$record['title']
				),
				'body'            => copy_text( 'placement_description' ),
				'meta'            => implode(
					' · ',
					array_filter(
						array(
							! empty( $record['demo'] ) ? Academy\tr( 'Demo', 'مثال' ) : '',
							$record['terms'],
							$record['minutes'],
						)
					)
				),
				'cta_url'         => $record['trial'],
				'cta_label'       => copy_text( 'brand_nav_button' ),
				'secondary_url'   => $wa_url,
				'secondary_label' => copy_text( 'placement_whatsapp' ),
			)
		);
		?>
	</main>
	<?php
	return;
endif;

$page_id     = get_queried_object_id();
$items       = Academy\records( 'tp_program' );
$has_reviews = (bool) apply_filters( 'tp_home_stories', array() );
?>
<main id="main-content" tabindex="-1" class="tp-academy tp-programs-page tp-programs-page--listing">
	<header class="tp-heading tp-heading--programs">
		<div class="container">
			<div class="tp-heading__content">
				<a class="section-eyebrow section-eyebrow--light" href="<?php echo esc_url( home_link() ); ?>">
					<img width="18" height="18" alt="" src="<?php echo esc_url( $star ); ?>">
					<span><?php echo esc_html( copy_text( 'brand_name' ) ); ?></span>
				</a>
				<h1><?php echo esc_html( get_the_title( $page_id ) ); ?></h1>
				<?php if ( has_excerpt( $page_id ) ) : ?>
					<p><?php echo esc_html( get_the_excerpt( $page_id ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail( $page_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $page_id, 'large', array( 'class' => 'tp-feature' ) ); ?>
			<?php else : ?>
				<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
			<?php endif; ?>
		</div>
	</header>

	<section id="programs-catalog" class="tp-support tp-support--cream tp-programs-catalog" aria-labelledby="programs-catalog-heading">
		<div class="container">
			<div class="tp-prose tp-programs-intro">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php the_content(); ?>
				<?php endwhile; ?>
			</div>

			<header class="tp-support-head tp-support-head--centered">
				<p class="section-eyebrow">
					<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
					<span><?php echo esc_html( copy_text( 'programs_eyebrow' ) ); ?></span>
				</p>
				<h2 id="programs-catalog-heading" class="section-title"><?php echo esc_html( copy_text( 'programs_heading' ) ); ?></h2>
			</header>

			<div class="tp-cards tp-programs-grid">
				<?php
				$profiles = array_map( 'TahfeezPath\\Core\\profile', $items );
				foreach ( $profiles as $index => $profile ) {
					if ( $profile['featured'] ) {
						array_splice( $profiles, $index, 1 );
						array_unshift( $profiles, $profile );
						break;
					}
				}
				foreach ( $profiles as $index => $profile ) : ?>
					<?php get_template_part( 'template-parts/academy/profile', null, array( 'item' => $profile, 'index' => $index ) ); ?>
				<?php endforeach; ?>
				<?php if ( ! $items ) : ?>
					<p class="tp-support-empty"><?php echo esc_html( Academy\tr( 'Contact admissions to ask about current availability.', 'تواصل مع القبول لمعرفة المواعيد المتاحة.' ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section' => 'benefits',
			'tone'    => 'muted',
			'id'      => 'programs-benefits',
		)
	);
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section' => 'resources',
			'tone'    => 'cream',
			'id'      => 'programs-resources',
			'limit'   => 3,
		)
	);
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section' => 'teachers',
			'tone'    => 'emerald',
			'id'      => 'programs-teachers',
			'limit'   => 3,
		)
	);
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section' => 'pricing',
			'tone'    => 'cream',
			'id'      => 'programs-pricing',
		)
	);
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section' => 'steps',
			'tone'    => 'muted',
			'id'      => 'programs-steps',
		)
	);
	if ( $has_reviews ) {
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'reviews',
				'tone'    => 'cream',
				'id'      => 'programs-reviews',
				'limit'   => 4,
			)
		);
	}
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section' => 'faq',
			'tone'    => $has_reviews ? 'muted' : 'cream',
			'id'      => 'programs-faq',
			'limit'   => 6,
		)
	);
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section' => 'trial',
			'tone'    => 'emerald',
			'id'      => 'programs-trial',
		)
	);
	?>
</main>
