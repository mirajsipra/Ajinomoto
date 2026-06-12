<?php
/**
 * Custom functions that act independently of the theme templates.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package ajinomoto
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function ajinomoto_body_classes( $classes ) {
	// Adds a class of group-blog to blogs with more than 1 published author.
	if ( is_multi_author() ) {
		$classes[] = 'group-blog';
	}

	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	return $classes;
}
add_filter( 'body_class', 'ajinomoto_body_classes' );


function add_transparent_header_class_to_body() {
	// Check if the ACF field is true
	if (get_field('transparent_header')) {
		// Add the class to the body tag
		add_filter('body_class', function ($classes) {
			$classes[] = 'transparent-header';
			return $classes;
		});
	}
  }
  add_action('wp', 'add_transparent_header_class_to_body');

  function disable_gutenberg_for_post_type() {
    if (get_current_screen()->post_type === 'post') {
        remove_post_type_support('post', 'editor');
    }
  }
 add_action('current_screen', 'disable_gutenberg_for_post_type');

