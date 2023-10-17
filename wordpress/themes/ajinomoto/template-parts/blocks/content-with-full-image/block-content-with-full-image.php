<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="<?php echo get_template_directory_uri(); ?>/' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

  $full_width_image = (get_field('full_width_image')) ? 'content-with-full-image--filled' : '';
  $row_direction = (get_field('column_reverse')) ? 'flex-column-reverse' : '';

  $description = get_field('description');
  $button = get_field('button');
  ?>

  <section class="content-with-full-image <?php echo $full_width_image; ?> <?php echo $row_direction; ?>">
    <div class="content-with-full-image__text-content <?php the_field('background_color'); ?>">
      <div class="container">

        <?php
        echo '<div class="row">';
        // Heading
        if ($heading = get_field('heading')) {
          echo '<div class="col-md-5"><div class="title-block"><h1>' . $heading . '</h1></div></div>';
        }

        // Content
        if ($description || $button) {
          echo '<div class="col-md-7"><div class="content-block">';
          if ($description) {
            echo '<p>' . $description . '</p>';
          }

          if ($button) {
            $target = ($button['target']) ? 'target="_blank"' : '';
            echo '<div class="btn-wrapper "><a href="' . $button['url'] . '" class="btn btn-black" ' . $target . '>' . $button['title'] . '</a></div>';
          }
          echo '</div>';
        }

        echo '</div></div>';

        // Pattern Image
        if ($pattern = get_field('show_content_pattern_image')) {
          echo ' <div class="content-with-full-image__pattern"><div class="image-ratio image-ratio--square">';
          echo '<img src="' . get_template_directory_uri() . '/assets/img/content-with-full-image--pattern.png" alt="">';
          echo '</div></div>';
        }

        ?>
      </div>
    </div>

    <div class="content-with-full-image__image m-0">
      <div class="container">
        <?php
        if ($image = get_field('image')) {
          echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
          echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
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