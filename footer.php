<?php
  $menu_objects = wp_get_nav_menu_items('Footer navigation');
  $current_URL = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
  $post_ID = get_footer_content_post_id();

  $casino_logo_url = get_field('footer_logo_setup', $post_ID);
  if ($casino_logo_url) {
    $casino_logo_id = attachment_url_to_postid($casino_logo_url);
    $casino_logo_alt = get_post_meta($casino_logo_id, '_wp_attachment_image_alt', true);
  }

  $partner_logos_block_rows = get_field('add_footer_logos', $post_ID);
  $disclaimer_content = get_field('add_disclaimer', $post_ID);
?>
<footer class="container-fluid"> 
  <div class="container footer d-flex flex-column align-items-center">
    <a href="<?php bloginfo('url') ?>" class="footer-logo">
      <img 
        src="<?= esc_url($casino_logo_url) ?>" 
        alt="<?= esc_attr($casino_logo_alt)?>" 
        class="footer-logo-img mb-5 ms-3"
        loading="lazy"
      >
    </a>
    <ul class="nav align-self-lg-start fs-3 footer-nav">
    <?php 
      if ($menu_objects) :
        foreach ($menu_objects as $menu_object) :
          $page_title = $menu_object->title;
          $URL = $menu_object->url;
          $active = $current_URL === $URL ? 'active' : '';?>
      <li class="nav-item footer-nav-item mb-3 ">
        <a 
          class="nav-link fw-semibold fw-semibold me-3  footer-nav-link <?= $active ?>" 
          aria-current="page" 
          href="<?= esc_url($URL) ?> "
        >
        <?= $page_title ?>
        </a>
      </li>
    <?php endforeach; endif;?>
    </ul>
    <div class="footer-partner-logos-wrapper d-flex">      
      <ul class="footer-partners-logos-list p-0 mb-5 ms-3">
        <?php
          if (is_array($partner_logos_block_rows)) :
            foreach ($partner_logos_block_rows as $partner_logo_row) :?>
               <li class="footer-partner-logo-item me-5">
                 <a 
                    href="<?= esc_url($partner_logo_row['footer_partner_logo_link'])  ?>" 
                    class="footer-partner-logo-link"
                    target="_blank"
                  >
                   <img 
                      src="<?= esc_url($partner_logo_row['footer_partner_logo']['url']) ?>" 
                      alt="<?= esc_attr($partner_logo_row['footer_partner_logo']['alt']) ?>" 
                      class="footer-partner-logo-image"
                      loading="lazy"
                    >
                 </a>
               </li>
        <?php endforeach; endif; ?>
      </ul>
    </div>
    <div class="footer-disclaimer-text-wrapper align-self-start"><?= $disclaimer_content ?></div>
  </div>
</footer>

  <a 
    href="#body" 
    role="button" 
    class="btn scroll-up-button"
  >
    &#8679;
  </a>

<?php wp_footer(); ?>
</body>
</html>