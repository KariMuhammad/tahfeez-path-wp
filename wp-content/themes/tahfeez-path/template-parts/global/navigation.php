<header class="nav">
  <div class="container nav-inner">
    <a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'top' ) ); ?>" class="brand" aria-label="<?php echo esc_attr( \TahfeezPath\Theme\copy_text( 'brand_name' ) . ' — ' . \TahfeezPath\Theme\copy_text( 'brand_tagline' ) ); ?>">
      <?php if ( has_custom_logo() ) : ?>
      <?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'thumbnail', false, array( 'class' => 'brand__emblem' ) ); ?>
      <?php else : ?>
      <svg class="brand__emblem" viewBox="0 0 80 84" fill="none" role="img" aria-label="<?php esc_attr_e( 'Tahfeez Path Logo', 'tahfeez-path' ); ?>">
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

    <nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'tahfeez-path' ); ?>">
      <button
        class="menu-button"
        type="button"
        popovertarget="site-menu"
        popovertargetaction="toggle"
        aria-controls="site-menu"
      >
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
        </svg>
        <span><?php esc_html_e( 'Menu', 'tahfeez-path' ); ?></span>
      </button>

      <ul id="site-menu" class="site-menu" popover="auto">
<?php if ( has_nav_menu( \TahfeezPath\Theme\location( 'primary' ) ) ) : ?>
	<?php \TahfeezPath\Theme\menu( 'primary' ); ?>
<?php else : ?>
        <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'quick-access' ) ); ?>" data-i18n="nav.path"><?php esc_html_e( 'Path', 'tahfeez-path' ); ?></a></li>
        <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'learn' ) ); ?>" data-i18n="nav.learn"><?php esc_html_e( 'Learn', 'tahfeez-path' ); ?></a></li>
        <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'memorize' ) ); ?>" data-i18n="nav.memorize"><?php esc_html_e( 'Memorize', 'tahfeez-path' ); ?></a></li>
<?php if ( get_theme_mod( 'tp_show_grow', true ) ) : ?>
        <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'grow' ) ); ?>" data-i18n="nav.grow"><?php esc_html_e( 'Grow', 'tahfeez-path' ); ?></a></li>
<?php endif; ?>
<?php if ( get_theme_mod( 'tp_show_milestones', true ) ) : ?>
        <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'impact' ) ); ?>" data-i18n="nav.impact"><?php esc_html_e( 'Impact', 'tahfeez-path' ); ?></a></li>
<?php endif; ?>
<?php if ( get_theme_mod( 'tp_show_testimonials', true ) ) : ?>
        <li><a href="<?php echo esc_url( \TahfeezPath\Theme\anchor( 'stories' ) ); ?>" data-i18n="nav.stories"><?php esc_html_e( 'Stories', 'tahfeez-path' ); ?></a></li>
<?php endif; ?>
      <?php endif; ?>
</ul>
    </nav>

    <div class="nav-actions">
      <a href="<?php echo esc_url( \TahfeezPath\Theme\language_link() ); ?>" id="lang-toggle" class="lang-toggle" aria-label="<?php esc_attr_e( 'Switch to Arabic (RTL)', 'tahfeez-path' ); ?>"><?php esc_html_e( 'AR', 'tahfeez-path' ); ?></a>
      <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--gold btn--sm" data-open-trial data-i18n="nav.cta">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_nav_button' ) ); ?>
      </a>
    </div>
  </div>
</header>
