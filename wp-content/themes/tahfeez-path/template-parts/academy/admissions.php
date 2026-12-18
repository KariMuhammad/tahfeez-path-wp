<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args ?? array(), array( 'view' => 'book-free-trial' ) );
$view = in_array( $args['view'], array( 'book-free-trial', 'contact' ), true ) ? $args['view'] : 'book-free-trial';

$is_trial = ( 'book-free-trial' === $view );
$is_ar    = arabic();
$page_id  = get_queried_object_id();
$star     = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch     = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );

$email       = (string) Academy\setting( 'email' );
$whatsapp    = (string) Academy\setting( 'whatsapp' );
$prices      = (string) Academy\setting( $is_ar ? 'prices_ar' : 'prices' );
$guarantee   = (string) Academy\setting( $is_ar ? 'guarantee_ar' : 'guarantee' );
$trial_title = (string) Academy\setting( $is_ar ? 'trial_ar' : 'trial_title' );

$booking_url  = page_destination( 'book-free-trial' );
$contact_url  = page_destination( 'contact', 'footer-contact' );
$pricing_url  = page_destination( 'pricing', 'quick-access' );
$programs_url = page_destination( 'programs', 'quick-access' );
$refund_url   = page_destination( 'refund-reschedule', 'pricing' );
$policy_links = (array) apply_filters( 'tp_policy_links', array() );

$wa_url = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
	? Academy\trial_whatsapp_url( '', 'any', $is_ar )
	: contact_url();

ob_start();
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
$editor_content = trim( ob_get_clean() );

$render_guarantee_panel = static function ( string $heading_id, string $heading, bool $show_all_policies ) use (
	$star,
	$guarantee,
	$prices,
	$pricing_url,
	$programs_url,
	$refund_url,
	$policy_links
): void {
	?>
	<aside class="tp-support-guarantee tp-admissions-guarantee" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
		<p class="section-eyebrow section-eyebrow--light">
			<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
			<span><?php echo esc_html( copy_text( 'pricing_guarantee_heading' ) ); ?></span>
		</p>
		<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $heading ); ?></h2>
		<p><?php echo esc_html( $guarantee ); ?></p>
		<div class="tp-admissions-pricing-box">
			<span class="tp-admissions-pricing-box__label"><?php echo esc_html( copy_text( 'pricing_plan_eyebrow' ) ); ?></span>
			<strong class="tp-admissions-pricing-box__value"><?php echo esc_html( $prices ); ?></strong>
		</div>
		<div class="tp-admissions-card__links">
			<a class="tp-more tp-more--light" href="<?php echo esc_url( $pricing_url ); ?>"><?php echo esc_html( copy_text( 'pricing_plan_link' ) ); ?></a>
			<?php if ( $show_all_policies ) : ?>
				<a class="tp-more tp-more--light" href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( copy_text( 'programs_button' ) ); ?></a>
				<?php if ( $policy_links ) : ?>
					<?php foreach ( $policy_links as $label => $url ) : ?>
						<a class="tp-more tp-more--light" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				<?php else : ?>
					<a class="tp-more tp-more--light" href="<?php echo esc_url( $refund_url ); ?>"><?php echo esc_html( copy_text( 'pricing_guarantee_link' ) ); ?></a>
				<?php endif; ?>
			<?php else : ?>
				<a class="tp-more tp-more--light" href="<?php echo esc_url( $refund_url ); ?>"><?php echo esc_html( copy_text( 'pricing_guarantee_link' ) ); ?></a>
			<?php endif; ?>
		</div>
	</aside>
	<?php
};
?>
<main id="main-content" tabindex="-1" class="tp-academy tp-admissions-page tp-admissions-page--<?php echo esc_attr( $view ); ?>">
	<header class="tp-heading tp-heading--programs tp-heading--admissions tp-heading--<?php echo esc_attr( $view ); ?>">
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

	<?php if ( $is_trial ) : ?>
		<?php $step_nums = $is_ar ? array( 1 => '٠١', 2 => '٠٢', 3 => '٠٣' ) : array( 1 => '01', 2 => '02', 3 => '03' ); ?>
		<section id="trial-request" class="tp-support tp-support--cream tp-admissions-band" aria-label="<?php echo esc_attr( get_the_title( $page_id ) ); ?>">
			<div class="container tp-admissions-band__inner">
				<?php if ( '' !== $editor_content ) : ?>
					<div class="tp-prose tp-admissions-intro"><?php echo $editor_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>

				<div class="tp-admissions-grid">
					<div id="book-trial-form" class="tp-placement tp-admissions-form-card">
						<?php if ( has_action( 'tp_render_trial_form' ) ) : ?>
							<?php do_action( 'tp_render_trial_form', 'page' ); ?>
						<?php else : ?>
							<h2 id="tp-page-trial-fallback-heading"><?php echo esc_html( $trial_title ); ?></h2>
							<p class="tp-trial-lead"><?php echo esc_html( Academy\tr( 'Request your free 30-minute placement session directly with admissions via WhatsApp or email.', 'اطلب جلسة تحديد المستوى المجانية (٣٠ دقيقة) مباشرة مع فريق القبول عبر واتساب أو البريد الإلكتروني.' ) ); ?></p>
							<div class="tp-actions">
								<a class="btn btn--gold" href="<?php echo esc_url( contact_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( copy_text( 'final-cta_whatsapp' ) ); ?></a>
								<a class="btn btn--emerald" dir="ltr" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><bdi dir="ltr"><?php echo esc_html( $email ); ?></bdi></a>
							</div>
						<?php endif; ?>
					</div>

					<aside class="tp-admissions-aside" aria-label="<?php echo esc_attr( Academy\tr( 'Placement guide, pricing, guarantee, and contact options', 'دليل الجلسة والأسعار والضمان وخيارات التواصل' ) ); ?>">
						<section class="tp-admissions-card" aria-labelledby="tp-admissions-next-heading">
							<p class="section-eyebrow">
								<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
								<span><?php echo esc_html( copy_text( 'onboarding_eyebrow' ) ); ?></span>
							</p>
							<h2 id="tp-admissions-next-heading"><?php echo esc_html( Academy\tr( 'What Happens Next', 'ماذا يحدث بعد الطلب؟' ) ); ?></h2>
							<ol class="tp-admissions-steps">
								<?php for ( $step = 1; $step <= 3; $step++ ) : ?>
									<li>
										<span class="tp-admissions-steps__num tnum" aria-hidden="true"><?php echo esc_html( $step_nums[ $step ] ); ?></span>
										<div class="tp-admissions-steps__body">
											<h3><?php echo esc_html( copy_text( "onboarding_step_{$step}_title" ) ); ?></h3>
											<p><?php echo esc_html( copy_text( "onboarding_step_{$step}_summary" ) ); ?></p>
										</div>
									</li>
								<?php endfor; ?>
							</ol>
						</section>

						<?php
						$render_guarantee_panel(
							'tp-admissions-guarantee-heading',
							Academy\tr( 'Lesson Plans & Policy', 'خطط الدراسة والضمان' ),
							false
						);
						?>

						<section class="tp-admissions-card tp-admissions-contact-card" aria-labelledby="tp-admissions-contact-heading">
							<p class="section-eyebrow">
								<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
								<span><?php echo esc_html( Academy\tr( 'Direct Admissions', 'التواصل المباشر' ) ); ?></span>
							</p>
							<h2 id="tp-admissions-contact-heading"><?php echo esc_html( Academy\tr( 'Other Ways to Reach Us', 'طرق أخرى للتواصل' ) ); ?></h2>
							<p class="tp-admissions-card__lead"><?php echo esc_html( Academy\tr( 'Prefer to write first? Share your goal and local time zone by email or WhatsApp.', 'تفضّل الاستفسار أولًا؟ أرسل هدفك ومنطقتك الزمنية عبر البريد الإلكتروني أو واتساب.' ) ); ?></p>
							<ul class="tp-admissions-links">
								<li>
									<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
										<strong><?php echo esc_html( Academy\tr( 'Email admissions', 'البريد الإلكتروني للقبول' ) ); ?></strong>
										<span dir="ltr"><?php echo esc_html( $email ); ?></span>
									</a>
								</li>
								<li>
									<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
										<strong><?php echo esc_html( copy_text( 'placement_whatsapp' ) ); ?></strong>
										<span><bdi dir="ltr" class="tnum"><?php echo esc_html( $whatsapp ); ?></bdi></span>
									</a>
								</li>
							</ul>
							<a class="tp-more" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( Academy\tr( 'Contact admissions page', 'صفحة التواصل مع القبول' ) ); ?></a>
						</section>
					</aside>
				</div>
			</div>
		</section>

		<?php
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'faq',
				'tone'    => 'muted',
				'id'      => 'trial-faq',
				'limit'   => 4,
			)
		);
		?>

	<?php else : ?>
		<?php
		$checklist = array(
			Academy\tr( 'Whether lessons are for a child or an adult, and your starting track (reading, Tajweed, or memorization).', 'تحديد هل الدروس لطفل أم لكبير، والمسار المبدئي (القراءة أو التجويد أو الحفظ).' ),
			Academy\tr( 'Your teacher preference (male, female, or no preference) and preferred regular length (30, 45, or 60 minutes).', 'تفضيل المعلم أو المعلمة (أو عدم التفضيل) ومدة الحصة المنتظمة المناسبة (٣٠ أو ٤٥ أو ٦٠ دقيقة).' ),
			Academy\tr( 'Your city or local time zone so staff can coordinate availability and confirm by email.', 'مدينتك أو منطقتك الزمنية ليتمكن الفريق من تنسيق المواعيد وتأكيدها عبر البريد الإلكتروني.' ),
		);
		?>
		<section id="contact-channels" class="tp-support tp-support--cream tp-admissions-band" aria-labelledby="contact-channels-heading">
			<div class="container tp-support__inner">
				<?php if ( '' !== $editor_content ) : ?>
					<div class="tp-prose tp-admissions-intro"><?php echo $editor_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>

				<header class="tp-support-head tp-support-head--centered">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( Academy\tr( 'Direct Admissions', 'التواصل المباشر مع القبول' ) ); ?></span>
					</p>
					<h2 id="contact-channels-heading" class="section-title"><?php echo esc_html( Academy\tr( 'Email, WhatsApp & Free Placement Booking', 'البريد الإلكتروني وواتساب وحجز الجلسة المجانية' ) ); ?></h2>
				</header>

				<div class="tp-support-grid tp-support-grid--three tp-contact-channels">
					<article class="tp-support-card tp-contact-card">
						<div class="tp-contact-card__top">
							<span class="tp-contact-card__icon" aria-hidden="true">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
									<rect x="3" y="5" width="18" height="14" rx="2" />
									<path d="m3 7 9 6 9-6" />
								</svg>
							</span>
							<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Direct Email', 'البريد الإلكتروني المباشر' ) ); ?></p>
						</div>
						<h3><?php echo esc_html( Academy\tr( 'Email Admissions', 'مراسلة القبول بالبريد' ) ); ?></h3>
						<p><?php echo esc_html( Academy\tr( 'Write directly for general questions, lesson planning, rescheduling with 24 hours’ notice, or refund requests.', 'راسلنا للاستفسارات العامة أو خطط الدراسة أو تغيير المواعيد قبل ٢٤ ساعة أو طلبات الاسترداد.' ) ); ?></p>
						<a class="btn btn--emerald tp-contact-card__cta" dir="ltr" href="<?php echo esc_url( 'mailto:' . $email ); ?>">
							<bdi dir="ltr"><?php echo esc_html( $email ); ?></bdi>
						</a>
					</article>

					<article class="tp-support-card tp-contact-card">
						<div class="tp-contact-card__top">
							<span class="tp-contact-card__icon" aria-hidden="true">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
									<path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.45L3 20l1.1-5.1A8.5 8.5 0 1 1 21 11.5Z" />
								</svg>
							</span>
							<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'WhatsApp', 'واتساب' ) ); ?></p>
						</div>
						<h3><?php echo esc_html( copy_text( 'placement_whatsapp' ) ); ?></h3>
						<p><?php echo esc_html( Academy\tr( 'Open an editable WhatsApp draft with your track and teacher preference. Nothing is sent automatically.', 'افتح مسودة رسالة قابلة للتعديل عبر واتساب مع المسار وتفضيل المعلم، ولا يُرسل شيء تلقائيًا.' ) ); ?></p>
						<a class="btn btn--gold tp-contact-card__cta" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
							<span><?php echo esc_html( Academy\tr( 'WhatsApp', 'واتساب' ) ); ?></span>
							<bdi dir="ltr" class="tnum"><?php echo esc_html( $whatsapp ); ?></bdi>
						</a>
					</article>

					<article class="tp-support-card tp-contact-card tp-contact-card--booking">
						<div class="tp-contact-card__top">
							<span class="tp-contact-card__icon" aria-hidden="true">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
									<rect x="3" y="4" width="18" height="17" rx="2" />
									<path d="M8 2v4M16 2v4M3 10h18" />
								</svg>
							</span>
							<p class="section-eyebrow section-eyebrow--light"><?php echo esc_html( copy_text( 'hero_panel_eyebrow' ) ); ?></p>
						</div>
						<h3><?php echo esc_html( $trial_title ); ?></h3>
						<p><?php echo esc_html( Academy\tr( 'Request a free 30-minute placement session with no card required. Staff coordinate availability and confirm by email.', 'اطلب جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة دون بطاقة بنكية، وينسّق الفريق الموعد ويؤكده بالبريد.' ) ); ?></p>
						<a class="btn btn--gold tp-contact-card__cta" href="<?php echo esc_url( $booking_url ); ?>">
							<?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?>
						</a>
					</article>
				</div>
			</div>
		</section>

		<section id="contact-guidance" class="tp-support tp-support--muted tp-admissions-guidance" aria-labelledby="contact-guidance-heading">
			<div class="container">
				<div class="tp-support-grid tp-support-grid--two tp-admissions-guidance__grid">
					<section class="tp-support-card tp-admissions-card" aria-labelledby="contact-guidance-heading">
						<p class="section-eyebrow">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( Academy\tr( 'Before You Write', 'قبل إرسال رسالتك' ) ); ?></span>
						</p>
						<h2 id="contact-guidance-heading"><?php echo esc_html( Academy\tr( 'Helpful Details to Include', 'تفاصيل يُفضّل إضافتها' ) ); ?></h2>
						<ul class="tp-admissions-checklist">
							<?php foreach ( $checklist as $item ) : ?>
								<li>
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
										<path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
									</svg>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
						<p class="tp-admissions-card__note"><?php echo esc_html( Academy\tr( 'All lessons are one-to-one, and requested times are confirmed by staff via email.', 'جميع الحصص فردية، وتُؤكد المواعيد من قِبل فريق القبول عبر البريد الإلكتروني.' ) ); ?></p>
					</section>

					<?php
					$render_guarantee_panel(
						'contact-guarantee-heading',
						Academy\tr( 'Pricing & Policy Terms', 'الخطط والسياسات' ),
						true
					);
					?>
				</div>
			</div>
		</section>

		<?php
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'faq',
				'tone'    => 'cream',
				'id'      => 'contact-faq',
				'limit'   => 6,
			)
		);
		?>
	<?php endif; ?>
</main>
