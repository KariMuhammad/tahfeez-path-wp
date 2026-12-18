<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

defined( 'ABSPATH' ) || exit;

$page_id = get_queried_object_id();
$is_ar   = arabic();
$star    = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch    = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );

$email        = (string) Academy\setting( 'email' );
$whatsapp     = (string) Academy\setting( 'whatsapp' );
$guarantee    = (string) Academy\setting( $is_ar ? 'guarantee_ar' : 'guarantee' );
$booking_url  = page_destination( 'book-free-trial' );
$contact_url  = page_destination( 'contact', 'footer-contact' );
$pricing_url  = page_destination( 'pricing', 'quick-access' );
$policy_links = (array) apply_filters( 'tp_policy_links', array() );
$wa_url       = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
	? Academy\trial_whatsapp_url( '', 'any', $is_ar )
	: contact_url();

$current_key = function_exists( 'TahfeezPath\\Core\\page_key' ) ? (string) Academy\page_key() : '';
$current_url = normalize_nav_url(
	in_array( $current_key, array( 'privacy-policy', 'terms', 'refund-reschedule' ), true )
		? Academy\page_url( $current_key )
		: (string) get_permalink( $page_id )
);

ob_start();
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
$editor_content = trim( ob_get_clean() );
?>
<main id="main-content" tabindex="-1" class="tp-academy tp-legal-page">
	<header class="tp-heading tp-heading--programs tp-heading--legal">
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

	<section id="legal-policy" class="tp-support tp-support--cream tp-legal-band" aria-label="<?php echo esc_attr( get_the_title( $page_id ) ); ?>">
		<div class="container tp-legal-band__inner">
			<?php if ( $policy_links ) : ?>
				<nav class="tp-legal-nav" aria-label="<?php echo esc_attr( Academy\tr( 'Related policies', 'السياسات ذات الصلة' ) ); ?>">
					<ul class="tp-legal-nav__list">
						<?php foreach ( $policy_links as $label => $url ) :
							$is_current = '' !== $current_url && normalize_nav_url( (string) $url ) === $current_url;
							?>
							<li>
								<a class="tp-legal-nav__link" href="<?php echo esc_url( $url ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>>
									<?php echo esc_html( $label ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<div class="tp-legal-grid">
				<div class="tp-legal-main">
					<?php if ( '' !== $editor_content ) : ?>
						<article class="tp-trust-panel tp-legal-panel">
							<p class="section-eyebrow">
								<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
								<span><?php echo esc_html( Academy\tr( 'Academy Policy', 'سياسة الأكاديمية' ) ); ?></span>
							</p>
							<div class="tp-prose tp-legal-prose"><?php echo $editor_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						</article>
					<?php endif; ?>

					<section class="tp-support-guarantee tp-admissions-guarantee" aria-labelledby="tp-legal-guarantee-heading">
						<p class="section-eyebrow section-eyebrow--light">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( copy_text( 'pricing_guarantee_heading' ) ); ?></span>
						</p>
						<h2 id="tp-legal-guarantee-heading"><?php echo esc_html( Academy\tr( 'Placement & Guarantee Policy', 'سياسة الحجز والضمان' ) ); ?></h2>
						<p><?php echo esc_html( $guarantee ); ?></p>
						<div class="tp-admissions-card__links">
							<?php if ( 'refund-reschedule' !== $current_key ) : ?>
								<a class="tp-more tp-more--light" href="<?php echo esc_url( page_destination( 'refund-reschedule', 'pricing' ) ); ?>"><?php echo esc_html( copy_text( 'pricing_guarantee_link' ) ); ?></a>
							<?php endif; ?>
							<a class="tp-more tp-more--light" href="<?php echo esc_url( $pricing_url ); ?>"><?php echo esc_html( copy_text( 'pricing_plan_link' ) ); ?></a>
						</div>
					</section>
				</div>

				<aside class="tp-legal-aside" aria-label="<?php echo esc_attr( Academy\tr( 'Direct admissions contact', 'التواصل المباشر مع القبول' ) ); ?>">
					<section class="tp-admissions-card tp-legal-contact-card" aria-labelledby="tp-legal-contact-heading">
						<p class="section-eyebrow">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( Academy\tr( 'Direct Admissions', 'التواصل المباشر مع القبول' ) ); ?></span>
						</p>
						<h2 id="tp-legal-contact-heading"><?php echo esc_html( Academy\tr( 'Contact Admissions', 'تواصل مع القبول' ) ); ?></h2>
						<p class="tp-admissions-card__lead"><?php echo esc_html( Academy\tr( 'Reach admissions by email or WhatsApp for questions, scheduling changes, or refund requests.', 'تواصل مع القبول عبر البريد الإلكتروني أو واتساب للاستفسارات أو تعديل المواعيد أو طلبات الاسترداد.' ) ); ?></p>
						<?php if ( $email || $whatsapp ) : ?>
							<ul class="tp-admissions-links">
								<?php if ( $email ) : ?>
									<li>
										<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
											<strong><?php echo esc_html( Academy\tr( 'Email admissions', 'البريد الإلكتروني للقبول' ) ); ?></strong>
											<span dir="ltr"><?php echo esc_html( $email ); ?></span>
										</a>
									</li>
								<?php endif; ?>
								<?php if ( $whatsapp ) : ?>
									<li>
										<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
											<strong><?php echo esc_html( copy_text( 'placement_whatsapp' ) ); ?></strong>
											<span><bdi dir="ltr" class="tnum"><?php echo esc_html( $whatsapp ); ?></bdi></span>
										</a>
									</li>
								<?php endif; ?>
							</ul>
						<?php endif; ?>
						<a class="btn btn--emerald tp-legal-contact-card__cta" href="<?php echo esc_url( $booking_url ); ?>">
							<?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?>
						</a>
						<div class="tp-admissions-card__links">
							<a class="tp-more" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( Academy\tr( 'Contact admissions page', 'صفحة التواصل مع القبول' ) ); ?></a>
						</div>
					</section>
				</aside>
			</div>
		</div>
	</section>
</main>
