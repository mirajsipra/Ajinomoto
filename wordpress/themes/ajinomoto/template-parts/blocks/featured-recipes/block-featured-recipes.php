<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
    
    $recipes = [];
    while (have_rows('recipes')) {
      the_row();
      $recipes[] = get_sub_field('recipe');
  }
  ?>

<section class="featured-recipes" style="background-image:url(<?php the_field('background_image'); ?>)">
  <div class="container">
    <?php
    if ($heading = get_field('heading')) {
      echo '<div class="title-block text-white mb-lg-5 mb-4 pb-3"><h2>' . $heading . '</h2></div>';
    }
    ?>
  
    <div class="featured-recipes__swiper">
      <div class="swiper-init swiper">
        <div class="swiper-wrapper">

        <?php 
        if (!empty($recipes)) :
         foreach ($recipes as $recipe_id) : ?>
          <div class="swiper-slide">
            <div class="featured-recipes__card">
            <?php
            if (has_post_thumbnail($recipe_id)) {
              echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square"><a href="' . get_the_permalink($recipe_id) . '">';
              echo wp_get_attachment_image(get_post_thumbnail_id($recipe_id), 'full', false, ['class' => 'full']);
              echo '</a></div></div>';
            }

            echo '<div class="featured-meta text-white">';
            echo '<h4 class="fw-bold pb-lg-4 pb-2">' . get_the_title($recipe_id) . '</h4>';
            if ($serving_size= get_field('description_serving_size', $recipe_id)) {
              echo ' <p class="mb-1 mb-lg-2">' . __('Serving Size :', 'ajinimoto') . $serving_size . '</p>';
            }
            if ($pre_time= get_field('description_pre_time', $recipe_id)) {
              echo ' <p>' . __('Pre Time: ', 'ajinimoto') . $pre_time . '</p>';
            }
            echo '</div>';
            ?>

            </div>
          </div>
        <?php 
        endforeach;
        endif; 
        ?>

        </div>
      </div>
    </div>
  </div>
</section>
<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>
