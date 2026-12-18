<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

defined( 'ABSPATH' ) || exit;

$args   = wp_parse_args( $args ?? array(), array( 'view' => 'teachers' ) );
$single = ( 'teacher' === $args['view'] );
$is_ar  = arabic();
$star   = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch   = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );

if ( $single ) {
	$post   = get_queried_object();
	$record = $post instanceof \WP_Post ? Academy\profile( $post ) : null;
	if ( ! $record ) {
		return;
	}
	$hero_id     = $record['id'];
	$header_meta = implode( ' · ', array_filter( array( $record['gender'], $record['terms'] ) ) );
	$others      = array_slice( array_values( array_filter( Academy\records( 'tp_teacher' ), static fn( $item ) => (int) $item->ID !== (int) $record['id'] ) ), 0, 3 );
} else {
	$hero_id     = get_queried_object_id();
	$items       = Academy\records( 'tp_teacher' );
	$has_reviews = (bool) apply_filters( 'tp_home_stories', array() );
	$has_intro   = '' !== trim( (string) get_post_field( 'post_content', $hero_id ) );
	$wa_url      = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
		? Academy\trial_whatsapp_url( '', 'any', $is_ar )
		: contact_url();
}
?>
<main id="main-content" tabindex="-1" class="tp-academy tp-teachers-page <?php echo $single ? 'tp-teachers-page--detail' : 'tp-teachers-page--listing'; ?>">
	<header class="tp-heading tp-heading--programs <?php echo $single ? 'tp-heading--teacher' : 'tp-heading--teachers'; ?>">
		<div class="container">
			<div class="tp-heading__content">
				<?php if ( $single ) : ?>
					<nav class="tp-breadcrumb" aria-label="<?php echo esc_attr( Academy\tr( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
						<ol>
							<li><a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( Academy\tr( 'Home', 'الرئيسية' ) ); ?></a></li>
							<li><a href="<?php echo esc_url( page_destination( 'teachers', 'learn' ) ); ?>"><?php echo esc_html( Academy\tr( 'Teachers', 'المعلمون' ) ); ?></a></li>
							<li aria-current="page"><span><?php echo esc_html( $record['title'] ); ?></span></li>
						</ol>
					</nav>
					<?php if ( ! empty( $record['demo'] ) || $header_meta ) : ?>
						<div class="tp-heading__meta">
							<?php if ( ! empty( $record['demo'] ) ) : ?>
								<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
							<?php endif; ?>
							<?php if ( $header_meta ) : ?>
								<p class="section-eyebrow section-eyebrow--light"><img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>"><span><?php echo esc_html( $header_meta ); ?></span></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<h1><?php echo esc_html( $record['title'] ); ?></h1>
					<?php if ( $record['credentials'] ) : ?><p class="tp-teacher-hero__cred"><?php echo esc_html( $record['credentials'] ); ?></p><?php endif; ?>
				<?php else : ?>
					<a class="section-eyebrow section-eyebrow--light" href="<?php echo esc_url( home_link() ); ?>"><img width="18" height="18" alt="" src="<?php echo esc_url( $star ); ?>"><span><?php echo esc_html( copy_text( 'brand_name' ) ); ?></span></a>
					<h1><?php echo esc_html( get_the_title( $hero_id ) ); ?></h1>
					<?php if ( has_excerpt( $hero_id ) ) : ?><p><?php echo esc_html( get_the_excerpt( $hero_id ) ); ?></p><?php endif; ?>
				<?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail( $hero_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $hero_id, 'large', array( 'class' => 'tp-feature tp-teacher-portrait' ) ); ?>
			<?php elseif ( $single ) : ?>
				<img class="tp-feature tp-teacher-portrait tp-teacher-portrait--placeholder" width="1280" height="960" alt="" src="<?php echo esc_url( teacher_placeholder_uri( (int) $hero_id ) ); ?>">
			<?php else : ?>
				<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
			<?php endif; ?>
		</div>
	</header>

	<?php if ( $single ) : ?>
		<section class="tp-support tp-support--cream tp-teachers-detail-band" aria-label="<?php echo esc_attr( $record['title'] ); ?>">
			<div class="container"><?php get_template_part( 'template-parts/academy/profile', null, array( 'item' => $record, 'teacher' => true, 'detail' => true ) ); ?></div>
		</section>
		<?php if ( $others ) : ?>
			<section id="teacher-other-faculty" class="tp-support tp-support--emerald tp-teachers-others" aria-labelledby="teacher-others-heading">
				<img src="<?php echo esc_url( $arch ); ?>" alt="" width="420" height="532" loading="lazy" class="tp-support__ornament">
				<div class="container tp-support__inner">
					<header class="tp-support-head tp-support-head--centered">
						<p class="section-eyebrow section-eyebrow--light"><img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16"><span><?php echo esc_html( copy_text( 'teachers_eyebrow' ) ); ?></span></p>
						<h2 id="teacher-others-heading" class="section-title section-title--light"><?php echo esc_html( Academy\tr( 'Other faculty members', 'معلمون ومعلمات آخرون' ) ); ?></h2>
					</header>
					<div class="tp-support-grid tp-support-grid--three">
						<?php foreach ( $others as $other_post ) :
							$other = Academy\profile( $other_post );
							?>
							<article class="tp-support-card tp-teacher-mini">
								<div class="tp-teacher-mini__media">
									<?php if ( has_post_thumbnail( $other['id'] ) ) : ?>
										<?php echo get_the_post_thumbnail( $other['id'], 'medium_large', array( 'class' => 'tp-teacher-mini__photo', 'loading' => 'lazy' ) ); ?>
									<?php else : ?>
										<img src="<?php echo esc_url( teacher_placeholder_uri( (int) $other['id'] ) ); ?>" alt="" width="1280" height="960" loading="lazy" class="tp-teacher-mini__photo tp-teacher-mini__photo--placeholder">
									<?php endif; ?>
									<?php if ( ! empty( $other['demo'] ) ) : ?>
										<span class="tp-teacher-badge tp-teacher-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $other['gender'] ) ) : ?>
										<span class="tp-teacher-badge tp-teacher-badge--gender"><?php echo esc_html( $other['gender'] ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $other['terms'] ) ) : ?>
										<span class="tp-teacher-badge tp-teacher-badge--langs"><?php echo esc_html( $other['terms'] ); ?></span>
									<?php endif; ?>
								</div>
								<div class="tp-teacher-mini__body">
									<h3><a href="<?php echo esc_url( $other['url'] ); ?>"><?php echo esc_html( $other['title'] ); ?></a></h3>
									<?php if ( $other['credentials'] ) : ?><p class="tp-teacher-mini__cred"><?php echo esc_html( $other['credentials'] ); ?></p><?php endif; ?>
									<?php if ( $other['body'] ) : ?><p class="tp-teacher-mini__bio"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $other['body'] ), 18 ) ); ?></p><?php endif; ?>
									<div class="tp-teacher-mini__foot">
										<a class="tp-more" href="<?php echo esc_url( $other['url'] ); ?>"><?php echo esc_html( Academy\tr( 'View profile', 'الملف الشخصي' ) ); ?></a>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
					<div class="tp-support-foot"><a class="tp-about-link" href="<?php echo esc_url( page_destination( 'teachers', 'learn' ) ); ?>"><?php echo esc_html( copy_text( 'teachers_button' ) ); ?></a></div>
				</div>
			</section>
		<?php endif; ?>
	<?php else : ?>
		<section id="teachers-directory" class="tp-support tp-support--cream tp-teachers-directory" aria-labelledby="teachers-directory-heading">
			<div class="container">
				<div class="tp-prose tp-programs-intro"><?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?></div>
				<header class="tp-support-head tp-support-head--centered">
					<p class="section-eyebrow"><img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16"><span><?php echo esc_html( copy_text( 'teachers_eyebrow' ) ); ?></span></p>
					<h2 id="teachers-directory-heading" class="section-title"><?php echo esc_html( copy_text( 'teachers_heading' ) ); ?></h2>
					<?php if ( ! $has_intro ) : ?><p class="section-lead"><?php echo esc_html( copy_text( 'teachers_description' ) ); ?></p><?php endif; ?>
				</header>
				<div class="tp-cards tp-teachers-grid">
					<?php foreach ( $items as $item ) : ?>
						<?php get_template_part( 'template-parts/academy/profile', null, array( 'item' => Academy\profile( $item ), 'teacher' => true, 'detail' => false ) ); ?>
					<?php endforeach; ?>
					<?php if ( ! $items ) : ?>
						<p class="tp-support-empty"><?php echo esc_html( Academy\tr( 'Tell us your teacher preference when booking your free placement session.', 'حدّد تفضيلك للمعلم أو المعلمة عند حجز جلسة تحديد المستوى المجانية.' ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
		get_template_part( 'template-parts/academy/supporting', null, array( 'section' => 'steps', 'tone' => 'muted', 'id' => 'teachers-steps' ) );
		if ( $has_reviews ) {
			get_template_part( 'template-parts/academy/supporting', null, array( 'section' => 'reviews', 'tone' => 'cream', 'id' => 'teachers-reviews', 'limit' => 4 ) );
		}
		get_template_part( 'template-parts/academy/supporting', null, array( 'section' => 'faq', 'tone' => $has_reviews ? 'muted' : 'cream', 'id' => 'teachers-faq', 'limit' => 6 ) );
		get_template_part( 'template-parts/academy/supporting', null, array(
			'section' => 'closing_cta', 'tone' => 'emerald', 'id' => 'teachers-booking',
			'eyebrow' => copy_text( 'placement_eyebrow' ), 'title' => copy_text( 'placement_heading' ), 'body' => copy_text( 'placement_description' ),
			'meta' => Academy\setting( $is_ar ? 'trial_ar' : 'trial_title' ), 'cta_url' => page_destination( 'book-free-trial' ),
			'cta_label' => copy_text( 'brand_nav_button' ), 'secondary_url' => $wa_url, 'secondary_label' => copy_text( 'placement_whatsapp' ),
		) );
	endif;
	?>
</main>
