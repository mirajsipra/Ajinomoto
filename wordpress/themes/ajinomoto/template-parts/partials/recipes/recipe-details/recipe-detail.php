<?php

  $recipe_group = get_field('description', get_the_ID()); 
  $hide_social_media = get_field('group_recipe_single_hide_social_media', 'option');
  if (!empty($recipe_group) ) :

  $serving_size = $recipe_group['serving_size'];
  $pre_time = $recipe_group['pre_time'];
  $product_used = $recipe_group['product_used'];
  $description = $recipe_group['content'];
  $buttons = $recipe_group['button'];

?>

<section class="recipe-detail">
  <div class="row h-100 g-0">
    <!-- Mobile Column -->
    <div class="col-lg-6 order-3 d-lg-none">
      <div class="recipe-detail__additional">
        <?php
        if ($pre_time || $product_used) {
          echo '<div class="recipe-detail__inner--meta"><ul>';
          if ($pre_time) {
            echo '<li><p class="font-bold text-uppercase">Preparation time</p><p>' . $pre_time . '</p></li>';
          }
          if ($product_used) {
            echo '<li><p class="font-bold text-uppercase">PRODUCTS USED</p><p>' . $product_used . '</p></li>';
          }
          echo '</ul></div>';
        }
    
        if (!$hide_social_media): ?>
          <div class="recipe-detail__inner--icons">
              <div class="title-block">
                <p class="font-bold">SHARE</p>
              </div>
              <div class="social-icons">
              <ul>
                <li>
                  <a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank">
                    <?php get_template_part('/template-parts/svgs/svg-icon', 'facebook'); ?>
                  </a>
                </li>
                <li>
                  <a href="https://twitter.com/intent/tweet/?url=<?php the_permalink() ?>" target="_blank">
                    <?php get_template_part('/template-parts/svgs/svg-icon', 'twitter'); ?>
                  </a>
                </li>
                <li>
                  <a href="https://www.instagram.com/share?url=<?php the_permalink(); ?>" target="_blank">
                    <?php get_template_part('/template-parts/svgs/svg-icon', 'instagram'); ?>
                  </a>
                </li>
              </ul>
              </div>
            </div>
        <?php endif; ?>
      </div>
    </div>
    
    <!-- Image -->
    <?php if (has_post_thumbnail()): ?>
    <div class="col-lg-6 order-2 order-lg-1">
      <div class="recipe-detail__image">
        <div class="image-ratio image-ratio--square">
          <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Content Details -->
    <div class="col-lg-6 order-1 order-lg-2">
      <div class="recipe-detail__inner">
        <div class="content-block">
            <?php

              // Breadcumbs
              $recipe = get_queried_object();
              if (is_a($recipe, 'WP_Post') && 'recipe' === $recipe->post_type) {

                  $taxonomies = get_object_taxonomies($recipe->post_type);
                  if (!empty($taxonomies)) {
                      $recipe_taxonomy = $taxonomies[0];
                      echo '<div class="breadcrumb-wrapper">';
                      // Get the terms associated with the current recipe
                      $recipe_terms = wp_get_post_terms($recipe->ID, $recipe_taxonomy);
                      if (!empty($recipe_terms)) {
                          $recipe_term = $recipe_terms[0];
                          
                          echo '<nav aria-label="breadcrumb">';
                          echo '<ol class="breadcrumb m-0">';
                          echo '<li class="breadcrumb-item text-red font-bold active" aria-current="page">' . esc_html($recipe_term->name) . '</li>';
                          echo '</ol>';
                          echo '</nav>';
                      }
                      echo '</div>';
                  }
              }

              // Title
              echo '<div class="recipe-detail__inner--title"><h1>' . get_the_title() . '</h1></div>';
              
              // Description
              if ($description) {
                echo '<div class="recipe-detail__inner--content"><p>' . $description . '</p></div>';
              }

              // Button
              if (!empty($buttons)) {
                echo '<div class="recipe-detail__inner--btns d-flex">';
                foreach($buttons as $button_id) {
                  
                  $button = $button_id['button']; 
                  $type = $button_id['type']; 
                  $style = $button_id['style']; 

                  if ($type == 'link') {
                    $target = ($button['url']) ? 'target="_blank"' : '' ;
                    echo '<a href="' . $button['url'] . '" class="btn ' . $style . '" ' . $target . '>' . $button['title'] . '</a>';
                  } elseif($type == 'print') {
                    echo '<button id="print-recipe" onclick="window.print()" class="btn ' . $style . '" >' . $button['title'] . '</button>';
                  }
                  
                }
                echo '</div>';
              }
              
              // Meta Info
              if ($pre_time || $product_used) {
                echo '<div class="recipe-detail__inner--meta d-lg-block d-none"><ul>';
                if ($pre_time) {
                  echo '<li><p class="font-bold text-uppercase">Preparation time</p><p>' . $pre_time . '</p></li>';
                }
                if ($product_used) {
                  echo '<li><p class="font-bold text-uppercase">PRODUCTS USED</p><p>' . $product_used . '</p></li>';
                }
                echo '</ul></div>';
              }

              // Social Media
              if (!$hide_social_media): ?>
              <div class="recipe-detail__inner--icons d-lg-flex d-none">
                <div class="title-block">
                  <p class="font-bold">SHARE</p>
                </div>
                <div class="social-icons">
                <ul>
                  <li>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank">
                      <?php get_template_part('/template-parts/svgs/svg-icon', 'facebook'); ?>
                    </a>
                  </li>
                  <li>
                    <a href="https://twitter.com/intent/tweet/?url=<?php the_permalink() ?>" target="_blank">
                      <?php get_template_part('/template-parts/svgs/svg-icon', 'twitter'); ?>
                    </a>
                  </li>
                  <li>
                    <a href="https://www.instagram.com/share?url=<?php the_permalink(); ?>" target="_blank">
                      <?php get_template_part('/template-parts/svgs/svg-icon', 'instagram'); ?>
                    </a>
                  </li>
                </ul>
                </div>
              </div>
            <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>