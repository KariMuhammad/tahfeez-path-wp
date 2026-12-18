<section class="hero" aria-label="<?php esc_attr_e( 'Introduction', 'tahfeez-path' ); ?>">
  <div class="hero__media" aria-hidden="true">
    <video
      class="hero__video"
      muted
      playsinline
      preload="none"
      width="1920"
      height="1080"
      poster="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'hero_poster', 'assets/video/hero-poster.webp' ) ); ?>"
    >
      <?php if ( get_theme_mod( 'tp_media_hero_video' ) ) : ?>
      <source src="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'hero_video', 'assets/video/hero.mp4' ) ); ?>">
    <?php else : ?>
    <source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-mobile.webm' ) ); ?>" media="(max-width: 767px) and (prefers-reduced-motion: no-preference)" type="video/webm" />
      <source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-mobile.mp4' ) ); ?>" media="(max-width: 767px) and (prefers-reduced-motion: no-preference)" type="video/mp4" />
      <source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero.webm' ) ); ?>" type="video/webm" />
      <source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero.mp4' ) ); ?>" type="video/mp4" />
      <?php endif; ?>
  </video>

    <picture class="hero__poster">
      <source media="(max-width:767px)" srcset="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'mobile_poster', 'assets/video/hero-poster-mobile.webp' ) ); ?>">
      <?php if ( ! get_theme_mod( 'tp_media_hero_poster' ) ) : ?>
      <source srcset="<?php echo esc_url( get_theme_file_uri( 'assets/video/hero-poster.avif' ) ); ?>" type="image/avif" />
      <?php endif; ?>
      <img
        src="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'hero_poster', 'assets/video/hero-poster.webp' ) ); ?>"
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
      <div class="hero__main">
        <p class="hero__eyebrow">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" class="hero__star" />
          <span data-i18n="hero.eyebrow"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_eyebrow' ) ); ?></span>
        </p>

        <h1 class="hero__title" data-i18n="hero.title">
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_heading' ) ); ?>
        </h1>

        <p class="hero__sub" data-i18n="hero.sub">
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_description' ) ); ?>
        </p>

        <div class="hero__chips-wrap">
          <span class="hero__chips-label" data-i18n="hero.chipsLabel"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_prompt' ) ); ?></span>
          <div class="hero__chips" role="group" aria-label="<?php esc_attr_e( 'Choose your starting level', 'tahfeez-path' ); ?>">
            <button type="button" class="chip" data-track="Beginner" aria-pressed="true" data-i18n="chip.beginner"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_beginner' ) ); ?></button>
            <button type="button" class="chip" data-track="Tajweed" aria-pressed="false" data-i18n="chip.tajweed"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_tajweed' ) ); ?></button>
            <button type="button" class="chip" data-track="Juz Amma" aria-pressed="false" data-i18n="chip.juzamma"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_juz' ) ); ?></button>
            <button type="button" class="chip" data-track="Full Hifz" aria-pressed="false" data-i18n="chip.fullhifz"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_hifz' ) ); ?></button>
          </div>
        </div>

        <div class="hero__cta">
          <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--gold btn--lg magnetic" data-open-trial data-i18n="cta.begin">
            <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_primary_button' ) ); ?>
          </a>
        <?php $tp_button_link = get_theme_mod( 'tp_button_url_hero_' . ( \TahfeezPath\Theme\arabic() ? 'ar' : 'en' ) ); ?>
          <a href="<?php echo esc_url( $tp_button_link ?: \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--ghost btn--lg"<?php if ( ! $tp_button_link ) : ?> data-open-trial<?php endif; ?> data-i18n="cta.session">
            <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_secondary_button' ) ); ?>
          </a>
        </div>
      </div>

      <aside class="hero__panel" aria-labelledby="hero-panel-heading">
        <p class="hero-panel__eyebrow">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="14" height="14" />
          <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_panel_eyebrow' ) ); ?></span>
        </p>
        <h2 id="hero-panel-heading" class="hero-panel__title">
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_panel_heading' ) ); ?>
        </h2>
        <ul class="hero-panel__points">
          <li><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_panel_point_1' ) ); ?></li>
          <li><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_panel_point_2' ) ); ?></li>
        </ul>
        <div class="hero-panel__selection">
          <span class="hero-panel__selection-label"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_panel_selection_label' ) ); ?></span>
          <strong id="hero-selected-track" class="hero-panel__selection-value"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_beginner' ) ); ?></strong>
        </div>
        <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--gold hero-panel__btn" data-open-trial>
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_panel_button' ) ); ?>
        </a>
        <p class="hero-panel__note"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_panel_note' ) ); ?></p>
      </aside>
    </div>
  </div>

  <div class="hero__scroll-hint" aria-hidden="true">
    <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'hero_hint' ) ); ?></span>
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
      <path d="M12 5v14M6 13l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
  </div>
</section>
