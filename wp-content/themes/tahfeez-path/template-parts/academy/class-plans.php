<?php
namespace TahfeezPath\Theme;
use TahfeezPath\Core as Academy;
defined( 'ABSPATH' ) || exit;
?>
<section id="teachers-plans" aria-labelledby="class-cost">
	<div class="container">
		<h2 id="class-cost"><?php echo esc_html( Academy\tr( 'How Much Do Classes With an', 'كم تبلغ تكلفة الدروس مع' ) ); ?>
			<em><?php echo esc_html( Academy\tr( 'Arabic Quran Teacher Online', 'معلم للقرآن واللغة العربية عبر الإنترنت' ) ); ?></em>
			<?php echo esc_html( Academy\tr( 'Cost?', '؟' ) ); ?></h2>
		<p><?php printf( Academy\tr( 'Monthly plans cost %1$s, depending on how many %2$s-minute classes you take each week.', 'تتراوح الأسعار الشهرية بين %1$s حسب عدد الحصص الأسبوعية. مدة الحصة %2$s دقيقة.' ), '<mark dir="ltr">' . esc_html( $args['prices'] ) . '</mark>', esc_html( $args['minutes'] ) ); ?></p>
		<div class="class-plans">
			<?php foreach ( $args['plans'] as $plan ) :
				$title = sprintf( Academy\tr( 1 === $plan['classes'] ? '%d Class' : '%d Classes', '%d حصة' ), $plan['classes'] );
				$days = sprintf( Academy\tr( 1 === $plan['days'] ? '%d day per week' : '%d days per week', '%d أيام في الأسبوع' ), $plan['days'] );
				$button = Academy\tr( 'Choose This Plan', 'اختر هذه الخطة' );
				?>
				<article class="class-plan<?php echo $plan['featured'] ? ' is-featured' : ''; ?>">
					<h3><?php echo esc_html( $title ); ?></h3>
					<em><?php echo esc_html( $plan['tagline'] ); ?></em>
					<small><?php echo esc_html( Academy\tr( 'Price per month', 'السعر الشهري' ) ); ?></small>
					<strong dir="ltr"><?php echo esc_html( number_format( $plan['price'], 2 ) ); ?> <sup>USD</sup></strong>
					<ul>
						<li><?php echo directory_icon( 'check' ) . esc_html( $days ); ?></li>
						<li><?php echo directory_icon( 'check' ); ?><mark><?php echo (int) $plan['minutes']; ?></mark> <?php echo esc_html( Academy\tr( 'minutes per class', 'دقيقة للحصة' ) ); ?></li>
						<li><?php echo directory_icon( 'check' ); ?><bdi dir="ltr">$<?php echo esc_html( number_format( $plan['price'] / $plan['classes'], 1 ) ); ?></bdi> <?php echo esc_html( Academy\tr( '/ class', 'للحصة' ) ); ?></li>
					</ul>
					<a href="<?php echo esc_url( page_destination( 'book-free-trial' ) ); ?>" aria-label="<?php echo esc_attr( $button . ' · ' . $title ); ?>"><?php echo esc_html( $button ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
