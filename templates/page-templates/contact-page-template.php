<?php 
  /*
  Template Name: Contacts page
  */

  get_header();

  $contacts_page_fields = get_field('contacts_page_block_fields');
  if ($contacts_page_fields) {
    $title = $contacts_page_fields['contacts_page_block_title'];
    $content = $contacts_page_fields['contacts_page_block_content'];
  }
?>

<div class="contacts-page container" style="flex: 1;">
  <?php
    if ( function_exists('yoast_breadcrumb') ) {
      yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
    }
  ?>

  <?php if (is_array($contacts_page_fields)) : ?>
          <div class="contacts-page-info-block">
            <h1 class="contacts-page-info-block-title">
              <?= $title ?>
            </h1>
            <div class="contacts-page-info-block-content">
              <?= $content ?>
            </div>
          </div>
  <?php endif; ?>
</div>

<?php get_footer(); ?>