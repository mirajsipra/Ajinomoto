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
  $brands = [];

  if (get_field('data_type') == 'custom') {
    while (have_rows('brands')) {
      the_row();
      $brands[] = get_sub_field('brand');
    }
  } else {
    $args = [
      'post_type' => 'brand',
      'posts_per_page' => -1,
    ];

    $brands_query = new WP_Query($args);
    while ($brands_query->have_posts()) {
      $brands_query->the_post();
      $brands[] = get_the_ID();
    }
  }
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

      foreach ($brands as $brand_id) {
        echo '<div class="col-lg-3 col-md-6 py-md-3"><div class="our-brands__block"><div class="our-brands__block--inner bg-white">';

        // Title
        echo '<h4>' . get_the_title($brand_id) . '</h4>';

        // Excerpt
        echo '<p>' . get_the_excerpt($brand_id) . '</p>';

        // Imaege
        if (has_post_thumbnail($brand_id)) {
          echo '<div class="image-wrapper">';
          echo wp_get_attachment_image(get_post_thumbnail_id($brand_id), 'full', false, ['class' => 'full']);
          echo '</div>';
        }

        // Button
        echo '<div class="btn-wrapper mt-auto">';
        echo '<a href="' . get_the_permalink($brand_id) . '" class="btn btn-secondary btn-sm">' . __('Learn More', 'ajinomoto') . '</a>';
        echo '</div>';

        echo '</div></div></div>';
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