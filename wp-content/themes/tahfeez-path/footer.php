<?php
$tp_footer = \TahfeezPath\Theme\footer_buckets();
$tp_email  = apply_filters( 'tp_contact_email', 'tahfeezpath@gmail.com' );
$tp_phone  = apply_filters( 'tp_contact_phone', '+20 10 20917670' );
?>
<footer id="site-footer" class="site-footer">
  <div class="container">
    <div class="footer-divider" aria-hidden="true">
      <span class="footer-path-line"></span>
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="40" height="40" class="footer-star" />
      <span class="footer-path-line footer-path-line--end"></span>
    </div>

    <div class="footer-main">
      <div class="footer-brand-col">
        <a href="<?php echo esc_url( \TahfeezPath\Theme\homepage() ? '#top' : \TahfeezPath\Theme\home_link() ); ?>" class="brand footer-brand">
          <?php if ( has_custom_logo() ) : ?>
            <?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'thumbnail', false, array( 'class' => 'brand__emblem' ) ); ?>
          <?php else : ?>
            <svg class="brand__emblem" viewBox="0 0 80 84" fill="none" aria-hidden="true">
              <path d="M40 6C25.5 17.5 16 29.5 16 46.5V60h48V46.5C64 29.5 54.5 17.5 40 6Z" fill="#0C1F18" stroke="#C9A24A" stroke-width="2.4" stroke-linejoin="round" />
              <g transform="translate(40 22)">
                <rect x="-5" y="-5" width="10" height="10" rx="0.8" fill="#E8CC84" />
                <rect x="-5" y="-5" width="10" height="10" rx="0.8" transform="rotate(45)" fill="#E8CC84" />
                <circle cx="0" cy="0" r="2" fill="#0C1F18" />
              </g>
              <path d="M32 60C34.5 53 46.5 51 45.5 44.5C44.5 38.5 34.5 37.5 36.8 31.5" stroke="#FFE9A8" stroke-width="3.8" stroke-linecap="round" />
              <path d="M9 57.5C19.5 53.5 30 56 40 62.5C50 56 60.5 53.5 71 57.5V70.5C60.5 66.5 50 69 40 75.5C30 69 19.5 66.5 9 70.5V57.5Z" fill="#071611" stroke="#C9A24A" stroke-width="2.2" stroke-linejoin="round" />
              <path d="M13 59.5C21.5 56.8 31 59 39.2 64.2V71.8C31 67 21.5 65 13 67.8V59.5Z" fill="#F6F0DE" />
              <path d="M67 59.5C58.5 56.8 49 59 40.8 64.2V71.8C49 67 58.5 65 67 67.8V59.5Z" fill="#F6F0DE" />
            </svg>
          <?php endif; ?>
          <span class="brand__text">
            <span class="brand__name"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_name' ) ); ?></span>
            <span class="brand__tag"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_tagline' ) ); ?></span>
          </span>
        </a>

        <div class="footer-ayah">
          <p class="footer-ayah__ar" lang="ar" dir="rtl">
            خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ
          </p>
          <p class="footer-ayah__tr">
            <?php esc_html_e( '“The best of you are those who learn the Qur\'an and teach it.” — Sahih al-Bukhari', 'tahfeez-path' ); ?>
          </p>
        </div>

        <div id="footer-contact" class="footer-connect">
          <h3 class="footer-heading"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_footer_contact' ) ); ?></h3>
          <ul class="footer-list footer-list--contact">
            <li>
              <a href="<?php echo esc_url( 'mailto:' . $tp_email ); ?>">
                <bdi dir="ltr"><?php echo esc_html( $tp_email ); ?></bdi>
              </a>
            </li>
            <li>
              <a href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" target="_blank" rel="noopener noreferrer">
                <bdi dir="ltr" class="tnum"><?php echo esc_html( $tp_phone ); ?></bdi>
              </a>
            </li>
          </ul>
          <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--gold btn--sm footer-cta" data-open-trial>
            <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_footer_button' ) ); ?>
          </a>
        </div>
      </div>

      <nav class="footer-groups" aria-label="<?php echo esc_attr( \TahfeezPath\Theme\text( 'Footer', 'روابط التذييل' ) ); ?>">
        <div class="footer-group">
          <h3 class="footer-heading"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_footer_navigation' ) ); ?></h3>
          <ul class="footer-list">
            <?php echo $tp_footer['academy']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </ul>
        </div>

        <div class="footer-group">
          <h3 class="footer-heading"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_footer_tracks' ) ); ?></h3>
          <ul class="footer-list">
            <?php echo $tp_footer['programs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </ul>
        </div>

        <div class="footer-group">
          <h3 class="footer-heading"><?php echo esc_html( \TahfeezPath\Theme\text( 'Resources', 'المصادر' ) ); ?></h3>
          <ul class="footer-list">
            <?php echo $tp_footer['resources']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </ul>
        </div>

        <div class="footer-group">
          <h3 class="footer-heading"><?php echo esc_html( \TahfeezPath\Theme\text( 'Policies', 'السياسات' ) ); ?></h3>
          <ul class="footer-list">
            <?php echo $tp_footer['policies']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </ul>
        </div>
      </nav>
    </div>

    <div class="footer-bottom">
      <p><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_copyright' ) ); ?></p>
      <p><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_credit' ) ); ?></p>
    </div>
  </div>
</footer>
<?php get_template_part( 'template-parts/global/trial-dialog' ); ?>
<?php if ( \TahfeezPath\Theme\homepage() ) : ?>
<div class="cursor-glow" aria-hidden="true"></div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
