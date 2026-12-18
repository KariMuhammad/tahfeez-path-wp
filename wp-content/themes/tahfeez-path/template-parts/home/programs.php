<?php
$tp_records = function_exists( 'TahfeezPath\\Core\\records' ) ? \TahfeezPath\Core\records( 'tp_program' ) : array();
$tp_items   = array();
if ( $tp_records && function_exists( 'TahfeezPath\\Core\\profile' ) ) {
  foreach ( array_slice( $tp_records, 0, 6 ) as $tp_post ) {
    $tp_items[] = \TahfeezPath\Core\profile( $tp_post );
  }
}
?>
<section id="programs" class="step step-programs" aria-labelledby="programs-heading">
  <div class="container">
    <header class="step-header step-header--centered" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'programs_eyebrow' ) ); ?></span>
      </p>
      <h2 id="programs-heading" class="section-title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'programs_heading' ) ); ?>
      </h2>
      <p class="section-lead">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'programs_description' ) ); ?>
      </p>
    </header>

    <?php if ( $tp_items ) : ?>
      <div class="tp-home-grid tp-home-grid--three">
        <?php foreach ( $tp_items as $tp_item ) : ?>
          <?php
          $tp_meta = implode(
            ' · ',
            array_filter(
              array(
                ! empty( $tp_item['demo'] ) ? \TahfeezPath\Theme\text( 'Demo', 'مثال' ) : '',
                $tp_item['minutes'] ?? '',
                $tp_item['terms'] ?? '',
              )
            )
          );
          ?>
          <article class="tp-home-card" data-reveal>
            <?php if ( has_post_thumbnail( $tp_item['id'] ) ) : ?>
              <?php echo get_the_post_thumbnail( $tp_item['id'], 'medium_large', array( 'class' => 'tp-home-card__media', 'loading' => 'lazy' ) ); ?>
            <?php else : ?>
              <img src="<?php echo esc_url( \TahfeezPath\Theme\program_placeholder_uri() ); ?>" alt="" width="1408" height="792" loading="lazy" class="tp-home-card__media tp-home-card__media--placeholder" />
            <?php endif; ?>
            <?php if ( $tp_meta ) : ?>
              <p class="tp-home-card__eyebrow"><?php echo esc_html( $tp_meta ); ?></p>
            <?php endif; ?>
            <h3 class="tp-home-card__title">
              <a href="<?php echo esc_url( $tp_item['url'] ); ?>"><?php echo esc_html( $tp_item['title'] ); ?></a>
            </h3>
            <p class="tp-home-card__excerpt">
              <?php echo esc_html( wp_trim_words( wp_strip_all_tags( $tp_item['body'] ), 22 ) ); ?>
            </p>
            <div class="tp-home-card__actions">
              <a href="<?php echo esc_url( $tp_item['url'] ); ?>" class="tp-home-link">
                <?php echo esc_html( \TahfeezPath\Theme\text( 'View program', 'تفاصيل البرنامج' ) ); ?>
              </a>
              <a
                href="<?php echo esc_url( $tp_item['trial'] ); ?>"
                class="btn btn--emerald btn--sm"
                aria-label="<?php echo esc_attr( \TahfeezPath\Theme\copy_text( 'brand_nav_button' ) . ' · ' . $tp_item['title'] ); ?>"
              >
                <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_nav_button' ) ); ?>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="tp-home-empty" data-reveal>
        <p><?php echo esc_html( \TahfeezPath\Theme\text( 'Ask us about current 1-to-1 programs and available time slots.', 'اسألنا عن البرامج الفردية المتاحة والمواعيد المناسبة لك.' ) ); ?></p>
      </div>
    <?php endif; ?>

    <div class="tp-home-section-cta" data-reveal>
      <a href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'programs', 'quick-access' ) ); ?>" class="btn btn--emerald magnetic">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'programs_button' ) ); ?>
      </a>
    </div>
  </div>
</section>
