<?php

function food_post_type()
{
  $labels = array(
    'name' => __('Food Services', 'ajinomoto'),
    'name_admin_bar' => __('Food', 'ajinomoto'),
    'menu_name' => __('Food Services', 'ajinomoto'),
    'singular_name' => __('Food', 'ajinomoto'),
    'add_new' => __('Add New', 'Food', 'ajinomoto'),
    'add_new_item' => __('Add New Food', 'ajinomoto'),
    'new_item' => __('New', 'Food', 'ajinomoto'),
    'edit_item' => __('Edit Food', 'ajinomoto'),
    'view_items' => __('View Food Services', 'ajinomoto'),
    'view_item' => __('View Food', 'ajinomoto'),
    'search_items' => __('Search Food', 'ajinomoto'),
    'all_items' => __('All Food Services', 'ajinomoto'),
    'not_found' => __('No Food found', 'ajinomoto'),
    'not_found_in_trash' => __('No Food found in trash', 'ajinomoto'),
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
      'slug' => 'food-service',
      'with_front' => true,
    ],
    'menu_position' => null,
    'exclude_from_search' => false,
    'show_in_rest' => false,
    'supports' => array('title', 'thumbnail', 'custom-fields', 'excerpt'),
  );

  register_post_type('food', $ags);

  register_taxonomy(
    'food_type',
    'food',
    array(
      'labels' => array(
        'name' => 'Types',
        'add_new_item' => 'Add New Type',
        'new_item_name' => "New Type"
      ),
      'rewrite' => [
        'slug' => 'food-type',
      ],
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
    )
  );

  register_taxonomy(
    'food_brand',
    'food',
    array(
      'labels' => array(
        'name' => 'Brands',
        'add_new_item' => 'Add New brand',
        'new_item_name' => "New brand"
      ),
      'rewrite' => [
        'slug' => 'Food-brand',
      ],
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
    )
  );

}
add_action('init', 'food_post_type', 0);