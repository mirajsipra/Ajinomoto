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
<section class="why-choose-us">
  <div class="why-choose-us__bg-image">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/why-choose-use-banner.png" alt="">
  </div>
  <div class="why-choose-us__content text-white">
    <div class="container">
      <div class="title-block">
        <h2>Why Use Ajinomoto®</h2>
      </div>
      <div class="block-wrapper">
        <div class="row">
          <div class="col-lg-4">
            <div class="content-block">
              <div class="icon-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/why-choose-icon-1.png" alt="">
                </div>
              </div>
              <div class="text-wrapper">
                <h3 class="font-helvetica font-bold">Quality</h3>
                <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                  fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam
                  lacinia est</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="content-block">
              <div class="icon-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/why-choose-icon-2.png" alt="">
                </div>
              </div>
              <div class="text-wrapper">
                <h3 class="font-helvetica font-bold">Flavor</h3>
                <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                  fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam
                  lacinia est</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="content-block">
              <div class="icon-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/why-choose-icon-3.png" alt="">
                </div>
              </div>
              <div class="text-wrapper">
                <h3 class="font-helvetica font-bold">Convenience</h3>
                <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                  fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam
                  lacinia est</p>
              </div>
            </div>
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