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

<section class="our-store-location">
    <div class="container">
        <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/store-locator-img.png" alt="">
            </div>
        </div>
    </div>
</section>

<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>