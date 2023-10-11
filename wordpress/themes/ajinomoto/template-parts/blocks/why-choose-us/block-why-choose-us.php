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
  <section class="why-choose-us">
    <?php
    if ($background_image = get_field('background_image')) {
      echo '<div class="why-choose-us__bg-image">';
      echo wp_get_attachment_image($background_image, 'full', false, ['class' => 'full']);
      echo '</div>';
    }
    ?>

    <div class="why-choose-us__content text-white">
      <div class="container">
        <?php
        // Heading
        if ($heading = get_field('heading')) {
          echo '<div class="title-block"><h2>' . $heading . '</h2></div>';
        }

        // Info Box
        if (have_rows('info_boxe')) {
          echo ' <div class="block-wrapper"><div class="row">';
          while (have_rows('info_boxe')) {
            the_row();

            $icon = get_sub_field('icon');
            $title = get_sub_field('title');
            $description = get_sub_field('description');

            echo '<div class="col-lg-4"><div class="content-block">';
            if ($icon) {
              echo '<div class="icon-wrapper"><div class="image-ratio image-ratio--square">';
              echo wp_get_attachment_image($icon, 'full', false, ['class' => 'full']);
              echo '</div></div>';
            }

            if ($title || $description) {
              echo '<div class="text-wrapper">';
              if ($title) {
                echo '<h3 class="font-helvetica font-bold">' . $title . '</h3>';
              }
              if ($description) {
                echo '<p>' . $description . '</p>';
              }
              echo '</div>';
            }
            echo '</div></div>';
          }
          echo '</div></div>';
        }
        ?>

      </div>
    </div>
  </section>

  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>