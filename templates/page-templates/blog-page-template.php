<?php 
  /*
  Template Name: Blog page
  */

  get_header();

  $page_title = get_field('blog_page_title');

  $args = [
    'post_type' => 'blog-live-post',
    'posts_per_page' => -1
  ];

  $blog_live_posts_arr = get_posts($args);
?>


<div class="blog container">
  <?php
      if ( function_exists('yoast_breadcrumb') ) {
        yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
      }

      if ( isset($page_title) ) : ?>
          <h1 class="blog-page-title d-flex justify-content-center">
            <?= $page_title ?>
          </h1>
  <?php endif; ?>

  <div class="blog-posts-container d-flex flex-column align-items-center">
  <?php 
    if (count($blog_live_posts_arr) > 0) : 
      foreach ($blog_live_posts_arr as $live_post) : 
        $live_post_rows_arr = get_field('blog_post_block_creator', $live_post->ID);
        
        if (!empty($live_post_rows_arr) && is_array($live_post_rows_arr)) {
          $live_post_rows = $live_post_rows_arr[0];
          $post_permalink = get_permalink($live_post);
          ?>
          <a 
            href="<?= esc_url($post_permalink) ?>" 
            class="blog-post-link d-flex justify-content-center my-5"
          >
             <div class="card blog-post-card" >
              <?php if (trim(get_the_title($live_post)) || trim($live_post_rows['block_content'])) : ?>
                <div class="card-body blog-post-card-body">
                   <h3 class="card-title blog-post-card-title">
                     <?= get_the_title($live_post); ?>
                   </h3>

                  <p class="card-text blog-post-card-text">
                    <?= wp_trim_words( wp_strip_all_tags( $live_post_rows['block_content'] ), 35, '...' ); ?>
                  </p>

                  <p class="card-text">
                    <small class="text-body-secondary">
                      Last updated: <?= $live_post->post_modified; ?>
                    </small>
                  </p>
                </div>
              <?php endif; ?>

              <?php if (is_array($live_post_rows['block_image'])) : ?>
                       <img 
                          src="<?= esc_url($live_post_rows['block_image']['url']) ?>" 
                          class="card-img-bottom blog-post-card-img" 
                          alt="<?= esc_attr($live_post_rows['block_image']['alt']) ?>"
                          loading="lazy"
                        >
              <?php endif; ?>
             </div>
          </a>
    <?php 
        } 
      endforeach; 
    endif; 
  ?>
</div>


</div>
<?php get_footer(); ?>

