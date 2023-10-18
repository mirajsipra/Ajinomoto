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
<section class="news-articles generic-content-block">
  <div class="container">
    <div class="news-articles__wrapper">

 

        <!-- <div class="article-featured-image">
          <div class="image-ratio image-ratio--square">
           <?php //echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
         </div>
        </div> -->
    <?php if ($description = get_field('content')) : ?>
      <div class="rte generic-content">
      <?php echo $description; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>
