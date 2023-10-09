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

<section class="brand-featured bg-red">
  <div class="container">
    <div class="brand-featured__inner text-white">
      <div class="brand-featured__title">
        <h2 class="font-retail">Featured</h2>
      </div>
      <div class="brand-featured__image">
        <div class="image-wrapper">
          <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/brand-featured-1.png" alt="">
          </div>
        </div>
      </div>
      <div class="brand-featured__content">
        <h4>HONDASHI® 4.23oz Box</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi vitae tellus
          nunc.<br><br>
          Aenean accumsan lectus placerat tellus scelerisque, et bibendum dui faucibus. Ut vehicula nisi a hendrerit
          finibus.
        </p>
        <div class="btn-wrapper">
          <a href="#" class="btn btn-black">Shop Now</a>
          <a href="#" class="btn btn-white">View Product</a>
        </div>
      </div>
    </div>
  </div>
  <div class="brand-featured__pattern">
    <div class="image-ratio image-ratio--square">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/bg-pattern.png" alt="">
    </div>
  </div>
</section>
<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>