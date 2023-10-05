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

<div class="our-brand">
  <div class="container">
    <div class="our-brand__text-content">
      <h6>THE BRAND</h6>
      <h2>100 years of dedication</h2>
      <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a fringilla
        tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt
        lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat. </p>
    </div>
  </div>
  <div class="our-brand__image">
    <div class="image-wrapper">
      <div class="image-ratio image-ratio--square">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/our-brand-owner.png" alt="">
      </div>
    </div>
  </div>
  <div class="our-brand__bg">
    <div class="our-brand__bg--1">
      <div class="image-ratio image-ratio--square">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/our-brand-pattern.png" alt="">
      </div>
    </div>
    <div class="our-brand__bg--2">
      <div class="image-ratio image-ratio--square">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/our-brand-bg.png" alt="">
      </div>
    </div>
  </div>
</div>


<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>