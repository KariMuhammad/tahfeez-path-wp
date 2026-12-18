<?php
namespace TahfeezPath\Theme;

defined( 'ABSPATH' ) || exit;

get_header();

$star = get_theme_file_uri( 'assets/patterns/eight-point-star.svg' );
$arch = get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' );
?>
<?php if ( is_singular() ) : ?>
	<main id="main-content" class="tp-academy tp-page-shell tp-page-shell--singular" tabindex="-1">
		<?php while ( have_posts() ) : the_post();
			$post_id    = (int) get_the_ID();
			$protected  = post_password_required();
			$parent_id  = is_page() ? (int) wp_get_post_parent_id( $post_id ) : 0;
			$has_parent = $parent_id && 'publish' === get_post_status( $parent_id ) && ! post_password_required( $parent_id );
			?>
			<article id="post-<?php echo $post_id; ?>" <?php post_class( 'tp-page-article' ); ?>>
				<header class="tp-heading tp-heading--programs tp-heading--pages">
					<div class="container">
						<div class="tp-heading__content">
							<nav class="tp-breadcrumb" aria-label="<?php echo esc_attr( text( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
								<ol>
									<li><a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( text( 'Home', 'الرئيسية' ) ); ?></a></li>
									<?php if ( $has_parent ) : ?>
										<li><a href="<?php echo esc_url( get_permalink( $parent_id ) ); ?>"><?php echo esc_html( get_the_title( $parent_id ) ); ?></a></li>
									<?php endif; ?>
									<li aria-current="page"><span><?php the_title(); ?></span></li>
								</ol>
							</nav>
							<p class="section-eyebrow section-eyebrow--light">
								<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
								<span><?php echo esc_html( copy_text( 'brand_name' ) ); ?></span>
							</p>
							<h1><?php the_title(); ?></h1>
							<?php if ( ! $protected && is_single() ) : ?>
								<p class="tp-page-hero-meta">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<?php if ( get_the_author() ) : ?>
										<span class="tp-page-hero-meta__sep" aria-hidden="true">·</span>
										<span><?php echo esc_html( get_the_author() ); ?></span>
									<?php endif; ?>
								</p>
							<?php endif; ?>
							<?php if ( ! $protected && has_excerpt() ) : ?>
								<p class="tp-heading__lead"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( ! $protected && has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'class' => 'tp-feature' ) ); ?>
						<?php else : ?>
							<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
						<?php endif; ?>
					</div>
				</header>

				<div class="tp-page-band">
					<div class="container tp-page-band__inner">
						<?php if ( $protected ) : ?>
							<div class="tp-page-protected">
								<?php the_content(); ?>
							</div>
						<?php else : ?>
							<div class="tp-page-surface">
								<div class="tp-prose tp-page-content">
									<?php the_content(); ?>
								</div>
								<?php
								wp_link_pages(
									array(
										'before' => '<nav class="tp-page-links" aria-label="' . esc_attr( text( 'Pages', 'الصفحات' ) ) . '"><span>' . esc_html( text( 'Pages:', 'الصفحات:' ) ) . '</span>',
										'after'  => '</nav>',
									)
								);
								?>
								<?php if ( is_singular( 'post' ) ) :
									$tags = get_the_tags( $post_id );
									if ( is_array( $tags ) && $tags ) : ?>
										<ul class="tp-mini-pills tp-page-tags" aria-label="<?php echo esc_attr( text( 'Tags', 'الوسوم' ) ); ?>">
											<?php foreach ( $tags as $tag ) : ?>
												<li class="tp-blog-tag"><?php echo esc_html( $tag->name ); ?></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</article>
		<?php endwhile; ?>
	</main>
<?php else :
	$archive_eyebrow = is_search() ? text( 'Search', 'البحث' ) : ( is_archive() ? text( 'Archive', 'الأرشيف' ) : copy_text( 'brand_name' ) );
	$archive_label   = is_archive()
		? wp_strip_all_tags( get_the_archive_title() )
		: ( is_search()
			? sprintf( text( 'Search results for: %s', 'نتائج البحث عن: %s' ), get_search_query() )
			: ( is_home() && ! is_front_page() ? ( single_post_title( '', false ) ?: text( 'Articles', 'المقالات' ) ) : copy_text( 'brand_name' ) ) );
	?>
	<main id="main-content" class="tp-academy tp-page-shell tp-page-shell--archive" tabindex="-1">
		<header class="tp-heading tp-heading--programs tp-heading--pages">
			<div class="container">
				<div class="tp-heading__content">
					<nav class="tp-breadcrumb" aria-label="<?php echo esc_attr( text( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
						<ol>
							<li><a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( text( 'Home', 'الرئيسية' ) ); ?></a></li>
							<li aria-current="page"><span><?php echo esc_html( $archive_label ); ?></span></li>
						</ol>
					</nav>
					<p class="section-eyebrow section-eyebrow--light">
						<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
						<span><?php echo esc_html( $archive_eyebrow ); ?></span>
					</p>
					<?php if ( is_archive() ) : ?>
						<h1><?php the_archive_title(); ?></h1>
						<?php $archive_desc = get_the_archive_description(); ?>
						<?php if ( $archive_desc ) : ?>
							<div class="tp-heading__lead"><?php echo wp_kses_post( $archive_desc ); ?></div>
						<?php endif; ?>
					<?php else : ?>
						<h1><?php echo esc_html( $archive_label ); ?></h1>
					<?php endif; ?>
				</div>
				<img class="tp-arch" width="420" height="532" alt="" src="<?php echo esc_url( $arch ); ?>">
			</div>
		</header>

		<section class="tp-page-band tp-page-archive" aria-label="<?php echo esc_attr( $archive_label ); ?>">
			<div class="container">
				<?php if ( have_posts() ) : ?>
					<div class="tp-cards tp-page-grid">
						<?php while ( have_posts() ) : the_post(); ?>
							<article id="post-<?php the_ID(); ?>" <?php post_class( 'tp-card tp-page-card' ); ?>>
								<?php if ( ! post_password_required() && has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', array( 'class' => 'tp-cover', 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
								<p class="tp-page-card__meta">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								</p>
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<div class="tp-prose tp-page-card__excerpt">
									<?php the_excerpt(); ?>
								</div>
								<div class="tp-actions">
									<a class="tp-more" href="<?php the_permalink(); ?>"><?php echo esc_html( text( 'Read more', 'اقرأ المزيد' ) ); ?></a>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => text( 'Previous', 'السابق' ),
							'next_text' => text( 'Next', 'التالي' ),
						)
					);
					?>
				<?php else : ?>
					<div class="tp-page-empty">
						<p class="section-eyebrow">
							<img width="16" height="16" alt="" src="<?php echo esc_url( $star ); ?>">
							<span><?php echo esc_html( copy_text( 'brand_name' ) ); ?></span>
						</p>
						<h2><?php echo esc_html( text( 'Nothing found here yet', 'لا توجد نتائج هنا حاليًا' ) ); ?></h2>
						<p><?php echo esc_html( text( 'Return to the homepage or browse our one-to-one programs.', 'يمكنك العودة إلى الصفحة الرئيسية أو تصفح برامجنا الفردية.' ) ); ?></p>
						<div class="tp-actions">
							<a class="btn btn--emerald" href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( text( 'Home', 'الرئيسية' ) ); ?></a>
							<a class="btn btn--gold" href="<?php echo esc_url( page_destination( 'programs', 'quick-access' ) ); ?>"><?php echo esc_html( text( 'Programs', 'البرامج' ) ); ?></a>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</main>
<?php endif; ?>
<?php get_footer(); ?>
