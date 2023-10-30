<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

    $sub_heading = get_field('sub_heading');
    $heading = get_field('heading');
    $description = get_field('description');
    $button = get_field('button');
    
?>
<section class="brand-detail" id="<?php echo $block['id']; ?>">
  <div class="container">
    <div class="row">
      <?php if ($sub_heading || $heading || $description || $button) : ?>
      <div class="brand-detail__text-content">

        <?php if ($sub_heading) : ?>
        <h6 class="h6-lg"><?php echo $sub_heading; ?></h6>
        <?php endif; ?>

        <?php if ($heading) : ?>
        <h2 class="font-retail"><?php echo $heading; ?></h2>
        <?php endif; ?>

        <?php if ($description) : ?>
        <p><?php echo $description; ?></p>
        <?php endif; ?>

        <?php if ($button) :
            $target = ($button['target']) ? 'target="blank"' : '' ;
           ?>
        <div class="btn-wrapper">
          <a href="<?php echo $button['url']; ?>" class="btn btn-black"
            <?php echo $target; ?>><?php echo $button['title']; ?></a>
        </div>
        <?php endif; ?>

      </div>
      <?php endif; ?>

      <div class="brand-detail__images">
        <?php if ($image_1 = get_field('image_1')) : ?>
        <div class="brand-detail__images--1 d-none d-md-block">
          <div class="image-ratio image-ratio--square">
            <?php echo wp_get_attachment_image($image_1, 'full', false, ['class' => 'full']); ?>
          </div>
        </div>
        <?php endif; ?>
        <?php if ($image_2 = get_field('image_2')) : ?>
        <div class="brand-detail__images--2 d-none d-md-block">
          <div class="image-ratio image-ratio--square">
            <?php echo wp_get_attachment_image($image_2, 'full', false, ['class' => 'full']); ?>
          </div>
        </div>
        <?php endif; ?>
        <?php if ($mobile_image = get_field('mobile_image')) : ?>
        <div class="brand-detail__images--3 d-md-none">
          <div class="image-ratio image-ratio--square">
            <?php echo wp_get_attachment_image($mobile_image, 'full', false, ['class' => 'full']); ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>
