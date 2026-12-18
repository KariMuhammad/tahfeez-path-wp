<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

defined( 'ABSPATH' ) || exit;

$page_id = get_queried_object_id();
$is_ar   = arabic();
$star    = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch    = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );

$to_digits = static fn( string $value ): string => $is_ar
	? strtr( $value, array( '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩' ) )
	: $value;

$prices       = (string) Academy\setting( $is_ar ? 'prices_ar' : 'prices' );
$guarantee    = (string) Academy\setting( $is_ar ? 'guarantee_ar' : 'guarantee' );
$trial_title  = (string) Academy\setting( $is_ar ? 'trial_ar' : 'trial_title' );
$email        = (string) Academy\setting( 'email' );
$whatsapp     = (string) Academy\setting( 'whatsapp' );
$booking_url  = page_destination( 'book-free-trial' );
$contact_url  = page_destination( 'contact', 'footer-contact' );
$refund_url   = page_destination( 'refund-reschedule', 'pricing' );
$wa_url       = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
	? Academy\trial_whatsapp_url( '', 'any', $is_ar )
	: contact_url();
$policy_links = (array) apply_filters( 'tp_policy_links', array() );
$has_intro    = '' !== trim( (string) get_post_field( 'post_content', $page_id ) );

$durations = array(
	array(
		'minutes'  => 30,
		'question' => Academy\tr(
			'Does a shorter slot fit your daily routine, or would a longer sitting suit your schedule better?',
			'هل يناسب الوقت الأقصر جدولك اليومي، أم تناسبك جلسة أطول؟'
		),
	),
	array(
		'minutes'  => 45,
		'question' => Academy\tr(
			'Would a mid-length slot fit how many days per week you plan to study?',
			'هل تناسب المدة المتوسطة عدد الأيام التي تخطط للدراسة فيها أسبوعيًا؟'
		),
	),
	array(
		'minutes'  => 60,
		'question' => Academy\tr(
			'Do you prefer a longer single sitting over shorter sessions spread across the week?',
			'هل تفضّل جلسة واحدة أطول بدلًا من حصص أقصر موزّعة خلال الأسبوع؟'
		),
	),
);

$policy_points = array(
	Academy\tr( 'Free 30-minute placement session by request (no card required).', 'جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة عند الطلب (دون بطاقة بنكية).' ),
	Academy\tr( 'Staff coordinate availability and confirm your slot by email.', 'ينسّق الفريق المواعيد المتاحة ويؤكّد موعدك عبر البريد الإلكتروني.' ),
);
?>
<main id="main-content" tabindex="-1" class="tp-academy tp-pricing-page">
	<header class="tp-heading tp-heading--programs tp-heading--pricing">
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

	<section id="pricing-plans" class="tp-support tp-support--cream tp-pricing-overview" aria-labelledby="pricing-plans-heading">
		<div class="container tp-support__inner">
			<div class="tp-prose tp-programs-intro"><?php while ( have_posts() ) : the_post(); ?><?php the_content(); ?><?php endwhile; ?></div>

			<header class="tp-support-head tp-support-head--centered">
				<p class="section-eyebrow">
					<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
					<span><?php echo esc_html( copy_text( 'pricing_eyebrow' ) ); ?></span>
				</p>
				<h2 id="pricing-plans-heading" class="section-title"><?php echo esc_html( copy_text( 'pricing_heading' ) ); ?></h2>
				<?php if ( ! $has_intro ) : ?>
					<p class="section-lead"><?php echo esc_html( copy_text( 'pricing_description' ) ); ?></p>
				<?php endif; ?>
			</header>

			<div class="tp-pricing-quote">
				<div class="tp-pricing-quote__copy">
					<p class="section-eyebrow"><?php echo esc_html( copy_text( 'pricing_plan_eyebrow' ) ); ?></p>
					<h3><?php echo esc_html( $prices ); ?></h3>
					<p><?php echo esc_html( copy_text( 'pricing_plan_note' ) ); ?></p>
				</div>
				<div class="tp-pricing-quote__actions">
					<a class="btn btn--emerald" href="<?php echo esc_url( $booking_url ); ?>">
						<?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?>
					</a>
					<a class="tp-about-link" href="<?php echo esc_url( $contact_url ); ?>">
						<?php echo esc_html( Academy\tr( 'Contact admissions', 'تواصل مع القبول' ) ); ?>
					</a>
				</div>
			</div>

			<div class="tp-support-grid tp-support-grid--three tp-pricing-durations" role="region" aria-label="<?php echo esc_attr( Academy\tr( 'Regular lesson duration comparison', 'مقارنة مدد الحصص المنتظمة' ) ); ?>">
				<?php foreach ( $durations as $option ) :
					$dur_label = sprintf( Academy\tr( '%s min', '%s دقيقة' ), $to_digits( (string) $option['minutes'] ) );
					?>
					<article class="tp-support-card tp-pricing-card">
						<h3 class="tnum"><?php echo esc_html( $dur_label ); ?></h3>
						<p><?php echo esc_html( $option['question'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>

			<aside class="tp-pricing-policy" aria-labelledby="tp-pricing-policy-heading">
				<div class="tp-pricing-policy__terms">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( copy_text( 'pricing_guarantee_heading' ) ); ?></span>
					</p>
					<h3 id="tp-pricing-policy-heading"><?php echo esc_html( Academy\tr( 'Placement, confirmation & guarantee', 'تحديد المستوى والتأكيد والضمان' ) ); ?></h3>
					<p class="tp-pricing-policy__guarantee"><?php echo esc_html( $guarantee ); ?></p>
					<ul class="tp-pricing-policy__list">
						<?php foreach ( $policy_points as $point ) : ?>
							<li>
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
									<path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
								<span><?php echo esc_html( $point ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="tp-pricing-policy__paths">
					<p class="tp-pricing-policy__label"><?php echo esc_html( Academy\tr( 'Direct admissions contact', 'التواصل المباشر مع القبول' ) ); ?></p>
					<ul class="tp-pricing-links">
						<li>
							<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
								<strong><?php echo esc_html( Academy\tr( 'Email admissions', 'البريد الإلكتروني للقبول' ) ); ?></strong>
								<span dir="ltr"><?php echo esc_html( $email ); ?></span>
							</a>
						</li>
						<li>
							<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
								<strong><?php echo esc_html( copy_text( 'placement_whatsapp' ) ); ?></strong>
								<span><bdi dir="ltr"><?php echo esc_html( $whatsapp ); ?></bdi></span>
							</a>
						</li>
					</ul>
					<div class="tp-pricing-policy__links">
						<?php if ( $policy_links ) : ?>
							<?php foreach ( $policy_links as $label => $url ) : ?>
								<a class="tp-more" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
							<?php endforeach; ?>
						<?php else : ?>
							<a class="tp-more" href="<?php echo esc_url( $refund_url ); ?>"><?php echo esc_html( copy_text( 'pricing_guarantee_link' ) ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</aside>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section' => 'faq',
			'tone'    => 'muted',
			'id'      => 'pricing-faq',
			'limit'   => 6,
		)
	);
	get_template_part(
		'template-parts/academy/supporting',
		null,
		array(
			'section'         => 'closing_cta',
			'tone'            => 'emerald',
			'id'              => 'pricing-booking',
			'eyebrow'         => copy_text( 'placement_eyebrow' ),
			'title'           => copy_text( 'placement_heading' ),
			'body'            => copy_text( 'placement_description' ),
			'meta'            => $trial_title,
			'cta_url'         => $booking_url,
			'cta_label'       => copy_text( 'brand_nav_button' ),
			'secondary_url'   => $wa_url,
			'secondary_label' => copy_text( 'placement_whatsapp' ),
		)
	);
	?>
</main>
