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
<section class="brand-detail">
  <div class="container">
    <div class="row">
      <div class="brand-detail__text-content">
        <h6 class="h6-lg">FLAVOR INNOVATION</h6>
        <h2 class="font-retail">HONDASHI®, from real ingredient to flavor</h2>
        <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a fringilla
          tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia est ultrices,
          ultricies magna
          maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.</p>
        <div class="btn-wrapper">
          <a href="#" class="btn btn-black">Call to Action</a>
        </div>
      </div>
      <div class="brand-detail__images">
        <div class="brand-detail__images--1 d-none d-md-block">
          <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/brand-detail-1.png" alt="">
          </div>
        </div>
        <div class="brand-detail__images--2">
          <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/brand-detail-2.png" alt="">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>