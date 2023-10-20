<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

  $row_direction = (get_field('reverse_column')) ? 'flex-lg-row-reverse' : '';
  $content_bg = get_field('content_background') ;
  $content_color = get_field('content_color') ;
  ?>


  <section class="content-with-image">
    <div class="container-xl px-0">
      <div class="row g-0 <?php echo $row_direction; ?>">
        <div class="col-lg-6">
          <div class="content-block text-white" style="background:<?php echo $content_bg; ?>">
            <div class="content-block__inner">
              <?php
              // Heading
              if ($heading = get_field('heading')) {
                echo '<h2 class="h1" style="color:' . $content_color . '">' . $heading . '</h2>';
              }
              // Description
              if ($description = get_field('description')) {
                echo '<p style="color:' . $content_color . '">' . $description . '</p>';
              }
              // Button
              if ($button = get_field('button')) {
                $target = ($button['target']) ? 'target="_blank"' : '';
                echo '<div class="btn-wrapper mt-4 pt-lg-3"><a href="' . $button['url'] . '" class="btn ' . get_field('button_type') . '" ' . $target . '>' . $button['title'] . '</a></div>';
              }
              ?>
            </div>
          </div>
        </div>
          <?php
          // Image
          if ($image = get_field('image')) {
            echo '<div class="col-lg-6"><div class="image-wrapper"><div class="image-ratio image-ratio--square">';
            echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
            echo '</div></div></div>';
          }
          ?>
      </div>
    </div>
    <?php if (get_field('show_pattern_image')) : ?>
    <div class="content-with-image--bottom-image">
     <div class="image-ratio image-ratio--square image-ratio--contain">
       <img src="<?php echo get_template_directory_uri(); ?>/assets/img/content-with-image-bottom-img.png" alt="">
    </div>
  </div>
  <?php endif; ?>
  </section>

  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>