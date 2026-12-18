<?php
namespace TahfeezPath\Theme;
use TahfeezPath\Core as Academy;
defined( 'ABSPATH' ) || exit;

$tokens = array(
	'{minutes}' => $args['minutes'],
	'{prices}'  => "\u{2066}" . $args['prices'] . "\u{2069}",
	'{days}'    => "\u{2066}" . $args['days'] . "\u{2069}",
	'{count}'   => $args['count'],
);
$copy = static fn( $key ) => esc_html( strtr( copy_text( 'faculty_' . $key ), $tokens ) );
?>
<header class="faculty-hero">
	<div class="container">
		<div>
			<nav aria-label="<?php echo esc_attr( Academy\tr( 'Breadcrumb', 'مسار التصفح' ) ); ?>">
				<a href="<?php echo esc_url( home_link() ); ?>"><?php echo esc_html( Academy\tr( 'Home', 'الرئيسية' ) ); ?></a>
				<span>/</span> <?php echo esc_html( Academy\tr( 'Teachers', 'المعلمون' ) ); ?> <span>/</span>
				<span aria-current="page"><?php echo $copy( 'breadcrumb' ); ?></span>
			</nav>
			<h1><?php echo $copy( 'heading' ); ?> <em><?php echo $copy( 'gold' ); ?></em> <span><?php echo $copy( 'mint' ); ?></span> <?php echo $copy( 'before_brand' ); ?> <b><?php echo esc_html( copy_text( 'brand_name' ) ); ?></b></h1>
			<p><?php echo $copy( 'description' ); ?></p>
			<a class="faculty-book" href="<?php echo esc_url( page_destination( 'book-free-trial' ) ); ?>"><?php echo $copy( 'button' ) . directory_icon( 'arrow' ); ?></a>
		</div>
		<div class="faculty-preview">
			<div class="faculty-summary"><strong><?php echo $copy( 'preview' ); ?></strong><span><?php echo $copy( 'live' ); ?></span></div>
			<?php foreach ( array( 'quran' => 'القرآن', 'tajweed' => 'التجويد', 'arabic' => 'العربية' ) as $key => $ar ) : ?>
				<div class="faculty-topic">
					<span><?php echo $copy( $key ); ?></span>
					<div><strong><?php echo $copy( $key . '_title' ); ?></strong><small><?php echo $copy( $key . '_description' ); ?></small></div>
					<?php if ( ! arabic() ) : ?><bdi lang="ar"><?php echo esc_html( $ar ); ?></bdi><?php endif; ?>
				</div>
			<?php endforeach; ?>
			<div class="faculty-rate"><?php echo $copy( 'price' ); ?><strong><?php echo $copy( 'frequency' ); ?></strong></div>
			<?php foreach ( array( 'experience' => 'award', 'free' => 'gift' ) as $key => $icon ) : ?>
				<div class="faculty-float faculty-<?php echo esc_attr( $key ); ?>">
					<?php echo directory_icon( $icon ); ?>
					<div><strong><?php echo $copy( $key ); ?></strong><small><?php echo $copy( $key . '_note' ); ?></small></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</header>
<section id="teachers-highlights" aria-label="<?php echo esc_attr( Academy\tr( 'Teaching highlights', 'مزايا الدراسة' ) ); ?>">
	<div class="container">
		<?php foreach ( array( 'qualification' => 'award', 'years' => 'clock', 'individual' => 'user', 'trial' => 'gift' ) as $key => $default ) : ?>
			<div><?php echo directory_icon( get_theme_mod( 'faculty_icon_' . $key, $default ) ); ?>
				<div><strong><?php echo $copy( $key ); ?></strong><p><?php echo $copy( $key . '_note' ); ?></p></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
