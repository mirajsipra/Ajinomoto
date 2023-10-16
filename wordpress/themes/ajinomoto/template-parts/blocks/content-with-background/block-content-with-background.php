<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

    if (!empty($block['data']['block_preview_img']))
        echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
    
    $heading = get_field('heading');
    $description = get_field('description');
    $button = get_field('button');

    $image = get_field('image');
    $mobile_image = get_field('mobile_image');
    ?>

    <section class="content-with-bg">
      <?php

        // Content Section
        if ($heading || $description || $button){
            echo '<div class="container"><div class="content-block text-white">';

            if ($heading) {
              echo '<h2 class="h1">' . $heading . '</h2>';
            }

            if ($description) {
              echo '<div class="description">' . $description . '</div>';
            }

            if ($button) {
            $target =  ($button['target']) ? 'target="_blank"' : '' ;
            echo '<div class="btn-wrapper"><a href="' . $button['url'] . '" class="btn btn-secondary" ' . $target . '>' . $button['title'] . '</a></div>';
            }

            echo '</div></div>';
        }

        // Image Section
        if ($image || $mobile_image){

            echo '<div class="content-with-bg__image">';
            if ($image){
              echo wp_get_attachment_image($image, 'full', false, ['class' => 'full d-none d-lg-block']);
            }

            if ($mobile_image){
              echo wp_get_attachment_image($mobile_image, 'full', false, ['class' => 'full d-lg-none']);
            }
            echo '</div>';
        }
      ?>

    </section>

    <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>