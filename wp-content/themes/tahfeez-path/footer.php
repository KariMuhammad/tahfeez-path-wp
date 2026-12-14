<footer class="site-footer">
  <div class="container">
    <div class="footer-divider" aria-hidden="true">
      <span class="footer-path-line"></span>
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="40" height="40" class="footer-star" />
      <span class="footer-path-line footer-path-line--end"></span>
    </div>

    <div class="footer-grid">
      <div>
        <a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'top' ) ); ?>" class="brand" style="margin-block-end: 1rem">
          <span class="brand__text">
            <span class="brand__name" style="color: var(--cream)"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_name' ) ); ?></span>
            <span class="brand__tag"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_tagline' ) ); ?></span>
          </span>
        </a>
        <div class="footer-ayah">
          <p lang="ar" dir="rtl" style="color: var(--gold-300); font-size: 1.15rem">
            خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ
          </p>
          <p style="font-size: var(--text-xs)">
            <?php esc_html_e( '“The best of you are those who learn the Qur\'an and teach it.” — Sahih al-Bukhari', 'tahfeez-path' ); ?>
          </p>
        </div>
      </div>

      <div>
        <h3 class="footer-heading"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_footer_navigation' ) ); ?></h3>
        <ul class="footer-list">
<?php if ( has_nav_menu( \TahfeezPath\Theme\location( 'path' ) ) ) : ?>
	<?php \TahfeezPath\Theme\menu( 'path' ); ?>
<?php else : ?>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'quick-access' ) ); ?>"><?php esc_html_e( 'Eight Gateways', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'learn' ) ); ?>"><?php esc_html_e( 'Learn Face-to-Face', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'memorize' ) ); ?>"><?php esc_html_e( '4-Beat Hifz Cycle', 'tahfeez-path' ); ?></a></li>
<?php if ( get_theme_mod( 'tp_show_grow', true ) ) : ?>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'grow' ) ); ?>"><?php esc_html_e( 'Daily Portal', 'tahfeez-path' ); ?></a></li>
<?php endif; ?>
        <?php endif; ?>
</ul>
      </div>

      <div>
        <h3 class="footer-heading"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_footer_tracks' ) ); ?></h3>
        <ul class="footer-list">
<?php if ( has_nav_menu( \TahfeezPath\Theme\location( 'tracks' ) ) ) : ?>
	<?php \TahfeezPath\Theme\menu( 'tracks' ); ?>
<?php else : ?>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'quick-access' ) ); ?>"><?php esc_html_e( 'Noorani Qaida & Writing', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'quick-access' ) ); ?>"><?php esc_html_e( 'Practical Tajweed', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'quick-access' ) ); ?>"><?php esc_html_e( 'Juz Amma & Full Hifz', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'quick-access' ) ); ?>"><?php esc_html_e( 'Ijazah Preparation', 'tahfeez-path' ); ?></a></li>
        <?php endif; ?>
</ul>
      </div>

      <div>
        <h3 class="footer-heading"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_footer_contact' ) ); ?></h3>
        <ul class="footer-list">
          <li><a href="<?php echo esc_url( 'mailto:' . apply_filters( 'tp_contact_email', 'tahfeezpath@gmail.com' ) ); ?>"><?php echo esc_html( apply_filters( 'tp_contact_email', 'tahfeezpath@gmail.com' ) ); ?></a></li>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" target="_blank" rel="noopener noreferrer" class="tnum"><?php echo esc_html( apply_filters( 'tp_contact_phone', '+20 10 20917670' ) ); ?></a></li>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" data-open-trial style="color: var(--gold-300); font-weight: 600"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_footer_button' ) ); ?></a></li>
        </ul>
      </div>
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
