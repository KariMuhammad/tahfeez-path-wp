<?php
namespace TahfeezPath\Theme;

use TahfeezPath\Core as Academy;

if ( post_password_required() || ! defined( 'TahfeezPath\\Core\\VERSION' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();
$view = apply_filters( 'tp_academy_view', $args['view'] ?? '' );
if ( in_array( $view, array( 'programs', 'program' ), true ) ) {
	get_template_part( 'template-parts/academy/programs', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( in_array( $view, array( 'teachers', 'teacher' ), true ) ) {
	get_template_part( 'template-parts/academy/teachers', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( 'pricing' === $view ) {
	get_template_part( 'template-parts/academy/pricing', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( in_array( $view, array( 'about', 'faq', 'reviews' ), true ) ) {
	get_template_part( 'template-parts/academy/trust', null, array( 'view' => $view ) );
	get_footer();
	return;
}
if ( in_array( $view, array( 'book-free-trial', 'contact' ), true ) ) {
	get_template_part( 'template-parts/academy/admissions', null, array( 'view' => $view ) );
	get_footer();
	return;
}
$single = in_array( $view, array( 'teacher', 'program' ), true );
$record = $single ? Academy\profile( get_queried_object() ) : null;
$heading = $single ? $record['title'] : get_the_title( get_queried_object_id() );
?>
<main id="main-content" tabindex="-1" class="tp-academy">
	<header class="tp-heading">
		<div class="container">
			<div>
				<a class="section-eyebrow section-eyebrow--light" href="<?php echo esc_url( $single ? Academy\page_url( $view . 's' ) : Academy\page_url( 'home' ) ); ?>">
					<img width="18" height="18" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>">
					<?php echo esc_html( $single ? ( 'teacher' === $view ? Academy\tr( 'Teachers', 'المعلمون' ) : Academy\tr( 'Programs', 'البرامج' ) ) : copy_text( 'brand_name' ) ); ?>
				</a>
				<h1><?php echo esc_html( $heading ); ?></h1>
				<?php if ( ! $single && has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'large', array( 'class' => 'tp-feature' ) ); ?>
			<?php else : ?>
				<img class="tp-arch" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' ) ); ?>">
			<?php endif; ?>
		</div>
	</header>
	<div class="container tp-academy-body">
	<?php if ( ! $single ) : ?>
		<div class="tp-prose"><?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?></div>
	<?php endif; ?>
	<?php if ( $single ) : ?>
		<?php get_template_part( 'template-parts/academy/profile', null, array( 'item' => $record, 'teacher' => 'teacher' === $view, 'detail' => true ) ); ?>
	<?php elseif ( in_array( $view, array( 'programs', 'teachers' ), true ) ) : ?>
		<?php $teachers = 'teachers' === $view; $items = Academy\records( $teachers ? 'tp_teacher' : 'tp_program' ); ?>
		<div class="tp-cards">
			<?php foreach ( $items as $item ) : ?>
				<?php get_template_part( 'template-parts/academy/profile', null, array( 'item' => Academy\profile( $item ), 'teacher' => $teachers, 'detail' => false ) ); ?>
			<?php endforeach; ?>
			<?php if ( ! $items ) : ?><p><?php echo esc_html( Academy\tr( 'Contact admissions to ask about current availability.', 'تواصل مع القبول لمعرفة المواعيد المتاحة.' ) ); ?></p><?php endif; ?>
		</div>
	<?php elseif ( 'faq' === $view ) : ?>
		<div class="tp-faqs">
		<?php foreach ( Academy\records( 'tp_faq' ) as $item ) : ?>
			<details>
				<summary><?php echo esc_html( Academy\translated( $item, 'title' ) ); ?></summary>
				<div class="tp-prose"><?php echo wp_kses_post( wpautop( Academy\translated( $item, 'body' ) ) ); ?></div>
			</details>
		<?php endforeach; ?>
		</div>
	<?php elseif ( 'pricing' === $view ) : ?>
		<div class="tp-plan">
			<p class="section-eyebrow"><?php echo esc_html( Academy\tr( 'Live one-to-one lessons', 'دروس فردية مباشرة' ) ); ?></p>
			<h2><?php echo esc_html( Academy\setting( Academy\tr( 'prices', 'prices_ar' ) ) ); ?></h2>
		</div>
	<?php elseif ( 'contact' === $view ) : ?>
		<div class="tp-actions">
			<a class="btn btn--emerald" dir="ltr" href="<?php echo esc_url( 'mailto:' . Academy\setting( 'email' ) ); ?>"><?php echo esc_html( Academy\setting( 'email' ) ); ?></a>
			<a class="btn btn--gold" href="<?php echo esc_url( Academy\contact() ); ?>">WhatsApp <bdi dir="ltr"><?php echo esc_html( Academy\setting( 'whatsapp' ) ); ?></bdi></a>
		</div>
	<?php elseif ( 'book-free-trial' === $view ) : ?>
		<div class="tp-placement">
			<?php if ( has_action( 'tp_render_trial_form' ) ) : ?>
				<?php do_action( 'tp_render_trial_form', 'page' ); ?>
			<?php else : ?>
				<a class="btn btn--gold" href="<?php echo esc_url( contact_url() ); ?>"><?php echo esc_html( copy_text( 'final-cta_whatsapp' ) ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( in_array( $view, array( 'pricing', 'legal' ), true ) ) : ?>
		<aside class="tp-guarantee"><h2><?php echo esc_html( Academy\tr( 'Our guarantee', 'ضماننا' ) ); ?></h2>
		<p><?php echo esc_html( Academy\setting( Academy\tr( 'guarantee', 'guarantee_ar' ) ) ); ?></p>
		<a href="<?php echo esc_url( Academy\page_url( 'refund-reschedule' ) ); ?>"><?php echo esc_html( Academy\tr( 'Refund and reschedule policy', 'سياسة الاسترداد وتغيير الموعد' ) ); ?></a></aside>
	<?php endif; ?>
	<?php if ( ! $single && ! in_array( $view, array( 'book-free-trial', 'contact' ), true ) ) : ?>
		<a class="btn btn--emerald" href="<?php echo esc_url( Academy\page_url( 'book-free-trial' ) ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
	<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
