<section id="onboarding" class="step step-onboarding" aria-labelledby="onboarding-heading">
  <div class="container">
    <header class="step-header step-header--centered" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'onboarding_eyebrow' ) ); ?></span>
      </p>
      <h2 id="onboarding-heading" class="section-title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'onboarding_heading' ) ); ?>
      </h2>
      <p class="section-lead">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'onboarding_description' ) ); ?>
      </p>
    </header>

    <ol class="tp-home-grid tp-home-grid--three tp-home-steps">
      <?php
      $tp_step_nums = \TahfeezPath\Theme\arabic()
        ? array( 1 => '٠١', 2 => '٠٢', 3 => '٠٣' )
        : array( 1 => '01', 2 => '02', 3 => '03' );
      for ( $tp_step = 1; $tp_step <= 3; $tp_step++ ) :
        ?>
        <li class="tp-home-step" data-reveal>
          <span class="tp-home-step__num tnum" aria-hidden="true"><?php echo esc_html( $tp_step_nums[ $tp_step ] ); ?></span>
          <h3 class="tp-home-step__title"><?php echo esc_html( \TahfeezPath\Theme\copy_text( "onboarding_step_{$tp_step}_title" ) ); ?></h3>
          <p class="tp-home-step__summary"><?php echo esc_html( \TahfeezPath\Theme\copy_text( "onboarding_step_{$tp_step}_summary" ) ); ?></p>
        </li>
      <?php endfor; ?>
    </ol>

    <ul class="tp-home-benefits" data-reveal>
      <?php for ( $tp_benefit = 1; $tp_benefit <= 3; $tp_benefit++ ) : ?>
        <li class="tp-home-benefit">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( "onboarding_benefit_{$tp_benefit}" ) ); ?></span>
        </li>
      <?php endfor; ?>
    </ul>

    <div class="tp-home-section-cta" data-reveal>
      <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--gold magnetic" data-open-trial>
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'onboarding_button' ) ); ?>
      </a>
    </div>
  </div>
</section>
