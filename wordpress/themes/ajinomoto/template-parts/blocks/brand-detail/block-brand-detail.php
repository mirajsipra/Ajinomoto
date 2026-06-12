<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

  $subheading = get_field('sub_heading');
  $heading = get_field('heading');
  $description = get_field('description');
  $button = get_field('button');

  $left_image = get_field('left_image');
  $right_image = get_field('right_image');

  ?>
  <section class="brand-detail">
    <div class="container">

      <?php

      // Content
      if ($subheading || $heading || $description || $button) {
        echo '<div class="row"><div class="brand-detail__text-content">';

        // Sub Heading
        if ($subheading) {
          echo '<h6 class="h6-lg">' . $subheading . '</h6>';
        }

        // Heading
        if ($heading) {
          echo '<h2 class="font-retail">' . $heading . '</h2>';
        }

        // Description
        if ($description) {
          echo '<p>' . $description . '</p>';
        }

        // Button
        if ($button) {
          $target = ($button['target']) ? 'target="blank"' : '';
          echo '<div class="btn-wrapper">';
          echo ' <a href="' . $button['url'] . '" class="btn btn-black" ' . $target . '>' . $button['title'] . '</a>';
          echo '</div>';
        }

        echo '</div></div>';
      }

      // Brand Images
      if ($left_image || $right_image) {
        echo '<div class="brand-detail__images">';

        if ($left_image) {
          echo '<div class="brand-detail__images--1 d-none d-md-block"><div class="image-ratio image-ratio--square">';
          echo wp_get_attachment_image($left_image, 'full', false, ['class' => 'full']);
          echo '</div></div>';
        }

        if ($right_image) {
          echo '<div class="brand-detail__images--2"><div class="image-ratio image-ratio--square">';
          echo wp_get_attachment_image($right_image, 'full', false, ['class' => 'full']);
          echo '</div></div>';
        }

        echo ' </div>';
      }
      ?>

    </div>
  </section>
  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>