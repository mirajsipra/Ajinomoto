<?php 
$featured_product = get_field('featured_product');
if (!empty($featured_product) && !$featured_product['hide_section'] ) :
  $product = $featured_product['product'];
  $shop_now_link = $featured_product['shop_now_url'];
  $hide_pattern = $featured_product['hide_pattern']
?>

<section class="brand-featured bg-red">
  <div class="container">
    <div class="brand-featured__inner text-white">
      <?php

      // Heading

        echo '<div class="brand-featured__title">';
        echo '<h2 class="font-retail">' . __('Featured Product', 'ajinomoto') . '</h2>';
        echo '</div>';


      if ($product) {
        // Featured Image
        if (has_post_thumbnail($product)) {
          echo '<div class="brand-featured__image"><div class="image-wrapper"><div class="image-ratio image-ratio--square">';
          echo wp_get_attachment_image(get_post_thumbnail_id($product), 'full', false, ['class' => 'full']);
          echo '</div></div></div>';
        }

        echo '<div class="brand-featured__content">';
          // Title
          echo '<h4>' . $product->post_title . '</h4>';

          // Description
          if ($description = get_field('description_product_description', $product)) {
            echo '<p>' . $description . '</p>';
          }

          // Button
          echo '<div class="btn-wrapper">';
          if ($shop_now_link) {
            echo '<a href="' . $shop_now_link . '" class="btn btn-black">' . __('Shop Now', 'ajinomoto') . '</a>';
          }
          echo '<a href="' . get_the_permalink($product) . '" class="btn btn-white">' . __('View Product', 'ajinomoto') . '</a>';
          echo '</div>';

        echo '</div>';
      }
      ?>

    </div>
  </div>

  <?php if (!$hide_pattern): ?>
    <div class="brand-featured__pattern">
      <div class="image-ratio image-ratio--square">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/bg-pattern.png" alt="">
      </div>
    </div>
  <?php endif; ?>
</section>
<?php endif; ?>