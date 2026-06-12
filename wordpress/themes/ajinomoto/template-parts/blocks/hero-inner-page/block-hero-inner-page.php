<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

  $background_pattern = get_field('hide_background_pattern');
  $bottom_pattern = get_field('hide_pattern');
  $full_width_background_image = get_field('full_width_background_image');

  $bg_class = (get_field('full_width_background_image')) ? 'hero-inner-page--has-full-bg' : '' ;
  ?>

  <section class="hero-inner-page <?php echo $bg_class; ?>">
    <div class="container">
      <div class="content-block text-white">
        <?php
        if ($heading = get_field('heading')) {
          echo '<h1>' . $heading . '</h1>';
        }

        if ($description = get_field('description')) {
          echo '<p>' . $description . '</p>';
        }
        ?>
      </div>
    </div>

    <?php if (!$background_pattern): ?>
      <div class="hero-inner-page__bg-pattern">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-inner-img.png" alt="">
      </div>
    <?php endif;

    // Hero Image
    echo '<div class="hero-inner-page__image">';
    if ($hero_image_desktop = get_field('hero_image_desktop')) {
      echo wp_get_attachment_image($hero_image_desktop, 'full', false, ['class' => 'full d-none d-lg-block']);
    }
    if ($hero_image_mobile = get_field('hero_image_mobile')) {
      echo wp_get_attachment_image($hero_image_mobile, 'full', false, ['class' => 'full d-lg-none']);
    }
    echo '</div>';

    // Pattern Image
    if (!$bottom_pattern): ?>
      <div class="hero-inner-page__bottom-image">
        <div class="image-ratio image-ratio--square image-ratio--contain">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-bottom-image.png" alt="">
        </div>
      </div>
    <?php endif; ?>

  </section>

  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>