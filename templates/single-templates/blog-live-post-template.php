<?php 
  $page_title = get_field('page_title');
  $hero_article = get_field('short_description_article');
  $page_blocks_arr = get_field('blog_post_block_creator');
  $titles_arr = create_block_titles_arr($page_blocks_arr);
?>

<div class="blog-live-post container">
  <?php
    if ( function_exists('yoast_breadcrumb') ) {
      yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
    } ?>
     
    <?php if (trim($page_title) || trim($hero_article)) : ?>
      <div class="hero hero-wrapper">
        <h1 class="blog-live-post-page-title">
          <?= $page_title ?>
        </h1>

        <p class="hero-article collapsed mb-3">
          <?= $hero_article ?>
        </p>
      </div>
    <?php endif; ?>

    <div class="row">
      <div class="blog-live-post-blocks-wrapper col-12 col-lg-8">
        <ul class="blog-live-post-blocks-list list-unstyled d-flex flex-column align-items-center">
          <?php if ($page_blocks_arr) :
                  $count = 0;

                  foreach ($page_blocks_arr as $block_row) : 
                    $id = strtolower(str_replace(' ', '', $block_row['block_title']) . $count);
                   ?>
                    <li id="<?= $id ?>" class="blog-live-post-blocks-list-item">
                      <div 
                         
                        class="blog-live-post-blocks-list-item-wrapper"
                      >
                        <h2 class="blog-live-post-blocks-list-item-title">
                          <?= trim($block_row['block_title']) ?>
                        </h2>

                        <?php if (isset($block_row['block_image']['url'])) : ?>
                                <div class="blog-live-post-blocks-list-item-image-wrapper d-flex justify-content-center mb-3">
                                  <img
                                    src="<?= esc_url($block_row['block_image']['url']) ?>"
                                    alt="<?= esc_attr($block_row['block_image']['alt']) ?>"
                                    class="blog-live-post-blocks-list-item-img img-thumbnail"
                                    loading="lazy"
                                  >
                                </div>
                        <?php endif; ?>

                        <?php if (trim($block_row['block_content']) > 0) : ?>
                                <div class="blog-live-post-blocks-list-item-content">
                                   <?= $block_row['block_content'] ?>
                                </div>
                        <?php endif; ?>
                      </div>
                    </li>
          <?php $count = $count + 1;  endforeach; endif; ?>
        </ul>
      </div>

      <aside class="blog-live-post-side-navigation col-12 col-lg-4 d-none d-lg-flex justify-content-center">
        <div class="blog-live-post-side-navigation-wrapper">
          <h3 class="blog-live-post-side-navigation-title">
            Navigasyon
          </h3>
          <ul class="blog-live-post-side-navigation-list border border-start-0 border-end-0 py-5 list-unstyled d-flex flex-column">
            <?php if ($titles_arr):
              foreach ($titles_arr as $index=>$nav_title) :
                if (strlen($nav_title) > 0) : 
                  $block_id = strtolower(str_replace(' ', '', $nav_title) . $index); ?>
                <li class="blog-live-post-side-navigation-list-item mb-3">
                  <a
                    href="#<?= $block_id ?>"
                    class="blog-live-post-side-navigation-list-item-link"
                  >
                   <?= $nav_title ?>
                  </a>
                </li>
            <?php endif; endforeach; endif; ?>
          </ul>
        </div>
      </aside>
    </div>
</div>

