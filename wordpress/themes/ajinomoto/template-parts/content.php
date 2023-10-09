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
  get_template_part('/template-parts/partials/news/news-details/news', 'detail');
  get_template_part('/template-parts/partials/news/news-details/featured', 'brand');
  get_template_part('/template-parts/partials/news/news-details/how-to-use');

  ?>

</article><!-- #post-## -->
