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
  $product_counter = 1;
  $hover_counter = 1;
  if (get_field('data_type') == 'custom') {
      while (have_rows('products')) {
          the_row();
          $products[] = get_sub_field('product');
      }
  } else {
      $args = [
          'post_type' => 'product',
          'posts_per_page' => 5,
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
      if (have_rows('products')) {
        
        echo '<div class="featured-collection__images-wrapper">';
         while (have_rows('products')) {
            the_row();
            $hover_image = get_sub_field('hover_image');
            if ($hover_image) {
              echo '<div class="image-wrapper product-' . $hover_counter . '">';
              echo wp_get_attachment_image($hover_image, 'full', false, ['class' => 'full']);
              echo '</div>';
            }
          $hover_counter++;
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
                <div class="swiper-slide" data-hover="product-<?php echo $product_counter; ?>">
                    <div class="featured-collection__block">
                        <div class="featured-collection__block__inner">
                            <?php
                            if (has_post_thumbnail($product_id)) {
                              echo '<a href="'. esc_url(get_permalink($product_id)) .'" class="image-wrapper"><div class="image-ratio image-ratio--square image-ratio--contain">';
                              echo wp_get_attachment_image(get_post_thumbnail_id($product_id), 'full', false, ['class' => 'full']);
                              echo '</div></a>';
                            }
                            ?>
                            <div class="product-meta">
                                <h5 class="font-helvetica font-bold"><?php echo get_the_title($product_id); ?></h5>
                                <div class="btn-wrapper">
                                <a href="<?php echo esc_url(get_permalink($product_id)); ?>" class="btn btn-secondary"><?php echo __('View Product', 'ajinomoto'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $product_counter++; ?>
                <?php endforeach; ?>
              </div>
              <div class="swiper-scrollbar d-lg-none"></div>
          </div>
      </div>
  </section>

<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>