<?php

function brand_post_type()
{
  $labels = array(
    'name' => __('Brands', 'ajinomoto'),
    'name_admin_bar' => __('Brand', 'ajinomoto'),
    'menu_name' => __('Brands', 'ajinomoto'),
    'singular_name' => __('Brand', 'ajinomoto'),
    'add_new' => __('Add New', 'Brand', 'ajinomoto'),
    'add_new_item' => __('Add New Brand', 'ajinomoto'),
    'new_item' => __('New', 'Brand', 'ajinomoto'),
    'edit_item' => __('Edit Brand', 'ajinomoto'),
    'view_items' => __('View Brands', 'ajinomoto'),
    'view_item' => __('View Brand', 'ajinomoto'),
    'search_items' => __('Search Brand', 'ajinomoto'),
    'all_items' => __('All Brands', 'ajinomoto'),
    'not_found' => __('No Brand found', 'ajinomoto'),
    'not_found_in_trash' => __('No Brand found in trash', 'ajinomoto'),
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
      'slug' => 'brands',
      'with_front' => true,
    ],
    'menu_position' => null,
    'exclude_from_search' => true,
    'show_in_rest' => false,
    'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
  );

  register_post_type('brand', $ags);

  register_taxonomy(
    'brand_cat',
    'brand',
    array(
      'labels' => array(
        'name' => 'Categories',
        'add_new_item' => 'Add New category',
        'new_item_name' => "New category"
      ),
      'rewrite' => [
        'slug' => 'brand-category',
      ],
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
    )
  );

}
add_action('init', 'brand_post_type', 0);