<?php
namespace TahfeezPath\Theme;
use TahfeezPath\Core as Academy;
defined( 'ABSPATH' ) || exit;
?>
<section id="teachers-plans" class="tp-support" aria-labelledby="class-cost">
	<div class="container">
		<header>
			<p class="section-eyebrow section-eyebrow--light">
				<img width="16" height="16" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>">
				<?php echo esc_html( Academy\tr( 'Monthly plans', 'الخطط الشهرية' ) ); ?>
			</p>
			<h2 class="section-title section-title--light" id="class-cost"><?php echo esc_html( Academy\tr( 'How often would you like to meet?', 'كم مرة تودّ أن تلتقي بمعلّمك؟' ) ); ?></h2>
			<p><?php echo esc_html( Academy\tr( 'Select a schedule to book a free 30-minute lesson. You can confirm your plan with your teacher afterwards. Monthly prices are in USD.', 'اختر جدولًا لحجز درس مجاني مدته ٣٠ دقيقة. يمكنك تأكيد خطتك مع معلّمك بعد الدرس. الأسعار شهرية بالدولار الأمريكي.' ) ); ?></p>
			<img class="plan-art" src="<?php echo esc_url( get_theme_file_uri( 'assets/icons-3d/plan.webp' ) ); ?>" alt="" loading="lazy" width="150" height="150">
		</header>
		<ul class="class-plans">
			<?php foreach ( $args['plans'] as $plan ) :
				$days = $plan['days'];
				$weekly = arabic()
					? ( 1 === $days ? 'يوم واحد أسبوعيًا' : ( 2 === $days ? 'يومان أسبوعيًا' : "$days أيام أسبوعيًا" ) )
					: sprintf( 1 === $days ? '%d day a week' : '%d days a week', $days );
				$lessons = sprintf( Academy\tr( 1 === $plan['classes'] ? '%d lesson' : '%d lessons', '%d حصة' ), $plan['classes'] );
				?>
				<li<?php echo $plan['featured'] ? ' class="plan-pick"' : ''; ?>>
					<a href="<?php echo esc_url( page_destination( 'book-free-trial' ) ); ?>">
						<span class="plan-week">
							<strong><?php echo esc_html( $weekly ); ?></strong>
							<small><?php echo esc_html( $plan['tagline'] ); ?></small>
						</span>
						<span class="plan-lessons">
							<?php echo esc_html( $lessons ); ?>
							<small><?php echo esc_html( sprintf( Academy\tr( '%d min each', '%d دقيقة للحصة' ), $plan['minutes'] ) ); ?></small>
						</span>
						<span class="plan-price">
							<strong><bdi dir="ltr">$<?php echo esc_html( number_format( $plan['price'], fmod( $plan['price'], 1 ) ? 2 : 0 ) ); ?></bdi></strong>
							<small><bdi dir="ltr">$<?php echo esc_html( number_format( $plan['price'] / $plan['classes'], 2 ) ); ?></bdi> <?php echo esc_html( Academy\tr( '/ lesson', 'للحصة' ) ); ?></small>
						</span>
						<span class="screen-reader-text"><?php echo esc_html( Academy\tr( 'Book a free lesson', 'احجز حصة مجانية' ) ); ?></span>
						<?php echo directory_icon( 'arrow' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
