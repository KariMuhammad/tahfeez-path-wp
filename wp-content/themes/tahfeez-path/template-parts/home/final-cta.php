<section class="final-cta" aria-labelledby="final-cta-heading">
  <picture>
    <?php if ( ! get_theme_mod( 'tp_media_final_door' ) ) : ?>
      <source srcset="<?php echo esc_url( get_theme_file_uri( 'assets/video/final-door.avif' ) ); ?>" type="image/avif" />
      <?php endif; ?>
    <img
      src="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'final_door', 'assets/video/final-door.webp' ) ); ?>"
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
        <span data-i18n="final.eyebrow"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'final-cta_eyebrow' ) ); ?></span>
      </p>
      <h2 id="final-cta-heading" class="final-cta__title" data-i18n="final.title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'final-cta_heading' ) ); ?>
      </h2>
      <p class="section-lead section-lead--light" data-i18n="final.sub">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'final-cta_description' ) ); ?>
      </p>
      <div class="hero__cta" style="justify-content: center">
        <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--gold btn--lg magnetic" data-open-trial data-i18n="cta.begin">
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'final-cta_button' ) ); ?>
        </a>
        <a
          href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>"
          target="_blank"
          rel="noopener noreferrer"
          class="btn btn--ghost btn--lg"
        >
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'final-cta_whatsapp' ) ); ?>
        </a>
      </div>
    </div>
  </div>
</section>
