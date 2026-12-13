<section id="stories" class="step step-testimonials" aria-labelledby="stories-heading">
  <div class="container">
    <div class="marquee-controls" data-reveal>
      <header class="step-header" style="margin-block-end: 0">
        <p class="section-eyebrow">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
          <span data-i18n="stories.eyebrow"><?php esc_html_e( 'Sample testimonials', 'tahfeez-path' ); ?></span>
        </p>
        <h2 id="stories-heading" class="section-title" data-i18n="stories.title">
          <?php esc_html_e( 'Voices Along the Path', 'tahfeez-path' ); ?>
        </h2>
      </header>

      <button id="marquee-pause-btn" type="button" class="marquee-pause-btn">
        <span id="marquee-pause-label"><?php esc_html_e( 'Pause Stories', 'tahfeez-path' ); ?></span>
      </button>
    </div>
  </div>

  <div class="marquee-viewport" data-paused="false">
    <div class="marquee-track">
      <div class="marquee-group">
        <article class="testimonial-card">
          <p class="testimonial-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'tahfeez-path' ); ?>">★★★★★</p>
          <blockquote class="testimonial-quote">
            <?php esc_html_e( '“My son now traces his Naskh workbook neatly and reads straight from the Mushaf — and the post-class notes keep me informed effortlessly.”', 'tahfeez-path' ); ?>
          </blockquote>
          <footer class="testimonial-author">
            <span class="author-crest" aria-hidden="true"><?php esc_html_e( 'SH', 'tahfeez-path' ); ?></span>
            <div>
              <p class="author-name"><?php esc_html_e( 'Sarah H.', 'tahfeez-path' ); ?></p>
              <p class="author-meta"><?php esc_html_e( 'Parent · London, UK', 'tahfeez-path' ); ?></p>
            </div>
          </footer>
        </article>

        <article class="testimonial-card">
          <p class="testimonial-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'tahfeez-path' ); ?>">★★★★★</p>
          <blockquote class="testimonial-quote">
            <?php esc_html_e( '“Starting 1-to-1 in clear English with camera-off comfort removed every ounce of anxiety. I went from zero letters to Juz Amma.”', 'tahfeez-path' ); ?>
          </blockquote>
          <footer class="testimonial-author">
            <span class="author-crest" aria-hidden="true"><?php esc_html_e( 'DM', 'tahfeez-path' ); ?></span>
            <div>
              <p class="author-name"><?php esc_html_e( 'Daniel M.', 'tahfeez-path' ); ?></p>
              <p class="author-meta"><?php esc_html_e( 'Adult Revert · Toronto, Canada', 'tahfeez-path' ); ?></p>
            </div>
          </footer>
        </article>

        <article class="testimonial-card">
          <p class="testimonial-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'tahfeez-path' ); ?>">★★★★★</p>
          <blockquote class="testimonial-quote">
            <?php esc_html_e( '“Being matched directly with Ustadha Maryam made all the difference. My Hifz revision ring keeps me steady even on busy weeks.”', 'tahfeez-path' ); ?>
          </blockquote>
          <footer class="testimonial-author">
            <span class="author-crest" aria-hidden="true"><?php esc_html_e( 'NA', 'tahfeez-path' ); ?></span>
            <div>
              <p class="author-name"><?php esc_html_e( 'Nadia A.', 'tahfeez-path' ); ?></p>
              <p class="author-meta"><?php esc_html_e( 'Hifz & Tajweed · Melbourne, AU', 'tahfeez-path' ); ?></p>
            </div>
          </footer>
        </article>

        <article class="testimonial-card">
          <p class="testimonial-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'tahfeez-path' ); ?>">★★★★★</p>
          <blockquote class="testimonial-quote">
            <?php esc_html_e( '“The 3-pillar plan fixed years of forgetting old surahs. Every session ends with calm, actionable feedback.”', 'tahfeez-path' ); ?>
          </blockquote>
          <footer class="testimonial-author">
            <span class="author-crest" aria-hidden="true"><?php esc_html_e( 'OT', 'tahfeez-path' ); ?></span>
            <div>
              <p class="author-name"><?php esc_html_e( 'Omar T.', 'tahfeez-path' ); ?></p>
              <p class="author-meta"><?php esc_html_e( 'Ijazah Candidate · Chicago, USA', 'tahfeez-path' ); ?></p>
            </div>
          </footer>
        </article>
      </div>

      <!-- Duplicate track for seamless CSS marquee loop -->
      <div class="marquee-group" aria-hidden="true">
        <article class="testimonial-card">
          <p class="testimonial-stars">★★★★★</p>
          <blockquote class="testimonial-quote">
            <?php esc_html_e( '“My son now traces his Naskh workbook neatly and reads straight from the Mushaf — and the post-class notes keep me informed effortlessly.”', 'tahfeez-path' ); ?>
          </blockquote>
          <footer class="testimonial-author">
            <span class="author-crest"><?php esc_html_e( 'SH', 'tahfeez-path' ); ?></span>
            <div>
              <p class="author-name"><?php esc_html_e( 'Sarah H.', 'tahfeez-path' ); ?></p>
              <p class="author-meta"><?php esc_html_e( 'Parent · London, UK', 'tahfeez-path' ); ?></p>
            </div>
          </footer>
        </article>

        <article class="testimonial-card">
          <p class="testimonial-stars">★★★★★</p>
          <blockquote class="testimonial-quote">
            <?php esc_html_e( '“Starting 1-to-1 in clear English with camera-off comfort removed every ounce of anxiety. I went from zero letters to Juz Amma.”', 'tahfeez-path' ); ?>
          </blockquote>
          <footer class="testimonial-author">
            <span class="author-crest"><?php esc_html_e( 'DM', 'tahfeez-path' ); ?></span>
            <div>
              <p class="author-name"><?php esc_html_e( 'Daniel M.', 'tahfeez-path' ); ?></p>
              <p class="author-meta"><?php esc_html_e( 'Adult Revert · Toronto, Canada', 'tahfeez-path' ); ?></p>
            </div>
          </footer>
        </article>

        <article class="testimonial-card">
          <p class="testimonial-stars">★★★★★</p>
          <blockquote class="testimonial-quote">
            <?php esc_html_e( '“Being matched directly with Ustadha Maryam made all the difference. My Hifz revision ring keeps me steady even on busy weeks.”', 'tahfeez-path' ); ?>
          </blockquote>
          <footer class="testimonial-author">
            <span class="author-crest"><?php esc_html_e( 'NA', 'tahfeez-path' ); ?></span>
            <div>
              <p class="author-name"><?php esc_html_e( 'Nadia A.', 'tahfeez-path' ); ?></p>
              <p class="author-meta"><?php esc_html_e( 'Hifz & Tajweed · Melbourne, AU', 'tahfeez-path' ); ?></p>
            </div>
          </footer>
        </article>

        <article class="testimonial-card">
          <p class="testimonial-stars">★★★★★</p>
          <blockquote class="testimonial-quote">
            <?php esc_html_e( '“The 3-pillar plan fixed years of forgetting old surahs. Every session ends with calm, actionable feedback.”', 'tahfeez-path' ); ?>
          </blockquote>
          <footer class="testimonial-author">
            <span class="author-crest"><?php esc_html_e( 'OT', 'tahfeez-path' ); ?></span>
            <div>
              <p class="author-name"><?php esc_html_e( 'Omar T.', 'tahfeez-path' ); ?></p>
              <p class="author-meta"><?php esc_html_e( 'Ijazah Candidate · Chicago, USA', 'tahfeez-path' ); ?></p>
            </div>
          </footer>
        </article>
      </div>
    </div>
  </div>
</section>
