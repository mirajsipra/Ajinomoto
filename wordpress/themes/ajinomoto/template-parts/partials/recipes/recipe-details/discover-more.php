<?php
$post_id = get_the_ID();

$recipe_cuisine = 'recipe_cuisine'; 
$recipe_complexity = 'recipe_complexity'; 
$recipe_type = 'recipe_type'; 
$recipe_preparation = 'recipe_preparation'; 

$recipe_cuisine_terms = get_the_terms($post_id, $recipe_cuisine); 
$recipe_complexity_terms = get_the_terms($post_id, $recipe_complexity);
$recipe_type_terms = get_the_terms($post_id, $recipe_type);
$recipe_preparation_terms = get_the_terms($post_id, $recipe_preparation);

if (empty($recipe_complexity_terms) && empty($recipe_cuisine_terms) && empty($recipe_type) && empty($recipe_preparation)) {
  return;
}

$related_args = [
  'post__not_in' => [$post_id],
  'posts_per_page' => -1,
  'post_type' => 'recipe',
  'tax_query' => [
    'relation' => 'OR',
    [
      'taxonomy' => $recipe_cuisine,
      'field' => 'id', 
      'terms' => wp_list_pluck($recipe_cuisine_terms, 'term_id'), 
    ],
    [
      'taxonomy' => $recipe_complexity,
      'field' => 'id',
      'terms' => wp_list_pluck($recipe_complexity_terms, 'term_id'), 
    ],
    [
      'taxonomy' => $recipe_type,
      'field' => 'id',
      'terms' => wp_list_pluck($recipe_type_terms, 'term_id'), 
    ],
    [
      'taxonomy' => $recipe_preparation,
      'field' => 'id',
      'terms' => wp_list_pluck($recipe_preparation_terms, 'term_id'), 
    ],
  ],
];

$related_recipes = new WP_Query($related_args);

if (!$related_recipes->have_posts()) {
  return;
}


?>

<section class="discover-more-recipe">
    <div class="container">
        <div class="title-block">
            <h2><?php echo __('Discover More', 'ajinomoto'); ?></h2>
        </div>
        <div class="discover-more-recipe__swiper">
            <div class="swiper discover-more">
                <div class="swiper-wrapper">
                   <?php while ($related_recipes->have_posts()) : $related_recipes->the_post(); ?>
                    <div class="swiper-slide">
                        <div class="discover-card">
                                <?php if (has_post_thumbnail()) : ?>
                                <div class="image-wrapper">
                                  <div class="image-ratio image-ratio--square">
                                    <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
                                  </div>
                                </div>
                            <?php endif; ?>
                            <div class="text-wrapper">
                                <h4 class="fw-bold"><a href="<?php echo esc_url(get_permalink()); ?>"><?php echo get_the_title(); ?></a></h4>
                                <?php
                                if ($serving_size= get_field('description_serving_size')) {
                                  echo ' <p>' . __('Serving Size: ', 'ajinimoto') . $serving_size . '</p>';
                                }
                                if ($pre_time= get_field('description_pre_time')) {
                                  echo ' <p>' . __('Pre Time: ', 'ajinimoto') . $pre_time . '</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                   <?php endwhile; ?>
                   <?php while ($related_recipes->have_posts()) : $related_recipes->the_post(); ?>
                    <div class="swiper-slide">
                        <div class="discover-card">
                                <?php if (has_post_thumbnail()) : ?>
                                <div class="image-wrapper">
                                  <div class="image-ratio image-ratio--square">
                                    <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
                                  </div>
                                </div>
                            <?php endif; ?>
                            <div class="text-wrapper">
                                <h4 class="fw-bold"><a href="<?php echo esc_url(get_permalink()); ?>"><?php echo get_the_title(); ?></a></h4>
                                <?php
                                if ($serving_size= get_field('description_serving_size')) {
                                  echo ' <p>' . __('Serving Size: ', 'ajinimoto') . $serving_size . '</p>';
                                }
                                if ($pre_time= get_field('description_pre_time')) {
                                  echo ' <p>' . __('Pre Time: ', 'ajinimoto') . $pre_time . '</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                   <?php endwhile; ?>
                   <?php while ($related_recipes->have_posts()) : $related_recipes->the_post(); ?>
                    <div class="swiper-slide">
                        <div class="discover-card">
                                <?php if (has_post_thumbnail()) : ?>
                                <div class="image-wrapper">
                                  <div class="image-ratio image-ratio--square">
                                    <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
                                  </div>
                                </div>
                            <?php endif; ?>
                            <div class="text-wrapper">
                                <h4 class="fw-bold"><a href="<?php echo esc_url(get_permalink()); ?>"><?php echo get_the_title(); ?></a></h4>
                                <?php
                                if ($serving_size= get_field('description_serving_size')) {
                                  echo ' <p>' . __('Serving Size: ', 'ajinimoto') . $serving_size . '</p>';
                                }
                                if ($pre_time= get_field('description_pre_time')) {
                                  echo ' <p>' . __('Pre Time: ', 'ajinimoto') . $pre_time . '</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                   <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</section>

