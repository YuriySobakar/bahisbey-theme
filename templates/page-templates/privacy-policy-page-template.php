<?php

  /*
  Template Name: Privacy Policy page
  */

  get_header();

  $privacy_policy_block_fields = get_field('privacy_policy_block');
  if ($privacy_policy_block_fields) {
    $title = $privacy_policy_block_fields['privacy_policy_page_block_title'];
    $content = $privacy_policy_block_fields['privacy_policy_page_content'];
  }
?>

<div class="privacy-policy-page container">
  <?php
    if ( function_exists('yoast_breadcrumb') ) {
      yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
    }
  ?>
  <div class="privacy-policy-page-block">
    <h1 class="privacy-policy-page-block-title">
      <?= $title ?>
    </h1>
    <div class="privacy-policy-page-block-content">
      <?= $content ?>
    </div>
  </div>
</div>

<?php get_footer(); ?>