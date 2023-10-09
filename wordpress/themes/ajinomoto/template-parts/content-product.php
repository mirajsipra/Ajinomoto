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
  get_template_part('/template-parts/partials/products/product-details/product', 'detail');
  get_template_part('/template-parts/partials/products/product-details/accordion');
  get_template_part('/template-parts/partials/products/product-details/how-to-use');
  get_template_part('/template-parts/partials/products/product-details/featured', 'recipe');
  get_template_part('/template-parts/partials/products/product-details/recomended', 'product');
  ?>
  
</article><!-- #post-## -->