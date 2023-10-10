<?php
/**
 * ajinomoto functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ajinomoto
 */

// Inline Font Awesome SVG files instead of Webfont (performance improvement)
require get_template_directory() . '/inc/fontawesome-svg.php';

// Menu registration (available in Appearance menu item)
require get_template_directory() . '/inc/menu-registration.php';

// WordPress functionality setup
require get_template_directory() . '/inc/wordpress-functionality-setup.php';

// AJAX Load More
require get_template_directory() . '/inc/ajax-load-more.php';

// Enqueue scripts and styles
require get_template_directory() . '/inc/scripts-and-styles.php';

// Settings Pages
require get_template_directory() . '/inc/settings-pages.php';

// Custom template tags for this theme.
require get_template_directory() . '/inc/template-tags.php';

// Custom functions that act independently of the theme templates.
require get_template_directory() . '/inc/extras.php';

// WordPress improvements - SVG support, slug in body class,
require get_template_directory() . '/inc/wordpress-improvements.php';

// Additional image sizes
require get_template_directory() . '/inc/image-sizes.php';

// Helper functions - Generate phone number, remove protocol from link, excerpt,
// content, create slug from string
require get_template_directory() . '/inc/helper-functions.php';

// Shortcodes - current year, copyright year,
require get_template_directory() . '/inc/shortcodes.php';

// Favicon
require get_template_directory() . '/inc/favicon-inject.php';

// ACF improvements and compatibility functions
require get_template_directory() . '/inc/acf-improvements.php';

// Gutenberg Blocks Loader
require get_template_directory() . '/inc/loader-blocks.php';

// Gutenberg helper functions like spacing calculations, visibility etc.
require get_template_directory() . '/inc/gutenberg-helper-functions.php';

// Rich Snippets
require get_template_directory() . '/inc/rich-snippets.php';

// Wordpress Nav Walker
require get_template_directory() . '/inc/wordpress-menu-nav-walker.php';

// Custom Post Type
require get_template_directory() . '/inc/custom-posts-type-init.php';

// function filter_recipes_callback() {
//     // Retrieve selected taxonomy values from the AJAX request
//     $selected_values = $_POST['selectedValues'];
  
//     $args = array(
//       'post_type' => 'product',
//       'posts_per_page' => -1,
//       'tax_query' => array(
//         'relation' => 'AND',
//       ),
//     );
  
//     // Build the tax_query based on selected values
//     foreach ($selected_values as $taxonomy_name => $selected_terms) {
//       if (!empty($selected_terms)) {
//         $args['tax_query'][] = array(
//           'taxonomy' => $taxonomy_name,
//           'field' => 'slug',
//           'terms' => $selected_terms,
//         );
//       }
//     }
  
//     $recipes = new WP_Query($args);
  
//     if ($recipes->have_posts()):
//       while ($recipes->have_posts()):
//         $recipes->the_post();
//         // Display recipe content here
//         the_title();
//         // Add other recipe information you want to display
//       endwhile;
//     else:
//       echo 'No recipes found.';
//     endif;
  
//     wp_reset_postdata();
  
//     die();
//   }
  
//   add_action('wp_ajax_filter_recipes', 'filter_recipes_callback');
//   add_action('wp_ajax_nopriv_filter_recipes', 'filter_recipes_callback');
  