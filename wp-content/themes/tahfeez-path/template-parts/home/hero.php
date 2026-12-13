<section class="hero" aria-label="<?php esc_attr_e( 'Introduction', 'tahfeez-path' ); ?>">
  <div class="hero__media" aria-hidden="true">
    <video
      class="hero__video"
      muted
      playsinline
      preload="none"
      width="1920"
      height="1080"
      poster="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-poster.webp' ) ); ?>"
    >
      <source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-mobile.webm' ) ); ?>" media="(max-width: 767px) and (prefers-reduced-motion: no-preference)" type="video/webm" />
      <source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-mobile.mp4' ) ); ?>" media="(max-width: 767px) and (prefers-reduced-motion: no-preference)" type="video/mp4" />
      <source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero.webm' ) ); ?>" type="video/webm" />
      <source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero.mp4' ) ); ?>" type="video/mp4" />
    </video>

    <picture class="hero__poster">
      <source media="(max-width:767px)" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-poster-mobile.webp' ) ); ?>">
      <source srcset="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-poster.avif' ) ); ?>" type="image/avif" />
      <img
        src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-poster.webp' ) ); ?>"
        alt=""
        width="1920"
        height="1080"
        fetchpriority="high"
        class="hero__poster"
      />
    </picture>

    <div class="hero__scrim"></div>
    <canvas id="dust" class="hero__dust"></canvas>
    <div class="hero__glow"></div>
    <div class="hero__flood"></div>
  </div>

  <div class="container">
    <div class="hero__content">
      <p class="hero__eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" class="hero__star" />
        <span data-i18n="hero.eyebrow"><?php esc_html_e( 'Learn · Memorize · Grow', 'tahfeez-path' ); ?></span>
      </p>

      <h1 class="hero__title" data-i18n="hero.title">
        <?php esc_html_e( 'Walk the Path of the Qur\'an — one verse at a time.', 'tahfeez-path' ); ?>
      </h1>

      <p class="hero__sub" data-i18n="hero.sub">
        <?php esc_html_e( 'Live 1-to-1 Hifz, Tajweed & Arabic literacy with vetted male and female scholars — guided gently at your pace across every time zone.', 'tahfeez-path' ); ?>
      </p>

      <div class="hero__chips-wrap">
        <span class="hero__chips-label" data-i18n="hero.chipsLabel"><?php esc_html_e( 'Find your starting point', 'tahfeez-path' ); ?></span>
        <div class="hero__chips" role="group" aria-label="<?php esc_attr_e( 'Choose your starting level', 'tahfeez-path' ); ?>">
          <button type="button" class="chip" data-track="Beginner" aria-pressed="true" data-i18n="chip.beginner"><?php esc_html_e( 'Beginner', 'tahfeez-path' ); ?></button>
          <button type="button" class="chip" data-track="Tajweed" aria-pressed="false" data-i18n="chip.tajweed"><?php esc_html_e( 'Tajweed', 'tahfeez-path' ); ?></button>
          <button type="button" class="chip" data-track="Juz Amma" aria-pressed="false" data-i18n="chip.juzamma"><?php esc_html_e( 'Juz Amma', 'tahfeez-path' ); ?></button>
          <button type="button" class="chip" data-track="Full Hifz" aria-pressed="false" data-i18n="chip.fullhifz"><?php esc_html_e( 'Full Hifz', 'tahfeez-path' ); ?></button>
        </div>
      </div>

      <div class="hero__cta">
        <a href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" class="btn btn--gold btn--lg magnetic" data-open-trial data-i18n="cta.begin">
          <?php esc_html_e( 'Begin Your Path', 'tahfeez-path' ); ?>
        </a>
        <a href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" class="btn btn--ghost btn--lg" data-open-trial data-i18n="cta.session">
          <?php esc_html_e( 'Book a Free Session', 'tahfeez-path' ); ?>
        </a>
      </div>
    </div>
  </div>

  <div class="hero__scroll-hint" aria-hidden="true">
    <span><?php esc_html_e( 'Scroll to enter', 'tahfeez-path' ); ?></span>
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
      <path d="M12 5v14M6 13l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
  </div>
</section>
