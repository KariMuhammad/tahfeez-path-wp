<?php
namespace TahfeezPath\Theme;
use TahfeezPath\Core as Academy;

$item = $args['item'];
$detail = $args['detail'];
$teacher = $args['teacher'];
?>
<article class="<?php echo $detail ? 'tp-detail' : 'tp-card'; ?>">
	<?php if ( ! $detail && has_post_thumbnail( $item['id'] ) ) : ?>
		<?php echo get_the_post_thumbnail( $item['id'], 'medium_large', array( 'class' => 'tp-cover' ) ); ?>
	<?php endif; ?>
	<p class="section-eyebrow">
		<?php echo esc_html( implode( ' · ', array_filter( array(
			$item['demo'] ? Academy\tr( 'Demo', 'مثال' ) : '',
			$teacher ? $item['gender'] : $item['minutes'], $item['terms'],
		) ) ) ); ?>
	</p>
	<?php if ( ! $detail ) : ?>
		<h2><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h2>
	<?php endif; ?>
	<?php if ( $teacher && $item['credentials'] ) : ?><strong><?php echo esc_html( $item['credentials'] ); ?></strong><?php endif; ?>
	<div class="tp-prose"><?php echo $detail ? wp_kses_post( wpautop( $item['body'] ) ) : esc_html( wp_trim_words( wp_strip_all_tags( $item['body'] ), 25 ) ); ?></div>
	<?php if ( $detail && ! $teacher && $item['objectives'] ) : ?>
		<h2><?php echo esc_html( Academy\tr( 'What you will learn', 'أهداف التعلم' ) ); ?></h2>
		<ul><?php foreach ( $item['objectives'] as $objective ) : ?><li><?php echo esc_html( $objective ); ?></li><?php endforeach; ?></ul>
	<?php endif; ?>
	<?php if ( $teacher && $item['intro'] ) : ?>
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
		<?php if ( ! $detail ) : ?><a class="tp-more" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $teacher ? Academy\tr( 'View profile', 'الملف الشخصي' ) : Academy\tr( 'View program', 'تفاصيل البرنامج' ) ); ?></a><?php endif; ?>
		<a class="btn btn--emerald btn--sm" href="<?php echo esc_url( $item['trial'] ); ?>"><?php echo esc_html( copy_text( 'brand_nav_button' ) ); ?></a>
	</div>
</article>
