<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img'])) {
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
  }
  $brands = get_field('brands');

  ?>

  <section class="our-brands" style="background-image: url(<?php the_field('background'); ?>)">
    <?php
    echo '<div class="container">';
    // Heading
    if ($heading = get_field('heading')) {
      echo '<div class="title-block text-white">';
      echo '<h2>' . esc_html($heading) . '</h2>';
      echo '</div>';
    }

    // Brands
    if ($brands) {
      echo '<div class="row gx-3">';

      foreach ($brands as $brand) {
        $term_id = $brand['brand'];
        $brand_link = $brand['link'];
        $term = get_term($term_id);
        $image = get_field('term_image', $term);
        
        if ($brand)  {
          echo '<div class="col-lg-3 col-md-6 py-md-3"><div class="our-brands__block"><div class="our-brands__block--inner bg-white">';

          // Title
          echo '<h4>' . esc_html($term->name) . '</h4>';
  
          // Description
          if ($term->description) {
           echo '<p>' . esc_html($term->description) . '</p>';
          }
          // Imaege
          if ($image) {
            echo '<div class="image-wrapper">';
            echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
            echo '</div>';
          }
  
          // Button
          if ($brand_link) {
            echo '<div class="btn-wrapper mt-auto">';
            echo '<a href="' . $brand_link . '" class="btn btn-secondary btn-sm">' . __('Learn More', 'ajinomoto') . '</a>';
            echo '</div>';
          }
  
          echo '</div></div></div>';
        }
       
      }

      echo '</div>';
    }


    if ($pattern = get_field('pattern')) {
      echo '<div class="our-brands--bottom-image"><div class="image-ratio image-ratio--square image-ratio--contain">';
      echo wp_get_attachment_image($pattern, 'full', false, ['class' => 'full']);
      echo '</div></div>';
    }

    ?>
  </section>

  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>