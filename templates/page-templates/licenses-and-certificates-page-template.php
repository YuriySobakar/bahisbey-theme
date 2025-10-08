<?php 
  /*
  Template Name: Licenses and Certificates page
  */

  get_header();

  $licenses_and_certificates_block_fields = get_field('licenses_and_certificates_block_fields');
  if ($licenses_and_certificates_block_fields) {
    $title = $licenses_and_certificates_block_fields['licenses_and_certificates_title'];
    $content = $licenses_and_certificates_block_fields['licenses_and_certificates_content'];
  }
?>

<div class="licenses-and-certifications-page container" style="flex: 1;">
  <?php
    if ( function_exists('yoast_breadcrumb') ) {
      yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
    }
  ?>

  <div class="licenses-and-certifications-page-block">
    <h1 class="licenses-and-certifications-page-block-title">
      <?= $title ?> 
    </h1>

    <div class="licenses-and-certifications-page-block-content">
      <?= $content ?>
    </div>
  </div>
</div>

<?php get_footer(); ?>