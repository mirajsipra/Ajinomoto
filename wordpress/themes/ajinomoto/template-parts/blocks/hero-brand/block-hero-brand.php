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
  
  <section class="hero-brand">
    <div class="hero-brand-wrapper">
      <?php

      if ($image = get_field('banner_image')) {
        echo '<div class="hero-image">';
        echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
        echo '</div>';
      }

      echo '<div class="hero-caption"><div class="container"><div class="content-block text-white">';

      if ($heading = get_field('heading')) {
        echo '<h1>' . $heading . '</h1>';
      }

      if ($description = get_field('description')) {
        echo '<p>' . $description . '</p>';
      }

      if ($button = get_field('button')) {

        $type = get_field('button_type');
        $target = ($button['target']) ? 'target="_blank"' : '';

        echo '<div class="btn-wrapper">';
        echo '<a href="' . $button['url'] . '" class="btn ' . $type . '" ' . $target . '>' . $button['title'] . '</a>';
        echo '</div>';
      }
      echo '</div></div></div>';
      ?>

    </div>
  </section>
  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>