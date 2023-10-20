
<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
    
    $products = [];
    while (have_rows('products')) {
      the_row();
      $products[] = get_sub_field('product');
  }
    $heading = get_field('heading');
    $description = get_field('description');
    $button = get_field ('button');

  ?>
<section class="recommended-products">
  <div class="container-xl position-relative p-0 ">
    <div class="container absolute-center">
      <div class="row">

        <?php 
        if ($heading || $description || $button) {
          echo '<div class="col-lg-3"><div class="content-block">';

          if ($heading) {
            echo '<h2 class="font-retail">' . $heading . '</h2>';
          }
          if ($description) {
            echo '<p class="pt-5">' . $description . '</p>';
          }
          if ($button) {
            $target = ($button['target']) ? 'target="blank"' : '';
            echo '<div class="btn-wrapper d-none d-lg-block">';
            echo ' <a href="' . $button['url'] . '" class="btn btn-outline-black" ' . $target . '>' . $button['title'] . '</a>';
            echo '</div>';
          }
          echo '</div></div>';
        } 
        ?>
    </div>
    </div>

    <?php if(!empty($products)) : ?>
    <div class="row g-0">
      <div class="col-lg-9 ms-auto">
        <div class="recommended-products__slider">
          <div class="swiper swiper-init">
            <div class="swiper-wrapper">
            <?php foreach ($products as $product_id) : ?>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                  <?php
                  if (has_post_thumbnail($product_id)) {
                      echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square image-ratio--contain">';
                      echo wp_get_attachment_image(get_post_thumbnail_id($product_id), 'full', false, ['class' => 'full']);
                      echo '</div></div>';
                  }
                  ?>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3"><?php echo get_the_title($product_id); ?></h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="<?php echo esc_url(get_permalink($product_id)); ?>" class="btn btn-black"><?php echo __('View Product', 'ajinomoto'); ?></a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
    endif;

    // Mobile Button
    if ($button) {
      $target = ($button['target']) ? 'target="blank"' : '';
      echo '<div class="container d-lg-none"><div class="btn-wrapper mt-4 pt-3">';
      echo ' <a href="' . $button['url'] . '" class="btn btn-outline-black" ' . $target . '>' . $button['title'] . '</a>';
      echo '</div></div>';
    }
    ?>
    
  </div>
</section>
<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>