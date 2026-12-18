<?php
namespace TahfeezPath\Theme;
use TahfeezPath\Core as Academy;
defined( 'ABSPATH' ) || exit;

$tokens = array(
	'{minutes}' => "\u{2066}" . $args['minutes'] . "\u{2069}",
	'{prices}'  => "\u{2066}" . $args['prices'] . "\u{2069}",
	'{days}'    => "\u{2066}" . $args['days'] . "\u{2069}",
	'{count}'   => $args['count'],
);
$copy = static fn( $key ) => esc_html( strtr( copy_text( 'faculty_' . $key ), $tokens ) );
?>
<header class="faculty-hero">
	<div class="container">
		<div class="faculty-intro">
			<p class="section-eyebrow section-eyebrow--light">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="17" height="17">
				<?php echo $copy( 'eyebrow' ); ?>
			</p>
			<h1><?php echo $copy( 'heading' ); ?> <span><?php echo $copy( 'focus' ); ?></span></h1>
			<p class="faculty-lead"><?php echo $copy( 'description' ); ?></p>
			<div class="tp-actions">
				<a class="btn btn--gold" href="#teachers-directory"><?php echo $copy( 'directory' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( page_destination( 'book-free-trial' ) ); ?>"><?php echo $copy( 'button' ); ?></a>
			</div>
			<a class="faculty-fees" href="#teachers-plans"><?php echo $copy( 'price' ) . directory_icon( 'arrow' ); ?></a>
		</div>
		<div class="faculty-scene" aria-hidden="true" dir="ltr">
			<img class="faculty-arch" src="<?php echo esc_url( media_url( 'learn_arch', 'assets/characters/learn-arch-bg.webp' ) ); ?>" fetchpriority="high" width="1600" height="900" alt="">
			<?php foreach ( array( 'teacher', 'student' ) as $figure ) : ?>
				<img class="faculty-<?php echo esc_attr( $figure ); ?>" src="<?php echo esc_url( media_url( 'learn_' . $figure, "assets/characters/learn-$figure.webp" ) ); ?>" width="760" height="760" alt="">
			<?php endforeach; ?>
		</div>
	</div>
</header>
<section id="teachers-highlights" aria-label="<?php echo esc_attr( Academy\tr( 'Teaching highlights', 'مزايا الدراسة' ) ); ?>">
	<div class="container">
		<?php foreach ( faculty_highlights() as $key => $default ) :
			$icon = get_theme_mod( 'faculty_icon_' . $key, $default );
			?>
			<div>
				<?php if ( in_array( $icon, faculty_highlights(), true ) ) : ?>
					<img width="66" height="66" src="<?php echo esc_url( get_theme_file_uri( "assets/icons-3d/$icon.webp" ) ); ?>" alt="">
				<?php else : ?>
					<?php echo directory_icon( $icon ); ?>
				<?php endif; ?>
				<div><strong><?php echo $copy( $key ); ?></strong><p><?php echo $copy( $key . '_note' ); ?></p></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
