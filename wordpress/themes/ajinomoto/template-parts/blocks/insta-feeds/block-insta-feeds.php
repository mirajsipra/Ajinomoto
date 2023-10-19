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
<section class="insta-feed">
    
    <?php 
    if ($heading = get_field('heading')) {
      echo '<div class="container"><div class="title-block"><h2>' . $heading . '</h2></div></div>';
    }

     // Gallery
     $gallery = get_field('gallery');
     if (!empty($gallery)) {
         echo '<div class="insta-feed__swiper"><div class="swiper-init swiper"><div class="swiper-wrapper">';
         foreach ($gallery as $image) {
           echo '<div class="swiper-slide"><div class="insta-feed__image"><div class="image-ratio image-ratio--square">';
           echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
          echo '</div></div></div>';
         }
         foreach ($gallery as $image) {
            echo '<div class="swiper-slide"><div class="insta-feed__image"><div class="image-ratio image-ratio--square">';
            echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
           echo '</div></div></div>';
          }
         echo '</div></div></div>';
     }
    ?>
    
</section>

<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>