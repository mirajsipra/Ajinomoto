<?php
/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ajinomoto
 */

?><!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<link rel="profile" href="http://gmpg.org/xfn/11">
<?php the_field('code_in_header_area', 'option'); ?>
<?php wp_head(); ?>
<script>(function(H){H.className=H.className.replace(/\bno-js\b/,'js')})(document.documentElement)</script> <?php /* Detect if JavaScript is enabled and change class in html element */ ?>
<?php theme_rich_snippets(); ?>
</head>

<body <?php if(defined('WP_DEBUG') && true === WP_DEBUG) { body_class('show-screen-size'); } else { body_class(); } ?>>
<?php the_field('code_after_body_opening_tag', 'option'); ?>
<!--[if lt IE 11]>
<div class="browserupgrade"><?php the_field('notice_for_outdated_browsers', 'option'); ?></div>
<![endif]-->


<header class="site-header">
  <div class="container">
    <nav class="navbar navbar-expand-lg justify-content-between p-0 position-static">
      <?php 
      $site_logo = get_field('logo', 'option');

      if ($site_logo){
        echo '<a class="site-logo p-0" href="' . get_site_url() . '">';
        echo wp_get_attachment_image($site_logo , 'full', false, ['class' => 'full']);
        echo '</a>';
      }
      ?>
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation"
        aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation">
        <?php get_template_part('template-parts/svgs/svg-icon', 'humberger'); ?>
      </button>
      <div class="collapse navbar-collapse" id="siteNavigation">
        <div class="navbar-nav-wrapper w-100 d-flex align-items-lg-center justify-content-between">
          
        <?php
          if (has_nav_menu('primary')) {
            echo wp_nav_menu(
              [
                'theme_location' => 'primary',
                'menu_class' => 'navbar-nav',
                'container' => 'ul',
                'walker' => new Header_Nav_Menu()
              ]
            );
          }

          if ($button = get_field('button_shop', 'option')){
            $target = ($button['target']) ? 'target="blank"' : '' ;
            echo ' <div class="btn-wrapper d-none d-lg-block"><a href="' . $button['url'] . '" class="btn btn-primary" ' . $target . '>' . $button['title'] . '</a></div>';
          }

          ?>
         
        </div>
      </div>
    </nav>
  </div>
</header>



