<section id="impact" class="stats-band" aria-labelledby="stats-heading">
  <img
    src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/horseshoe-arch.svg' ) ); ?>"
    alt=""
    width="420"
    height="532"
    loading="lazy"
    class="stats-band__ornament"
  />
  <div class="container">
    <header class="step-header" data-reveal>
      <p class="section-eyebrow section-eyebrow--light">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span data-i18n="stats.eyebrow"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'milestones_eyebrow' ) ); ?></span>
      </p>
      <h2 id="stats-heading" class="section-title section-title--light" data-i18n="stats.title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'milestones_heading' ) ); ?>
      </h2>
    </header>

    <div class="stats-grid">
      <div class="stat-item" data-reveal>
        <?php \TahfeezPath\Theme\statistic( 1 ); ?>
        <span class="stat-label"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'milestones_label_1' ) ); ?></span>
      </div>
      <div class="stat-item" data-reveal>
        <?php \TahfeezPath\Theme\statistic( 2 ); ?>
        <span class="stat-label"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'milestones_label_2' ) ); ?></span>
      </div>
      <div class="stat-item" data-reveal>
        <?php \TahfeezPath\Theme\statistic( 3 ); ?>
        <span class="stat-label"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'milestones_label_3' ) ); ?></span>
      </div>
      <div class="stat-item" data-reveal>
        <?php \TahfeezPath\Theme\statistic( 4 ); ?>
        <span class="stat-label"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'milestones_label_4' ) ); ?></span>
      </div>
    </div>
  </div>
</section>
