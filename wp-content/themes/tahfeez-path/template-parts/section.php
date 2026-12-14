<?php
namespace TahfeezPath\Theme;
use TahfeezPath\Core as Academy;
defined( 'ABSPATH' ) || exit;

$slug = $args['slug'];
$a = $args['attrs'];
$tone = in_array( $a['tone'] ?? '', array( 'cream', 'emerald', 'gold' ), true ) ? $a['tone'] : ( in_array( $slug, array( 'hero','cinema','booking','statistics' ), true ) ? 'emerald' : 'cream' );
$motion = $a['motion'] ?? 'default';
if ( ! $args['preview'] && 'off' !== $motion ) {
	wp_enqueue_script( 'tp-motion', get_theme_file_uri( 'js/sections.js' ), array(), filemtime( get_theme_file_path( 'js/sections.js' ) ), true );
}
$button = static function ( $url, $label, $subject = '' ) {
	printf( '<a class="tp-link" href="%s" aria-label="%s">%s</a>', esc_url( $url ), esc_attr( $label . ( $subject ? ' · ' . $subject : '' ) ), esc_html( $label ) );
};
$picture = static function ( $id, $path, $size = 'large' ) {
	$html = $id ? wp_get_attachment_image( absint( $id ), $size ) : '';
	if ( $html ) {
		echo $html;
	} else {
		printf( '<img alt="" %s src="%s">', str_starts_with( $path, 'video/' ) ? '' : 'loading="lazy"', esc_url( get_theme_file_uri( "assets/$path" ) ) );
	}
};
?>
<section class="tp-section tp-s-<?php echo esc_attr( sanitize_html_class( $slug ) ); ?> is-style-<?php echo esc_attr( sanitize_html_class( $tone ) ); ?>"
	lang="<?php echo Academy\tr( 'en', 'ar' ); ?>" dir="<?php echo Academy\tr( 'ltr', 'rtl' ); ?>" data-motion="<?php echo esc_attr( $motion ); ?>">
<?php if ( 'divider' === $slug ) : ?>
	<hr>
<?php else : ?>
	<div class="tp-intro">
		<?php if ( $args['title'] ) : ?><h2><?php echo esc_html( $args['title'] ); ?></h2><?php endif; ?>
		<?php if ( $args['body'] ) : ?><p><?php echo nl2br( esc_html( $args['body'] ) ); ?></p><?php endif; ?>
		<?php
		if ( in_array( $slug, array( 'hero','cinema','feature','booking','whatsapp' ), true ) ) {
			$wa = 'whatsapp' === $slug;
			$button( Academy\block_text( $a, 'url', $wa ? Academy\contact() : Academy\page_url( 'book-free-trial' ) ),
				Academy\block_text( $a, 'label', $wa ? Academy\tr( 'Message us', 'راسلنا' ) : copy_text( 'brand_nav_button' ) ) );
		}
		?>
	</div>
	<?php if ( in_array( $slug, array( 'hero','cinema','feature' ), true ) ) : ?>
		<div class="tp-art"><?php $picture( $a['image'] ?? 0, array( 'hero'=>'video/final-door.webp', 'cinema'=>'video/hero-poster.webp', 'feature'=>'images/focus-reconnection.jpg' )[ $slug ] ); ?></div>
	<?php elseif ( 'trial' === $slug ) : ?>
		<div class="tp-placement">
			<?php Academy\render_trial_form( array( 'context'=>'block', 'program'=>$a['program'] ?? 0, 'preview'=>$args['preview'] ) ); ?>
		</div>
	<?php elseif ( in_array( $slug, array( 'pricing','guarantee' ), true ) ) : ?>
		<?php $key = 'pricing' === $slug ? 'prices' : 'guarantee'; ?>
		<p><?php echo nl2br( esc_html( Academy\setting( $key . Academy\tr( '', '_ar' ) ) ) ); ?></p>
	<?php elseif ( isset( $args['profiles'] ) ) : ?>
		<div class="tp-tiles">
		<?php foreach ( $args['profiles'] as $item ) : ?>
			<div>
				<?php if ( empty( $a['compact'] ) ) echo get_the_post_thumbnail( $item['id'], 'medium_large' ); ?>
				<small><?php echo esc_html( ( $item['demo'] ? Academy\tr( 'Demo · ', 'مثال · ' ) : '' ) . $item['terms'] ); ?></small>
				<h3><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h3>
				<?php if ( empty( $a['compact'] ) ) : ?><p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $item['body'] ), 24 ) ); ?></p><?php endif; ?>
				<?php $button( $item['trial'], copy_text( 'brand_nav_button' ), $item['title'] ); ?>
			</div>
		<?php endforeach; ?>
		<?php if ( ! $args['profiles'] ) echo esc_html( Academy\tr( 'Ask us about availability.', 'اسألنا عن المواعيد المتاحة.' ) ); ?>
		</div>
	<?php elseif ( 'faq' === $slug || 'testimonials' === $slug ) : ?>
		<?php foreach ( Academy\records( 'faq' === $slug ? 'tp_faq' : 'tp_testimonial' ) as $post_item ) :
			$name = esc_html( ( Academy\meta( $post_item->ID, 'demo' ) ? Academy\tr( 'Demo · ', 'مثال · ' ) : '' ) . Academy\translated( $post_item, 'title' ) );
			$copy = esc_html( wp_strip_all_tags( Academy\translated( $post_item, 'body' ) ) );
			if ( 'faq' === $slug ) : ?>
				<details><summary><?php echo $name; ?></summary><p><?php echo $copy; ?></p></details>
			<?php else : ?>
				<blockquote><?php echo $copy; ?><cite><?php echo $name; ?></cite></blockquote>
			<?php endif; endforeach; ?>
	<?php elseif ( in_array( $slug, array( 'steps','cards','statistics' ), true ) ) : ?>
		<?php
		$items = array_values( array_filter( $a['items'] ?? array(), 'is_array' ) );
		if ( ! $items && 'statistics' !== $slug ) {
			$items = 'cards' === $slug ? array(
				array( 'title'=>'Programs','titleAr'=>'البرامج','url'=>Academy\page_url( 'programs' ) ),
				array( 'title'=>'Teachers','titleAr'=>'المعلمون','url'=>Academy\page_url( 'teachers' ) ),
				array( 'title'=>'Pricing','titleAr'=>'الأسعار','url'=>Academy\page_url( 'pricing' ) ),
			) : array(
				array( 'title'=>'Learn','titleAr'=>'تعلّم' ), array( 'title'=>'Memorize','titleAr'=>'احفظ' ), array( 'title'=>'Review','titleAr'=>'راجع' ),
			);
		}
		?>
		<?php if ( ! $items ) : ?><p><?php echo esc_html( copy_text( 'milestones_eyebrow' ) ); ?></p><?php endif; ?>
		<div class="tp-tiles">
		<?php foreach ( $items as $i => $item ) :
			$url = Academy\block_text( $item, 'url', empty( $a['items'] ) ? ( $item['url'] ?? '' ) : '' );
			$name = Academy\block_text( $item, 'title' ); ?>
			<div>
				<?php if ( 'cards' === $slug ) $picture( $item['image'] ?? 0, 'icons-3d/' . array( 'recite','tajweed','plan' )[ $i % 3 ] . '.webp', 'medium' ); ?>
				<?php if ( 'steps' === $slug ) echo '<strong>' . ( $i + 1 ) . '</strong>'; ?>
				<h3><?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a><?php else : echo esc_html( $name ); endif; ?></h3>
				<?php echo esc_html( Academy\block_text( $item, 'body' ) ); ?>
			</div>
		<?php endforeach; ?>
		<?php if ( ! $items ) : foreach ( range( 1, 4 ) as $n ) : ?>
			<div><?php statistic( $n ); ?><p><?php echo esc_html( copy_text( "milestones_label_$n" ) ); ?></p></div>
		<?php endforeach; endif; ?>
		</div>
	<?php endif; ?>
<?php endif; ?>
</section>
