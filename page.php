<?php 
get_header();

$current_page = get_post();
$home = 'home';
$blog = 'blog';
$review = 'review';
$contacts = 'contacts';
$about = 'about';

$templates_arr = [$home, $blog, $review, $contacts, $about];
$post_name = strtolower(trim($current_page->post_name));

if ($post_name === $home) {
  get_template_part('/templates/page-templates/home-page-template');
}

if ($post_name === $blog) {
  get_template_part('/templates/page-templates/blog-page-template');
}

if ($post_name === $review) {
  get_template_part('/templates/page-templates/review-page-template');
}

if ($post_name === $contacts) {
  get_template_part('/templates/page-templates/contact-page-template');
}

if ($post_name === $about) {
  get_template_part('/templates/page-templates/about-page-template');
}

if (!in_array($post_name, $templates_arr)) {
  get_template_part('/templates/page-templates/review-page-template');
}

get_footer(); 
?>
