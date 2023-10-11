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

    <div class="hero-about">
        
        <?php
        $heading = get_field('heading');
        $description = get_field('description');

        if ($heading || $description) {
            echo '<div class="container"><div class="hero-about__text-content">';

            if ($heading) {
              echo '<h1>' . $heading . '</h1>';
            }
            if ($description) {
              echo '<p>' . $description . '</p>';
            }

            echo '</div></div>';
        }

        if ($image = get_field('image')) {
          echo '<div class="hero-about__bg"><div class="image-wrapper"><div class="image-ratio image-ratio--16-9">';
          echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
          echo '</div></div></div>';
        }
        ?>

    </div>
    <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>