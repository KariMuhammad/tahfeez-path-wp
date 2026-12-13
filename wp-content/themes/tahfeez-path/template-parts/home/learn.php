<section id="learn" class="step step-learn" aria-labelledby="learn-heading">
  <div class="container split-around-path">
    <div class="learn-stage" data-reveal>
      <picture>
        <source srcset="<?php echo esc_url( get_theme_file_uri( 'assets/characters/learn-arch-bg.avif' ) ); ?>" type="image/avif" />
        <img
          src="<?php echo esc_url( get_theme_file_uri( 'assets/characters/learn-arch-bg.webp' ) ); ?>"
          alt="<?php esc_attr_e( 'Andalusian horseshoe arch courtyard study alcove lit by a warm brass lantern', 'tahfeez-path' ); ?>"
          width="1600"
          height="900"
          loading="lazy"
          class="learn-stage__layer learn-stage__bg"
          data-parallax="8"
        />
      </picture>

      <img
        src="<?php echo esc_url( get_theme_file_uri( 'assets/characters/learn-teacher.webp' ) ); ?>"
        alt="<?php esc_attr_e( 'Elder Quran teacher seated calmly with a wooden pointer', 'tahfeez-path' ); ?>"
        width="760"
        height="760"
        loading="lazy"
        class="learn-stage__layer learn-stage__teacher"
        data-parallax="16"
      />

      <img
        src="<?php echo esc_url( get_theme_file_uri( 'assets/characters/learn-student.webp' ) ); ?>"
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
        <span data-i18n="learn.eyebrow"><?php esc_html_e( '01 · Learn', 'tahfeez-path' ); ?></span>
      </p>
      <h2 id="learn-heading" class="section-title" data-i18n="learn.title">
        <?php esc_html_e( 'Rooted in Clarity, Guided Face-to-Face', 'tahfeez-path' ); ?>
      </h2>
      <p class="section-lead" data-i18n="learn.sub">
        <?php esc_html_e( 'Every sound, vowel mark, and pen stroke is taught live in plain English by Al-Azhar and Ijazah-certified teachers — never rushed, never crowded.', 'tahfeez-path' ); ?>
      </p>

      <ul class="learn-points">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <span><?php esc_html_e( 'Dedicated male & female scholars matched to adults, sisters, and children (5–15).', 'tahfeez-path' ); ?></span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <span><?php esc_html_e( 'Arabic reading & Naskh handwriting workbooks paired with a verified Uthmani Mushaf.', 'tahfeez-path' ); ?></span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <span><?php esc_html_e( 'Camera-off comfort respected with structured written progress notes after every lesson.', 'tahfeez-path' ); ?></span>
        </li>
      </ul>

      <a href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" class="btn btn--emerald magnetic" data-open-trial>
        <?php esc_html_e( 'Explore Learn Track', 'tahfeez-path' ); ?>
      </a>
    </div>
  </div>
</section>
