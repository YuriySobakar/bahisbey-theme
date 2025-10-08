<?php

function wp_enqueue_bahisbey_scripts_and_styles()
{
  wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com', array(), 'all');
  wp_enqueue_style('Montserrat-font', 'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap', array('google-fonts'), '$ver', 'all');
  wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), 'v5.3.3', 'all');
  wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css', array(), 'v1.11.3', 'all');
  wp_enqueue_style('pretty-button', get_template_directory_uri() . '/assets/css/pretty-button.min.css', array(), '1.0', 'all');
  wp_enqueue_style('bahisbey-style', get_template_directory_uri() . '/assets/css/styles.min.css', array(), '1.0', 'all');
  wp_enqueue_script('pretty-button', get_template_directory_uri() . '/assets/js/pretty-button.min.js', array('jQuery'), '1.0', true);
  wp_enqueue_script('jQuery', 'https://code.jquery.com/jquery-3.7.1.js', array(), '3.7.1', false);
  wp_enqueue_script('main-script', get_template_directory_uri() . '/assets/js/main.min.js', array('jQuery'), '1.0', true);
  wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array('jQuery'), 'v5.3.3', true);
}

add_action('wp_enqueue_scripts', 'wp_enqueue_bahisbey_scripts_and_styles');

// add custom logo support
add_theme_support('custom-logo', array(
  'height'      => 100,
  'width'       => 400,
  'flex-height' => true,
  'flex-width'  => true,
  'header-text' => array('site-title', 'site-description'),
));



// add custom logo desription
function mytheme_customize_register($wp_customize)
{
  $wp_customize->add_setting('custom_text_setting', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_text_field',
  ));

  $wp_customize->add_control('custom_text_control', array(
    'label' => __('Text under logo', 'mytheme'),
    'section' => 'title_tagline',
    'settings' => 'custom_text_setting',
    'type' => 'text',
  ));
}
add_action('customize_register', 'mytheme_customize_register');

// add custom logo description
function mytheme_display_custom_text()
{
  if (get_theme_mod('custom_text_setting')) {
    echo '<span class="navbar-item__text-logo-under">' . esc_html(get_theme_mod('custom_text_setting')) . '</span>';
  }
}

// remove default post types 
function remove_default_post_type()
{
  remove_menu_page('edit.php');
}
add_action('admin_menu', 'remove_default_post_type');

// register navigation menus
function register_my_menus()
{
  register_nav_menus(
    array(
      'header-nav-menu' => __('Header navigation'),
      'footer-nav-menu' => __('Footer navigation'),
    )
  );
}
add_action('init', 'register_my_menus');

// add custom page templates
function add_custom_page_templates($templates)
{
  $templates['templates/page-templates/home-page-template.php'] = 'Home page';
  $templates['templates/page-templates/blog-page-template.php'] = 'Blog page';
  $templates['templates/page-templates/review-page-template.php'] = 'Review page';
  $templates['templates/page-templates/contact-page-template.php'] = 'Contacts page';
  $templates['templates/page-templates/about-page-template.php'] = 'About page';
  $templates['templates/page-templates/licenses-and-certificates-page-template.php'] = 'Licenses and Certificates page';
  $templates['templates/page-templates/privacy-policy-page-template.php'] = 'Privacy Policy page';
  $templates['templates/page-templates/cookies-policy-page-template.php'] = 'Cookies Policy page';

  return $templates;
}
add_filter('theme_page_templates', 'add_custom_page_templates');

// remove standart text fields from page templates
function remove_editor_for_specific_page_template()
{
  global $pagenow;


  if ($pagenow !== 'post.php' && $pagenow !== 'post-new.php') {

    return;
  }


  if (isset($_GET['post'])) {
    $post_id = $_GET['post'];
  } elseif (isset($_POST['post_ID'])) {
    $post_id = $_POST['post_ID'];
  } else {

    return;
  }

  $template_file = get_post_meta($post_id, '_wp_page_template', true);

  $templates_to_remove_editor = array(
    'templates/page-templates/home-page-template.php',
    'templates/page-templates/blog-page-template.php',
    'templates/page-templates/review-page-template.php',
    'templates/page-templates/contact-page-template.php',
    'templates/page-templates/about-page-template.php',
    'templates/page-templates/licenses-and-certificates-page-template.php',
    'templates/page-templates/privacy-policy-page-template.php',
    'templates/page-templates/cookies-policy-page-template.php'
  );


  if (in_array($template_file, $templates_to_remove_editor)) {
    remove_post_type_support('page', 'editor');
  }
}
add_action('add_meta_boxes', 'remove_editor_for_specific_page_template', 10);

function remove_textarea_for_custom_post_types()
{
  remove_post_type_support('casino', 'editor');
  remove_post_type_support('blog-live-post', 'editor');
}
add_action('init', 'remove_textarea_for_custom_post_types');



// register widgets
function my_theme_widgets_init()
{
  register_sidebar(array(
    'name'          => __('Footer logo widget', 'Bahisbey theme'),
    'id'            => 'footer-logo-widget',
    'description'   => __('Add widgets here to appear in your sidebar.', 'my-theme'),
    'before_widget' => '<div id="%1$s" class="widget %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h2 class="footer-logo-widget-title">',
    'after_title'   => '</h2>',
  ));
}
add_action('widgets_init', 'my_theme_widgets_init');


// get footer post Id

function get_footer_content_post_id()
{
  $footer_content_query = new WP_Query(array(
    'post_type' => 'footer-content',
    'posts_per_page' => 1,
  ));

  if ($footer_content_query->have_posts()) {
    $footer_content_query->the_post();
    $post_id = get_the_ID();
    wp_reset_postdata();

    return $post_id;
  }

  return null;
}

// get titles for blog live post navigation
function create_block_titles_arr($arr)
{
  $block_titles_arr = [];

  foreach ($arr as $block_arr) {
    foreach ($block_arr as $index => $title) {
      if ($index === 'block_title') {
        array_push($block_titles_arr, trim($title));
      }
    }
  }

  return $block_titles_arr;
}

function allow_webp_uploads($mime_types)
{
  $mime_types['webp'] = 'image/webp';
  return $mime_types;
}
add_filter('upload_mimes', 'allow_webp_uploads');
