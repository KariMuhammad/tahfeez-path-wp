<div class="utility-bar">
  <div class="container utility-inner">
    <div class="utility-links">
      <a href="<?php echo esc_url( 'mailto:' . apply_filters( 'tp_contact_email', 'tahfeezpath@gmail.com' ) ); ?>" class="utility-link">
        <svg class="utility-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <rect x="3" y="5" width="18" height="14" rx="2" />
          <path d="m3 7 9 6 9-6" />
        </svg>
        <span><?php echo esc_html( apply_filters( 'tp_contact_email', 'tahfeezpath@gmail.com' ) ); ?></span>
      </a>
      <a
        href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="utility-link"
      >
        <svg class="utility-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.45L3 20l1.1-5.1A8.5 8.5 0 1 1 21 11.5Z" />
        </svg>
        <span class="tnum"><?php echo esc_html( apply_filters( 'tp_contact_phone', '+20 10 20917670' ) ); ?></span>
      </a>
    </div>
    <div class="utility-actions">
      <span data-i18n="utility.tz"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_timezone' ) ); ?></span>
    </div>
  </div>
</div>
