<?php get_header(); ?>

<?php
  $casino = 'casino';
  $blog = 'blog-live-post';
  $current_post_type = get_post_type();

  if ($current_post_type === $casino) {
    get_template_part('templates/single-templates/casino-post-template');
  }

  if ($current_post_type === $blog) {
    get_template_part('templates/single-templates/blog-live-post-template');
  }
?>

<?php get_footer(); ?>