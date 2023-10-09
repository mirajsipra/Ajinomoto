
<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

  ?>
<section class="recommended-products">
  <div class="container-xl position-relative p-0 ">
    <div class="container absolute-center">
      <div class="row">
        <div class="col-lg-3">
          <div class="content-block">
            <h2 class="font-retail">You may also like</h2>
            <div class="btn-wrapper d-none d-lg-block">
              <a href="#" class="btn btn-outline-black">All Products</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row g-0">
      <div class="col-lg-9 ms-auto">
        <div class="recommended-products__slider">
          <div class="swiper swiper-init">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-2.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Karaage</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-3.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Pork & Chicken Gyoza</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-4.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Vegetable Chow Mein</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-5.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">HONDASHI® 4.23oz Box</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-3.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Pork & Chicken Gyoza</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-4.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Vegetable Chow Mein</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-5.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">HONDASHI® 4.23oz Box</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container d-lg-none">
      <div class="btn-wrapper mt-4 pt-3">
        <a href="#" class="btn btn-outline-black">All Products</a>
      </div>
    </div>
  </div>
</section>
<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>