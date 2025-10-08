<?php 
  $custom_logo_id = get_theme_mod('custom_logo');
  $custom_logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
  $nav_menu_objects = wp_get_nav_menu_items('Header navigation');
  $current_URL = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

  function build_menu_tree($menu_items) {
    $menu = array();
    foreach ($menu_items as $item) {
      if (empty($item->menu_item_parent)) {
        $menu[$item->ID] = array();
        $menu[$item->ID]['item'] = $item;
        $menu[$item->ID]['children'] = array();
      } else {
        $menu[$item->menu_item_parent]['children'][] = $item;
      }
    }
    return $menu;
  }

  function get_child_pages($parent_id) {
    $args = array(
        'post_type' => 'page',
        'post_parent' => $parent_id,
        'orderby' => 'menu_order',
        'order' => 'ASC',
        'posts_per_page' => -1
    );
    return get_posts($args);
  }

  $menu_tree = build_menu_tree($nav_menu_objects);
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo remove_head_title_duplicates(); ?></title>
  <?php wp_head(); ?>
  <script>
  window.addEventListener('load', function() {
    document.getElementById('loader').style.display = 'none';
  });
  </script>
</head>

<body id="body" class="has-background-white-bis d-flex flex-column">

  <div id="loader">
    <div class="spinner shadow-lg"></div>
  </div>

  <header class="sticky-top">
    <nav class="navbar navbar-expand-lg bg-dark border-dark-subtle" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand d-flex flex-column ms-2" href="<?php bloginfo('url') ?>">
          <img 
            class="navbar-logo" 
            src="<?= esc_url($custom_logo_url) ?>" 
            alt="Logo">
          <?php 
            if (get_theme_mod('custom_text_setting')) : ?>
              <span class="navbar-item__text-logo-under"><?= esc_html(get_theme_mod('custom_text_setting')); ?></span>
          <?php endif; ?>
        </a>

        <button 
          class="navbar-toggler align-item-end" 
          type="button" 
          data-bs-toggle="collapse" 
          data-bs-target="#navbarNav"
          aria-controls="navbarNav" 
          aria-expanded="false" 
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
          <div class="navbar__mobile-menu-separate-line mb-2 "></div>
          <ul class="navbar-nav fs-3 ">
            <?php 
              if ($menu_tree) :
                foreach($menu_tree as $menu_item) :
                  $item = $menu_item['item'];
                  $children = $menu_item['children'];
                  $active = $current_URL === $item->url ? 'active' : '';
                  $has_children = !empty($children);

                  // Check for subpages
                  $subpages = get_child_pages($item->object_id);
                  $has_subpages = !empty($subpages);
                  $has_children = $has_children || $has_subpages;
                  ?>
                
                  <li class="nav-item <?= $has_children ? 'dropdown' : '' ?> fs-2">
                    <a 
                      class="nav-link <?= $has_children ? 'dropdown-toggle' : '' ?> fw-semibold ms-3 navbar__link <?= $active ?>" 
                      href="<?= esc_url($item->url) ?>"
                      <?php if ($has_children) : ?> 
                      role="button" 
                      data-bs-toggle="dropdown" 
                      aria-expanded="false"
                      <?php endif; ?>
                    >
                      <?= $item->title ?>
                    </a>
                    <?php if ($has_children) : ?>
                      <ul class="dropdown-menu">
                        <?php foreach($children as $child) : ?>
                          <li>
                            <a 
                              class="dropdown-item" 
                              href="<?= esc_url($child->url) ?>"
                            >
                              <?= $child->title ?>
                            </a>
                          </li>
                        <?php endforeach; ?>
                        <?php foreach($subpages as $subpage) : ?>
                          <li><a class="dropdown-item" href="<?= get_permalink($subpage->ID) ?>"><?= $subpage->post_title ?></a></li>
                        <?php endforeach; ?>
                      </ul>
                    <?php endif; ?>
                  </li>
            <?php endforeach; endif; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>
