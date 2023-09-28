<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

  if (!have_rows('hero_banner'))
    return;
  $video_output = $content_output = '';
  $counter = count(get_field('hero_banner'));
  ?>

  <section class="hero">
    <div class="hero-bg-swiper h-100">
      <div class="swiper h-100">
        <div class="swiper-wrapper h-100">
          <?php

          while (have_rows('hero_banner')) {
            the_row();

            if (get_sub_field('type') == 'video') {
              if ($video = get_sub_field('video')) {
                $video_output .= '<div class="swiper-slide w-100 h-100"><div class="image-ratio image-ratio--16-9 h-100"><video loop autoplay muted playsinline>';
                $video_output .= '<source src="' . $video . '" data-wf-ignore="true">';
                $video_output .= '</video></div></div>';
              }
            } else {
              if ($image = get_sub_field('image')) {
                $video_output .= '<div class="swiper-slide w-100 h-100"><div class="image-ratio image-ratio--16-9 h-100"><video loop autoplay muted playsinline>';
                $video_output .= fix_wp_get_attachment_image_svg($image, 'full', false, ['class' => 'full']);
                $video_output .= '</video></div></div>';
              }
            }
            // Video
            echo $video_output;

            // Description Section
            $content_output .= ' <div class="swiper-slide w-100"><div class="content-block text-white">';
            if ($heading = get_sub_field('heading')) {
              $content_output .= '<h2>' . $heading . '</h2>';
            }
            if ($description = get_sub_field('description')) {
              $content_output .= '<p>' . $description . '</p>';
            }
            if ($button = get_sub_field('button')) {
              $content_output .= '<div class="btn-wrapper">';
              $content_output .= '<a href="' . $button['url'] . '" class="btn btn-white">' . $button['title'] . '</a>';
              $content_output .= '</div>';
            }
            $content_output .= '</div></div>';

          }
          ?>

        </div>
      </div>
    </div>
    <div class="hero-caption">
      <div class="container">
        <?php if($counter > 1) : ?>
        <div class="hero-caption__pagination"></div>
        <?php endif; ?>
        <div class="swiper">
          <div class="swiper-wrapper">
            <?php echo $content_output; ?>
          </div>
        </div>
      </div>
    </div>
    <?php if ($image_pattern = get_sub_field('image_pattern')) : ?>
    <div class="hero-bottom-image">
      <div class="image-ratio image-ratio--square image-ratio--contain">
        <?php echo wp_get_attachment_image($image_pattern, 'full', false, ['class'=> 'full']); ?>
      </div>
    </div>
    <?php endif; ?>
  </section>


  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>