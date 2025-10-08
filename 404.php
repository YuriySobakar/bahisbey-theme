<?php get_header(); 
// var_dump(phpinfo());
?>
<div class="container not-found-page d-flex flex-column align-items-center justify-content-center">
  <div class="not-found-page__wrapper d-flex flex-column align-items-center ">
    <h1 class="not-found-page__title ">404</h1>
    <p class="not-found-page__text mb-4">This page doesn't exist</p>
    <a 
      href="<?php bloginfo('url') ?>" 
      class="not-found-page__home-button btn btn-lg"
    >
      Click to get home page
    </a>
  </div>
</div>

<?php get_footer(); ?>
