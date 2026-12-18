<?php
$tp_is_ar = \TahfeezPath\Theme\arabic();
$tp_prices = function_exists( 'TahfeezPath\\Core\\setting' )
  ? \TahfeezPath\Core\setting( $tp_is_ar ? 'prices_ar' : 'prices' )
  : \TahfeezPath\Theme\text( 'Contact us for a personal quote', 'تواصل معنا لمعرفة التكلفة' );
$tp_guarantee = function_exists( 'TahfeezPath\\Core\\setting' )
  ? \TahfeezPath\Core\setting( $tp_is_ar ? 'guarantee_ar' : 'guarantee' )
  : \TahfeezPath\Theme\text(
    'Reschedule free with at least 24 hours’ notice. If you’re not satisfied in your first week, request a 100% refund.',
    'يمكنك تغيير الموعد مجانًا بإشعار مسبق لا يقل عن ٢٤ ساعة. إذا لم تكن راضيًا خلال الأسبوع الأول، يمكنك طلب استرداد ١٠٠٪ من المبلغ.'
  );
$tp_durations = $tp_is_ar
  ? array( '٣٠ دقيقة', '٤٥ دقيقة', '٦٠ دقيقة' )
  : array( '30 min', '45 min', '60 min' );
?>
<section id="pricing" class="step step-pricing" aria-labelledby="pricing-heading">
  <div class="container">
    <header class="step-header step-header--centered" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'pricing_eyebrow' ) ); ?></span>
      </p>
      <h2 id="pricing-heading" class="section-title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'pricing_heading' ) ); ?>
      </h2>
      <p class="section-lead">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'pricing_description' ) ); ?>
      </p>
    </header>

    <div class="tp-home-pricing-grid">
      <article class="tp-home-plan" data-reveal>
        <p class="tp-home-card__eyebrow"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'pricing_plan_eyebrow' ) ); ?></p>
        <h3 class="tp-home-plan__price"><?php echo esc_html( $tp_prices ); ?></h3>
        <ul class="tp-home-durations" aria-label="<?php echo esc_attr( \TahfeezPath\Theme\text( 'Available lesson lengths', 'مدد الحصص المتاحة' ) ); ?>">
          <?php foreach ( $tp_durations as $tp_duration ) : ?>
            <li class="tp-home-duration tnum"><?php echo esc_html( $tp_duration ); ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="tp-home-plan__note"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'pricing_plan_note' ) ); ?></p>
        <div class="tp-home-card__actions">
          <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--emerald magnetic" data-open-trial>
            <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_nav_button' ) ); ?>
          </a>
          <a href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'pricing', 'quick-access' ) ); ?>" class="tp-home-link">
            <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'pricing_plan_link' ) ); ?>
          </a>
        </div>
      </article>

      <aside class="tp-home-guarantee" data-reveal>
        <p class="section-eyebrow section-eyebrow--light">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
          <span><?php echo esc_html( \TahfeezPath\Theme\text( 'Promise & Policy', 'عهد الضمان والمرونة' ) ); ?></span>
        </p>
        <h3 class="tp-home-guarantee__title"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'pricing_guarantee_heading' ) ); ?></h3>
        <p class="tp-home-guarantee__copy"><?php echo esc_html( $tp_guarantee ); ?></p>
        <div class="tp-home-card__actions">
          <a href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'refund-reschedule', 'pricing' ) ); ?>" class="tp-home-link tp-home-link--light">
            <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'pricing_guarantee_link' ) ); ?>
          </a>
        </div>
      </aside>
    </div>
  </div>
</section>
