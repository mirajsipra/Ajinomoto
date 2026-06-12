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

  <section class="customer-care page-product-detail">
    <div class="container">
      <div class="customer-care__text-content">
        <?php

        // Heading
        if ($heading = get_field('heading')) {
          echo '<div class="title-block"><h2>' . $heading . '</h2></div>';
        }

        // Description
        if ($description = get_field('description')) {
          echo '<div class="content-block">' . $description . '</div>';
        }
        ?>
      </div>
    </div>
    <?php
    // Image
    if ($image = get_field('image')) {
      echo '<div class="customer-care__image"><div class="image-ratio image-ratio--square">';
      echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
      echo '</div></div>';
    }
    ?>

  </section>

  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>