<?php
$featured_recipes_group = get_field('featured_recipes');
if ( !empty( $featured_recipes_group ) && !$featured_recipes_group['hide_section'] ) :
 $heading_featured = $featured_recipes_group['heading'];
 $featured_recipes = $featured_recipes_group['recipes'];
?>

<section class="featured-recipes bg-charcoal">
  <div class="container">
  <?php
    // Heading
  if ($heading_featured) {
    echo '<div class="title-block text-white mb-lg-5 mb-4 pb-3">';
    echo '<h2>' . $heading_featured . '</h2>';
    echo '</div>';
  }
  ?>
  
    <div class="featured-recipes__swiper">
      <div class="swiper-init swiper">
        <div class="swiper-wrapper">
        <?php
        if (!empty($featured_recipes)) :
          foreach ($featured_recipes as $recipe_id) :
              $recipe = $recipe_id['recipe']; 
          ?>
          <div class="swiper-slide">
            <div class="featured-recipes__card">
              <!-- Featured Image -->
              <?php if (has_post_thumbnail($recipe)) : ?>
              <a href="<?php echo get_the_permalink($recipe); ?>">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                  <?php echo wp_get_attachment_image(get_post_thumbnail_id($recipe), 'full', false, ['class' => 'full']); ?>
                </div>
              </div>
              </a>
              <?php endif; ?>
              
              <div class="featured-meta text-white">
              <h4 class="fw-bold pb-lg-4 pb-2"><a href="<?php echo esc_url(get_permalink($recipe)); ?>"><?php echo get_the_title($recipe); ?></a></h4>
                <?php
                if ($serving_size= get_field('description_serving_size', $recipe)) {
                  echo ' <p class="mb-1 mb-lg-2">' . __('Serving Size: ', 'ajinimoto') . $serving_size . '</p>';
                }
                if ($pre_time= get_field('description_pre_time', $recipe)) {
                  echo ' <p>' . __('Pre Time: ', 'ajinimoto') . $pre_time . '</p>';
                }
                ?>
              </div>
            </div>
          </div>
          <?php endforeach ;
          endif; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="featured-recipes__pattern">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/get-in-touch-pattern.png" alt="">
  </div>
</section>
<?php endif; ?>