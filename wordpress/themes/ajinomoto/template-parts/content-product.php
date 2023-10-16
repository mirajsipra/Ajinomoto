
<?php
/**
 * Template part for displaying posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package ajinomoto
 */

?>

<article id="product-<?php the_ID(); ?>" <?php post_class(); ?>>

  <?php

  $group_single = get_field('group_product_single', 'option');

  // Product Detail
  get_template_part(
    'template-parts/partials/products/product-details/product', 'detail',
  );

  // Product Accordion
  get_template_part(
    'template-parts/partials/products/product-details/accordion',
  );

  // How To USe
  get_template_part(
    'template-parts/partials/products/product-details/how-to-use', '',
    ['content' => $group_single['how_to_use']]
  );

  // Featured Recipe
  get_template_part(
    'template-parts/partials/products/product-details/featured-recipe', '',
    ['content' => $group_single['featured_recipes']]
  );

  // Related Product

  get_template_part(
    'template-parts/partials/products/product-details/recomended', 'product',
    ['content' => $group_single['related_products']]
  );

?>
  
</article><!-- #post-## -->