<?php
$tp_email = apply_filters( 'tp_contact_email', 'tahfeezpath@gmail.com' );
$tp_phone = apply_filters( 'tp_contact_phone', '+20 10 20917670' );
?>
<div class="utility-bar">
  <div class="container utility-inner">
    <div class="utility-links">
      <a
        href="<?php echo esc_url( 'mailto:' . $tp_email ); ?>"
        class="utility-link"
        aria-label="<?php echo esc_attr( \TahfeezPath\Theme\text( 'Email admissions: ', 'راسل القبول: ' ) . $tp_email ); ?>"
      >
        <svg class="utility-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <rect x="3" y="5" width="18" height="14" rx="2" />
          <path d="m3 7 9 6 9-6" />
        </svg>
        <bdi dir="ltr"><?php echo esc_html( $tp_email ); ?></bdi>
      </a>
      <span class="utility-sep" aria-hidden="true"></span>
      <a
        href="<?php echo esc_url( \TahfeezPath\Theme\contact_url() ); ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="utility-link"
        aria-label="<?php echo esc_attr( \TahfeezPath\Theme\text( 'WhatsApp admissions: ', 'تواصل عبر واتساب: ' ) . $tp_phone ); ?>"
      >
        <svg class="utility-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.45L3 20l1.1-5.1A8.5 8.5 0 1 1 21 11.5Z" />
        </svg>
        <bdi dir="ltr" class="tnum"><?php echo esc_html( $tp_phone ); ?></bdi>
      </a>
    </div>
    <div class="utility-actions">
      <svg class="utility-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
        <circle cx="12" cy="12" r="9" />
        <path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" />
      </svg>
      <span data-i18n="utility.tz"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_timezone' ) ); ?></span>
    </div>
  </div>
</div>
