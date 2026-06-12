<?php
/**
 * Template part for displaying posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package ajinomoto
 */

?>

<article id="recipe-<?php the_ID(); ?>" <?php post_class(); ?>>

<?php

  $group_single = get_field('group_recipe_single', 'option');
  $hide_discover_more = $group_single['hide_discover_more'];
  // Detail

  get_template_part(
    'template-parts/partials/recipes/recipe-details/recipe', 'detail',
  );

  // Ingredients
  get_template_part(
    'template-parts/partials/recipes/recipe-details/ingrediants',
  );

  // Direction
  get_template_part(
    'template-parts/partials/recipes/recipe-details/direction',
  );

    // Featured Brand
  get_template_part(
    'template-parts/partials/recipes/recipe-details/featured', 'brand',
    ['content' => $group_single['shop_the_product']]
  );

      //Discover More
  if (!$hide_discover_more){
    get_template_part(
      'template-parts/partials/recipes/recipe-details/discover', 'more',
    );
  }

  ?>


</article><!-- #post-## -->
