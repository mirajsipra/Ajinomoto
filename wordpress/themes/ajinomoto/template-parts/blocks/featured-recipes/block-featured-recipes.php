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

<section class="featured-recipes">
  <div class="container">
    <div class="title-block text-white mb-lg-5 mb-4 pb-3">
      <h2>Featured Recipes</h2>
    </div>
    <div class="featured-recipes__swiper">
      <div class="swiper-init swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="featured-recipes__card">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/featured-recipe-1.png" alt="">
                </div>
              </div>
              <div class="featured-meta text-white">
                <h4 class="fw-bold pb-lg-4 pb-2">Recipe Title</h4>
                <p>Serving Size: 3</p>
                <p class="pb-lg-2 mb-lg-1">Pre Time: 60 mins</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="featured-recipes__card">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/featured-recipe-2.png" alt="">
                </div>
              </div>
              <div class="featured-meta text-white">
                <h4 class="fw-bold pb-lg-4 pb-2">Recipe Title</h4>
                <p>Serving Size: 3</p>
                <p class="pb-lg-2 mb-lg-1">Pre Time: 60 mins</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="featured-recipes__card">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/featured-recipe-3.png" alt="">
                </div>
              </div>
              <div class="featured-meta text-white">
                <h4 class="fw-bold pb-lg-4 pb-2">Recipe Title</h4>
                <p>Serving Size: 3</p>
                <p class="pb-lg-2 mb-lg-1">Pre Time: 60 mins</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>
