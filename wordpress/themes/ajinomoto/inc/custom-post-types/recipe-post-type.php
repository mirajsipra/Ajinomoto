<?php

function recipe_post_type()
{
  $labels = array(
    'name' => __('Recipes', 'ajinomot'),
    'name_admin_bar' => __('Recipe', 'ajinomot'),
    'menu_name' => __('Recipes', 'ajinomot'),
    'singular_name' => __('Recipe', 'ajinomot'),
    'add_new' => __('Add New', 'Recipe', 'ajinomot'),
    'add_new_item' => __('Add New Recipe', 'ajinomot'),
    'new_item' => __('New', 'Recipe', 'ajinomot'),
    'edit_item' => __('Edit Recipe', 'ajinomot'),
    'view_items' => __('View Recipes', 'ajinomot'),
    'view_item' => __('View Recipe', 'ajinomot'),
    'search_items' => __('Search Recipe', 'ajinomot'),
    'all_items' => __('All Recipes', 'ajinomot'),
    'not_found' => __('No Recipe found', 'ajinomot'),
    'not_found_in_trash' => __('No Recipe found in trash', 'ajinomot'),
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
      'slug' => 'recipes',
      'with_front' => true,
    ],
    'menu_position' => null,
    'exclude_from_search' => false,
    'show_in_rest' => false,
    'supports' => array('title','thumbnail', 'custom-fields', 'revisions'),
  );

  register_post_type('recipe', $ags);

  
  register_taxonomy(
    'recipe_cuisine',
    'recipe',
    array(
      'labels' => array(
        'name' => 'Cuisine',
        'add_new_item' => 'Add New Cuisine',
        'new_item_name' => "New Cuisine"
      ),
      'rewrite' => true,
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
      
    )
  );
  register_taxonomy(
    'recipe_complexity',
    'recipe',
    array(
      'labels' => array(
        'name' => 'Complexity',
        'add_new_item' => 'Add New Complexity',
        'new_item_name' => "New Complexity"
      ),
      'rewrite' => true,
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
    )
  );
  
  register_taxonomy(
    'recipe_type',
    'recipe',
    array(
      'labels' => array(
        'name' => 'Type',
        'add_new_item' => 'Add New Type',
        'new_item_name' => "New Type"
      ),
      'rewrite' => true,
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
    )
  );
  register_taxonomy(
    'recipe_preparation',
    'recipe',
    array(
      'labels' => array(
        'name' => 'Preparation',
        'add_new_item' => 'Add New Preparation',
        'new_item_name' => "New Preparation"
      ),
      'rewrite' => [
        'slug' => 'recipe-preparation',
      ],
      'show_ui' => true,
      'show_admin_column' => true,
      'hierarchical' => true
    )
  );
}
add_action('init', 'recipe_post_type', 0);