<?php

function product_post_type()
{
  $labels = array(
    'name' => __('Products', 'lom'),
    'name_admin_bar' => __('Product', 'lom'),
    'menu_name' => __('Products', 'lom'),
    'singular_name' => __('Product', 'lom'),
    'add_new' => __('Add New', 'Product', 'lom'),
    'add_new_item' => __('Add New Product', 'lom'),
    'new_item' => __('New', 'Product', 'lom'),
    'edit_item' => __('Edit Product', 'lom'),
    'view_items' => __('View Products', 'lom'),
    'view_item' => __('View Product', 'lom'),
    'search_items' => __('Search Product', 'lom'),
    'all_items' => __('All Products', 'lom'),
    'not_found' => __('No Product found', 'lom'),
    'not_found_in_trash' => __('No Product found in trash', 'lom'),
  );

  $ags = array(
    'labels' => $labels,
    'public' => true,
    'publicly_queryable' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'query_var' => true,
    'capability_type' => 'post',
    'hierarchical' => true,
    'has_archive' => true,
    'rewrite' => [
      'slug' => 'products',
      'with_front' => true,
    ],
    'menu_position' => null,
    'exclude_from_search' => false,
    'show_in_rest' => false,
    'supports' => array('title', 'editor', 'thumbnail', 'custom-fields', 'revisions', 'excerpt'),
  );

  register_post_type('product', $ags);

  register_taxonomy(
    'product_type',
    'product',
    array(
      'labels' => array(
        'name' => 'Types',
        'add_new_item' => 'Add New Type',
        'new_item_name' => "New Type"
      ),
      'rewrite' => [
        'slug' => 'product-type',
      ],
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
    )
  );

  register_taxonomy(
    'product_brand',
    'product',
    array(
      'labels' => array(
        'name' => 'Brands',
        'add_new_item' => 'Add New brand',
        'new_item_name' => "New brand"
      ),
      'rewrite' => [
        'slug' => 'product-brand',
      ],
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
    )
  );

}
add_action('init', 'product_post_type', 0);