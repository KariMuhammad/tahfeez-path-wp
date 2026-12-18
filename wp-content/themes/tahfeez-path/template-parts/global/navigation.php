<header class="nav">
  <div class="container nav-inner">
    <a href="<?php echo esc_url( \TahfeezPath\Theme\homepage() ? '#top' : \TahfeezPath\Theme\home_link() ); ?>" class="brand" aria-label="<?php echo esc_attr( \TahfeezPath\Theme\copy_text( 'brand_name' ) . ' — ' . \TahfeezPath\Theme\copy_text( 'brand_tagline' ) ); ?>">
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
        aria-expanded="false"
      >
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
        </svg>
        <span><?php esc_html_e( 'Menu', 'tahfeez-path' ); ?></span>
      </button>

      <div id="site-menu" class="site-menu" popover="auto">
        <div class="site-menu__header">
          <span class="site-menu__title"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_name' ) ); ?></span>
          <button
            type="button"
            class="site-menu__close"
            popovertarget="site-menu"
            popovertargetaction="hide"
            aria-label="<?php echo esc_attr( \TahfeezPath\Theme\text( 'Close navigation menu', 'إغلاق قائمة التنقل' ) ); ?>"
          >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
              <path d="M18 6 6 18M6 6l12 12" stroke-linecap="round" />
            </svg>
          </button>
        </div>

        <ul class="site-menu__list">
<?php if ( \TahfeezPath\Theme\has_custom_primary_menu() ) : ?>
	<?php \TahfeezPath\Theme\menu( 'primary' ); ?>
<?php else : ?>
          <li>
            <a class="nav-link" href="<?php echo esc_url( \TahfeezPath\Theme\home_link() ); ?>"<?php echo \TahfeezPath\Theme\is_current_role( 'home' ) ? ' aria-current="page"' : ''; ?>>
              <?php echo esc_html( \TahfeezPath\Theme\text( 'Home', 'الرئيسية' ) ); ?>
            </a>
          </li>
          <li>
            <a class="nav-link" href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'about', 'learn' ) ); ?>"<?php echo \TahfeezPath\Theme\is_current_role( 'about' ) ? ' aria-current="page"' : ''; ?>>
              <?php echo esc_html( \TahfeezPath\Theme\text( 'About', 'عن الأكاديمية' ) ); ?>
            </a>
          </li>
          <?php
          $programs         = \TahfeezPath\Theme\program_links();
          $programs_current = \TahfeezPath\Theme\is_current_role( 'programs' ) || is_singular( 'tp_program' );
          ?>
          <li class="nav-item nav-item--has-children">
            <details class="nav-disclosure<?php echo $programs_current ? ' is-current' : ''; ?>" name="tp-nav-menu">
              <summary class="nav-disclosure__trigger">
                <span><?php echo esc_html( \TahfeezPath\Theme\text( 'Programs', 'البرامج' ) ); ?></span>
                <svg class="nav-disclosure__chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </summary>
              <ul class="nav-submenu">
                <li class="nav-submenu__overview">
                  <a class="nav-submenu__link" href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'programs', 'quick-access' ) ); ?>"<?php echo \TahfeezPath\Theme\is_current_role( 'programs' ) ? ' aria-current="page"' : ''; ?>>
                    <?php echo esc_html( \TahfeezPath\Theme\text( 'All Programs', 'جميع البرامج' ) ); ?>
                  </a>
                </li>
                <?php foreach ( $programs as $program ) : ?>
                <li>
                  <a class="nav-submenu__link" href="<?php echo esc_url( $program['url'] ); ?>"<?php echo $program['current'] ? ' aria-current="page"' : ''; ?>>
                    <?php echo esc_html( $program['title'] ); ?>
                  </a>
                </li>
                <?php endforeach; ?>
              </ul>
            </details>
          </li>
          <li>
            <a class="nav-link" href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'teachers', 'learn' ) ); ?>"<?php echo ( \TahfeezPath\Theme\is_current_role( 'teachers' ) || is_singular( 'tp_teacher' ) ) ? ' aria-current="page"' : ''; ?>>
              <?php echo esc_html( \TahfeezPath\Theme\text( 'Teachers', 'المعلمون' ) ); ?>
            </a>
          </li>
          <li>
            <a class="nav-link" href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'pricing', 'quick-access' ) ); ?>"<?php echo \TahfeezPath\Theme\is_current_role( 'pricing' ) ? ' aria-current="page"' : ''; ?>>
              <?php echo esc_html( \TahfeezPath\Theme\text( 'Pricing', 'الأسعار' ) ); ?>
            </a>
          </li>
          <?php
          $academy_view      = apply_filters( 'tp_academy_view', '' );
          $is_blog           = in_array( $academy_view, array( 'blog', 'blog-single' ), true );
          $is_reviews        = 'reviews' === $academy_view;
          $resources_current = \TahfeezPath\Theme\is_current_role( 'library' ) || \TahfeezPath\Theme\is_current_role( 'mushaf' ) || \TahfeezPath\Theme\is_current_role( 'faq' ) || $is_blog || $is_reviews;
          $mushaf_anchor     = get_theme_mod( 'tp_show_grow', true ) ? 'grow' : 'quick-access';
          $blog_url          = apply_filters( 'tp_articles_url', '', \TahfeezPath\Theme\arabic() ? 'ar' : 'en' ) ?: \TahfeezPath\Theme\home_link();
          $reviews_url       = apply_filters( 'tp_reviews_url', '' ) ?: \TahfeezPath\Theme\home_link();
          ?>
          <li class="nav-item nav-item--has-children">
            <details class="nav-disclosure<?php echo $resources_current ? ' is-current' : ''; ?>" name="tp-nav-menu">
              <summary class="nav-disclosure__trigger">
                <span><?php echo esc_html( \TahfeezPath\Theme\text( 'Resources', 'المصادر' ) ); ?></span>
                <svg class="nav-disclosure__chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </summary>
              <ul class="nav-submenu">
                <li>
                  <a class="nav-submenu__link" href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'library', 'quick-access' ) ); ?>"<?php echo \TahfeezPath\Theme\is_current_role( 'library' ) ? ' aria-current="page"' : ''; ?>>
                    <?php echo esc_html( \TahfeezPath\Theme\text( 'Educational Library', 'المكتبة التعليمية' ) ); ?>
                  </a>
                </li>
                <li>
                  <a class="nav-submenu__link" href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'mushaf', $mushaf_anchor ) ); ?>"<?php echo \TahfeezPath\Theme\is_current_role( 'mushaf' ) ? ' aria-current="page"' : ''; ?>>
                    <?php echo esc_html( \TahfeezPath\Theme\text( 'Digital Mushaf', 'المصحف الرقمي' ) ); ?>
                  </a>
                </li>
                <li>
                  <a class="nav-submenu__link" href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'faq', 'memorize' ) ); ?>"<?php echo \TahfeezPath\Theme\is_current_role( 'faq' ) ? ' aria-current="page"' : ''; ?>>
                    <?php echo esc_html( \TahfeezPath\Theme\text( 'FAQ', 'الأسئلة الشائعة' ) ); ?>
                  </a>
                </li>
                <li>
                  <a class="nav-submenu__link" href="<?php echo esc_url( $blog_url ); ?>"<?php echo 'blog' === $academy_view ? ' aria-current="page"' : ''; ?>>
                    <?php echo esc_html( \TahfeezPath\Theme\text( 'Blog', 'المدونة' ) ); ?>
                  </a>
                </li>
                <li>
                  <a class="nav-submenu__link" href="<?php echo esc_url( $reviews_url ); ?>"<?php echo $is_reviews ? ' aria-current="page"' : ''; ?>>
                    <?php echo esc_html( \TahfeezPath\Theme\text( 'Reviews', 'آراء الطلاب' ) ); ?>
                  </a>
                </li>
              </ul>
            </details>
          </li>
          <li>
            <a class="nav-link" href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'contact', 'footer-contact' ) ); ?>"<?php echo \TahfeezPath\Theme\is_current_role( 'contact' ) ? ' aria-current="page"' : ''; ?>>
              <?php echo esc_html( \TahfeezPath\Theme\text( 'Contact', 'تواصل معنا' ) ); ?>
            </a>
          </li>
<?php endif; ?>
        </ul>

        <p class="site-menu__footer"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_timezone' ) ); ?></p>
      </div>
    </nav>

    <div class="nav-actions">
      <a href="<?php echo esc_url( \TahfeezPath\Theme\language_link() ); ?>" id="lang-toggle" class="lang-toggle" aria-label="<?php esc_attr_e( 'Switch to Arabic (RTL)', 'tahfeez-path' ); ?>"><?php esc_html_e( 'AR', 'tahfeez-path' ); ?></a>
      <a href="<?php echo esc_url( \TahfeezPath\Theme\booking_url() ); ?>" class="btn btn--gold btn--sm nav-cta" data-open-trial data-i18n="nav.cta">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_nav_button' ) ); ?>
      </a>
    </div>
  </div>
</header>
