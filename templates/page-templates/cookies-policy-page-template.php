<?php 

  /*
  Template Name: Cookies policy page
  */

  get_header();

  $cookies_page_block_fields= get_field('cookies_policy_page_block');
  if ($cookies_page_block_fields) {
    $page_title = $cookies_page_block_fields['cookies_policy_page_title'];
    $page_block_rows = $cookies_page_block_fields['cookies_policy_page_info_block_creator'];
  }

?>

<div class="cookies-policy container" style="flex: 1;">
  <?php
      if ( function_exists('yoast_breadcrumb') ) {
        yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
      }
  ?>

  <h1 class="cookies-policy-page-title d-flex justify-content-center">
    <?= $page_title ?>
  </h1>

  <div class="row">
    <div class="cookies-policy-block col col-12 col-lg-8">
      <ul class="cookies-policy-block-list list-unstyled">
        <?php 
          if (is_array($page_block_rows)) : 
            foreach ($page_block_rows as $block_row) : ?>
              <li class="cookies-policy-block-list-item">
                <div class="cookies-policy-block-list-item-wrapper">
                  <h2 class="cookies-policy-block-list-item-title">
                    <?= $block_row['info_block_title']; ?>
                  </h2>
                  <div class="cookies-policy-block-list-item-content">
                    <?= $block_row['info_block_content']; ?>
                  </div>
                </div>
              </li>
        <?php endforeach; endif; ?>
      </ul>
    </div>

    <aside class="cookies-policy-navigation-sidebar d-none d-lg-flex justify-content-center">
      <ul class="cookies-policy-navigation-sidebar-list">
        <li class="cookies-policy-navigation-sidebar-list-item">

        </li>
      </ul>
    </aside>
  </div>
</div>

<?php get_footer(); ?>