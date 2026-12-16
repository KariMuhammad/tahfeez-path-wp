<?php
use function TahfeezPath\Core\tr;
$slug = $args['slug'];
$title = $args['title'];
$body = $args['body'];
$preview = $args['preview'];
$base = get_permalink();
$reader = 'mushaf' === $slug;
if ( ! $preview && ! $reader && 'off' !== $args['attrs']['motion'] ) {
	wp_enqueue_script( 'tp-motion', get_theme_file_uri( 'js/sections.js' ), array(), filemtime( get_theme_file_path( 'js/sections.js' ) ), true );
}
if ( $reader && ! $preview ) {
	wp_enqueue_script( 'tp-reader', get_theme_file_uri( 'js/reader.js' ), array(), filemtime( get_theme_file_path( 'js/reader.js' ) ), true );
}
?>
<section <?php if ( $preview ) echo 'inert'; ?> class="tp-study tp-study-<?php echo esc_attr( $slug ); ?>" dir="<?php echo tr( 'ltr','rtl' ); ?>" data-motion="<?php echo esc_attr( $reader ? 'off' : $args['attrs']['motion'] ); ?>">
<?php if ( str_ends_with( $slug, '-link' ) ) : ?>
	<img width="104" height="104" loading="lazy" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/icons-3d/' . ( 'library-link' === $slug ? 'noorani-qaida' : 'recite' ) . '.webp' ) ); ?>">
	<div><h2><?php echo esc_html( $title ); ?></h2><p><?php echo esc_html( $body ); ?></p></div>
	<a class="study-button" href="<?php echo esc_url( $args['url'] ); ?>"><?php echo 'library-link' === $slug ? tr( 'Browse books', 'تصفح الكتب' ) : tr( 'Open Mushaf', 'افتح المصحف' ); ?></a>
<?php else :
	if ( $preview || get_the_title() !== $title && 'library' !== $slug || ! empty( $args['attrs']['title'] ) || ! empty( $args['attrs']['titleAr'] ) ) : ?>
	<h2><?php echo esc_html( $title ); ?></h2>
	<?php endif;
	if ( 'library' === $slug && ! $body ) $body = tr( 'Choose a reading or writing workbook, or find extra practice for your next lesson.', 'اختر كتابًا للقراءة أو الكتابة أو ابحث عن تدريبات إضافية لدرسك القادم.' );
	if ( $body ) : ?><p class="study-lead"><?php echo esc_html( $body ); ?></p><?php endif;
	if ( $reader ) :
		$n = $args['number'];
		$chapter = $args['chapter'];
		if ( ! $args['names'] ) : ?>
			<p role="status"><?php echo tr( 'Verified text is temporarily unavailable. Please try again later.', 'النص الموثّق غير متاح مؤقتًا. يرجى المحاولة لاحقًا.' ); ?></p>
		<?php else : ?>
			<?php if ( $args['sample'] ) : ?><p class="study-note"><?php echo tr( 'Development sample · Al-Fatihah only', 'عينة للتطوير · سورة الفاتحة فقط' ); ?> · <a href="https://tanzil.net/">Tanzil Project</a> · <a href="https://tanzil.net/docs/Text_License">CC BY 3.0</a></p><?php endif; ?>
			<p hidden class="study-loading" role="status"><?php echo tr( 'Opening Surah…', 'جارٍ فتح السورة…' ); ?></p>
			<div class="study-tools">
				<form method="get" action="<?php echo esc_url( $base ); ?>">
					<label><?php echo tr( 'Surah', 'السورة' ); ?>
					<select name="surah"><?php foreach ( $args['names'] as $i => $name ) : ?>
						<option value="<?php echo (int) $i; ?>" <?php selected( $n, $i ); ?>><?php echo esc_html( "$i · $name" ); ?></option>
					<?php endforeach; ?></select></label>
					<button class="study-button"><?php echo tr( 'Read', 'اقرأ' ); ?></button>
				</form>
				<label hidden class="study-size"><?php echo tr( 'Text size', 'حجم الخط' ); ?><input type="range" min="24" max="52" value="34" step="2"></label>
			</div>
			<?php if ( $chapter ) : ?>
				<div class="study-sheet notranslate" translate="no" dir="rtl" lang="ar">
					<h3><?php echo esc_html( $chapter['name'] ); ?></h3>
					<?php if ( $args['opening'] ) : ?><p class="study-opening"><?php echo esc_html( $args['opening'] ); ?></p><?php endif; ?>
					<p><?php foreach ( $chapter['verses'] as $v => $verse ) : ?><span data-ayah="<?php echo (int) $n . ':' . (int) $v; ?>"><?php echo esc_html( $verse ); ?></span>&nbsp;<bdi><?php echo esc_html( strtr( (string) $v, array( '٠','١','٢','٣','٤','٥','٦','٧','٨','٩' ) ) ); ?></bdi> <?php endforeach; ?></p>
				</div>
				<nav class="study-turn" aria-label="<?php echo tr( 'Surah navigation','تصفح السور' ); ?>">
				<?php foreach ( array( -1=>tr( 'Previous','السابقة' ), 1=>tr( 'Next','التالية' ) ) as $step=>$label ) :
					if ( isset( $args['names'][ $n + $step ] ) ) : ?>
					<a class="study-button" href="<?php echo esc_url( add_query_arg( 'surah', $n + $step, $base ) ); ?>"><?php echo esc_html( $label . ' · ' . $args['names'][ $n + $step ] ); ?></a>
				<?php endif; endforeach; ?></nav>
			<?php else : ?><p role="alert"><?php echo tr( 'Choose an available Surah.', 'اختر سورة متاحة.' ); ?></p><?php endif; ?>
			<?php if ( ! $args['sample'] ) : ?><a href="https://quran.foundation/">Quran Foundation · Uthmani</a><?php endif; ?>
		<?php endif;
	else :
		$c = $args['catalog'];
		if ( 'library' === $slug ) : ?>
			<form method="get" class="study-tools" action="<?php echo esc_url( $base ); ?>">
				<?php foreach ( array( 'category'=>tr( 'Category','الفئة' ), 'level'=>tr( 'Level','المستوى' ) ) as $key=>$label ) : ?>
				<label><?php echo $label; ?><select name="tp_<?php echo $key; ?>"><option value="0"><?php echo tr( 'All', 'الكل' ); ?></option>
				<?php foreach ( $c[ 'category' === $key ? 'categories' : 'levels' ] as $id=>$name ) : ?>
					<option value="<?php echo (int) $id; ?>" <?php selected( $c[ $key ], $id ); ?>><?php echo esc_html( $name ); ?></option>
				<?php endforeach; ?></select></label>
				<?php endforeach; ?>
				<button class="study-button"><?php echo tr( 'Filter books', 'تصفية الكتب' ); ?></button>
				<a href="<?php echo esc_url( $base ); ?>"><?php echo tr( 'Reset','إعادة ضبط' ); ?></a>
			</form>
		<?php endif; ?>
		<div class="study-grid <?php echo empty( $args['attrs']['compact'] ) ? '' : 'is-compact'; ?>">
		<?php foreach ( $c['books'] as $book ) :
			$access = match ( $book['access'] ) {
				'public'=>tr( 'Public PDF', 'ملف متاح للجميع' ),
				'preview'=>tr( 'Preview only', 'معاينة فقط' ),
				default=>tr( 'Enrolled students', 'للطلاب المسجلين' ),
			}; ?>
			<article class="study-book">
				<div class="study-cover">
				<?php if ( has_post_thumbnail( $book['id'] ) ) : echo get_the_post_thumbnail( $book['id'], 'medium_large', array( 'alt'=>'', 'sizes'=>'180px' ) );
				else : ?><div aria-hidden="true"><?php echo esc_html( $book['title'] ); ?></div><?php endif; ?>
				</div>
				<div class="study-details">
					<small><?php echo esc_html( implode( ' · ', array_merge( $book['categories'], $book['levels'] ) ) ); ?></small>
					<h3><?php echo esc_html( $book['title'] ); ?></h3>
					<p><?php echo esc_html( wp_strip_all_tags( $book['body'] ) ); ?></p>
					<strong><?php echo $access; ?></strong>
					<div class="study-links">
					<?php foreach ( array( 'preview'=>tr( 'Preview', 'معاينة' ), 'full'=>tr( 'Download PDF', 'تحميل الملف' ) ) as $kind=>$label ) :
						if ( ! $preview && $book[ $kind ] ) : ?>
							<a class="study-button" href="<?php echo esc_url( $book[ $kind ] ); ?>" aria-label="<?php echo esc_attr( $label . ' · ' . $book['title'] ); ?>"><?php echo $label; ?></a>
						<?php endif;
					endforeach; ?>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
		</div>
		<?php if ( ! $c['books'] ) : ?><p role="status"><?php echo tr( 'No books found. Try another category or level.', 'لم نجد كتبًا. جرّب فئة أو مستوى آخر.' ); ?></p><?php endif;
	endif;
endif; ?>
</section>
