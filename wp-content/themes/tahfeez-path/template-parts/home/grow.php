<section id="grow" class="step step-grow" aria-labelledby="grow-heading">
  <div class="container">
    <header class="step-header step-header--centered" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span data-i18n="grow.eyebrow"><?php esc_html_e( '03 · Grow', 'tahfeez-path' ); ?></span>
      </p>
      <h2 id="grow-heading" class="section-title" data-i18n="grow.title">
        <?php esc_html_e( 'Your Daily Sanctuary Companion', 'tahfeez-path' ); ?>
      </h2>
      <p class="section-lead" data-i18n="grow.sub">
        <?php esc_html_e( 'A calm portal keeping your verses, revision streaks, live halaqahs, and instant Tajweed guidance in harmony.', 'tahfeez-path' ); ?>
      </p>
    </header>

    <p class="tp-preview"><?php esc_html_e( 'Guided preview', 'tahfeez-path' ); ?></p>
    <div class="widgets-grid">
      <!-- Widget 1: Today's Ayah -->
      <article class="widget-card widget-card--dark" data-reveal>
        <div class="widget-card__head">
          <span class="widget-card__kicker"><?php esc_html_e( 'Today\'s Ayah', 'tahfeez-path' ); ?></span>
          <span id="ayah-ref-text" class="author-meta" style="color: var(--gold-300)"><?php esc_html_e( 'Surah Al-Muzzammil · 73:4', 'tahfeez-path' ); ?></span>
        </div>
        <blockquote id="ayah-arabic-text" lang="ar" dir="rtl" class="ayah-arabic-box">
          وَرَتِّلِ الْقُرْآنَ تَرْتِيلًا
        </blockquote>
        <p id="ayah-trans-text" class="ayah-translation" lang="en" <?php echo \TahfeezPath\Theme\arabic() ? 'hidden' : ''; ?>>
          “And recite the Qur’an with measured recitation.”
        </p>
        <button id="ayah-next-btn" type="button" class="widget-btn">
          <?php esc_html_e( 'Next Reflection', 'tahfeez-path' ); ?>
        </button>
      </article>

      <!-- Widget 2: Revision Streak (Animated Ring) -->
      <article class="widget-card" data-reveal>
        <div class="widget-card__head">
          <span class="widget-card__kicker"><?php esc_html_e( 'Revision Streak', 'tahfeez-path' ); ?></span>
          <span class="author-meta"><?php esc_html_e( 'Muraja\'ah', 'tahfeez-path' ); ?></span>
        </div>
        <div class="streak-ring-wrap">
          <svg class="streak-ring-svg" viewBox="0 0 120 120" aria-hidden="true">
            <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(31,53,43,0.12)" stroke-width="9" />
            <circle
              id="streak-ring-progress"
              cx="60"
              cy="60"
              r="50"
              fill="none"
              stroke="#C9A24A"
              stroke-width="9"
              stroke-linecap="round"
            />
          </svg>
          <div class="streak-ring-center">
            <span class="streak-ring-val tnum"><?php esc_html_e( '21d', 'tahfeez-path' ); ?></span>
            <span class="streak-ring-sub"><?php esc_html_e( '94% Solid', 'tahfeez-path' ); ?></span>
          </div>
        </div>
        <div class="streak-days" aria-label="<?php esc_attr_e( 'Weekly consistency', 'tahfeez-path' ); ?>">
          <span class="streak-dot is-done"><?php esc_html_e( 'S', 'tahfeez-path' ); ?></span>
          <span class="streak-dot is-done"><?php esc_html_e( 'M', 'tahfeez-path' ); ?></span>
          <span class="streak-dot is-done"><?php esc_html_e( 'T', 'tahfeez-path' ); ?></span>
          <span class="streak-dot is-done"><?php esc_html_e( 'W', 'tahfeez-path' ); ?></span>
          <span class="streak-dot is-done"><?php esc_html_e( 'T', 'tahfeez-path' ); ?></span>
          <span class="streak-dot is-done"><?php esc_html_e( 'F', 'tahfeez-path' ); ?></span>
          <span class="streak-dot"><?php esc_html_e( 'S', 'tahfeez-path' ); ?></span>
        </div>
      </article>

      <!-- Widget 3: Live Halaqah (Countdown) -->
      <article class="widget-card" data-reveal>
        <div class="widget-card__head">
          <span class="widget-card__kicker"><?php esc_html_e( 'Live Halaqah', 'tahfeez-path' ); ?></span>
          <span class="author-meta"><?php esc_html_e( 'Zoom · 1-to-1', 'tahfeez-path' ); ?></span>
        </div>
        <div>
          <h3 class="quick-card__title" style="margin-block-end: 0.35rem"><?php esc_html_e( 'Surah Al-Mulk · Ayat 1–10', 'tahfeez-path' ); ?></h3>
          <p class="quick-card__meta"><?php esc_html_e( 'With Ustadha Maryam Al-Masri · Local Time', 'tahfeez-path' ); ?></p>
        </div>
        <div class="countdown-grid" aria-live="off">
          <div class="countdown-cell">
            <span id="cd-hours" class="countdown-num">02</span>
            <span class="countdown-lbl"><?php esc_html_e( 'Hrs', 'tahfeez-path' ); ?></span>
          </div>
          <div class="countdown-cell">
            <span id="cd-mins" class="countdown-num">44</span>
            <span class="countdown-lbl"><?php esc_html_e( 'Min', 'tahfeez-path' ); ?></span>
          </div>
          <div class="countdown-cell">
            <span id="cd-secs" class="countdown-num">18</span>
            <span class="countdown-lbl"><?php esc_html_e( 'Sec', 'tahfeez-path' ); ?></span>
          </div>
        </div>
        <a href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" class="btn btn--emerald btn--sm" data-open-trial>
          <?php esc_html_e( 'Book Your Slot', 'tahfeez-path' ); ?>
        </a>
      </article>

      <!-- Widget 4: Ask AI Tutor (Typing Chat Bubbles) -->
      <article class="widget-card" data-reveal>
        <div class="widget-card__head">
          <span class="widget-card__kicker"><?php esc_html_e( 'Ask AI Tutor', 'tahfeez-path' ); ?></span>
          <span class="author-meta"><?php esc_html_e( 'Tajweed Helper', 'tahfeez-path' ); ?></span>
        </div>
        <div id="ai-chat-feed" class="chat-feed" aria-live="polite">
          <p class="chat-bubble chat-bubble--user"><?php esc_html_e( 'How long do I hold Madd Muttasil?', 'tahfeez-path' ); ?></p>
          <p class="chat-bubble chat-bubble--ai">
            <?php esc_html_e( 'Hold Connected Madd for 4 to 5 vowel counts when a Hamza follows Madd in the same word.', 'tahfeez-path' ); ?>
          </p>
        </div>
        <div class="chat-prompts">
          <button type="button" class="chat-prompt-btn" data-prompt="madd"><?php esc_html_e( 'Madd rule', 'tahfeez-path' ); ?></button>
          <button type="button" class="chat-prompt-btn" data-prompt="ikhfa"><?php esc_html_e( 'Ikhfa before ق', 'tahfeez-path' ); ?></button>
          <button type="button" class="chat-prompt-btn" data-prompt="streak"><?php esc_html_e( 'Hifz split', 'tahfeez-path' ); ?></button>
        </div>
      </article>
    </div>
  </div>
</section>
