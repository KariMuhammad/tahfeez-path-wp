<?php
namespace TahfeezPath\Theme;
use TahfeezPath\Core as Academy;
defined( 'ABSPATH' ) || exit;

$item = $args['item'];
$index = $args['index'] ?? 0;
$url = $item['url'];
$points = $item['highlights'] ?: array_slice( $item['objectives'], 0, 3 );
$badges = $item['badges'];
if ( ! $badges && $item['terms'] ) {
	$badges[] = array( 'tone' => 'blue', 'text' => $item['terms'] );
}
$label = $item['button_text'] ?: Academy\tr( 'View program', 'تفاصيل البرنامج' );
$tone = Academy\meta( $item['id'], 'art_tone' ) ? $item['art_tone'] : array( 'teal', 'gold', 'mint', 'blue' )[ $index % 4 ];
?>
<article class="tp-card catalog-card<?php echo 0 === $index ? ' catalog-feature' : ''; ?>">
	<div class="catalog-art catalog-<?php echo esc_attr( $tone ); ?>">
		<?php if ( ! $item['illustration'] && has_post_thumbnail( $item['id'] ) ) : ?>
			<?php echo get_the_post_thumbnail( $item['id'], 'large', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<img class="catalog-emblem" src="<?php echo esc_url( get_theme_file_uri( 'assets/icons-3d/' . ( $item['illustration'] ?: 'recite' ) . '.webp' ) ); ?>" width="200" height="200" alt="" loading="lazy">
			<div class="catalog-titles">
				<span dir="rtl" lang="ar"><?php echo esc_html( $item['art_ar'] ?: Academy\meta( $item['id'], 'ar_title' ) ); ?></span>
				<span dir="ltr" lang="en"><?php echo esc_html( $item['art_en'] ?: get_post_field( 'post_title', $item['id'], 'raw' ) ); ?></span>
			</div>
		<?php endif; ?>
		<?php if ( $item['notice']['text'] ) : ?>
			<span class="catalog-notice"><?php echo directory_icon( $item['notice']['icon'] ) . esc_html( $item['notice']['text'] ); ?></span>
		<?php endif; ?>
	</div>
	<div class="catalog-copy">
		<?php if ( ! $index ) : ?>
			<p class="section-eyebrow section-eyebrow--light"><img width="16" height="16" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>"><?php echo esc_html( Academy\tr( 'Featured program', 'البرنامج المميز' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $badges || $item['demo'] ) : ?>
			<div class="catalog-tags">
				<?php if ( $item['demo'] ) : ?><span class="catalog-gold"><?php echo esc_html( Academy\tr( 'Demo', 'مثال' ) ); ?></span><?php endif; ?>
				<?php foreach ( $badges as $badge ) : ?>
					<span class="catalog-<?php echo esc_attr( $badge['tone'] ); ?>"><?php echo esc_html( $badge['text'] ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<h2><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h2>
		<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( strip_shortcodes( $item['body'] ) ), 42 ) ); ?></p>
		<?php if ( $points ) : ?>
			<ul class="tp-program-card__objectives"><?php foreach ( $points as $point ) : ?>
				<li><?php echo esc_html( $point ); ?></li>
			<?php endforeach; ?></ul>
		<?php endif; ?>
		<div class="catalog-action">
			<a class="btn <?php echo $index ? 'btn--emerald' : 'btn--gold'; ?>" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $label . ' · ' . $item['title'] ); ?>"><?php echo esc_html( $label ) . directory_icon( 'arrow' ); ?></a>
			<?php if ( $item['button_caption'] ) : ?><small><?php echo esc_html( $item['button_caption'] ); ?></small><?php endif; ?>
		</div>
	</div>
</article>
