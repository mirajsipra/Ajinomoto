<?php
/**
 * Template part for displaying posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package ajinomoto
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

<?php

  $group_single = get_field('group_post_single', 'option');

 

  // Detail
  get_template_part(
    'template-parts/partials/news/news-details/news', 'detail',
  );

  // Featured Brand
  get_template_part(
    'template-parts/partials/news/news-details/featured', 'brand',
    ['content' => $group_single['shop_the_product']]
  );

  // Discover More
  get_template_part(
    'template-parts/partials/news/news-details/discover', 'more',
    ['content' => $group_single['discover_more']]
  );


?>

</article><!-- #post-## -->
