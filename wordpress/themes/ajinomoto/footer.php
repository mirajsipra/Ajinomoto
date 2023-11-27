<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ajinomoto
 */

?>

<footer class="site-footer">
  <div class="container">
    <div class="row">
      
        <?php
        echo '<div class="col-xl-9 col-12"><div class="row site-footer--links-row">';
          if ( $logo = get_field('footer_logo', 'option')){
            echo '<div class="col col-12"><div class="site-footer__logo mb-4 pb-3 mb-xl-0 pb-xl-0"><a href="' . get_site_url() . '">';
            echo wp_get_attachment_image($logo, 'full', false, ['class'=> 'full']);
            echo '</a></div></div>';
          }
          
          // Footer Menu
          $menu_locations = array('brands', 'products', 'food', 'about');
          foreach ($menu_locations as $location) {
            if (has_nav_menu($location)) {

              $menu_object = wp_get_nav_menu_object(get_nav_menu_locations()[$location]);
              $order_classes = ($location === 'products') ? 'order-1 order-lg-0' : ''; 
              
              echo '<div class="col col-lg-3 col-6 ' . esc_attr($order_classes) . '">';
              echo '<div class="site-footer__links">';

              if ($menu_object) {
                if($menu_object->name === 'Food Service'){

                }else {
                  
                  echo '<h6>' . esc_html($menu_object->name) . '</h6>';
                }
                echo '<ul class="list-reset">';
                $menu_items = wp_get_nav_menu_items($menu_object->term_id);
                foreach ($menu_items as $menu_item) {
                  echo '<li><a href="' . esc_url($menu_item->url) . '">' . esc_html($menu_item->title) . '</a></li>';
                }
                echo '</ul>';
              }

              $about_info = get_field('about_us_description', 'option');
              if ($location === 'about' && $about_info) {
                echo '<a class="north-america" href="https://www.ajinomotofoods.com/">' . $about_info . '</a>';
              }
              echo '</div>';
              echo '</div>';
            }
          }
        echo '</div></div>';

        // Newsletter Section
        if ($newsletter = get_field('newsletter', 'option')){

          echo '<div class="col-xl-3 col-12"><div class="site-footer__newsletter mt-3 mt-xl-0">';
          if ($heading = $newsletter['heading']){
            echo '<h6 class="h6-lg">' . $heading . '</h6>';
          }
          if ($description = $newsletter['description']){
            echo '<p">' . $description . '</p>';
          }
          
          if ($form_id = $newsletter['select_form']){
            echo '<div class="newsletter-block">';
            echo do_shortcode(' [contact-form-7 id="' . $form_id . '"] ');
            echo '</div>';
          }
          echo '</div></div>';

        }
        ?>
   
    </div>
    <div class="site-footer__bottom text-lg-center">
      <?php 

        // Social Media
        if (have_rows('social_media_profiles', 'option')) {
          echo '<div class="social-links"><ul class="list-reset d-flex justify-content-lg-center">';

          while (have_rows('social_media_profiles', 'option')) {
            the_row();

            $icon = get_sub_field('icon');
            $link = get_sub_field('link');

            if (get_sub_field('open_in_the_new_window')) {
              $target = 'target="_blank"';
            }

            echo '<li><a href="' . esc_url($link) . '"' . $target . 'class="d-block">';
            echo get_template_part('template-parts/svgs/svg-icon', $icon);
            echo '</a></li>';
          }

          echo '</ul></div>';
        }
        
        // Footer Menu
        if (has_nav_menu('footer')) {
          echo '<div class="policy-links mt-lg-4"><ul class="list-reset d-flex flex-wrap justify-content-lg-center">';
          wp_nav_menu(array(
            'theme_location' => 'footer',
            'container' => false, 
            'items_wrap' => '%3$s', 
          ));
          echo '</ul></div>';
        }
        
      ?>
      <div class="copyrights mt-2">
        <p> <?php the_field('copyright_text', 'option'); ?></p>
      </div>
    </div>
  </div>
</footer>


  <?php wp_footer(); ?>
  <?php the_field('code_before_body_ending_tag', 'option'); ?>


</body>
</html>
