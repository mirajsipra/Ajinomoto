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
  
  $products = [];
  
  if (get_field('data_type') == 'custom') {
      while (have_rows('products')) {
          the_row();
          $products[] = get_sub_field('product');
      }
  } else {
      $args = [
          'post_type' => 'product',
          'posts_per_page' => -1,
      ];
  
      $products_query = new WP_Query($args);
      while ($products_query->have_posts()) {
          $products_query->the_post();
          $products[] = get_the_ID();
      }
  }
  ?>
  
  <section class="featured-collection">
      <?php
      // Heading

      if ($heading = get_field('heading')) {
        echo '<div class="container"><div class="title-block text-center">';
        echo '<h2 class="text-primary">' . esc_html($heading) . '</h2>';
        echo '</div></div>';
      }
  
      // Products Hover Images
      $gallery = get_field('banner_images');
      if (!empty($gallery)) {
        echo '<div class="featured-collection__images-wrapper">';
          foreach ($gallery as $image) {
            if ($image) {
              echo '<div class="image-wrapper">';
              echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
              echo '</div>';
            }
          }
        echo '</div>';
      }
  
      if (empty($products)) {
        return;
      }
      ?>
  
      <div class="featured-collection--swiper bg-yellow">
          <div class="swiper-init swiper">
              <div class="swiper-wrapper">
                <?php foreach ($products as $product_id) : ?>
                <div class="swiper-slide">
                    <div class="featured-collection__block">
                        <div class="featured-collection__block__inner">
                            <?php
                            if (has_post_thumbnail($product_id)) {
                              echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square image-ratio--contain">';
                              echo wp_get_attachment_image(get_post_thumbnail_id($product_id), 'full', false, ['class' => 'full']);
                              echo '</div></div>';
                            }
                            ?>
                            <div class="product-meta">
                                <h5 class="font-helvetica font-bold mb-3"><?php echo get_the_title($product_id); ?></h5>
                                <div class="btn-wrapper mt-4">
                                <a href="<?php echo esc_url(get_permalink($product_id)); ?>" class="btn btn-secondary"><?php echo __('View Product', 'ajinomoto'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php foreach ($products as $product_id) : ?>
                <div class="swiper-slide">
                    <div class="featured-collection__block">
                        <div class="featured-collection__block__inner">
                            <?php
                            if (has_post_thumbnail($product_id)) {
                              echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square image-ratio--contain">';
                              echo wp_get_attachment_image(get_post_thumbnail_id($product_id), 'full', false, ['class' => 'full']);
                              echo '</div></div>';
                            }
                            ?>
                            <div class="product-meta">
                                <h5 class="font-helvetica font-bold mb-3"><?php echo get_the_title($product_id); ?></h5>
                                <div class="btn-wrapper mt-4">
                                <a href="<?php echo esc_url(get_permalink($product_id)); ?>" class="btn btn-secondary"><?php echo __('View Product', 'ajinomoto'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
              </div>
          </div>
      </div>
  </section>

<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>