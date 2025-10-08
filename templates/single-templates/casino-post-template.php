<?php 
  $hero_block_fields = get_field('hero_section_block_fields');
  if ($hero_block_fields) {
    $hero_title = $hero_block_fields['casino_title'];
    $hero_logo = $hero_block_fields['casino_logo'];
    $rating = $hero_block_fields['casino_rating'];
    $license = $hero_block_fields['casino_license'];
    $hero_description_text = $hero_block_fields['casino_short_description'];
    $casinos_best_bonus = $hero_block_fields['casino_best_bonus_field'];
    $casino_external_URL= $hero_block_fields['casino_external_url_link'];
  }

  $casino_banner_1 = get_field('casino_advertisement_banner');

  $opinions_and_reviews_block_fields = get_field('casino_opinions_and_reviews_block');
  if ($opinions_and_reviews_block_fields) {
    $opinions_and_reviews_block_title = $opinions_and_reviews_block_fields['casino_opinions_and_reviews_title'];
    $opinions_and_reviews_block_article = $opinions_and_reviews_block_fields['casino_opinions_and_reviews_text_field'];
  }

  $casino_banner_2 = get_field('casino_advertisement_banner_2_');

  $pros_and_cons_block_fields = get_field('pros_and_cons_block');
  if ($pros_and_cons_block_fields) {
    $pros_and_cons_title = $pros_and_cons_block_fields['pros_and_cons_title'];
    $pros_and_cons_content = $pros_and_cons_block_fields['pros_and_cons_article_text'];
    $pros_and_cons_benefits_rows = $pros_and_cons_block_fields['benefits'];
    $pros_and_cons_disadvantages_rows = $pros_and_cons_block_fields['disadvantages'];
  }

  $what_casino_offers_block_fields = get_field('what_casino_offers_block');
  if ($what_casino_offers_block_fields) {
    $what_casino_offers_block_title = $what_casino_offers_block_fields['what_casino_offers_title'];
    $what_casino_offers_block_content = $what_casino_offers_block_fields['what_casino_offers_text'];
    $casino_banner_3 = $what_casino_offers_block_fields['casino_advertisement_banner_3'];
  }

  $casino_bonuses_block_fields = get_field('casino_bonuses_block');
  if ($casino_bonuses_block_fields) {
    $bonuses_block_title = $casino_bonuses_block_fields['Casino_bonuses_block_title'];
    $bonuses_short_description_content = $casino_bonuses_block_fields['casino_bonuses_short_description_article_text'];
    $casino_bonuses_rows = $casino_bonuses_block_fields['casino_bonus_blocks_creator'];
  }

  $casino_games_block_fields = get_field('casino_games_block');
  if ($casino_games_block_fields) {
    $casino_games_block_title = $casino_games_block_fields['casino_games_block_title'];
    $casino_games_block_description_article = $casino_games_block_fields['casino_games_block_short_description_article'];
    $casino_games_rows = $casino_games_block_fields['casino_games_content_creator'];
  }

  $casino_mobile_app_block_fields = get_field('casino_mobile_application_block');
  if ($casino_mobile_app_block_fields) {
    $casino_mobile_app_block_title = $casino_mobile_app_block_fields['casino_mobile_application_block_title'];
    $casino_mobile_app_block_content = $casino_mobile_app_block_fields['casino_mobile_application_description_content'];
  }

  $casino_deposit_and_withdrawals_block_fields = get_field('deposits_and_withdrawals_block_fields');
  if ($casino_deposit_and_withdrawals_block_fields) {
    $casino_deposit_and_withdrawals_block_title = $casino_deposit_and_withdrawals_block_fields['deposits_and_withdrawals_block_title'];
    $casino_deposit_and_withdrawals_block_description = $casino_deposit_and_withdrawals_block_fields['deposits_and_withdrawals_short_block_description'];
    $casino_deposit_and_withdrawals_block_banner = $casino_deposit_and_withdrawals_block_fields['deposits_and_withdrawals_banner'];
    $casino_deposit_and_withdrawals_block_items_rows = $casino_deposit_and_withdrawals_block_fields['deposits_and_withdrawals_items_creator'];
  }

  $casino_post_frequent_questions_block_fields = get_field('casino_post_frequent_questions_block_fields');
  if ($casino_post_frequent_questions_block_fields) {
    $casino_post_frequent_questions_block_title = $casino_post_frequent_questions_block_fields['casino_post_frequent_questions_block_title'];
    $casino_post_frequent_questions_block_rows = $casino_post_frequent_questions_block_fields['casino_post_frequent_questions_creator'];
  }

  // Empty fields messages

  $no_casino_logo_uploaded_message = 'Upload <br> "Casino logo" <br> image';
  ?>

<div class="casino-post container" style="flex: 1;">
  <div class="casino-post-grid-1 col col-12 col-xl-8">
    <?php
      if ( function_exists('yoast_breadcrumb') ) {
        yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
      }
    ?>

    <div class="casino-post-hero d-flex flex-column">
      <div class="casino-post-hero-header d-flex flex-row mb-3">
        <?php if (is_array($hero_logo)) : ?>
        <img
          src="<?= esc_url($hero_logo['url']) ?>"
          alt="<?= esc_attr($hero_logo['alt']) ?>"
          class="casino-post-hero-header-logo img-thumbnail rounded float-start ms-2"
          loading="lazy"
        >
        <?php else : ?>
          <p class="fs-3 text-warning-emphasis" ><?= $no_casino_logo_uploaded_message ?></p>
        <?php endif; ?>
        <h1 class="casino-post-hero-header-title d-flex align-items-center">
          <?= $hero_title ?>
        </h1>
      </div>

      <div class="casino-post-hero-info d-flex mb-3">
        <div class="casino-post-hero-info-block ms-2">
          <h3 class="casino-post-hero-info-block-title">
            Rating
          </h3>
          <div class="d-flex align-items-end">
            <i class="casino-post-hero-info-block-icon bi bi-star-fill text-warning fs-2"></i>
            <p class="casino-post-hero-info-block-content ms-3">
              <?= $rating ?>
            </p>
          </div>
        </div>

        <div class="casino-post-hero-info-block d-flex flex-column  ms-5 ">
          <h3 class="casino-post-hero-info-block-title">
            License
          </h3>
          <p class="casino-post-hero-info-block-content">
            <?= $license ?>
          </p>
        </div>
      </div>
      
      <div class="casino-post-hero-banner">
        <div class="card mb-3 casino-post-hero-banner-wrapper">
          <div class="card-body casino-post-hero-body d-flex flex-column">
            <h3 class="card-title casino-post-hero-banner-title">
              Güncel Bonus:
            </h3>
            <p class="card-text casino-post-hero-banner-text">
              <?= $casinos_best_bonus ?>
            </p>
            <a
              href="<?= esc_url($casino_external_URL); ?>"
              class="btn btn-primary casino-post-hero-banner-button"
              target="_blank"
            >
              Bonusu kap
            </a>
          </div>
        </div>
      </div>
      <?php 
        $has_hero_article = strlen($hero_description_text) > 0;
        if ($has_hero_article) : ?>
          <div class="casino-post-hero-article">
            <p class="hero-article collapsed mb-3">
              <?= $hero_description_text ?>
            </p>
          </div>
      <?php endif; ?>
    </div>

    <div class="casino-post-banner-block d-flex justify-content-center">
      <?php if (is_array($casino_banner_1)) : ?>
        <img
          src="<?= esc_url($casino_banner_1['url']); ?>"
          alt="<?= esc_attr($casino_banner_1['alt']); ?>"
          class="casino-post-banner-block-image img-thumbnail rounded"
          loading="lazy"
        >
      <?php endif; ?>
    </div>

    <div class="casino-post-opinions-and-reviews">
      <h2 class="casino-post-opinions-and-reviews-title">
        <?= $opinions_and_reviews_block_title ?>
      </h2>
      <div class="casino-post-opinions-and-reviews-content">
        <?= $opinions_and_reviews_block_article ?>
      </div>
    </div>

    <div class="casino-post-banner-block d-flex justify-content-center">
      <?php if (is_array($casino_banner_2)) : ?>
        <img
          src="<?= esc_url($casino_banner_2['url']); ?>"
          alt="<?= esc_attr($casino_banner_2['alt']); ?>"
          class="casino-post-banner-block-image img-thumbnail rounded"
          loading="lazy"
        >
      <?php endif; ?>
    </div>

    <div class="casino-post-pros-and-cons">
      <h2 class="casino-post-pros-and-cons-title">
        <?= $pros_and_cons_title ?>
      </h2>
      <div class="casino-post-pros-and-cons-content">
        <?= $pros_and_cons_content ?>
      </div>
      <div class="casino-post-pros-and-cons-container p-3">
        <?php if (is_array($pros_and_cons_benefits_rows)) : ?>
          <div class="casino-post-pros-and-cons-list-wrapper d-flex flex-column ">
            <h3 class="casino-post-pros-and-cons-list-title">
              Benefits:
            </h3>
            <ul class="casino-post-pros-and-cons-list list-unstyled">
              <?php
                  if ($pros_and_cons_benefits_rows) :
                    foreach ($pros_and_cons_benefits_rows as $benefit) :?>
                      <li class="casino-post-pros-and-cons-list-item d-flex mb-2">
                        <i
                          class="casino-post-pros-and-cons-list-item-icon-ben bi bi-check2 fs-2"
                        ></i>
                        <p class="casino-post-pros-and-cons-list-item-text">
                          <?= $benefit['benefit'] ?>
                        </p>
                      </li>
              <?php endforeach; endif;?>
            </ul>
          </div>
        <?php endif; ?>
        <?php if (is_array($pros_and_cons_disadvantages_rows)) : ?>
          <div class="casino-post-pros-and-cons-list-wrapper d-flex flex-column">
            <h3 class="casino-post-pros-and-cons-list-title">
              Disadvantages:
            </h3>
            <ul class="casino-post-pros-and-cons-list list-unstyled">
              <?php
                  if ($pros_and_cons_disadvantages_rows) :
                    foreach ($pros_and_cons_disadvantages_rows as $disadvantage) : ?>
                      <li class="casino-post-pros-and-cons-list-item d-flex mb-2">
                        <i class="casino-post-pros-and-cons-list-item-icon-dis bi bi-dash fs-2"></i>
                        <p class="casino-post-pros-and-cons-list-item-text">
                          <?= $disadvantage['disadvantage'] ?>
                        </p>
                      </li>
              <?php endforeach; endif; ?>
             </ul>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="casino-post-offers">
      <h2 class="casino-post-offers-title">
        <?= $what_casino_offers_block_title ?>
      </h2>
      <div class="casino-post-offers-content">
        <?= $what_casino_offers_block_content ?>
      </div>
      <div class="casino-post-offers-banner-wrapper d-flex justify-content-center">
        <?php if (is_array($casino_banner_2)) : ?>
          <img
            src="<?= esc_url($casino_banner_3['url']) ?>"
            alt="<? esc_attr($casino_banner_3['alt'])?>"
            class="casino-post-offers-banner-img img-thumbnail rounded"
            loading="lazy"
          >
        <?php endif; ?>
      </div>
    </div>

    <div class="casino-post-bonuses">
      <h2 class="casino-post-bonuses-title">
        <?= $bonuses_block_title ?>
      </h2>
      <div class="casino-post-bonuses-short-description">
        <?= $bonuses_short_description_content ?>
      </div>
      <div class="casino-post-bonuses-wrapper">
        <ul class="casino-post-bonuses-list list-unstyled" style="color: white">
        <?php
            if ($casino_bonuses_rows) :
              foreach ($casino_bonuses_rows as $bonus_row) :
                ?>
                <li class="casino-post-bonuses-item my-3">
                  <h3 class="casino-post-bonuses-item-title">
                    <?= $bonus_row['bonus_title'] ?>
                  </h3>
                  <div class="casino-post-bonuses-item-content">
                    <?= $bonuses_short_description_content ?>
                  </div>
                  <?php if (is_array($bonus_row['bonus_advertisement_banner'])): ?>
                          <div class="casino-post-bonuses-item-banner d-flex justify-content-center">
                            <img
                              src="<?= esc_url($bonus_row['bonus_advertisement_banner']['url']) ?>"
                              alt="<?= esc_attr($bonus_row['bonus_advertisement_banner']['alt']) ?>"
                              class="casino-post-bonuses-item-banner-img img-thumbnail rounded"
                              loading="lazy"
                            >
                          </div>
                  <?php endif; ?>
                </li>
        <?php endforeach; endif; ?>
        </ul>
      </div>
    </div>

    <div class="casino-post-games">
      <h2 class="casino-post-games-block-title">
        <?= $casino_games_block_title ?>
      </h2>
      <div class="casino-post-games-block-description-article">
        <?= $casino_games_block_description_article ?>
      </div>
      <ul class="casino-post-games-list list-unstyled">
        <?php 
            if (is_array($casino_games_rows)) : 
              foreach ($casino_games_rows as $game_row) :
                $has_game_banner_img = is_array($game_row['casino_game_banner']) ?>
                <li class="casino-post-games-list-game-item">
                  <div class="casino-post-games-list-game-item-wrapper">
                    <h3 class="casino-post-games-list-game-item-title">
                      <?= $game_row['casino_game_title'] ?>
                    </h3>
                    <div class="casino-post-games-list-game-item-description-article <?= $has_game_banner_img ? '' : 'mb-3' ?>">
                       <?= $game_row['casino_game_description'] ?>
                    </div>
                    <?php if ($has_game_banner_img) : ?> 
                            <div class="casino-post-games-list-game-item-banner-wrapper">
                              <img
                                src="<?= esc_url($game_row['casino_game_banner']['url']); ?> "
                                alt="<?= esc_attr($game_row['casino_game_banner']['alt']); ?>"
                                class="casino-post-games-list-game-item-banner-img img-thumbnail rounded"
                                loading="lazy"
                              >
                            </div>
                    <?php endif; ?>
                </li>
        <?php endforeach; endif; ?>
      </ul>
    </div>

    <div class="casino-post-mobile-app">
      <h2 class="casino-post-mobile-app-title">
        <?= $casino_mobile_app_block_title ?>
      </h2>

      <div class="casino-post-mobile-app-content container">
        <?= $casino_mobile_app_block_content ?>
      </div>
    </div>

    <div class="casino-post-deposits-and-withdrawals">
      <h2 class="casino-post-deposits-and-withdrawals-block-title">
        <?= $casino_deposit_and_withdrawals_block_title ?>
      </h2>
      <div class="casino-post-deposits-and-withdrawals-content">
        <?= $casino_deposit_and_withdrawals_block_description ?>
      </div>
      <?php  
          $has_dep_and_withdr_banner = is_array($casino_deposit_and_withdrawals_block_banner);
          if ($has_dep_and_withdr_banner) : ?>
            <div class="casino-post-deposits-and-withdrawals-banner-wrapper">
              <img
                src="<?= esc_url($casino_deposit_and_withdrawals_block_banner['url']) ?>" 
                alt="<?= esc_attr($casino_deposit_and_withdrawals_block_banner['alt']) ?>" 
                class="casino-post-deposits-and-withdrawals-banner-img img-thumbnail rounded"
                loading="lazy"
              >
            </div>
      <?php endif; ?>
      <ul class="casino-post-deposits-and-withdrawals-list list-unstyled <?= $has_dep_and_withdr_banner ? '' : 'mt-3' ?>">
        <?php 
            if ($casino_deposit_and_withdrawals_block_items_rows) :
              foreach ($casino_deposit_and_withdrawals_block_items_rows as $deposit_or_withdrawal_row) : ?>
                <li class="casino-post-deposits-and-withdrawals-list-item">
                  <h3 class="casino-post-deposits-and-withdrawals-list-item-title">
                    <?= $deposit_or_withdrawal_row['deposits_and_withdrawals_item_title'] ?>
                  </h3>
                  <div class="casino-post-deposits-and-withdrawals-list-item-content">
                    <?= $deposit_or_withdrawal_row['deposits_and_withdrawals_item_content'] ?>
                  </div>
                </li>
        <?php endforeach; endif;?>
      </ul>
    </div>

    <div id="frequent_questions_title" class="home-content-block">
          <h2 class="home-content-block-title">
            <?= $casino_post_frequent_questions_block_title ?>
          </h2>
        
          <?php
              if ($casino_post_frequent_questions_block_rows) :
                foreach ($casino_post_frequent_questions_block_rows as $question_index => $question_row) : ?>
                  <div class="home-content-block-article-container d-flex flex-row ms-3 mb-5">
                    <i 
                      id="question-icon-<?= $question_index ?>"
                      role="button" 
                      class="home-content-block-article-closed-icon bi bi-plus-circle fs-1"
                      data-index="<?= $question_index ?>"
                    ></i>
                    <div class="ms-4">
                      <h3 class="home-content-block-article-item-title">
                        <?= $question_row['casino_post_question'] ?>
                      </h3>
                      <div 
                        id="question-text-<?= $question_index ?>" 
                        class="home-content-block-article-container home-content-article-collapsed-question"
                      >
                      <?= $question_row['casino_post_answer'] ?>
                      </div>
                    </div> 
                  </div>
          <?php endforeach; endif; ?>
        </div>
  </div>
</div>
