<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

$item    = $args['item'];
$detail  = ! empty( $args['detail'] );
$teacher = ! empty( $args['teacher'] );

if ( $teacher ) :
	$is_ar  = arabic();
	$meta   = implode( ' · ', array_filter( array( $item['gender'], $item['terms'] ) ) );
	$gender = Academy\meta( $item['id'], 'gender' );
	$pref   = 'Female' === $gender ? 'female' : ( 'Male' === $gender ? 'male' : 'any' );
	$media  = static function () use ( $item ) {
		if ( ! $item['intro'] ) {
			return;
		}
		$ext   = strtolower( pathinfo( (string) wp_parse_url( $item['intro'], PHP_URL_PATH ), PATHINFO_EXTENSION ) );
		$label = sprintf( Academy\tr( 'Introduction from %s', 'مقطع تعريفي من %s' ), $item['title'] );
		if ( in_array( $ext, array( 'mp3', 'm4a', 'ogg', 'wav' ), true ) ) {
			printf( '<audio controls preload="none" aria-label="%s" src="%s"></audio>', esc_attr( $label ), esc_url( $item['intro'] ) );
		} elseif ( in_array( $ext, array( 'mp4', 'webm' ), true ) ) {
			printf( '<video controls playsinline preload="none" aria-label="%s" src="%s"></video>', esc_attr( $label ), esc_url( $item['intro'] ) );
		} else {
			printf( '<a class="tp-more" href="%s">%s</a>', esc_url( $item['intro'] ), esc_html( Academy\tr( 'Meet your teacher', 'تعرّف إلى معلمك' ) ) );
		}
	};

	if ( ! $detail ) :
		?>
		<article class="tp-card tp-teacher-card">
			<div class="tp-teacher-card__media">
				<?php if ( has_post_thumbnail( $item['id'] ) ) : ?>
					<?php echo get_the_post_thumbnail( $item['id'], 'medium_large', array( 'class' => 'tp-teacher-card__photo', 'loading' => 'lazy' ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( teacher_placeholder_uri( (int) $item['id'] ) ); ?>" alt="" width="1280" height="960" loading="lazy" class="tp-teacher-card__photo tp-teacher-card__photo--placeholder">
				<?php endif; ?>
				<?php if ( ! empty( $item['demo'] ) ) : ?>
					<span class="tp-teacher-badge tp-teacher-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $item['gender'] ) ) : ?>
					<span class="tp-teacher-badge tp-teacher-badge--gender"><?php echo esc_html( $item['gender'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $item['terms'] ) ) : ?>
					<span class="tp-teacher-badge tp-teacher-badge--langs"><?php echo esc_html( $item['terms'] ); ?></span>
				<?php endif; ?>
			</div>
			<div class="tp-teacher-card__body">
				<h2><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h2>
				<?php if ( $item['credentials'] ) : ?>
					<p class="tp-teacher-card__cred"><?php echo esc_html( $item['credentials'] ); ?></p>
				<?php endif; ?>
				<?php if ( $item['body'] ) : ?>
					<div class="tp-prose"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $item['body'] ), 25 ) ); ?></div>
				<?php endif; ?>
				<?php $media(); ?>
				<div class="tp-actions">
					<a class="tp-more" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( Academy\tr( 'View profile', 'الملف الشخصي' ) ); ?></a>
					<a class="btn btn--emerald btn--sm" href="<?php echo esc_url( $item['trial'] ); ?>" aria-label="<?php echo esc_attr( copy_text( 'brand_nav_button' ) . ' · ' . $item['title'] ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
				</div>
			</div>
		</article>
		<?php
		return;
	endif;

	$wa_url = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
		? Academy\trial_whatsapp_url( '', $pref, $is_ar )
		: contact_url();
	$specs  = array_filter(
		array(
			array( Academy\tr( 'Gender', 'الصفة' ), $item['gender'] ),
			array( Academy\tr( 'Languages', 'اللغات' ), $item['terms'] ),
			array( Academy\tr( 'Credentials', 'المؤهلات' ), $item['credentials'] ),
			array( Academy\tr( 'Placement session', 'جلسة تحديد المستوى' ), Academy\setting( $is_ar ? 'trial_ar' : 'trial_title' ) ),
			array( Academy\tr( 'Request mechanics', 'آلية الطلب والتأكيد' ), Academy\tr( 'By request with your teacher preference (male, female, or any) and time zone. Staff coordinate availability and confirm by email.', 'عند الطلب مع تحديد تفضيل المعلم (معلم، معلمة، أو أيّ منهما) ومنطقتك الزمنية؛ وينسّق الفريق الموعد ويؤكده عبر البريد الإلكتروني.' ) ),
			array( Academy\tr( 'Reschedule & refund', 'تغيير الموعد والاسترداد' ), Academy\setting( $is_ar ? 'guarantee_ar' : 'guarantee' ) ),
		),
		static fn( $row ) => '' !== (string) $row[1]
	);
	?>
	<article class="tp-detail tp-teacher-detail">
		<div class="tp-program-detail__grid">
			<div class="tp-program-detail__main">
				<section class="tp-program-panel" aria-labelledby="tp-teacher-bio-heading">
					<p class="section-eyebrow">
						<img width="16" height="16" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>">
						<span><?php echo esc_html( Academy\tr( 'Profile & biography', 'السيرة والتعريف' ) ); ?></span>
					</p>
					<h2 id="tp-teacher-bio-heading"><?php echo esc_html( sprintf( Academy\tr( 'About %s', 'نبذة عن %s' ), $item['title'] ) ); ?></h2>
					<?php if ( $item['body'] ) : ?>
						<div class="tp-prose"><?php echo wp_kses_post( wpautop( $item['body'] ) ); ?></div>
					<?php else : ?>
						<p class="tp-prose"><?php echo esc_html( Academy\tr( 'Ask admissions about availability for one-to-one lessons.', 'تواصل مع القبول لمعرفة المواعيد المتاحة للدروس الفردية.' ) ); ?></p>
					<?php endif; ?>
				</section>
				<?php if ( $item['intro'] ) : ?>
					<section class="tp-program-panel" aria-labelledby="tp-teacher-media-heading">
						<p class="section-eyebrow">
							<img width="16" height="16" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>">
							<span><?php echo esc_html( Academy\tr( 'Voice & lesson preview', 'مقطع تعريفي' ) ); ?></span>
						</p>
						<h2 id="tp-teacher-media-heading"><?php echo esc_html( Academy\tr( 'Meet your teacher', 'تعرّف إلى معلمك' ) ); ?></h2>
						<?php $media(); ?>
					</section>
				<?php endif; ?>
			</div>

			<aside class="tp-program-detail__aside" aria-labelledby="tp-teacher-summary-heading">
				<div class="tp-program-summary">
					<div class="tp-program-summary__top">
						<?php if ( ! empty( $item['demo'] ) ) : ?>
							<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
						<?php endif; ?>
						<p class="section-eyebrow" id="tp-teacher-summary-heading"><?php echo esc_html( Academy\tr( 'Profile & placement', 'البيانات وحجز الجلسة' ) ); ?></p>
					</div>
					<dl class="tp-program-specs">
						<?php foreach ( $specs as [ $dt, $dd ] ) : ?>
							<div class="tp-program-spec">
								<dt><?php echo esc_html( $dt ); ?></dt>
								<dd><?php echo esc_html( $dd ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
					<div class="tp-actions tp-teacher-summary__actions">
						<a class="btn btn--gold" href="<?php echo esc_url( $item['trial'] ); ?>" aria-label="<?php echo esc_attr( copy_text( 'brand_nav_button' ) . ' · ' . $item['title'] ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
						<a class="tp-more" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( copy_text( 'placement_whatsapp' ) ); ?></a>
						<a class="tp-more" href="<?php echo esc_url( page_destination( 'refund-reschedule', 'pricing' ) ); ?>"><?php echo esc_html( copy_text( 'pricing_guarantee_link' ) ); ?></a>
					</div>
				</div>
			</aside>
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
		<?php else : ?>
			<img src="<?php echo esc_url( program_placeholder_uri() ); ?>" alt="" width="1408" height="792" loading="lazy" class="tp-cover tp-cover--placeholder">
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
$star_uri    = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$track_slugs = is_array( $track_terms ) ? wp_list_pluck( $track_terms, 'slug' ) : array();
$is_hifz     = in_array( 'hifz', $track_slugs, true ) || false !== stripos( $item['title'], 'memoriz' ) || false !== mb_stripos( $item['title'], 'حفظ' );
$mushaf_art  = $is_hifz ? get_theme_file_uri( 'assets/images/program-hero-mushaf.png' ) : program_placeholder_uri();
$pillars     = array(
	array(
		'num'    => $to_digits( '01' ),
		'title'  => Academy\tr( 'Live One-to-One Classes', 'حصص فردية مباشرة' ),
		'body'   => Academy\tr( 'Every lesson connects one student with one dedicated teacher—giving you full attention, immediate correction, and space to progress without group distractions.', 'كل حصة تجمع طالبًا واحدًا بمعلمه المخصص، مما يمنحك تركيزًا كاملًا وتصحيحًا فوريًا وتقدمًا متوازنًا بعيدًا عن تشتت المجموعات.' ),
		'accent' => false,
	),
	array(
		'num'    => $to_digits( '02' ),
		'title'  => Academy\tr( 'Qualified Male & Female Teachers', 'معلمون ومعلمات مؤهلون' ),
		'body'   => Academy\tr( 'Study with Al-Azhar and Ijazah-trained teachers who explain concepts clearly in English and Arabic and adapt pacing to adults, children, and beginners.', 'تعلّم مع معلمين ومعلمات من الأزهر ومجازين يشرحون بوضوح بالعربية والإنجليزية ويراعون الفروق بين الكبار والأطفال والمبتدئين.' ),
		'accent' => false,
	),
	array(
		'num'    => $to_digits( '03' ),
		'title'  => Academy\tr( 'Flexible Global Scheduling', 'مرونة كاملة في المواعيد' ),
		'body'   => Academy\tr( 'Choose 30, 45, or 60-minute sessions across your local time zone, with free rescheduling when you notify admissions at least 24 hours in advance.', 'اختر مدة ٣٠ أو ٤٥ أو ٦٠ دقيقة وفق توقيتك المحلي، مع إمكانية تغيير الموعد مجانًا عند إشعار القبول قبل ٢٤ ساعة على الأقل.' ),
		'accent' => false,
	),
	array(
		'num'    => $to_digits( '04' ),
		'title'  => Academy\tr( 'Start With a Free 30-Minute Placement', 'ابدأ بجلسة تحديد مستوى مجانية (٣٠ دقيقة)' ),
		'body'   => Academy\tr( 'Meet your teacher first, review your reading or memorization level, and receive a clear weekly study plan with zero payment or card required.', 'التقِ بمعلمك أولًا، وحدّدا معًا مستوى التلاوة أو الحفظ وخطة الأسبوع الأول مجانًا ودون أي التزام مالي أو بطاقة بنكية.' ),
		'accent' => true,
	),
);
?>
<article class="tp-detail tp-program-detail">
	<div class="tp-program-overview">
		<div class="tp-program-overview__content">
			<div class="tp-program-overview__head">
				<?php if ( ! empty( $item['demo'] ) ) : ?>
					<span class="tp-support-badge tp-support-badge--demo"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span>
				<?php endif; ?>
				<p class="section-eyebrow">
					<img width="16" height="16" alt="" src="<?php echo esc_url( $star_uri ); ?>">
					<span><?php echo esc_html( Academy\tr( 'Program overview & format', 'نظرة عامة ونظام البرنامج' ) ); ?></span>
				</p>
			</div>
			<h2><?php echo esc_html( Academy\tr( 'Structured Online Learning Built Around Your Pace', 'مسار تعليمي منظم يناسب مستواك ووتيرتك' ) ); ?></h2>
			<div class="tp-prose"><?php echo wp_kses_post( wpautop( $item['body'] ) ); ?></div>

			<ul class="tp-program-principles">
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
					<li>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
						<span><?php echo esc_html( copy_text( "learn_benefit_{$i}" ) ); ?></span>
					</li>
				<?php endfor; ?>
			</ul>

			<dl class="tp-program-specs tp-program-specs--inline">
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
					<dt><?php echo esc_html( Academy\tr( 'Lesson lengths', 'مدد الحصص' ) ); ?></dt>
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
			</dl>
		</div>

		<figure class="tp-program-overview__media">
			<?php if ( has_post_thumbnail( $item['id'] ) ) : ?>
				<?php echo get_the_post_thumbnail( $item['id'], 'large', array( 'class' => 'tp-program-overview__img', 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( $mushaf_art ); ?>" alt="" class="tp-program-overview__img" width="1280" height="720" loading="lazy">
			<?php endif; ?>
		</figure>
	</div>

	<div class="tp-program-pillars" aria-label="<?php echo esc_attr( Academy\tr( 'How this program supports you', 'ركائز هذا البرنامج' ) ); ?>">
		<?php foreach ( $pillars as $pillar ) : ?>
			<section class="tp-program-pillar<?php echo $pillar['accent'] ? ' tp-program-pillar--accent' : ''; ?>">
				<div class="tp-program-pillar__top">
					<span class="tp-program-pillar__icon" aria-hidden="true">
						<?php if ( $pillar['accent'] ) : ?>
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2v4M16 2v4M3 10h18M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
						<?php else : ?>
							<img width="18" height="18" alt="" src="<?php echo esc_url( $star_uri ); ?>">
						<?php endif; ?>
					</span>
					<span class="tp-program-pillar__num" aria-hidden="true"><?php echo esc_html( $pillar['num'] ); ?></span>
				</div>
				<h3><?php echo esc_html( $pillar['title'] ); ?></h3>
				<p><?php echo esc_html( $pillar['body'] ); ?></p>
				<?php if ( $pillar['accent'] ) : ?>
					<div class="tp-program-pillar__cta">
						<a class="btn btn--gold" href="<?php echo esc_url( $item['trial'] ); ?>" aria-label="<?php echo esc_attr( copy_text( 'brand_nav_button' ) . ' · ' . $item['title'] ); ?>">
							<?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?>
						</a>
					</div>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>
</article>
