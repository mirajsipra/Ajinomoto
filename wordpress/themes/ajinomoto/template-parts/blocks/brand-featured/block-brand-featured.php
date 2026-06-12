<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
    $hide_pattern = get_field('hide_pattern'); 
  ?>

<section class="brand-featured bg-red">
  <div class="container">
    <div class="brand-featured__inner text-white">
      <?php

      // Heading
      if ($heading = get_field('heading')) {
        echo '<div class="brand-featured__title"><h2 class="font-retail">' . $heading . '</h2></div>';
      }

      // Image
      if ($image = get_field('image')) {
        echo '<div class="brand-featured__image"><div class="image-wrapper"><div class="image-ratio image-ratio--square">';
        echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
        echo '</div></div></div>';
      }

      // Brand Title
      echo '<div class="brand-featured__content">';
      if ($brand_title = get_field('brand_title')) {
        echo '<h4>' . $brand_title . '</h4>';
      }

      // Brand Description
      if ($description = get_field('description')) {
        echo '<p>' . $description . '</p>';
      }

      // Button
      if (have_rows('buttons')){
        echo '<div class="btn-wrapper">';
        while(have_rows('buttons')){
          the_row();

          $button = get_sub_field('button');
          $color = get_sub_field('color');

          if ($button) {
            $target = ($button['target']) ? 'target="_blank"' : '';
            echo '<a href="' . $button['url'] . '" class="btn ' . $color . '" ' . $target . '>' . $button['title'] . '</a>';
          }
        }
        echo '</div>';
      }
      
      echo '</div>';
      ?>

    </div>
  </div>

  <!-- Hide Patteren -->
  <?php if (!$hide_pattern) : ?>
  <div class="brand-featured__pattern">
    <div class="image-ratio image-ratio--square">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/bg-pattern.png" alt="">
    </div>
  </div>
  <?php endif; ?>
</section>

<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>