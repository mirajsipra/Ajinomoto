<?php

function recipe_post_type()
{
  $labels = array(
    'name' => __('Recipes', 'lom'),
    'name_admin_bar' => __('Recipe', 'lom'),
    'menu_name' => __('Recipes', 'lom'),
    'singular_name' => __('Recipe', 'lom'),
    'add_new' => __('Add New', 'Recipe', 'lom'),
    'add_new_item' => __('Add New Recipe', 'lom'),
    'new_item' => __('New', 'Recipe', 'lom'),
    'edit_item' => __('Edit Recipe', 'lom'),
    'view_items' => __('View Recipes', 'lom'),
    'view_item' => __('View Recipe', 'lom'),
    'search_items' => __('Search Recipe', 'lom'),
    'all_items' => __('All Recipes', 'lom'),
    'not_found' => __('No Recipe found', 'lom'),
    'not_found_in_trash' => __('No Recipe found in trash', 'lom'),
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
      'rewrite' => [
        'slug' => 'recipe-cuisine',
      ],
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
      'rewrite' => [
        'slug' => 'recipe-complexity',
      ],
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
      'rewrite' => [
        'slug' => 'recipe-type',
      ],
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