<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args ?? array(), array( 'view' => 'archive' ) );
$view = 'single' === $args['view'] ? 'single' : 'archive';

$is_ar        = arabic();
$star         = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch         = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );
$blog_url     = Academy\blog_url( $is_ar );
$programs_url = page_destination( 'programs', 'quick-access' );
$booking_url  = page_destination( 'book-free-trial' );
$trial_title  = (string) Academy\setting( $is_ar ? 'trial_ar' : 'trial_title' );
$wa_url       = function_exists( 'TahfeezPath\\Core\\trial_whatsapp_url' )
	? Academy\trial_whatsapp_url( '', 'any', $is_ar )
	: contact_url();
$to_digits    = static fn( string $value ): string => $is_ar
	? strtr( $value, array( '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩' ) )
	: $value;

if ( 'single' === $view ) :
	$post_obj = get_queried_object();
	if ( ! $post_obj instanceof \WP_Post || ! Academy\is_blog_post( $post_obj ) ) {
		return;
	}
	$post_id    = (int) $post_obj->ID;
	$post_title = Academy\blog_plain_text( get_the_title( $post_obj ) ) ?: Academy\tr( 'Untitled article', 'مقال بدون عنوان' );
	$cats       = Academy\blog_post_categories( $post_id );
	$author     = (string) get_the_author_meta( 'display_name', (int) $post_obj->post_author );
	$date_label = Academy\blog_post_date( $post_obj, $is_ar );
	$date_iso   = (string) get_the_date( 'c', $post_obj );
	$peer       = Academy\paired_blog_post( $post_obj );
	$peer_url   = $peer ? Academy\blog_post_url( $peer ) : '';
	$related    = Academy\blog_related_posts( $post_obj, 3 );
	$tags       = get_the_tags( $post_id );
	?>
	<main id="main-content" tabindex="-1" class="tp-academy tp-blog-page tp-blog-page--single">
		<header class="tp-heading tp-heading--programs tp-heading--blog-single">
			<div class="container">
				<div class="tp-heading__content">
					<nav class="tp-breadcrumb" aria-label="<?php echo esc_attr( Academy\tr( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
						<ol>
							<li><a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( Academy\tr( 'Home', 'الرئيسية' ) ); ?></a></li>
							<li><a href="<?php echo esc_url( $blog_url ); ?>"><?php echo esc_html( Academy\tr( 'Blog', 'المدونة' ) ); ?></a></li>
							<li aria-current="page"><span><?php echo esc_html( $post_title ); ?></span></li>
						</ol>
					</nav>
					<div class="tp-heading__meta">
						<p class="section-eyebrow section-eyebrow--light">
							<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
							<span><?php echo esc_html( $cats ? implode( ' · ', $cats ) : copy_text( 'articles_eyebrow' ) ); ?></span>
						</p>
					</div>
					<h1><?php echo esc_html( $post_title ); ?></h1>
					<p class="tp-blog-hero-meta">
						<?php if ( '' !== $author ) : ?>
							<span><?php echo esc_html( $author ); ?></span>
							<span class="tp-blog-card__sep" aria-hidden="true">·</span>
						<?php endif; ?>
						<time datetime="<?php echo esc_attr( $date_iso ); ?>"><?php echo esc_html( $date_label ); ?></time>
					</p>
					<?php if ( has_excerpt( $post_id ) ) : ?>
						<p><?php echo esc_html( Academy\blog_plain_text( (string) $post_obj->post_excerpt ) ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( has_post_thumbnail( $post_id ) ) : ?>
					<?php echo get_the_post_thumbnail( $post_id, 'large', array( 'class' => 'tp-feature' ) ); ?>
				<?php else : ?>
					<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
				<?php endif; ?>
			</div>
		</header>

		<section class="tp-support tp-support--cream tp-blog-article-band" aria-label="<?php echo esc_attr( $post_title ); ?>">
			<div class="container">
				<div class="tp-program-detail__grid tp-blog-detail__grid">
					<div class="tp-program-detail__main">
						<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'tp-program-panel tp-blog-article', $post_id ); ?>>
							<?php while ( have_posts() ) : the_post(); ?>
								<div class="tp-prose tp-blog-content">
									<?php the_content(); ?>
								</div>
								<?php
								wp_link_pages(
									array(
										'before' => '<nav class="tp-blog-page-links" aria-label="' . esc_attr( Academy\tr( 'Article pages', 'صفحات المقال' ) ) . '"><span>' . esc_html( Academy\tr( 'Pages:', 'الصفحات:' ) ) . '</span>',
										'after'  => '</nav>',
									)
								);
								?>
							<?php endwhile; ?>

							<?php if ( is_array( $tags ) && $tags ) : ?>
								<ul class="tp-mini-pills tp-blog-tags" aria-label="<?php echo esc_attr( Academy\tr( 'Topics', 'الموضوعات' ) ); ?>">
									<?php foreach ( $tags as $tag ) : ?>
										<?php if ( $tag instanceof \WP_Term ) : ?>
											<li class="tp-blog-tag"><?php echo esc_html( Academy\blog_plain_text( $tag->name ) ); ?></li>
										<?php endif; ?>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<div class="tp-blog-article__foot">
								<a class="tp-more" href="<?php echo esc_url( $blog_url ); ?>">
									<?php echo esc_html( copy_text( 'articles_all_link' ) ); ?>
								</a>
							</div>
						</article>
					</div>

					<aside class="tp-program-detail__aside" aria-label="<?php echo esc_attr( Academy\tr( 'Article details and next steps', 'بيانات المقال والخطوة التالية' ) ); ?>">
						<div class="tp-program-summary tp-blog-aside">
							<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Article summary', 'ملخص المقال' ) ); ?></p>
							<dl class="tp-program-specs">
								<?php if ( '' !== $author ) : ?>
									<div class="tp-program-spec">
										<dt><?php echo esc_html( Academy\tr( 'Author', 'الكاتب' ) ); ?></dt>
										<dd><?php echo esc_html( $author ); ?></dd>
									</div>
								<?php endif; ?>
								<div class="tp-program-spec">
									<dt><?php echo esc_html( Academy\tr( 'Published', 'تاريخ النشر' ) ); ?></dt>
									<dd><time datetime="<?php echo esc_attr( $date_iso ); ?>"><?php echo esc_html( $date_label ); ?></time></dd>
								</div>
								<?php if ( $cats ) : ?>
									<div class="tp-program-spec">
										<dt><?php echo esc_html( Academy\tr( 'Category', 'التصنيف' ) ); ?></dt>
										<dd><?php echo esc_html( implode( ' · ', $cats ) ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( $peer_url ) : ?>
									<div class="tp-program-spec">
										<dt><?php echo esc_html( Academy\tr( 'Other language', 'اللغة المقابلة' ) ); ?></dt>
										<dd>
											<a class="tp-more" href="<?php echo esc_url( $peer_url ); ?>">
												<?php echo esc_html( Academy\tr( 'اقرأ المقال بالعربية', 'Read this article in English' ) ); ?>
											</a>
										</dd>
									</div>
								<?php endif; ?>
							</dl>

							<div class="tp-program-summary__cta">
								<a class="btn btn--gold" href="<?php echo esc_url( $booking_url ); ?>">
									<?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?>
								</a>
								<a class="btn btn--emerald" href="<?php echo esc_url( $programs_url ); ?>">
									<?php echo esc_html( Academy\tr( 'Explore Programs', 'تصفح البرامج' ) ); ?>
								</a>
								<p class="tp-program-summary__note"><?php echo esc_html( copy_text( 'hero_panel_note' ) ); ?></p>
							</div>
						</div>
					</aside>
				</div>
			</div>
		</section>

		<?php if ( $related ) : ?>
			<section id="blog-related" class="tp-support tp-support--muted tp-blog-related" aria-labelledby="blog-related-heading">
				<div class="container tp-support__inner">
					<header class="tp-support-head tp-support-head--centered">
						<p class="section-eyebrow">
							<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
							<span><?php echo esc_html( copy_text( 'articles_eyebrow' ) ); ?></span>
						</p>
						<h2 id="blog-related-heading" class="section-title"><?php echo esc_html( Academy\tr( 'Related Articles', 'مقالات ذات صلة' ) ); ?></h2>
					</header>

					<div class="tp-support-grid tp-support-grid--three">
						<?php foreach ( $related as $rel_post ) :
							$rel_id      = (int) $rel_post->ID;
							$rel_url     = Academy\blog_post_url( $rel_post );
							$rel_title   = Academy\blog_plain_text( get_the_title( $rel_post ) ) ?: Academy\tr( 'Untitled article', 'مقال بدون عنوان' );
							$rel_cats    = Academy\blog_post_categories( $rel_id );
							$rel_date    = Academy\blog_post_date( $rel_post, $is_ar );
							$rel_meta    = implode( ' · ', array_filter( array( $rel_cats[0] ?? '', $rel_date ) ) );
							$rel_excerpt = wp_trim_words( Academy\blog_plain_text( $rel_post->post_excerpt ?: $rel_post->post_content ), 20 );
							?>
							<article class="tp-support-card tp-blog-related-card">
								<?php if ( has_post_thumbnail( $rel_id ) ) : ?>
									<?php echo get_the_post_thumbnail( $rel_id, 'medium_large', array( 'class' => 'tp-cover', 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
								<?php if ( $rel_meta ) : ?>
									<p class="section-eyebrow"><?php echo esc_html( $rel_meta ); ?></p>
								<?php endif; ?>
								<h3><a href="<?php echo esc_url( $rel_url ); ?>"><?php echo esc_html( $rel_title ); ?></a></h3>
								<?php if ( $rel_excerpt ) : ?>
									<p><?php echo esc_html( $rel_excerpt ); ?></p>
								<?php endif; ?>
								<a class="tp-more tp-blog-related-card__link" href="<?php echo esc_url( $rel_url ); ?>">
									<?php echo esc_html( copy_text( 'articles_read_more' ) ); ?>
								</a>
							</article>
						<?php endforeach; ?>
					</div>

					<div class="tp-support-foot">
						<a class="tp-about-link" href="<?php echo esc_url( $blog_url ); ?>">
							<?php echo esc_html( copy_text( 'articles_all_link' ) ); ?>
						</a>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php
		get_template_part(
			'template-parts/academy/supporting',
			null,
			array(
				'section'         => 'closing_cta',
				'tone'            => 'emerald',
				'id'              => 'blog-single-booking',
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
	<?php
	return;
endif;

global $wp_query;
$paged     = max( 1, (int) get_query_var( 'paged' ) );
$max_pages = $wp_query instanceof \WP_Query ? max( 1, (int) $wp_query->max_num_pages ) : 1;
$heading   = Academy\tr( 'Tahfeez Path Blog', 'مدونة مسار التحفيظ' );
?>
<main id="main-content" tabindex="-1" class="tp-academy tp-blog-page tp-blog-page--archive">
	<header class="tp-heading tp-heading--programs tp-heading--blog">
		<div class="container">
			<div class="tp-heading__content">
				<nav class="tp-breadcrumb" aria-label="<?php echo esc_attr( Academy\tr( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
					<ol>
						<li><a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( Academy\tr( 'Home', 'الرئيسية' ) ); ?></a></li>
						<?php if ( $paged > 1 ) : ?>
							<li><a href="<?php echo esc_url( $blog_url ); ?>"><?php echo esc_html( Academy\tr( 'Blog', 'المدونة' ) ); ?></a></li>
							<li aria-current="page"><span><?php echo esc_html( sprintf( Academy\tr( 'Page %s', 'صفحة %s' ), $to_digits( (string) $paged ) ) ); ?></span></li>
						<?php else : ?>
							<li aria-current="page"><span><?php echo esc_html( Academy\tr( 'Blog', 'المدونة' ) ); ?></span></li>
						<?php endif; ?>
					</ol>
				</nav>
				<div class="tp-heading__meta">
					<p class="section-eyebrow section-eyebrow--light">
						<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
						<span><?php echo esc_html( copy_text( 'articles_eyebrow' ) ); ?></span>
					</p>
				</div>
				<h1><?php echo esc_html( $heading ); ?></h1>
				<p><?php echo esc_html( copy_text( 'articles_description' ) ); ?></p>
			</div>
			<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
		</div>
	</header>

	<section id="blog-articles" class="tp-support tp-support--cream tp-blog-archive" aria-label="<?php echo esc_attr( $heading ); ?>">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="tp-cards tp-blog-grid">
					<?php while ( have_posts() ) :
						the_post();
						$post_obj    = get_post();
						$post_id     = (int) get_the_ID();
						$post_url    = $post_obj instanceof \WP_Post ? Academy\blog_post_url( $post_obj ) : (string) get_permalink( $post_id );
						$post_title  = Academy\blog_plain_text( get_the_title( $post_id ) ) ?: Academy\tr( 'Untitled article', 'مقال بدون عنوان' );
						$cats        = Academy\blog_post_categories( $post_id );
						$author      = $post_obj instanceof \WP_Post ? (string) get_the_author_meta( 'display_name', (int) $post_obj->post_author ) : '';
						$date_label  = $post_obj instanceof \WP_Post ? Academy\blog_post_date( $post_obj, $is_ar ) : (string) get_the_date();
						$date_iso    = (string) get_the_date( 'c', $post_id );
						$raw_excerpt = has_excerpt( $post_id ) ? (string) $post_obj->post_excerpt : (string) $post_obj->post_content;
						$excerpt     = wp_trim_words( Academy\blog_plain_text( $raw_excerpt ), 26 );
						?>
						<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'tp-card tp-blog-card', $post_id ); ?>>
							<?php if ( has_post_thumbnail( $post_id ) ) : ?>
								<?php echo get_the_post_thumbnail( $post_id, 'medium_large', array( 'class' => 'tp-cover', 'loading' => 'lazy' ) ); ?>
							<?php endif; ?>
							<?php if ( $cats ) : ?>
								<p class="section-eyebrow"><?php echo esc_html( implode( ' · ', $cats ) ); ?></p>
							<?php endif; ?>
							<h2><a href="<?php echo esc_url( $post_url ); ?>"><?php echo esc_html( $post_title ); ?></a></h2>
							<p class="tp-blog-card__meta">
								<?php if ( '' !== $author ) : ?>
									<span><?php echo esc_html( $author ); ?></span>
									<span class="tp-blog-card__sep" aria-hidden="true">·</span>
								<?php endif; ?>
								<time datetime="<?php echo esc_attr( $date_iso ); ?>"><?php echo esc_html( $date_label ); ?></time>
							</p>
							<?php if ( $excerpt ) : ?>
								<p class="tp-prose tp-blog-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
							<?php endif; ?>
							<div class="tp-actions">
								<a class="tp-more" href="<?php echo esc_url( $post_url ); ?>"><?php echo esc_html( copy_text( 'articles_read_more' ) ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<?php if ( $max_pages > 1 ) :
					$shown_pages = array();
					for ( $n = 1; $n <= $max_pages; $n++ ) {
						if ( 1 === $n || $max_pages === $n || abs( $n - $paged ) <= 1 ) {
							$shown_pages[] = $n;
						}
					}
					?>
					<nav class="tp-blog-pagination" aria-label="<?php echo esc_attr( Academy\tr( 'Articles pagination', 'ترقيم صفحات المقالات' ) ); ?>">
						<ul class="tp-pagination">
							<?php if ( $paged > 1 ) : ?>
								<li>
									<a class="tp-blog-page-link tp-blog-page-link--nav" href="<?php echo esc_url( Academy\blog_url( $is_ar, $paged - 1 ) ); ?>">
										<?php echo esc_html( Academy\tr( 'Previous', 'السابق' ) ); ?>
									</a>
								</li>
							<?php endif; ?>
							<?php
							$prev_shown = 0;
							foreach ( $shown_pages as $n ) :
								if ( $prev_shown && $n - $prev_shown > 1 ) :
									?>
									<li><span class="tp-blog-page-gap" aria-hidden="true">…</span></li>
									<?php
								endif;
								$num_label = $to_digits( (string) $n );
								?>
								<li>
									<?php if ( $n === $paged ) : ?>
										<span class="tp-blog-page-link tp-blog-page-link--current tnum" aria-current="page"><?php echo esc_html( $num_label ); ?></span>
									<?php else : ?>
										<a class="tp-blog-page-link tnum" href="<?php echo esc_url( Academy\blog_url( $is_ar, $n ) ); ?>" aria-label="<?php echo esc_attr( sprintf( Academy\tr( 'Page %s', 'صفحة %s' ), $num_label ) ); ?>"><?php echo esc_html( $num_label ); ?></a>
									<?php endif; ?>
								</li>
								<?php
								$prev_shown = $n;
							endforeach;
							?>
							<?php if ( $paged < $max_pages ) : ?>
								<li>
									<a class="tp-blog-page-link tp-blog-page-link--nav" href="<?php echo esc_url( Academy\blog_url( $is_ar, $paged + 1 ) ); ?>">
										<?php echo esc_html( Academy\tr( 'Next', 'التالي' ) ); ?>
									</a>
								</li>
							<?php endif; ?>
						</ul>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<div class="tp-trust-empty">
					<p class="section-eyebrow">
						<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
						<span><?php echo esc_html( copy_text( 'articles_eyebrow' ) ); ?></span>
					</p>
					<h2><?php echo esc_html( Academy\tr( 'No articles published yet', 'لا توجد مقالات منشورة حاليًا' ) ); ?></h2>
					<p><?php echo esc_html( Academy\tr( 'Articles in this language will appear here once published. Explore our one-to-one programs or request a free 30-minute placement session.', 'ستظهر المقالات بهذه اللغة هنا فور نشرها. يمكنك تصفح برامجنا الفردية أو طلب جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة.' ) ); ?></p>
					<div class="tp-actions">
						<a class="btn btn--emerald" href="<?php echo esc_url( $programs_url ); ?>"><?php echo esc_html( Academy\tr( 'Explore Programs', 'تصفح البرامج' ) ); ?></a>
						<a class="btn btn--gold" href="<?php echo esc_url( $booking_url ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section id="blog-paths" class="tp-support tp-support--muted tp-trust-links-band" aria-labelledby="blog-paths-heading">
		<div class="container tp-support__inner">
			<header class="tp-support-head tp-support-head--centered">
				<p class="section-eyebrow">
					<img src="<?php echo esc_url( $star ); ?>" alt="" width="16" height="16">
					<span><?php echo esc_html( Academy\tr( 'Next Steps', 'الخطوة التالية' ) ); ?></span>
				</p>
				<h2 id="blog-paths-heading" class="section-title"><?php echo esc_html( Academy\tr( 'Explore Programs or Book a Free Trial', 'تصفح البرامج أو احجز جلسة مجانية' ) ); ?></h2>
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
			'id'              => 'blog-booking',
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
