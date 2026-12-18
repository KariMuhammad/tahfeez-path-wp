<?php
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

get_header();

$star          = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch          = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );
$home_url      = home_link();
$programs_url  = page_destination( 'programs', 'quick-access' );
$mushaf_anchor = get_theme_mod( 'tp_show_grow', true ) ? 'grow' : 'quick-access';
$resources_url = page_destination( 'library', 'quick-access' );
$mushaf_url    = page_destination( 'mushaf', $mushaf_anchor );
$contact_url   = page_destination( 'contact', 'footer-contact' );
?>
<main id="main-content" class="tp-academy tp-page-shell tp-404-page" tabindex="-1">
	<header class="tp-heading tp-heading--programs tp-heading--404">
		<div class="container">
			<div class="tp-heading__content">
				<p class="section-eyebrow section-eyebrow--light">
					<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
					<span><?php echo esc_html( copy_text( 'brand_name' ) ); ?> · <bdi dir="ltr" class="tnum">404</bdi></span>
				</p>
				<h1><?php esc_html_e( 'Page not found', 'tahfeez-path' ); ?></h1>
				<p class="tp-heading__lead">
					<?php echo esc_html( text( 'The page you requested may have moved or is no longer available. Choose one of the paths below to continue.', 'قد تكون الصفحة التي طلبتها قد نُقلت أو لم تعد متاحة. يمكنك المتابعة عبر أحد المسارات التالية.' ) ); ?>
				</p>
				<div class="tp-404-actions">
					<a class="btn btn--gold" href="<?php echo esc_url( $home_url ); ?>"><?php esc_html_e( 'Return home', 'tahfeez-path' ); ?></a>
					<a class="btn btn--ghost" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( text( 'Contact admissions', 'تواصل مع القبول' ) ); ?></a>
				</div>
			</div>
			<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
		</div>
	</header>

	<section class="tp-page-band tp-404-recovery" aria-labelledby="tp-404-recovery-heading">
		<div class="container tp-404-recovery__inner">
			<header class="tp-404-recovery__head">
				<p class="section-eyebrow">
					<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
					<span><?php echo esc_html( text( 'Where to go next', 'وجهات مقترحة' ) ); ?></span>
				</p>
				<h2 id="tp-404-recovery-heading" class="section-title"><?php echo esc_html( text( 'Explore the Academy', 'تصفح أقسام الأكاديمية' ) ); ?></h2>
			</header>

			<div class="tp-cards tp-404-grid">
				<article class="tp-card tp-404-card">
					<p class="section-eyebrow"><?php echo esc_html( text( 'Start Here', 'نقطة البداية' ) ); ?></p>
					<h3><a href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( text( 'Home', 'الرئيسية' ) ); ?></a></h3>
					<p class="tp-prose"><?php echo esc_html( text( 'Return to the academy overview, tracks, and placement options.', 'العودة إلى الصفحة الرئيسية واستعراض المسارات وخيارات تحديد المستوى.' ) ); ?></p>
					<div class="tp-actions">
						<a class="tp-more" href="<?php echo esc_url( $home_url ); ?>"><?php esc_html_e( 'Return home', 'tahfeez-path' ); ?></a>
					</div>
				</article>

				<article class="tp-card tp-404-card">
					<p class="section-eyebrow"><?php echo esc_html( text( 'Curriculum', 'المناهج' ) ); ?></p>
					<h3><a href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( text( 'Programs', 'البرامج' ) ); ?></a></h3>
					<p class="tp-prose"><?php echo esc_html( text( 'Browse structured one-to-one Qur’an, Tajweed, and Arabic reading programs.', 'تصفح برامج القرآن والتجويد والقراءة العربية في حصص فردية منظمة.' ) ); ?></p>
					<div class="tp-actions">
						<a class="tp-more" href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( text( 'Explore programs', 'تصفح البرامج' ) ); ?></a>
					</div>
				</article>

				<article class="tp-card tp-404-card">
					<p class="section-eyebrow"><?php echo esc_html( text( 'Study Materials', 'مواد الدراسة' ) ); ?></p>
					<h3><a href="<?php echo esc_url( $resources_url ); ?>"><?php echo esc_html( text( 'Resources', 'المصادر' ) ); ?></a></h3>
					<p class="tp-prose"><?php echo esc_html( text( 'Open the Educational Library and Digital Mushaf for reading and practice.', 'افتح المكتبة التعليمية والمصحف الرقمي للقراءة والتدريب.' ) ); ?></p>
					<div class="tp-actions">
						<a class="tp-more" href="<?php echo esc_url( $resources_url ); ?>"><?php echo esc_html( text( 'Educational Library', 'المكتبة التعليمية' ) ); ?></a>
						<?php if ( $mushaf_url !== $resources_url ) : ?>
							<a class="tp-more" href="<?php echo esc_url( $mushaf_url ); ?>"><?php echo esc_html( text( 'Digital Mushaf', 'المصحف الرقمي' ) ); ?></a>
						<?php endif; ?>
					</div>
				</article>

				<article class="tp-card tp-404-card">
					<p class="section-eyebrow"><?php echo esc_html( text( 'Admissions', 'القبول' ) ); ?></p>
					<h3><a href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( text( 'Contact', 'تواصل معنا' ) ); ?></a></h3>
					<p class="tp-prose"><?php echo esc_html( text( 'Reach our admissions team with questions or request a free 30-minute placement session.', 'تواصل مع فريق القبول للاستفسار أو طلب جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة.' ) ); ?></p>
					<div class="tp-actions">
						<a class="tp-more" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( text( 'Contact admissions', 'تواصل مع القبول' ) ); ?></a>
					</div>
				</article>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
