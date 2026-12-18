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
	$header_meta = implode( ' · ', array_filter( array( $record['terms'], $record['minutes'] ) ) );
	$wa_url      = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
		? Academy\trial_whatsapp_url( $record['title'], 'any', $is_ar )
		: contact_url();
	?>
	<main id="main-content" tabindex="-1" class="tp-academy tp-programs-page tp-programs-page--detail">
		<header class="tp-heading tp-heading--programs">
			<div class="container">
				<div class="tp-heading__content">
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
					<?php if ( ! $is_ar && has_excerpt( $record['id'] ) ) : ?>
						<p><?php echo esc_html( get_the_excerpt( $record['id'] ) ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( has_post_thumbnail( $record['id'] ) ) : ?>
					<?php echo get_the_post_thumbnail( $record['id'], 'large', array( 'class' => 'tp-feature' ) ); ?>
				<?php else : ?>
					<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
				<?php endif; ?>
			</div>
		</header>

		<section class="tp-support tp-support--cream tp-programs-detail-band" aria-label="<?php echo esc_attr( $record['title'] ); ?>">
			<div class="container">
				<?php get_template_part( 'template-parts/academy/profile', null, array( 'item' => $record, 'teacher' => false, 'detail' => true ) ); ?>
			</div>
		</section>

		<?php
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section'   => 'resources_faculty',
				'tone'      => 'muted',
				'id'        => 'program-resources',
				'level_ids' => $level_ids,
			)
		);
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'guarantee',
				'tone'    => 'cream',
				'id'      => 'program-guarantee',
			)
		);
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section' => 'faq',
				'tone'    => 'muted',
				'id'      => 'program-faq',
				'limit'   => 4,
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
				<?php foreach ( $items as $item ) : ?>
					<?php get_template_part( 'template-parts/academy/profile', null, array( 'item' => Academy\profile( $item ), 'teacher' => false, 'detail' => false ) ); ?>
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
