
<?php
/**
 * Template part for displaying posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package ajinomoto
 */

?>

<article id="food-<?php the_ID(); ?>" <?php post_class(); ?>>

  <?php

  $group_single = get_field('group_food_single', 'option');

  // Product Detail
  get_template_part(
    'template-parts/partials/foods/food-details/food', 'detail',
  );

  // Product Accordion
  get_template_part(
    'template-parts/partials/foods/food-details/accordion',
  );

  // How To USe
  get_template_part(
    'template-parts/partials/foods/food-details/how-to-use',
  );

  // Featured Recipe
  get_template_part(
    'template-parts/partials/foods/food-details/featured-recipe',
  );

  // Related Product

  get_template_part(
    'template-parts/partials/foods/food-details/recomended', 'foods',
    ['content' => $group_single['related_foods']]
  );

?>
  
</article><!-- #post-## -->