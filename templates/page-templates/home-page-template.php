<?php 
  /*
  Template Name: Home page
  */

  get_header();

  $hero = get_field('home_page_hero_block');

  if ($hero) {
    $hero_title = $hero['home_page_title'];
    $hero_article = $hero['hero_section_article_text']; 
  }

  $sorted_casinos_title = get_field('sorted_by_rating_casinos_list_title_field');

  $args = array(
    'post_type' => 'casino',
    'posts_per_page' => -1,
    'meta_key' => 'hero_section_block_fields_casino_rating',
    'orderby' => 'meta_value_num',
    'order' => 'DESC',
    'meta_query' => array(
        array(
            'key' => 'hero_section_block_fields_casino_rating',
            'compare' => 'EXISTS'
        )
    )
  );

  $casinos_query = new WP_Query($args);
  $casinos = $casinos_query->posts;

  $top_5_casinos_block = get_field('top_5_online_casinos_for_block');
  if ($top_5_casinos_block) {
    $top_5_table_description = $top_5_casinos_block['description_article_about_how_rating_was_made_'];
  }

  $frequent_questions_title = get_field('frequent_questions_title');
  $frequent_questions_block_rows = get_field('frequent_questions_item_creator');
 
  // absent data messages
  $absent_logo_message = 'No logo <br> uploaded';
  $absent_bonus_message = 'Fill the "Casino best bonus" field!';
  $absent_casino_title_message = 'Fill "Casino title" <br> field!';
  
?>

<div id="home-page-container" class="home-page-container my-3 container">
  <?php if (trim($hero_title) || trim($hero_article)) : ?>
  <div class="hero hero-wrapper">
    <h1 class="hero-title">
      <?= $hero_title ?>
    </h1>
    <p class="hero-article collapsed mb-3">
      <?=$hero_article ?>
    </p>
    <div class="hero-read-more-wrapper">
    </div>
  </div>
  <?php endif; ?>

  <?php if (trim($sorted_casinos_title) || count($casinos) > 0 ) : ?>
  <div class="casinos-list">
    <h2 class="casinos-list-title">
      <?= $sorted_casinos_title ?>
    </h2>

    <ul class="casinos-list-items list-unstyled">
      <?php if (is_array($casinos)) :
                foreach ($casinos as $casino) : 
                  $casino_ID = $casino->ID;
                  $casino_fields = get_field('hero_section_block_fields', $casino_ID); 
                
                  if (is_array($casino_fields)) :?>
      <li class="casinos-list-item bg-dark shadow-lg" >
        <div class="casinos-list-item-info-wrapper">
          <?php if (is_array($casino_fields['casino_logo'])) : ?>
          <img src="<?= esc_url($casino_fields['casino_logo']['url']) ?>" class="casinos-list-item-img img-thumbnail"
            alt="<?= esc_attr($casino_fields['casino_logo']['alt']) ?>">
          <?php else : ?>
          <div>
            <p class="fs-3 text-warning-emphasis">
              <?= $absent_logo_message ?>
            </p>
          </div>
          <?php endif; ?>

          <div class="casinos-list-item-info-container ">
            <?php if (strlen($casino_fields['casino_title']) > 0) : ?>
            <h3 class="casinos-list-item-content-title">
              <?= $casino_fields['casino_title']?>
            </h3>
            <?php else : ?>
            <p class="fs-3 text-warning-emphasis">
              <?= $absent_casino_title_message ?>
            </p>
            <?php endif; ?>

            <div class="casinos-list-item-rating-link-container">
              <i class="casinos-list-item-rating-icon bi bi-star-fill text-warning"></i>
              <p class="casinos-list-item-rating">
                <?= $casino_fields['casino_rating']  ?>
              </p>

              <a href="<?= the_permalink($casino_ID); ?>"
                class="casinos-list-item-link link-light link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
                revision
              </a>
            </div>
          </div>
        </div>

        <?php if (strlen($casino_fields['casino_best_bonus_field']) > 0) : ?>
        <p class="casinos-list-item-content-text text-light">
          <?= $casino_fields['casino_best_bonus_field']?>
        </p>
        <?php else : ?>
        <p class="fs-3 text-warning-emphasis">
          <?= $absent_bonus_message ?>
        </p>
        <?php endif; ?>

        <a href="<?= esc_url($casino_fields['casino_external_url_link'])?>" class="casinos-list-item-outside-link btn "
          target="_blank">
          Giriş
        </a>
      </li>
      <?php endif; endforeach; endif;?>
    </ul>
  </div>
  <?php endif; ?>

  <div class="home-content-wrapper container">
    <div class="row">
      <div class="home-content col-12 col-lg-8">
        <?php if (trim($top_5_table_description)) : ?>
        <div id="top_5_online_casinos_for_block_title_text" class="home-content-block">
          <div class="home-content-block-article-container">
            <?= $top_5_table_description ?>
          </div>
        </div>
        <?php endif; ?>

        <?php if (trim($frequent_questions_title) || is_array($frequent_questions_block_rows)) : ?>
        <div id="frequent_questions_title" class="home-content-block">
          <h2 class="home-content-block-title">
            <?= $frequent_questions_title ?>
          </h2>

          <?php
              if ($frequent_questions_block_rows) :
                foreach ($frequent_questions_block_rows as $question_index => $question_row) : ?>
          <div class="home-content-block-article-container d-flex flex-row ms-3 mb-5">
            <i id="question-icon-<?= $question_index ?>" role="button"
              class="home-content-block-article-closed-icon bi bi-plus-circle fs-1"
              data-index="<?= $question_index ?>"></i>

            <div class="ms-4">
              <h3 class="home-content-block-article-item-title">
                <?= $question_row['question_field'] ?>
              </h3>

              <div id="question-text-<?= $question_index ?>"
                class="home-content-block-article-container home-content-article-collapsed-question">
                <?= $question_row['answer_field'] ?>
              </div>
            </div>
          </div>
          <?php endforeach; endif; ?>
        </div>
        <?php endif; ?>
      </div>

      <aside class="home-content-side-navigation col-12 col-lg-4 d-none d-lg-flex justify-content-center">
        <div class="home-content-side-navigation-wrapper">
          <h3 class="home-content-side-navigation-title">
            <bold>Navigasyon</bold> 
          </h3>
          <ul class="home-content-side-navigation-items border border-start-0 border-end-0 py-5 list-unstyled d-flex flex-column">
          </ul>
        </div>
      </aside>
    </div>
  </div>
</div>
<?php get_footer(); ?>