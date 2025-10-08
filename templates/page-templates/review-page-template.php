<?php 
  /*
  Template Name: Review page
  */

  get_header();

  $hero_block_fields = get_field('review_hero_block');
  if ($hero_block_fields) {
    $hero_block_title = $hero_block_fields['review_hero_block_title'];
    $hero_block_article = $hero_block_fields['review_short_description_article'];
    $hero_block_img_arr = $hero_block_fields['review_hero_block_banner_'];
  }

  $topics_block_fields = get_field('review_page_topic_block');
  if ($topics_block_fields) {
    $topic_rows = $topics_block_fields['review_page_topics_creator_'];
  }
?>

<div class="review-page container" style="flex: 1;">
   <?php
      if ( function_exists('yoast_breadcrumb') ) {
        yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
      }
    ?>
    <?php
      if (is_array($hero_block_fields)) : ?>
        <div class="review-page-hero-block">
          <h1 class="review-page-hero-block-title">
            <?= $hero_block_title ?>
          </h1>
          <p class="hero-article collapsed mb-3">
            <?= $hero_block_article ?>
          </p>
          <div class="hero-read-more-wrapper">
              <span class="hero-read-more">Read more</span>
              <i class="hero-read-more-arrow bi bi-caret-down-fill"></i>
            </div>
          <?php if (is_array($hero_block_img_arr)) : ?>

            <div class="review-page-hero-block-banner d-flex justify-content-center">
              <img 
                src="<?= esc_url($hero_block_img_arr['url']) ?>" 
                alt="<?= esc_attr($hero_block_img_arr['alt'])?>" 
                class="review-page-hero-block-banner-img img-thumbnail "
                loading="lazy"
              >
            </div>
          <?php endif; ?>
        </div>
    <?php endif; ?>

  <ul class="list-unstyled d-flex flex-column">
    <?php 
        if (isset($topic_rows) && is_array($topic_rows)) :
          foreach ($topic_rows as $topic_row) : ?>
            <li class="d-flex flex-column">
              <div class="review-page-topic-block">
                <h2 class="review-page-topic-block-title">
                  <?= $topic_row['review_page_topic_title'] ?>
                </h2>

                <div class="review-page-topic-block-content">
                  <?= $topic_row['review_page_topic_content']?>
                </div>
              </div>

              <?php if (is_array($topic_row['review_page_topic_banner'])) : ?>
                          <div class="review-page-topic-block-banner d-flex align-self-center">
                            <img
                              src="<?= esc_url($topic_row['review_page_topic_banner']['url']) ?>"
                              alt="<?= esc_attr($topic_row['review_page_topic_banner']['alt']) ?>"
                              class="review-page-topic-block-banner-img img-thumbnail align-self-center"
                              loading="lazy"
                            >
                          </div>
              <?php endif; ?>
            </li>
    <?php endforeach; endif; ?>
  </ul>
</div>

<?php get_footer(); ?>