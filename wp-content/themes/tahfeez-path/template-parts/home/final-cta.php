<section class="final-cta" aria-labelledby="final-cta-heading">
  <picture>
    <source srcset="<?php echo esc_url( get_theme_file_uri( 'assets/video/final-door.avif' ) ); ?>" type="image/avif" />
    <img
      src="<?php echo esc_url( get_theme_file_uri( 'assets/video/final-door.webp' ) ); ?>"
      alt=""
      width="1200"
      height="900"
      loading="lazy"
      class="final-cta__bg"
    />
  </picture>
  <div class="final-cta__flood" aria-hidden="true"></div>

  <div class="container">
    <div class="final-cta__content" data-reveal>
      <p class="section-eyebrow section-eyebrow--light">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span data-i18n="final.eyebrow"><?php esc_html_e( 'Step Through the Door', 'tahfeez-path' ); ?></span>
      </p>
      <h2 id="final-cta-heading" class="final-cta__title" data-i18n="final.title">
        <?php esc_html_e( 'Your First Verse Awaits in Quiet Light.', 'tahfeez-path' ); ?>
      </h2>
      <p class="section-lead section-lead--light" data-i18n="final.sub">
        <?php esc_html_e( 'Book a card-free 30-minute placement session with a male or female scholar matched to your time zone.', 'tahfeez-path' ); ?>
      </p>
      <div class="hero__cta" style="justify-content: center">
        <a href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" class="btn btn--gold btn--lg magnetic" data-open-trial data-i18n="cta.begin">
          <?php esc_html_e( 'Begin Your Path', 'tahfeez-path' ); ?>
        </a>
        <a
          href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>"
          target="_blank"
          rel="noopener noreferrer"
          class="btn btn--ghost btn--lg"
        >
          <?php esc_html_e( 'WhatsApp Admissions', 'tahfeez-path' ); ?>
        </a>
      </div>
    </div>
  </div>
</section>
