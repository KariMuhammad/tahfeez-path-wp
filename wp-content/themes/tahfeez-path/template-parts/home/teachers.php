<?php
$tp_records = function_exists( 'TahfeezPath\\Core\\records' ) ? \TahfeezPath\Core\records( 'tp_teacher' ) : array();
$tp_items   = array();
if ( $tp_records && function_exists( 'TahfeezPath\\Core\\profile' ) ) {
  foreach ( array_slice( $tp_records, 0, 6 ) as $tp_post ) {
    $tp_items[] = \TahfeezPath\Core\profile( $tp_post );
  }
}
?>
<section id="teachers" class="step step-teachers" aria-labelledby="teachers-heading">
  <div class="container">
    <header class="step-header step-header--centered" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'teachers_eyebrow' ) ); ?></span>
      </p>
      <h2 id="teachers-heading" class="section-title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'teachers_heading' ) ); ?>
      </h2>
      <p class="section-lead">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'teachers_description' ) ); ?>
      </p>
    </header>

    <?php if ( $tp_items ) : ?>
      <div class="tp-home-grid tp-home-grid--three">
        <?php foreach ( $tp_items as $tp_item ) : ?>
          <?php
          $tp_has_demo = ! empty( $tp_item['demo'] );
          $tp_gender   = $tp_item['gender'] ?? '';
          $tp_langs    = $tp_item['terms'] ?? '';
          ?>
          <article class="tp-home-card tp-home-teacher" data-reveal>
            <div class="tp-home-teacher__media">
              <?php if ( has_post_thumbnail( $tp_item['id'] ) ) : ?>
                <?php echo get_the_post_thumbnail( $tp_item['id'], 'medium_large', array( 'class' => 'tp-home-teacher__photo', 'loading' => 'lazy' ) ); ?>
              <?php else : ?>
                <img src="<?php echo esc_url( \TahfeezPath\Theme\teacher_placeholder_uri( (int) $tp_item['id'] ) ); ?>" alt="" width="1280" height="960" loading="lazy" class="tp-home-teacher__photo tp-home-teacher__photo--placeholder" />
              <?php endif; ?>

              <?php if ( $tp_has_demo ) : ?>
                <span class="tp-teacher-badge tp-teacher-badge--demo"><?php echo esc_html( \TahfeezPath\Theme\text( 'Demo', 'مثال' ) ); ?></span>
              <?php endif; ?>

              <?php if ( $tp_gender ) : ?>
                <span class="tp-teacher-badge tp-teacher-badge--gender"><?php echo esc_html( $tp_gender ); ?></span>
              <?php endif; ?>

              <?php if ( $tp_langs ) : ?>
                <span class="tp-teacher-badge tp-teacher-badge--langs"><?php echo esc_html( $tp_langs ); ?></span>
              <?php endif; ?>
            </div>

            <div class="tp-home-teacher__body">
              <h3 class="tp-home-card__title">
                <a href="<?php echo esc_url( $tp_item['url'] ); ?>"><?php echo esc_html( $tp_item['title'] ); ?></a>
              </h3>

              <?php if ( ! empty( $tp_item['credentials'] ) ) : ?>
                <p class="tp-home-teacher__cred"><?php echo esc_html( $tp_item['credentials'] ); ?></p>
              <?php endif; ?>

              <p class="tp-home-card__excerpt">
                <?php echo esc_html( wp_trim_words( wp_strip_all_tags( $tp_item['body'] ), 20 ) ); ?>
              </p>

              <?php if ( ! empty( $tp_item['intro'] ) ) : ?>
                <p class="tp-home-teacher__intro"><?php echo esc_html( \TahfeezPath\Theme\text( 'Audio / Video introduction on profile', 'مقطع تعريفي متاح في الملف الشخصي' ) ); ?></p>
              <?php endif; ?>

              <div class="tp-home-card__actions">
                <a href="<?php echo esc_url( $tp_item['url'] ); ?>" class="tp-home-link">
                  <?php echo esc_html( \TahfeezPath\Theme\text( 'View profile', 'الملف الشخصي' ) ); ?>
                </a>
                <a
                  href="<?php echo esc_url( $tp_item['trial'] ); ?>"
                  class="btn btn--emerald btn--sm"
                  aria-label="<?php echo esc_attr( \TahfeezPath\Theme\copy_text( 'brand_nav_button' ) . ' · ' . $tp_item['title'] ); ?>"
                >
                  <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_nav_button' ) ); ?>
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="tp-home-empty" data-reveal>
        <p><?php echo esc_html( \TahfeezPath\Theme\text( 'Tell us your teacher preference when booking your free placement session.', 'حدّد تفضيلك للمعلم أو المعلمة عند حجز جلسة تحديد المستوى المجانية.' ) ); ?></p>
      </div>
    <?php endif; ?>

    <div class="tp-home-section-cta" data-reveal>
      <a href="<?php echo esc_url( \TahfeezPath\Theme\page_destination( 'teachers', 'quick-access' ) ); ?>" class="btn btn--emerald magnetic">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'teachers_button' ) ); ?>
      </a>
    </div>
  </div>
</section>
