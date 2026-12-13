<footer class="site-footer">
  <div class="container">
    <div class="footer-divider" aria-hidden="true">
      <span class="footer-path-line"></span>
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="40" height="40" class="footer-star" />
      <span class="footer-path-line footer-path-line--end"></span>
    </div>

    <div class="footer-grid">
      <div>
        <a href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/#top' ) ); ?>" class="brand" style="margin-block-end: 1rem">
          <span class="brand__text">
            <span class="brand__name" style="color: var(--cream)"><?php esc_html_e( 'Tahfeez Path', 'tahfeez-path' ); ?></span>
            <span class="brand__tag"><?php esc_html_e( 'Learn · Memorize · Grow', 'tahfeez-path' ); ?></span>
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
        <h3 class="footer-heading"><?php esc_html_e( 'The Path', 'tahfeez-path' ); ?></h3>
        <ul class="footer-list">
<?php if ( has_nav_menu( 'path' ) ) : ?>
	<?php \TahfeezPath\Theme\menu( 'path' ); ?>
<?php else : ?>
          <li><a href="<?php echo esc_url( is_front_page() ? '#quick-access' : home_url( '/#quick-access' ) ); ?>"><?php esc_html_e( 'Eight Gateways', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( is_front_page() ? '#learn' : home_url( '/#learn' ) ); ?>"><?php esc_html_e( 'Learn Face-to-Face', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( is_front_page() ? '#memorize' : home_url( '/#memorize' ) ); ?>"><?php esc_html_e( '4-Beat Hifz Cycle', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( is_front_page() ? '#grow' : home_url( '/#grow' ) ); ?>"><?php esc_html_e( 'Daily Portal', 'tahfeez-path' ); ?></a></li>
        <?php endif; ?>
</ul>
      </div>

      <div>
        <h3 class="footer-heading"><?php esc_html_e( 'Tracks', 'tahfeez-path' ); ?></h3>
        <ul class="footer-list">
<?php if ( has_nav_menu( 'tracks' ) ) : ?>
	<?php \TahfeezPath\Theme\menu( 'tracks' ); ?>
<?php else : ?>
          <li><a href="<?php echo esc_url( is_front_page() ? '#quick-access' : home_url( '/#quick-access' ) ); ?>"><?php esc_html_e( 'Noorani Qaida & Writing', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( is_front_page() ? '#quick-access' : home_url( '/#quick-access' ) ); ?>"><?php esc_html_e( 'Practical Tajweed', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( is_front_page() ? '#quick-access' : home_url( '/#quick-access' ) ); ?>"><?php esc_html_e( 'Juz Amma & Full Hifz', 'tahfeez-path' ); ?></a></li>
          <li><a href="<?php echo esc_url( is_front_page() ? '#quick-access' : home_url( '/#quick-access' ) ); ?>"><?php esc_html_e( 'Ijazah Preparation', 'tahfeez-path' ); ?></a></li>
        <?php endif; ?>
</ul>
      </div>

      <div>
        <h3 class="footer-heading"><?php esc_html_e( 'Connect', 'tahfeez-path' ); ?></h3>
        <ul class="footer-list">
          <li><a href="mailto:tahfeezpath@gmail.com">tahfeezpath@gmail.com</a></li>
          <li><a href="https://wa.me/201020917670" target="_blank" rel="noopener noreferrer" class="tnum">+20 10 20917670</a></li>
          <li><a href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>" data-open-trial style="color: var(--gold-300); font-weight: 600"><?php esc_html_e( 'Book Free Session', 'tahfeez-path' ); ?></a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p><?php esc_html_e( '© 2026 Tahfeez Path Academy. All rights reserved.', 'tahfeez-path' ); ?></p>
      <p><?php esc_html_e( 'Variant C · Sanctuary Scroll Experience', 'tahfeez-path' ); ?></p>
    </div>
  </div>
</footer>
<?php get_template_part( 'template-parts/global/trial-dialog' ); ?>
<?php if ( is_front_page() ) : ?>
<div class="cursor-glow" aria-hidden="true"></div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
