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

<section class="hero-inner-page">
    
  <div class="container">
    <div class="content-block text-white">
      <h1>Frequently Asked Questions</h1>
      <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a fringilla
        tellus dictum vel. Aliquam erat volutpat.</p>
    </div>
  </div>

  <div class="hero-inner-page__bg-pattern">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-inner-img.png" alt="">
  </div>

  <div class="hero-inner-page__image">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-contact.png" alt="" class="d-none d-lg-block">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-contact-mob.png" alt="" class="d-lg-none">
  </div>

  <div class="hero-inner-page__bottom-image">
    <div class="image-ratio image-ratio--square image-ratio--contain">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-bottom-image.png" alt="">
    </div>
  </div>

</section>

<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>