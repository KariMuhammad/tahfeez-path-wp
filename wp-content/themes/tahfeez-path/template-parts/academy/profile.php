<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

$item    = $args['item'];
$detail  = ! empty( $args['detail'] );
$teacher = ! empty( $args['teacher'] );

if ( $teacher ) :
	?>
	<article class="<?php echo $detail ? 'tp-detail' : 'tp-card'; ?>">
		<?php if ( ! $detail && has_post_thumbnail( $item['id'] ) ) : ?>
			<?php echo get_the_post_thumbnail( $item['id'], 'medium_large', array( 'class' => 'tp-cover' ) ); ?>
		<?php endif; ?>
		<p class="section-eyebrow">
			<?php echo esc_html( implode( ' · ', array_filter( array(
				$item['demo'] ? Academy\tr( 'Demo', 'مثال' ) : '',
				$item['gender'],
				$item['terms'],
			) ) ) ); ?>
		</p>
		<?php if ( ! $detail ) : ?>
			<h2><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h2>
		<?php endif; ?>
		<?php if ( $item['credentials'] ) : ?><strong><?php echo esc_html( $item['credentials'] ); ?></strong><?php endif; ?>
		<div class="tp-prose"><?php echo $detail ? wp_kses_post( wpautop( $item['body'] ) ) : esc_html( wp_trim_words( wp_strip_all_tags( $item['body'] ), 25 ) ); ?></div>
		<?php if ( $item['intro'] ) : ?>
			<?php $ext = strtolower( pathinfo( (string) wp_parse_url( $item['intro'], PHP_URL_PATH ), PATHINFO_EXTENSION ) ); ?>
			<?php if ( in_array( $ext, array( 'mp3', 'm4a', 'ogg', 'wav' ), true ) ) : ?>
				<audio controls preload="none" src="<?php echo esc_url( $item['intro'] ); ?>"></audio>
			<?php elseif ( in_array( $ext, array( 'mp4', 'webm' ), true ) ) : ?>
				<video controls playsinline preload="none" src="<?php echo esc_url( $item['intro'] ); ?>"></video>
			<?php else : ?>
				<a class="tp-more" href="<?php echo esc_url( $item['intro'] ); ?>"><?php echo esc_html( Academy\tr( 'Meet your teacher', 'تعرّف إلى معلمك' ) ); ?></a>
			<?php endif; ?>
		<?php endif; ?>
		<div class="tp-actions">
			<?php if ( ! $detail ) : ?><a class="tp-more" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( Academy\tr( 'View profile', 'الملف الشخصي' ) ); ?></a><?php endif; ?>
			<a class="btn btn--emerald btn--sm" href="<?php echo esc_url( $item['trial'] ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
		</div>
	</article>
	<?php
	return;
endif;

$is_ar = arabic();

if ( ! $detail ) :
	$eyebrow = implode( ' · ', array_filter( array( $item['terms'], $item['minutes'] ) ) );
	?>
	<article class="tp-card tp-program-card">
		<?php if ( has_post_thumbnail( $item['id'] ) ) : ?>
			<?php echo get_the_post_thumbnail( $item['id'], 'medium_large', array( 'class' => 'tp-cover', 'loading' => 'lazy' ) ); ?>
		<?php endif; ?>
		<div class="tp-program-card__meta">
			<?php if ( ! empty( $item['demo'] ) ) : ?>
				<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
			<?php endif; ?>
			<?php if ( $eyebrow ) : ?>
				<p class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
		</div>
		<h2><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h2>
		<div class="tp-prose"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $item['body'] ), 25 ) ); ?></div>
		<?php if ( ! empty( $item['objectives'] ) ) : ?>
			<ul class="tp-program-card__objectives">
				<?php foreach ( array_slice( $item['objectives'], 0, 2 ) as $objective ) : ?>
					<li><?php echo esc_html( $objective ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<div class="tp-actions">
			<a class="tp-more" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( Academy\tr( 'View program', 'تفاصيل البرنامج' ) ); ?></a>
			<a class="btn btn--emerald btn--sm" href="<?php echo esc_url( $item['trial'] ); ?>" aria-label="<?php echo esc_attr( copy_text( 'brand_nav_button' ) . ' · ' . $item['title'] ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
		</div>
	</article>
	<?php
	return;
endif;

$track_terms = get_the_terms( $item['id'], 'tp_track' );
$level_terms = get_the_terms( $item['id'], 'tp_level' );
$track_map   = array(
	'Arabic'  => 'العربية',
	'Quran'   => 'القرآن',
	'Tajweed' => 'التجويد',
	'Hifz'    => 'الحفظ',
);
$track_names    = array();
$unmapped_track = false;
if ( is_array( $track_terms ) ) {
	foreach ( $track_terms as $term ) {
		$ar_name = $is_ar ? (string) get_term_meta( $term->term_id, '_tp_name_ar', true ) : '';
		if ( '' !== $ar_name ) {
			$track_names[] = $ar_name;
		} elseif ( $is_ar ) {
			if ( isset( $track_map[ $term->name ] ) ) {
				$track_names[] = $track_map[ $term->name ];
			} else {
				$unmapped_track = true;
				$track_names[]  = $term->name;
			}
		} else {
			$track_names[] = $term->name;
		}
	}
}
$level_names = is_array( $level_terms ) ? array_values( Academy\term_map( $level_terms ) ) : array();
$ar_terms    = $is_ar ? (string) Academy\meta( $item['id'], 'ar_terms' ) : '';
$use_combined = $unmapped_track && '' !== $ar_terms;
$track_label = $use_combined ? '' : implode( ' · ', $track_names );
$level_label = $use_combined ? '' : implode( ' · ', $level_names );
$durations   = Academy\durations( $item['id'] );
$to_digits   = static fn( string $value ): string => $is_ar
	? strtr( $value, array( '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩' ) )
	: $value;
?>
<article class="tp-detail tp-program-detail">
	<div class="tp-program-detail__grid">
		<div class="tp-program-detail__main">
			<section class="tp-program-panel" aria-labelledby="tp-program-approach-heading">
				<p class="section-eyebrow">
					<img width="16" height="16" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>">
					<span><?php echo esc_html( Academy\tr( 'Curriculum & teaching approach', 'المنهج وأسلوب التدريس' ) ); ?></span>
				</p>
				<h2 id="tp-program-approach-heading"><?php echo esc_html( Academy\tr( 'Program overview & teaching approach', 'نظرة عامة ومنهج التدريس' ) ); ?></h2>
				<div class="tp-prose"><?php echo wp_kses_post( wpautop( $item['body'] ) ); ?></div>
				<ul class="tp-program-principles">
					<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
						<li>
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
							<span><?php echo esc_html( copy_text( "learn_benefit_{$i}" ) ); ?></span>
						</li>
					<?php endfor; ?>
				</ul>
			</section>

			<?php if ( ! empty( $item['objectives'] ) ) : ?>
				<section class="tp-program-panel" aria-labelledby="tp-program-objectives-heading">
					<p class="section-eyebrow">
						<img width="16" height="16" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>">
						<span><?php echo esc_html( Academy\tr( 'Learning outcomes', 'مخرجات التعلم' ) ); ?></span>
					</p>
					<h2 id="tp-program-objectives-heading"><?php echo esc_html( Academy\tr( 'What you will learn', 'أهداف التعلم' ) ); ?></h2>
					<ol class="tp-objectives-list">
						<?php foreach ( $item['objectives'] as $idx => $objective ) : ?>
							<li>
								<span class="tp-objectives-num" aria-hidden="true"><?php echo esc_html( $to_digits( str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
								<span><?php echo esc_html( $objective ); ?></span>
							</li>
						<?php endforeach; ?>
					</ol>
				</section>
			<?php endif; ?>
		</div>

		<aside class="tp-program-detail__aside" aria-labelledby="tp-program-snapshot-heading">
			<div class="tp-program-summary">
				<div class="tp-program-summary__top">
					<?php if ( ! empty( $item['demo'] ) ) : ?>
						<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
					<?php endif; ?>
					<p class="section-eyebrow" id="tp-program-snapshot-heading"><?php echo esc_html( Academy\tr( 'Program details', 'تفاصيل البرنامج' ) ); ?></p>
				</div>

				<dl class="tp-program-specs">
					<?php if ( $track_label ) : ?>
						<div class="tp-program-spec">
							<dt><?php echo esc_html( Academy\tr( 'Track', 'المسار' ) ); ?></dt>
							<dd><?php echo esc_html( $track_label ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( $level_label ) : ?>
						<div class="tp-program-spec">
							<dt><?php echo esc_html( Academy\tr( 'Level', 'المستوى' ) ); ?></dt>
							<dd><?php echo esc_html( $level_label ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( ! $track_label && ! $level_label && $item['terms'] ) : ?>
						<div class="tp-program-spec">
							<dt><?php echo esc_html( Academy\tr( 'Track & level', 'المسار والمستوى' ) ); ?></dt>
							<dd><?php echo esc_html( $item['terms'] ); ?></dd>
						</div>
					<?php endif; ?>
					<div class="tp-program-spec">
						<dt><?php echo esc_html( Academy\tr( 'Regular lesson lengths', 'مدد الحصص المنتظمة' ) ); ?></dt>
						<dd>
							<ul class="tp-duration-pills" aria-label="<?php echo esc_attr( Academy\tr( 'Available lesson lengths', 'مدد الحصص المتاحة' ) ); ?>">
								<?php foreach ( $durations as $min ) : ?>
									<li><?php echo esc_html( sprintf( Academy\tr( '%s min', '%s دقيقة' ), $to_digits( (string) (int) $min ) ) ); ?></li>
								<?php endforeach; ?>
							</ul>
						</dd>
					</div>
					<div class="tp-program-spec">
						<dt><?php echo esc_html( Academy\tr( 'Starting session', 'الجلسة الأولى' ) ); ?></dt>
						<dd><?php echo esc_html( Academy\setting( $is_ar ? 'trial_ar' : 'trial_title' ) ); ?></dd>
					</div>
					<div class="tp-program-spec">
						<dt><?php echo esc_html( Academy\tr( 'Format', 'نظام الدرس' ) ); ?></dt>
						<dd><?php echo esc_html( copy_text( 'pricing_plan_eyebrow' ) ); ?></dd>
					</div>
				</dl>

				<div class="tp-program-summary__cta">
					<a class="btn btn--gold" href="<?php echo esc_url( $item['trial'] ); ?>" aria-label="<?php echo esc_attr( copy_text( 'brand_nav_button' ) . ' · ' . $item['title'] ); ?>">
						<?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?>
					</a>
					<p class="tp-program-summary__note"><?php echo esc_html( copy_text( 'hero_panel_note' ) ); ?></p>
				</div>
			</div>
		</aside>
	</div>
</article>
