<?php
$tp_lang     = \TahfeezPath\Theme\arabic() ? 'ar' : 'en';
$tp_articles = apply_filters( 'tp_home_articles', array(), $tp_lang );

if ( ! is_array( $tp_articles ) || ! $tp_articles ) {
  return;
}

$tp_articles = array_slice( $tp_articles, 0, 3 );
$tp_blog_url = apply_filters( 'tp_articles_url', '', $tp_lang );
?>
<section id="articles" class="step step-articles" aria-labelledby="articles-heading">
  <div class="container">
    <header class="step-header step-header--centered" data-reveal>
      <p class="section-eyebrow">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/patterns/eight-point-star.svg' ) ); ?>" alt="" width="16" height="16" />
        <span><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'articles_eyebrow' ) ); ?></span>
      </p>
      <h2 id="articles-heading" class="section-title">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'articles_heading' ) ); ?>
      </h2>
      <p class="section-lead">
        <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'articles_description' ) ); ?>
      </p>
    </header>

    <div class="tp-home-grid tp-home-grid--three">
      <?php foreach ( $tp_articles as $tp_article ) : ?>
        <?php
        $tp_id      = absint( $tp_article['id'] ?? 0 );
        $tp_meta    = implode( ' · ', array_filter( array( $tp_article['category'] ?? '', $tp_article['date'] ?? '' ) ) );
        ?>
        <article class="tp-home-card" data-reveal>
          <?php if ( $tp_id && has_post_thumbnail( $tp_id ) ) : ?>
            <?php echo get_the_post_thumbnail( $tp_id, 'medium_large', array( 'class' => 'tp-home-card__media', 'loading' => 'lazy' ) ); ?>
          <?php endif; ?>
          <?php if ( $tp_meta ) : ?>
            <p class="tp-home-card__eyebrow"><?php echo esc_html( $tp_meta ); ?></p>
          <?php endif; ?>
          <h3 class="tp-home-card__title">
            <a href="<?php echo esc_url( $tp_article['url'] ?? '#' ); ?>"><?php echo esc_html( $tp_article['title'] ?? '' ); ?></a>
          </h3>
          <?php if ( ! empty( $tp_article['excerpt'] ) ) : ?>
            <p class="tp-home-card__excerpt"><?php echo esc_html( $tp_article['excerpt'] ); ?></p>
          <?php endif; ?>
          <div class="tp-home-card__actions">
            <a href="<?php echo esc_url( $tp_article['url'] ?? '#' ); ?>" class="tp-home-link">
              <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'articles_read_more' ) ); ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ( $tp_blog_url ) : ?>
      <div class="tp-home-section-cta" data-reveal>
        <a href="<?php echo esc_url( $tp_blog_url ); ?>" class="btn btn--emerald magnetic">
          <?php echo esc_html( \TahfeezPath\Theme\copy_text( 'articles_all_link' ) ); ?>
        </a>
      </div>
    <?php endif; ?>
  </div>
</section>
