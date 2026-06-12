<?php
$blockRootClasses = 'block-accordion default-block-spacing';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';

if (!$block_disabled && empty($block['data']['block_preview_img'])):
  if (!empty($block['data']['block_preview_img'])) {
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
  }

  $sub_heading = get_field('sub_heading');
  $heading = get_field('heading');
  $description = get_field('description');
  $hide_pattern = get_field('hide_pattern');
  ?>

  <div class="our-brand">
    <!-- Brand Description -->
    <?php if ($sub_heading || $heading || $description): ?>
      <div class="container">
        <div class="our-brand__text-content">

          <?php if ($sub_heading): ?>
            <h6><?php echo $sub_heading; ?></h6>
          <?php endif; ?>

          <?php if ($heading): ?>
            <h2><?php echo $heading; ?></h2>
          <?php endif; ?>

          <?php if ($description): ?>
            <p><?php echo $description; ?></p>
          <?php endif; ?>
          
        </div>
      </div>
    <?php endif; ?>

    <!-- Brand Owner Image -->
    <?php if ($brand_owner = get_field('brand_owner')): ?>
      <div class="our-brand__image">
        <div class="image-wrapper">
          <div class="image-ratio image-ratio--square">
            <?php echo wp_get_attachment_image($brand_owner, 'full', false, ['class' => 'full']); ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Pattern -->
    <div class="our-brand__bg">
      <?php if (!$hide_pattern): ?>
        <div class="our-brand__bg--1">
          <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/our-brand-pattern.png" alt="">
          </div>
        </div>
      <?php endif; ?>

      <!-- Background Image -->
      <?php if ($background_image = get_field('background_image')): ?>
        <div class="our-brand__bg--2">
          <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
              <?php echo wp_get_attachment_image($background_image, 'full', false, ['class' => 'full']); ?>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif;

require get_template_directory() . '/inc/block-end.php';
?>