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
     $feed_shortcode = get_field('feed_shortcode');
     echo do_shortcode($feed_shortcode);
    
    ?>
    
</section>

<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>