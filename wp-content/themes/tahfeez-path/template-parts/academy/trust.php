<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args ?? array(), array( 'view' => 'about' ) );
$view = in_array( $args['view'], array( 'about', 'faq', 'reviews' ), true ) ? $args['view'] : 'about';

$is_ar   = arabic();
$is_page = in_array( $view, array( 'about', 'faq' ), true );
$page_id = $is_page ? get_queried_object_id() : 0;
$star    = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch    = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );

$programs_url = page_destination( 'programs', 'quick-access' );
$pricing_url  = page_destination( 'pricing', 'quick-access' );
$policy_url   = page_destination( 'refund-reschedule', get_theme_mod( 'tp_show_pricing', true ) ? 'pricing' : 'quick-access' );
$contact_url  = page_destination( 'contact', 'footer-contact' );
$booking_url  = page_destination( 'book-free-trial' );
$faq_url      = page_destination( 'faq', 'memorize' );
$reviews_url  = apply_filters( 'tp_reviews_url', '' ) ?: Academy\page_url( 'reviews' );
$wa_url       = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
	? Academy\trial_whatsapp_url( '', 'any', $is_ar )
	: contact_url();
$guarantee    = Academy\setting( $is_ar ? 'guarantee_ar' : 'guarantee' );
$trial_title  = Academy\setting( $is_ar ? 'trial_ar' : 'trial_title' );
?>
<main id="main-content" tabindex="-1" class="tp-academy tp-trust-page tp-trust-page--<?php echo esc_attr( $view ); ?>">
	<header class="tp-heading tp-heading--programs">
		<div class="container">
			<div class="tp-heading__content">
				<?php if ( 'reviews' === $view ) : ?>
					<nav class="tp-breadcrumb" aria-label="<?php echo esc_attr( Academy\tr( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
						<ol>
							<li><a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( Academy\tr( 'Home', 'الرئيسية' ) ); ?></a></li>
							<li aria-current="page"><span><?php echo esc_html( Academy\tr( 'Reviews', 'آراء الطلاب' ) ); ?></span></li>
						</ol>
					</nav>
					<p class="section-eyebrow section-eyebrow--light">
						<img width="18" height="18" alt="" src="<?php echo esc_url( $star ); ?>">
						<span><?php echo esc_html( Academy\tr( 'Student & Parent Reflections', 'تجارب الطلاب وأولياء الأمور' ) ); ?></span>
					</p>
					<h1><?php echo esc_html( Academy\tr( 'Student Reviews', 'آراء الطلاب والطالبات' ) ); ?></h1>
					<p><?php echo esc_html( Academy\tr( 'Read reflections from learners and parents about one-to-one Quran, Tajweed, and Arabic lessons.', 'اطّلع على آراء الطلاب وأولياء الأمور حول الدروس الفردية في القرآن والتجويد واللغة العربية.' ) ); ?></p>
				<?php else : ?>
					<a class="section-eyebrow section-eyebrow--light" href="<?php echo esc_url( home_link() ); ?>">
						<img width="18" height="18" alt="" src="<?php echo esc_url( $star ); ?>">
						<span><?php echo esc_html( copy_text( 'brand_name' ) ); ?></span>
					</a>
					<h1><?php echo esc_html( get_the_title( $page_id ) ); ?></h1>
					<?php if ( has_excerpt( $page_id ) ) : ?>
						<p><?php echo esc_html( get_the_excerpt( $page_id ) ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</div>
			<?php if ( $is_page && has_post_thumbnail( $page_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $page_id, 'large', array( 'class' => 'tp-feature' ) ); ?>
			<?php else : ?>
				<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
			<?php endif; ?>
		</div>
	</header>

	<?php if ( 'about' === $view ) : ?>
		<?php
		ob_start();
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		$editor_content  = trim( ob_get_clean() );
		$stories         = apply_filters( 'tp_home_stories', array() );
		$stories         = is_array( $stories ) ? $stories : array();
		$has_reviews     = ! empty( $stories );
		$has_demo_review = false;
		foreach ( $stories as $story ) {
			if ( ! empty( $story['demo'] ) ) {
				$has_demo_review = true;
				break;
			}
		}
		?>
		<section id="about-intro" class="tp-support tp-support--cream tp-trust-intro-band" aria-label="<?php echo esc_attr( get_the_title( $page_id ) ); ?>">
			<div class="container">
				<div class="tp-trust-intro-grid">
					<div class="tp-trust-panel">
						<p class="section-eyebrow">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( Academy\tr( 'About the Academy', 'عن الأكاديمية' ) ); ?></span>
						</p>
						<?php if ( '' !== $editor_content ) : ?>
							<div class="tp-prose tp-trust-editor"><?php echo $editor_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php else : ?>
							<p class="tp-prose"><?php echo esc_html( Academy\tr( 'At Tahfeez Path, children and adults learn Arabic reading, Quran recitation, and memorization in live one-to-one online lessons.', 'في مسار التحفيظ يتعلم الأطفال والكبار قراءة العربية وتلاوة القرآن وحفظه في حصص فردية مباشرة عبر الإنترنت.' ) ); ?></p>
						<?php endif; ?>
					</div>

					<aside class="tp-trust-facts" aria-labelledby="tp-about-facts-heading">
						<p class="section-eyebrow">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( Academy\tr( 'Academy Snapshot', 'نظرة عامة' ) ); ?></span>
						</p>
						<h2 id="tp-about-facts-heading"><?php echo esc_html( Academy\tr( 'How Lessons Work', 'ملخص نظام الدراسة' ) ); ?></h2>
						<dl class="tp-program-specs">
							<div class="tp-program-spec">
								<dt><?php echo esc_html( Academy\tr( 'Format', 'نظام الدروس' ) ); ?></dt>
								<dd><?php echo esc_html( copy_text( 'pricing_plan_eyebrow' ) ); ?></dd>
							</div>
							<div class="tp-program-spec">
								<dt><?php echo esc_html( Academy\tr( 'Learners', 'الفئات المستفيدة' ) ); ?></dt>
								<dd><?php echo esc_html( copy_text( 'onboarding_benefit_1' ) ); ?></dd>
							</div>
							<div class="tp-program-spec">
								<dt><?php echo esc_html( Academy\tr( 'Regular lengths', 'مدد الحصص المنتظمة' ) ); ?></dt>
								<dd><?php echo esc_html( Academy\tr( '30, 45, or 60 minutes', '٣٠ أو ٤٥ أو ٦٠ دقيقة' ) ); ?></dd>
							</div>
							<div class="tp-program-spec">
								<dt><?php echo esc_html( Academy\tr( 'Placement', 'تحديد المستوى' ) ); ?></dt>
								<dd><?php echo esc_html( Academy\tr( 'Free 30-minute placement by request; staff coordinate and confirm by email.', 'جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة عند الطلب؛ ينسّق الفريق الموعد ويؤكده بالبريد.' ) ); ?></dd>
							</div>
							<div class="tp-program-spec">
								<dt><?php echo esc_html( Academy\tr( 'Policy', 'السياسة والضمان' ) ); ?></dt>
								<dd><?php echo esc_html( $guarantee ); ?></dd>
							</div>
						</dl>
						<div class="tp-trust-facts__actions">
							<a class="btn btn--emerald" href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( Academy\tr( 'Explore Programs', 'تصفح البرامج' ) ); ?></a>
							<a class="tp-more" href="<?php echo esc_url( $reviews_url ); ?>"><?php echo esc_html( Academy\tr( 'Read Student Reviews', 'قراءة آراء الطلاب' ) ); ?></a>
						</div>
					</aside>
				</div>
			</div>
		</section>

		<section id="about-approach" class="tp-support tp-support--muted tp-trust-approach" aria-labelledby="about-approach-heading">
			<div class="container tp-support__inner">
				<header class="tp-support-head tp-support-head--centered">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( Academy\tr( 'Teaching Approach', 'منهجية التعليم' ) ); ?></span>
					</p>
					<h2 id="about-approach-heading" class="section-title"><?php echo esc_html( Academy\tr( 'Calm, Structured One-to-One Guidance', 'تعليم فردي هادئ ومتدرج' ) ); ?></h2>
					<p class="section-lead"><?php echo esc_html( Academy\tr( 'Lessons center on plain-language explanations, live recitation practice, and pacing suited to your schedule and time zone.', 'تركز الدروس على الشرح الواضح والتدريب الشفهي المباشر والتدرج المناسب لوقتك ومنطقتك الزمنية.' ) ); ?></p>
				</header>

				<div class="tp-support-grid tp-support-grid--two">
					<article class="tp-support-card tp-trust-approach-card">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( '01 · Individual Pace', '٠١ · وتيرة فردية' ) ); ?></p>
						<h3><?php echo esc_html( Academy\tr( 'Private Live Sessions', 'حصص فردية مباشرة' ) ); ?></h3>
						<p><?php echo esc_html( Academy\tr( 'Every class pairs one learner with one teacher so children and adults can read aloud, repeat sounds, and ask questions without rushing.', 'تُعقد كل حصة بين طالب واحد ومعلم واحد ليتعلّم الأطفال والكبار ويتدربوا على القراءة دون استعجال.' ) ); ?></p>
					</article>
					<article class="tp-support-card tp-trust-approach-card">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( '02 · Clear Instruction', '٠٢ · وضوح الشرح' ) ); ?></p>
						<h3><?php echo esc_html( Academy\tr( 'Plain English & Live Practice', 'شرح واضح ووقت للتطبيق' ) ); ?></h3>
						<p><?php echo esc_html( Academy\tr( 'Teachers explain Arabic letters, vowels, and Tajweed rules clearly in English and reserve dedicated time in each lesson for guided practice.', 'يشرح المعلمون الحروف والحركات وأحكام التجويد بوضوح باللغة الإنجليزية مع تخصيص وقت كافٍ للتطبيق.' ) ); ?></p>
					</article>
					<article class="tp-support-card tp-trust-approach-card">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( '03 · Connected Tracks', '٠٣ · مسارات مترابطة' ) ); ?></p>
						<h3><?php echo esc_html( Academy\tr( 'Reading, Tajweed & Steady Review', 'القراءة والتجويد والمراجعة' ) ); ?></h3>
						<p><?php echo esc_html( Academy\tr( 'Begin with foundational Arabic reading, build fluency in Quran recitation, or follow a steady memorization and revision plan supported by our library and Digital Mushaf.', 'ابدأ بأساسيات القراءة العربية أو طوّر تلاوتك وتجويدك أو اتبع خطة حفظ ومراجعة منتظمة مع المكتبة والمصحف الرقمي.' ) ); ?></p>
					</article>
					<article class="tp-support-card tp-trust-approach-card">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( '04 · Clear Terms', '٠٤ · شروط واضحة' ) ); ?></p>
						<h3><?php echo esc_html( Academy\tr( 'Confirmed Scheduling & Policy', 'تنسيق المواعيد والضمان' ) ); ?></h3>
						<p><?php echo esc_html( Academy\tr( 'Request a free 30-minute placement in your local time zone with your teacher preference. Staff confirm by email, and regular lessons include free rescheduling with at least 24 hours’ notice and a 100% first-week satisfaction refund.', 'اطلب جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة حسب توقيتك وتفضيلك للمعلم. يؤكد الفريق الموعد بالبريد، وتشمل الحصص المنتظمة تغيير الموعد مجانًا بإشعار مسبق لا يقل عن ٢٤ ساعة واسترداد ١٠٠٪ خلال الأسبوع الأول عند عدم الرضا.' ) ); ?></p>
					</article>
				</div>

				<div class="tp-support-foot tp-trust-foot-links">
					<a class="tp-about-link" href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( copy_text( 'programs_button' ) ); ?></a>
					<a class="tp-more" href="<?php echo esc_url( $pricing_url ); ?>"><?php echo esc_html( copy_text( 'pricing_plan_link' ) ); ?></a>
					<a class="tp-more" href="<?php echo esc_url( $faq_url ); ?>"><?php echo esc_html( copy_text( 'faq_button' ) ); ?></a>
				</div>
			</div>
		</section>

		<?php
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'steps',
				'tone'    => 'cream',
				'id'      => 'about-journey',
			)
		);
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'teachers',
				'tone'    => 'emerald',
				'id'      => 'about-faculty',
				'limit'   => 3,
			)
		);
		if ( $has_reviews ) {
			get_template_part(
				'template-parts/academy/supporting',
				null,
				array(
					'section' => 'reviews',
					'tone'    => 'cream',
					'id'      => 'about-reviews',
					'eyebrow' => $has_demo_review ? copy_text( 'testimonials_eyebrow' ) : Academy\tr( 'Student Reviews', 'آراء الطلاب والطالبات' ),
					'limit'   => 4,
				)
			);
			?>
			<div class="tp-trust-reviews-bar tp-support--cream">
				<div class="container tp-support-foot">
					<a class="tp-about-link" href="<?php echo esc_url( $reviews_url ); ?>"><?php echo esc_html( Academy\tr( 'View All Reviews', 'عرض جميع الآراء' ) ); ?></a>
				</div>
			</div>
			<?php
		} else {
			?>
			<section id="about-reviews" class="tp-support tp-support--cream tp-support-reviews" aria-labelledby="about-reviews-heading">
				<div class="container tp-support__inner">
					<header class="tp-support-head tp-support-head--centered">
						<p class="section-eyebrow">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( Academy\tr( 'Student Reviews', 'آراء الطلاب والطالبات' ) ); ?></span>
						</p>
						<h2 id="about-reviews-heading" class="section-title"><?php echo esc_html( copy_text( 'testimonials_heading' ) ); ?></h2>
					</header>
					<p class="tp-support-empty"><?php echo esc_html( Academy\tr( 'Student and parent reviews will appear here once published.', 'ستظهر آراء الطلاب وأولياء الأمور هنا فور نشرها.' ) ); ?></p>
					<div class="tp-support-foot">
						<a class="tp-about-link" href="<?php echo esc_url( $reviews_url ); ?>"><?php echo esc_html( Academy\tr( 'Reviews Page', 'صفحة آراء الطلاب' ) ); ?></a>
					</div>
				</div>
			</section>
			<?php
		}
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section'         => 'closing_cta',
				'tone'            => 'emerald',
				'id'              => 'about-placement',
				'cta_url'         => $booking_url,
				'cta_label'       => copy_text( 'brand_nav_button' ),
				'secondary_url'   => $wa_url,
				'secondary_label' => copy_text( 'placement_whatsapp' ),
			)
		);
		?>

	<?php elseif ( 'faq' === $view ) : ?>
		<?php
		$faqs          = Academy\records( 'tp_faq' );
		$faq_terms     = get_terms( array( 'taxonomy' => 'tp_faq_category', 'hide_empty' => true, 'orderby' => 'term_id', 'order' => 'ASC' ) );
		$grouped_by_id = array();
		$uncategorized = array();

		foreach ( $faqs as $faq ) {
			$assigned = get_the_terms( $faq->ID, 'tp_faq_category' );
			if ( is_array( $assigned ) && $assigned ) {
				foreach ( $assigned as $term ) {
					if ( $term instanceof \WP_Term ) {
						$grouped_by_id[ (int) $term->term_id ][] = $faq;
					}
				}
			} else {
				$uncategorized[] = $faq;
			}
		}

		$faq_groups = array();
		if ( ! empty( $grouped_by_id ) && is_array( $faq_terms ) && ! is_wp_error( $faq_terms ) ) {
			foreach ( $faq_terms as $term ) {
				$tid = (int) $term->term_id;
				if ( empty( $grouped_by_id[ $tid ] ) ) {
					continue;
				}
				$labels       = Academy\term_map( array( $term ) );
				$faq_groups[] = array(
					'slug'  => 'term-' . $tid,
					'label' => $labels[ $tid ] ?? $term->name,
					'items' => $grouped_by_id[ $tid ],
				);
			}
			if ( $uncategorized ) {
				$faq_groups[] = array(
					'slug'  => 'general',
					'label' => Academy\tr( 'General Questions', 'أسئلة عامة' ),
					'items' => $uncategorized,
				);
			}
		}

		$render_faq_items = static function ( array $items ): void {
			?>
			<div class="tp-support-faqs">
				<?php foreach ( $items as $faq ) :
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
			<?php
		};
		?>
		<section id="faq-list" class="tp-support tp-support--cream tp-trust-faq-band" aria-label="<?php echo esc_attr( get_the_title( $page_id ) ); ?>">
			<div class="container">
				<?php
				ob_start();
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				$faq_intro = trim( ob_get_clean() );
				if ( '' !== $faq_intro ) :
					?>
					<div class="tp-prose tp-programs-intro"><?php echo $faq_intro; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>

				<?php if ( $faq_groups ) : ?>
					<?php if ( count( $faq_groups ) > 1 ) : ?>
						<nav class="tp-faq-jump" aria-label="<?php echo esc_attr( Academy\tr( 'FAQ categories', 'تصنيفات الأسئلة الشائعة' ) ); ?>">
							<ul class="tp-faq-jump__list">
								<?php foreach ( $faq_groups as $group ) : ?>
									<li>
										<a class="tp-faq-jump__link" href="<?php echo esc_url( '#faq-group-' . $group['slug'] ); ?>">
											<?php echo esc_html( $group['label'] ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</nav>
					<?php endif; ?>

					<div class="tp-faq-groups">
						<?php foreach ( $faq_groups as $group ) :
							$group_id = 'faq-group-' . $group['slug'];
							$head_id  = 'faq-group-head-' . $group['slug'];
							?>
							<section id="<?php echo esc_attr( $group_id ); ?>" class="tp-faq-group" aria-labelledby="<?php echo esc_attr( $head_id ); ?>">
								<h2 id="<?php echo esc_attr( $head_id ); ?>" class="tp-faq-group__title"><?php echo esc_html( $group['label'] ); ?></h2>
								<?php $render_faq_items( $group['items'] ); ?>
							</section>
						<?php endforeach; ?>
					</div>
				<?php elseif ( $faqs ) : ?>
					<?php $render_faq_items( $faqs ); ?>
				<?php else : ?>
					<div class="tp-trust-empty">
						<p class="section-eyebrow">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( copy_text( 'faq_eyebrow' ) ); ?></span>
						</p>
						<h2><?php echo esc_html( Academy\tr( 'No questions published yet', 'لا توجد أسئلة منشورة حاليًا' ) ); ?></h2>
						<p><?php echo esc_html( Academy\tr( 'Ask admissions about starting levels, male or female teachers, and scheduling.', 'تواصل مع القبول للاستفسار عن البداية واختيار المعلم والمواعيد.' ) ); ?></p>
						<div class="tp-actions">
							<a class="btn btn--emerald" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( Academy\tr( 'Contact Admissions', 'تواصل مع القبول' ) ); ?></a>
							<a class="btn btn--gold" href="<?php echo esc_url( $booking_url ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<section id="faq-resources" class="tp-support tp-support--muted tp-trust-links-band" aria-labelledby="faq-resources-heading">
			<div class="container tp-support__inner">
				<header class="tp-support-head tp-support-head--centered">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( Academy\tr( 'Admissions & Policies', 'القبول والسياسات' ) ); ?></span>
					</p>
					<h2 id="faq-resources-heading" class="section-title"><?php echo esc_html( Academy\tr( 'Pricing, Policies, Contact & Booking', 'الخطط والسياسات والتواصل والحجز' ) ); ?></h2>
				</header>

				<div class="tp-support-grid tp-support-grid--two">
					<article class="tp-support-card tp-trust-dest-card">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Pricing', 'الأسعار' ) ); ?></p>
						<h3><a href="<?php echo esc_url( $pricing_url ); ?>"><?php echo esc_html( Academy\tr( 'Lesson Plans & Regular Lengths', 'خطط الدراسة ومدد الحصص' ) ); ?></a></h3>
						<p><?php echo esc_html( Academy\tr( 'Choose 30, 45, or 60 minutes for regular lessons. Staff confirm availability and payment arrangements directly with you.', 'اختر ٣٠ أو ٤٥ أو ٦٠ دقيقة للحصص المنتظمة، ويؤكد فريقنا المواعيد وترتيبات الدفع معك مباشرة.' ) ); ?></p>
						<a class="tp-more" href="<?php echo esc_url( $pricing_url ); ?>"><?php echo esc_html( copy_text( 'pricing_plan_link' ) ); ?></a>
					</article>

					<article class="tp-support-card tp-trust-dest-card">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Policy', 'السياسة والضمان' ) ); ?></p>
						<h3><a href="<?php echo esc_url( $policy_url ); ?>"><?php echo esc_html( copy_text( 'pricing_guarantee_link' ) ); ?></a></h3>
						<p><?php echo esc_html( $guarantee ); ?></p>
						<a class="tp-more" href="<?php echo esc_url( $policy_url ); ?>"><?php echo esc_html( Academy\tr( 'Read Policy', 'اقرأ السياسة' ) ); ?></a>
					</article>

					<article class="tp-support-card tp-trust-dest-card">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Contact', 'التواصل' ) ); ?></p>
						<h3><a href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( Academy\tr( 'Contact Admissions', 'تواصل مع القبول' ) ); ?></a></h3>
						<p><?php echo esc_html( Academy\tr( 'Tell us your learning goals and local time zone by email or WhatsApp before requesting your placement.', 'أخبرنا بأهدافك ومنطقتك الزمنية عبر البريد الإلكتروني أو واتساب قبل حجز جلستك.' ) ); ?></p>
						<a class="tp-more" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( Academy\tr( 'Contact Us', 'تواصل معنا' ) ); ?></a>
					</article>

					<article class="tp-support-card tp-trust-dest-card">
						<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Booking', 'الحجز' ) ); ?></p>
						<h3><a href="<?php echo esc_url( $booking_url ); ?>"><?php echo esc_html( $trial_title ); ?></a></h3>
						<p><?php echo esc_html( Academy\tr( 'Free 30-minute placement by request with no card required. Staff coordinate availability and confirm by email.', 'جلسة تحديد مستوى مجانية (٣٠ دقيقة) عند الطلب دون بطاقة بنكية، مع تنسيق وتأكيد الموعد عبر البريد.' ) ); ?></p>
						<a class="tp-more" href="<?php echo esc_url( $booking_url ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
					</article>
				</div>
			</div>
		</section>

		<?php
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section'         => 'closing_cta',
				'tone'            => 'emerald',
				'id'              => 'faq-booking',
				'cta_url'         => $booking_url,
				'cta_label'       => copy_text( 'brand_nav_button' ),
				'secondary_url'   => $wa_url,
				'secondary_label' => copy_text( 'placement_whatsapp' ),
			)
		);
		?>

	<?php else : ?>
		<?php
		$stories      = apply_filters( 'tp_home_stories', array() );
		$real_reviews = array();
		$demo_reviews = array();
		if ( is_array( $stories ) ) {
			foreach ( $stories as $story ) {
				if ( empty( $story['quote'] ) && empty( $story['name'] ) ) {
					continue;
				}
				if ( ! empty( $story['demo'] ) ) {
					$demo_reviews[] = $story;
				} else {
					$real_reviews[] = $story;
				}
			}
		}
		$ordered_reviews = array_merge( $real_reviews, $demo_reviews );
		?>
		<section id="reviews-list" class="tp-support tp-support--cream tp-trust-reviews-band" aria-labelledby="reviews-list-heading">
			<div class="container tp-support__inner">
				<header class="tp-support-head tp-support-head--centered">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( ! $real_reviews && $demo_reviews ? copy_text( 'testimonials_eyebrow' ) : Academy\tr( 'Published Reviews', 'آراء منشورة' ) ); ?></span>
					</p>
					<h2 id="reviews-list-heading" class="section-title"><?php echo esc_html( copy_text( 'testimonials_heading' ) ); ?></h2>
				</header>

				<?php if ( $ordered_reviews ) : ?>
					<div class="tp-support-grid tp-support-grid--two">
						<?php foreach ( $ordered_reviews as $story ) :
							$is_demo = ! empty( $story['demo'] );
							?>
							<article class="tp-support-card tp-review-card<?php echo $is_demo ? ' tp-review-card--demo' : ''; ?>">
								<div class="tp-review-card__top">
									<img class="tp-review-card__mark" src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
									<?php if ( $is_demo ) : ?>
										<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
									<?php else : ?>
										<span class="tp-review-card__tag"><?php echo esc_html( Academy\tr( 'Published review', 'رأي منشور' ) ); ?></span>
									<?php endif; ?>
								</div>
								<?php if ( ! empty( $story['quote'] ) ) : ?>
									<blockquote class="tp-review-card__quote"><?php echo esc_html( $story['quote'] ); ?></blockquote>
								<?php endif; ?>
								<footer class="tp-review-card__author">
									<span class="author-crest" aria-hidden="true"><?php echo esc_html( wp_html_excerpt( (string) $story['name'], 1 ) ); ?></span>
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
				<?php else : ?>
					<div class="tp-trust-empty">
						<p class="section-eyebrow">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( Academy\tr( 'No Reviews Yet', 'لا توجد آراء بعد' ) ); ?></span>
						</p>
						<h3><?php echo esc_html( Academy\tr( 'Student reviews will appear here soon', 'ستُعرض آراء الطلاب هنا قريبًا' ) ); ?></h3>
						<p><?php echo esc_html( Academy\tr( 'No student or parent reviews are published right now. Explore our one-to-one programs or request a free 30-minute placement session.', 'لا توجد آراء منشورة للطلاب أو أولياء الأمور حاليًا. يمكنك تصفح برامجنا الفردية أو طلب جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة.' ) ); ?></p>
						<div class="tp-actions">
							<a class="btn btn--emerald" href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( Academy\tr( 'Explore Programs', 'تصفح البرامج' ) ); ?></a>
							<a class="btn btn--gold" href="<?php echo esc_url( $booking_url ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<section id="reviews-paths" class="tp-support tp-support--muted tp-trust-links-band" aria-labelledby="reviews-paths-heading">
			<div class="container tp-support__inner">
				<header class="tp-support-head tp-support-head--centered">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( Academy\tr( 'Next Steps', 'الخطوة التالية' ) ); ?></span>
					</p>
					<h2 id="reviews-paths-heading" class="section-title"><?php echo esc_html( Academy\tr( 'Explore Programs or Book a Free Trial', 'تصفح البرامج أو احجز جلسة مجانية' ) ); ?></h2>
				</header>

				<div class="tp-support-grid tp-support-grid--two">
					<article class="tp-support-card tp-trust-dest-card">
						<p class="section-eyebrow"><?php echo esc_html( copy_text( 'programs_eyebrow' ) ); ?></p>
						<h3><a href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( copy_text( 'programs_heading' ) ); ?></a></h3>
						<p><?php echo esc_html( copy_text( 'programs_description' ) ); ?></p>
						<a class="tp-more" href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( copy_text( 'programs_button' ) ); ?></a>
					</article>

					<article class="tp-support-card tp-trust-dest-card">
						<p class="section-eyebrow"><?php echo esc_html( copy_text( 'placement_eyebrow' ) ); ?></p>
						<h3><a href="<?php echo esc_url( $booking_url ); ?>"><?php echo esc_html( $trial_title ); ?></a></h3>
						<p><?php echo esc_html( Academy\tr( 'Request a free 30-minute placement session with no card needed. Staff coordinate availability and confirm by email.', 'اطلب جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة دون بطاقة بنكية، وينسّق الفريق الموعد ويؤكده بالبريد.' ) ); ?></p>
						<a class="tp-more" href="<?php echo esc_url( $booking_url ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
					</article>
				</div>
			</div>
		</section>

		<?php
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section'         => 'closing_cta',
				'tone'            => 'emerald',
				'id'              => 'reviews-booking',
				'cta_url'         => $booking_url,
				'cta_label'       => copy_text( 'brand_nav_button' ),
				'secondary_url'   => $wa_url,
				'secondary_label' => copy_text( 'placement_whatsapp' ),
			)
		);
		?>
	<?php endif; ?>
</main>
