<section id="learn" class="step step-learn" aria-labelledby="learn-heading">
  <div class="container split-around-path">
    <div class="learn-stage" data-reveal>
      <picture>
        <?php if ( ! get_theme_mod( 'tp_media_learn_arch' ) ) : ?>
      <source srcset="<?php echo esc_url( get_theme_file_uri( 'assets/characters/learn-arch-bg.avif' ) ); ?>" type="image/avif" />
      <?php endif; ?>
        <img
          src="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'learn_arch', 'assets/characters/learn-arch-bg.webp' ) ); ?>"
          alt="<?php esc_attr_e( 'Andalusian horseshoe arch courtyard study alcove lit by a warm brass lantern', 'tahfeez-path' ); ?>"
          width="1600"
          height="900"
          loading="lazy"
          class="learn-stage__layer learn-stage__bg"
          data-parallax="8"
        />
      </picture>

      <img
        src="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'learn_teacher', 'assets/characters/learn-teacher.webp' ) ); ?>"
        alt="<?php esc_attr_e( 'Elder Quran teacher seated calmly with a wooden pointer', 'tahfeez-path' ); ?>"
        width="760"
        height="760"
        loading="lazy"
        class="learn-stage__layer learn-stage__teacher"
        data-parallax="16"
      />

      <img
        src="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'learn_student', 'assets/characters/learn-student.webp' ) ); ?>"
        alt="<?php esc_attr_e( 'Student reading an illuminated Quran manuscript on a carved wooden rahl', 'tahfeez-path' ); ?>"
        width="760"
        height="760"
        loading="lazy"
        class="learn-stage__layer learn-stage__student"
        data-parallax="24"
      />
    </div>

    <div class="split-copy" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span data-i18n="learn.eyebrow"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'learn_eyebrow' ) ); ?></span>
      </p>
      <h2 id="learn-heading" class="section-title" data-i18n="learn.title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'learn_heading' ) ); ?>
      </h2>
      <p class="section-lead" data-i18n="learn.sub">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'learn_description' ) ); ?>
      </p>

      <ul class="learn-points">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'learn_benefit_1' ) ); ?></span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'learn_benefit_2' ) ); ?></span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'learn_benefit_3' ) ); ?></span>
        </li>
      </ul>

      <?php
      $tp_button_link = get_theme_mod( 'tp_button_url_learn_' . ( \TahfeezPath\Theme\arabic() ? 'ar' : 'en' ) );
      $tp_about_url   = \TahfeezPath\Theme\page_destination( 'about', 'learn' );
      ?>
      <div class="learn-actions">
        <a href="<?php echo esc_url( $tp_button_link ?: \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--emerald magnetic"<?php if ( ! $tp_button_link ) : ?> data-open-trial<?php endif; ?>>
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'learn_button' ) ); ?>
        </a>
        <a href="<?php echo esc_url( $tp_about_url ); ?>" class="tp-about-link">
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'learn_about_link' ) ); ?>
        </a>
      </div>
    </div>
  </div>
</section>
