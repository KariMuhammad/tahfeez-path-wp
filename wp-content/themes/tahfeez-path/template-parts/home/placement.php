<section id="placement" class="step step-placement tp-home-band--dark" data-nav-surface="dark" aria-labelledby="placement-heading">
  <img
    src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' ) ); ?>"
    alt=""
    width="420"
    height="532"
    loading="lazy"
    class="tp-home-placement__ornament"
  />
  <div class="container tp-home-placement__grid">
    <div class="tp-home-placement__copy" data-reveal>
      <p class="section-eyebrow section-eyebrow--light">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'placement_eyebrow' ) ); ?></span>
      </p>
      <h2 id="placement-heading" class="section-title section-title--light">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'placement_heading' ) ); ?>
      </h2>
      <p class="section-lead section-lead--light">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'placement_description' ) ); ?>
      </p>
    </div>

    <div class="tp-home-placement__card" data-reveal>
      <ul class="tp-home-placement__list">
        <?php for ( $tp_detail = 1; $tp_detail <= 3; $tp_detail++ ) : ?>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( "placement_detail_{$tp_detail}" ) ); ?></span>
          </li>
        <?php endfor; ?>
      </ul>
      <div class="tp-home-placement__actions">
        <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--gold magnetic" data-open-trial>
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'placement_button' ) ); ?>
        </a>
        <a
          href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>"
          target="_blank"
          rel="noopener noreferrer"
          class="btn btn--ghost"
        >
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'placement_whatsapp' ) ); ?>
        </a>
      </div>
    </div>
  </div>
</section>
