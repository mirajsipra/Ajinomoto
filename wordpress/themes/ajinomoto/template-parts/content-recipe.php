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
  get_template_part('/template-parts/partials/recipes/recipe-details/recipe', 'detail');
  get_template_part('/template-parts/partials/recipes/recipe-details/ingrediants');
  get_template_part('/template-parts/partials/recipes/recipe-details/direction');
  get_template_part('/template-parts/partials/recipes/recipe-details/featured', 'brand');
  get_template_part('/template-parts/partials/recipes/recipe-details/discover', 'more');

  ?>


</article><!-- #post-## -->
