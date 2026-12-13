<!-- Free Session Booking Modal (Native <dialog>) -->
<dialog data-lenis-prevent id="trial-dialog" class="tp-dialog" closedby="any" aria-labelledby="trial-dialog-title">
  <div class="dialog-panel">
    <div class="dialog-head">
      <div>
        <p class="section-eyebrow"><?php esc_html_e( 'Card-Free 30-Min Placement', 'tahfeez-path' ); ?></p>
        <h2 id="trial-dialog-title" class="section-title" style="font-size: var(--text-xl)">
          <?php esc_html_e( 'Begin Your Path', 'tahfeez-path' ); ?>
        </h2>
      </div>
      <form method="dialog">
        <button type="submit" class="dialog-close" aria-label="<?php esc_attr_e( 'Close booking modal', 'tahfeez-path' ); ?>" autofocus>&times;</button>
      </form>
    </div>

		<?php if ( has_action( 'tp_render_trial_form' ) ) : ?>
			<?php do_action( 'tp_render_trial_form', 'modal' ); ?>
		<?php else : ?>
			<div class="trial-form">
				<p><?php esc_html_e( 'Contact admissions on WhatsApp to arrange your placement session.', 'tahfeez-path' ); ?></p>
<div class="field">
  <label for="trial-track"><?php esc_html_e( 'Starting Point', 'tahfeez-path' ); ?></label>
  <select id="trial-track" name="track">
    <option value="Beginner"><?php esc_html_e( 'Beginner (Arabic Reading & Qaida)', 'tahfeez-path' ); ?></option>
    <option value="Tajweed"><?php esc_html_e( 'Tajweed & Fluent Recitation', 'tahfeez-path' ); ?></option>
    <option value="Juz Amma"><?php esc_html_e( 'Juz Amma & Short Surahs', 'tahfeez-path' ); ?></option>
    <option value="Full Hifz"><?php esc_html_e( 'Full Hifz & Muraja\'ah Plan', 'tahfeez-path' ); ?></option>
  </select>
</div>

<div class="field">
  <label for="trial-teacher"><?php esc_html_e( 'Teacher Preference', 'tahfeez-path' ); ?></label>
  <select id="trial-teacher" name="teacher">
    <option value="any"><?php esc_html_e( 'No Preference', 'tahfeez-path' ); ?></option>
    <option value="female"><?php esc_html_e( 'Female Instructor Only', 'tahfeez-path' ); ?></option>
    <option value="male"><?php esc_html_e( 'Male Instructor Only', 'tahfeez-path' ); ?></option>
  </select>
</div>
				<a id="tp-trial-contact" class="btn btn--gold" href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WhatsApp Admissions', 'tahfeez-path' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</dialog>
