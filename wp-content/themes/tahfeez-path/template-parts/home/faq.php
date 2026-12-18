<?php
$tp_records = function_exists( 'TahfeezPath\\Core\\records' ) ? \TahfeezPath\Core\records( 'tp_faq' ) : array();
$tp_faqs    = $tp_records ? array_slice( $tp_records, 0, 6 ) : array();
?>
<section id="faq" class="step step-faq" aria-labelledby="faq-heading">
  <div class="container">
    <header class="step-header step-header--centered" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'faq_eyebrow' ) ); ?></span>
      </p>
      <h2 id="faq-heading" class="section-title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'faq_heading' ) ); ?>
      </h2>
      <p class="section-lead">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'faq_description' ) ); ?>
      </p>
    </header>

    <?php if ( $tp_faqs && function_exists( 'TahfeezPath\\Core\\translated' ) ) : ?>
      <div class="tp-home-faqs" data-reveal>
        <?php foreach ( $tp_faqs as $tp_faq ) : ?>
          <details class="tp-home-faq">
            <summary class="tp-home-faq__summary">
              <span><?php echo esc_html( \TahfeezPath\Core\translated( $tp_faq, 'title' ) ); ?></span>
              <svg class="tp-home-faq__chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </summary>
            <div class="tp-home-faq__body">
              <?php echo wp_kses_post( wpautop( \TahfeezPath\Core\translated( $tp_faq, 'body' ) ) ); ?>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="tp-home-empty" data-reveal>
        <p><?php echo esc_html( \TahfeezPath\Theme\text( 'Ask admissions about starting levels, male or female teachers, and scheduling.', 'تواصل مع القبول للاستفسار عن البداية واختيار المعلم والمواعيد.' ) ); ?></p>
      </div>
    <?php endif; ?>

    <div class="tp-home-section-cta" data-reveal>
      <a href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'faq', 'quick-access' ) ); ?>" class="btn btn--emerald magnetic">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'faq_button' ) ); ?>
      </a>
    </div>
  </div>
</section>
