<?php 
  /*
  Template Name: About page
  */

  get_header();

  $about_page_fields = get_field('about_page_fields_block');
  if ($about_page_fields) {
    $title = $about_page_fields['about_page_fields_block_title'];
    $content = $about_page_fields['about_page_fields_block_content'];
  }
?>

<div class="about-page container">
  <?php
    if ( function_exists('yoast_breadcrumb') ) {
      yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
    }
  ?>
  <div class="about-page-block">
    <h1 class="about-page-block-title">
      <?= $title ?>
    </h1>
    <div class="about-page-block-content">
      <?= $content ?>
    </div>
  </div>
</div>

<?php get_footer(); ?>

