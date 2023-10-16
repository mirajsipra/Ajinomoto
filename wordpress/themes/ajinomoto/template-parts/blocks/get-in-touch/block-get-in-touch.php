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
  ?>
  <section class="get-in-touch">
    <div class="get-in-touch__inner">
      <div class="row g-0">
        <div class="col-lg-6">
          <?php
          if ($image = get_field('image')) {
            echo '<div class="get-in-touch__image"><div class="image-ratio image-ratio--square">';
            echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
            echo '</div></div>';
          }
          ?>
        </div>
        <div class="col-lg-6">
          <div class="get-in-touch__info text-white">
            <?php
            if ($heading = get_field('heading')) {
              echo '<h2>' . $heading . '</h2>';
            }

            if ($description = get_field('description')) {
              echo '<div class="contact-box">' . $description . '</div>';
            }

            // Social Media
            if (have_rows('social_media')) {
              echo '<div class="social-icons"><ul>';

              while (have_rows('social_media')) {
                the_row();

                $icon = get_sub_field('icon');
                $link = get_sub_field('link');
                $target = '';

                if (get_sub_field('open_in_the_new_window')) {
                  $target = 'target="_blank"';
                }

                echo '<li><a href="' . esc_url($link) . '"' . $target . '>';
                echo get_template_part('template-parts/svgs/svg-icon', $icon);
                echo '</a></li>';
              }

              echo '</ul></div>';
            }
            ?>

          </div>
        </div>
      </div>
    </div>
    <?php if (!$background_pattern): ?>
      <div class="get-in-touch__pattern">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/get-in-touch-pattern.png" alt="">
      </div>
    <?php endif; ?>
  </section>
  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>