<?php

// Add Custom Blocks Panel in Gutenberg
function custom_block_categories( $categories, $post ) {
    return array_merge(
        $categories,
        array(
            array(
                'slug' => 'project',
                'title' => __( 'ajinomoto', 'css-gutenberg-blocks' ),
            ),
        )
    );
}
add_filter( 'block_categories_all', 'custom_block_categories', 10, 2 );

function register_acf_block_types() {
    
  // Block Loop
  $blocks = [
    [
      'name'               => 'hero',
      'title'              => 'Hero',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'hero-inner-page',
      'title'              => 'Hero Inner Page',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'hero-about',
      'title'              => 'Hero About',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'hero-brand',
      'title'              => 'Hero Brand',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'product-type',
      'title'              => 'Product Types',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'featured-products',
      'title'              => 'Featured Products',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'content-with-background',
      'title'              => 'Content With Background',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'product-brands',
      'title'              => 'Product Brands',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'product-filter',
      'title'              => 'Product Filter',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'testimonials',
      'title'              => 'Testimonials',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'content-with-image',
      'title'              => 'Content With Image',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'insta-feeds',
      'title'              => 'Insta Feeds',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'brand-info-about',
      'title'              => 'Brand Info About',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'single-brand-detail',
      'title'              => 'Single Brand Detail',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'content-with-full-image',
      'title'              => 'Content With Full Image',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'faq',
      'title'              => 'Faq',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'why-choose-us',
      'title'              => 'Why Choose Us',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'customer-care',
      'title'              => 'Customer Care',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'get-in-touch',
      'title'              => 'Get In Touch',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'store-locator',
      'title'              => 'Store Locator',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'brand-story',
      'title'              => 'Brand Story',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'recommended-products',
      'title'              => 'Recommended Products',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'brand-detail',
      'title'              => 'Brand Detail',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'brand-featured',
      'title'              => 'Brand Featured',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'product-usage',
      'title'              => 'Product Usage',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
      'name'               => 'featured-recipes',
      'title'              => 'Featured Recipes',
      'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
      'block_preview_img'  => 'block.jpg'
    ],
    [
        'name'               => 'generic-content',
        'title'              => 'Generic Content',
        'category'           => ['custom-theme', 'ajinomoto', 'acf-theme' ],
        'block_preview_img'  => 'block.jpg'
      ],
    
  ];


  foreach ($blocks as $block ) {
    acf_register_block_type(array(
      'name'              => $block['name'],
      'title'             => sprintf(__('Ajinomoto %s', 'Ajinomoto'), $block['title']),
      'description'       => sprintf(__('Ajinomoto %s block', 'Ajinomoto'), $block['title']),
      'render_template'   => "template-parts/blocks/{$block['name']}/block-{$block['name']}.php",
      'category'          => 'project',
      'icon'              => '',
      'align'             => 'full',
      'mode'              => 'preview',
      'supports'          => array(
          'align' => array('full'),
          'mode'  => false,
          'anchor' => true,
          'jsx' => true
      ),
      'enqueue_assets' 	=> function(){
        wp_enqueue_style('admin-acf-blocks', get_template_directory_uri() . '/assets/css/admin-acf-blocks.css', array(), filemtime(get_template_directory() . '/assets/css/admin-acf-blocks.css'));
      }
    ));
  }
}

// Check if function exists and hook into setup.
if( function_exists('acf_register_block_type') ) {
    add_action('acf/init', 'register_acf_block_types');
}

add_action('acf/validate_save_post', 'ct_validate_save_post', 5);
function ct_validate_save_post() {
  // bail early if no $_POST
  foreach ($_POST as $key => $value) {
    if (strpos($key, 'acf') === 0) {
      if (!empty($_POST[$key])) {
        acf_validate_values($_POST[$key], $key);
      }
    }
  }
}