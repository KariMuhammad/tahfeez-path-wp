<section id="quick-access" class="step step-quick-access" aria-labelledby="quick-heading">
  <div class="container">
    <header class="step-header step-header--centered" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="18" height="18" />
        <span data-i18n="quick.eyebrow"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'quick-access_eyebrow' ) ); ?></span>
      </p>
      <h2 id="quick-heading" class="section-title" data-i18n="quick.title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'quick-access_heading' ) ); ?>
      </h2>
      <p class="section-lead" data-i18n="quick.sub">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'quick-access_description' ) ); ?>
      </p>
    </header>

    <ul class="quick-grid">
      <?php
      $lang = \TahfeezPath\Theme\arabic() ? 'ar' : 'en';
      foreach ( array( 1 => 'noorani-qaida', 'tajweed', 'hifz-plan', 'revision', 'live-halaqah', 'ask-ai-tutor', 'progress', 'ijazah' ) as $n => $icon ) :
        $destination = get_theme_mod( "tp_card_url_{$lang}_{$n}" ) ?: apply_filters( 'tp_card_destination', '', $n );
        $title = \TahfeezPath\Theme\copy_text( "quick-access_card_{$n}_title" );
        ?>
        <li class="quick-card" data-reveal>
          <div class="quick-card__icon-wrap">
            <img src="<?php echo esc_url( \TahfeezPath\Theme\media_url( "icon_$icon", "assets/icons-3d/$icon.webp" ) ); ?>" alt="" width="160" height="160" loading="lazy" class="quick-card__icon" />
          </div>
          <h3 class="quick-card__title">
            <?php if ( $destination ) : ?>
              <a class="tp-card-link" href="<?php echo esc_url( $destination ); ?>"><?php echo esc_html( $title ); ?></a>
            <?php else : ?>
              <?php echo esc_html( $title ); ?>
            <?php endif; ?>
          </h3>
          <p class="quick-card__meta"><?php echo esc_html( \TahfeezPath\Theme\copy_text( "quick-access_card_{$n}_summary" ) ); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
