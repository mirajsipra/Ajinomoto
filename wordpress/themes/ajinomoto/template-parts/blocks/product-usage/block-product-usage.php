<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

  $hide_pattern = get_field('hide_pattern');
  $swiper_image_output = $swiper_content_output = '';
  $swiper_icon = get_field('product_usage');

  if (have_rows('product_usage')) {
    while (have_rows('product_usage')) {
      the_row();

      $image = get_sub_field('image');
      $sub_title = get_sub_field('sub_title');
      $title = get_sub_field('title');
      $description = get_sub_field('description');

      // Image
      if ($image) {
        $swiper_image_output .= ' <div class="swiper-slide"><div class="image-wrapper"><div class="image-ratio image-ratio--square">';
        $swiper_image_output .= wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
        $swiper_image_output .= '</div></div></div>';
      }

      // Content
      if ($sub_title || $title || $description) {
        $swiper_content_output .= '<div class="swiper-slide"><div class="content-block">';

        if ($sub_title) {
          $swiper_content_output .= '<h5>' . $sub_title . '</h5>';
        }

        if ($title) {
          $swiper_content_output .= '<h2>' . $title . '</h2>';
        }

        if ($description) {
          $swiper_content_output .= '<p>' . $description . '</p>';
        }
        
        $swiper_content_output .= '</div></div>';
      }

    }
  }
  ?>
  
  <section class="product-usage">
    <div class="container">
      <div class="row gx-xxl-5 align-items-center">
        <div class="col-lg-6">
          <div class="product-usage__showcase">
            <div class="swiper swiper--images">

              <!-- Swiper Image -->
              <div class="swiper-wrapper">
                <?php echo $swiper_image_output; ?>
              </div>
              <!-- Swiper Icon -->
              <?php if ($swiper_icon > 1) : ?>
              <div class="swiper-navigations d-lg-none">
                <div class="swiper-button-prev">
                  <?php get_template_part('/template-parts/svgs/svg-icon-swiper-prev1'); ?>
                </div>
                <div class="swiper-button-next">
                  <?php get_template_part('/template-parts/svgs/svg-icon-swiper-next1'); ?>
                </div>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="product-usage__text-content">
            <div class="swiper swiper--text-content">
              <!-- swiper Content -->
              <div class="swiper-wrapper">
                <?php echo $swiper_content_output; ?>
              </div>
                <!-- Swiper Icon -->
              <?php if ($swiper_icon > 1) : ?>
              <div class="swiper-navigations d-none d-lg-flex">
                <div class="swiper-button-prev">
                  <?php get_template_part('/template-parts/svgs/svg-icon-swiper-prev1'); ?>
                </div>
                <div class="swiper-button-next">
                  <?php get_template_part('/template-parts/svgs/svg-icon-swiper-next1'); ?>
                </div>
              </div>
              <?php endif; ?>
              
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php if (!$hide_pattern): ?>
      <div class="product-usage__pattern">
        <div class="image-ratio image-ratio--square">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/usage-pattern.png" alt="">
        </div>
      </div>
    <?php endif; ?>
  </section>
  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>