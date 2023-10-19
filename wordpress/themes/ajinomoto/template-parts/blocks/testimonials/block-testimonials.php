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
  <section class="testimonials">
    <?php
    // Section Heading
    $heading = get_field('heading');
    if ($heading) {
      echo '<div class="container"><div class="title-block"><h2>' . $heading . '</h2></div></div>';
    }

    // Reviews
    if (have_rows('reviews')) {
      $reviews = get_field('reviews');
      $counter = count($reviews);
      ?>

      <div class="testimonials-swiper">
        <?php
        // Swiper Icon
        $swiper_icon = get_field('swiper_icon');
        if ($swiper_icon) {
          echo '<div class="swiper-icon-image"><div class="image-ratio image-ratio--square">';
          echo wp_get_attachment_image($swiper_icon);
          echo '</div></div>';
        }
        ?>

        <div class="swiper-init swiper">
          <div class="swiper-wrapper">
            <?php
            if (!empty($reviews)) {
              foreach ($reviews as $review) {
                $heading = $review['heading'];
                $description = $review['description'];
                $bio = $review['bio'];
                $hide_rating = $review['hide_rating'];
                $rating = $review['star_rating'];
                echo '<div class="swiper-slide"><div class="testimonials__block"><div class="testimonials__block__inner bg-light"><div class="row align-items-center w-100 g-0">';
  
                // Product Section
                $product_id = $review['product'];
                if ($product_id) {
                  echo '<div class="col-lg-6"><div class="product-block text-center">';
                  if (has_post_thumbnail($product_id)) {
                    echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square image-ratio--contain">';
                    echo wp_get_attachment_image(get_post_thumbnail_id($product_id), 'full', false, ['class' => 'full']);
                    echo '</div></div>';
                  }
                  echo '<div class="product-meta mt-4 pt-lg-2">';
                  echo '<h5 class="font-helvetica">' . get_the_title($product_id) . '</h5>';
                  echo '<div class="btn-wrapper mt-4"><a href="' . get_the_permalink($product_id) . '" class="btn btn-secondary">' . __('View Product', 'ajinomoto') . '</a></div>';
                  echo '</div>';
                  echo '</div></div>';
                }
  
                // Reviews Content
                if ($heading || $description || $bio) {
                  echo '<div class="col-lg-6"><div class="content-block text-block">';
                  // Rating
                  if (!$hide_rating) {
                    echo '<div class="rating-stars"><ul class="list-reset d-flex">';
                      $average_stars = round( $rating * 2 ) / 2;
                      $drawn = 5;
                      // full star.
                      for ( $star = 0; $star < floor( $average_stars ); $star++ ) {
                        $drawn--;
                        echo '<li>';
                        get_template_part('template-parts/svgs/svg-icon', 'rating-star');
                        echo '</li>';
                      }
                  
                      // half star.
                      if ( $rating - floor( $average_stars ) === 0.5 ) {
                        $drawn--;
                        echo '<li>';
                        get_template_part('template-parts/svgs/svg-icon', 'rating-star-half');
                        echo '</li>';
                      }
                  
                      // empty star.
                      for ( $star = 0; $star < $drawn; $star++ ) {
                        echo '<li>';
                        get_template_part('template-parts/svgs/svg-icon', 'rating-star-blank');
                        echo '</li>';;
                      }
                
                    echo '</ul></div>';
                  }
  
                  echo '<div class="text-wrapper">';
                    if ($heading) {
                      echo '<h4 class="font-helvetica font-bold">“' . $heading . '”</h4>';
                    }
                    if ($description) {
                      echo '<p>' . $description . '</p>';
                    }
                    if ($bio) {
                      echo '<div class="user-meta"><p><i>' . $bio . '</i></p></div>';
                    }
                    echo '</div>';
                  echo '</div></div>';
                }
  
                echo '</div></div></div></div>';
              }
            }
            ?>
            <?php
            if (!empty($reviews)) {
              foreach ($reviews as $review) {
                $heading = $review['heading'];
                $description = $review['description'];
                $bio = $review['bio'];
                $hide_rating = $review['hide_rating'];
  
                echo '<div class="swiper-slide"><div class="testimonials__block"><div class="testimonials__block__inner bg-light"><div class="row align-items-center w-100 g-0">';
  
                // Product Section
                $product_id = $review['product'];
                if ($product_id) {
                  echo '<div class="col-lg-6"><div class="product-block text-center">';
                  if (has_post_thumbnail($product_id)) {
                    echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square image-ratio--contain">';
                    echo wp_get_attachment_image(get_post_thumbnail_id($product_id), 'full', false, ['class' => 'full']);
                    echo '</div></div>';
                  }
                  echo '<div class="product-meta mt-4 pt-lg-2">';
                  echo '<h5 class="font-helvetica">' . get_the_title($product_id) . '</h5>';
                  echo '<div class="btn-wrapper mt-4"><a href="' . get_the_permalink($product_id) . '" class="btn btn-secondary">' . __('View Product', 'ajinomoto') . '</a></div>';
                  echo '</div>';
                  echo '</div></div>';
                }
  
                // Reviews Content
                if ($heading || $description || $bio) {
                  echo '<div class="col-lg-6"><div class="content-block text-block">';
  
                  // Rating
                  if (!$hide_rating) {
                    echo '<div class="rating-stars"><ul class="list-reset d-flex">';
                    for ($star_icon = 0; $star_icon < 5; $star_icon++) {
                      echo '<li>';
                      get_template_part('template-parts/svgs/svg-icon', 'rating-star');
                      echo '</li>';
                    }
                    echo '</ul></div>';
                  }
  
                  echo '<div class="text-wrapper">';
                    if ($heading) {
                      echo '<h4 class="font-helvetica font-bold">“' . $heading . '”</h4>';
                    }
                    if ($description) {
                      echo '<p>' . $description . '</p>';
                    }
                    if ($bio) {
                      echo '<div class="user-meta"><p><i>' . $bio . '</i></p></div>';
                    }
                    echo '</div>';
                  echo '</div></div>';
                }
  
                echo '</div></div></div></div>';
              }
            }
            ?>
          </div>
        </div>

        <?php
        if ($counter > 1) {
          echo '<div class="swiper-button-wrapper">';
          // Swiper Next
          echo '<div class="swiper-button-prev text-secondary">';
          get_template_part('template-parts/svgs/svg-icon', 'swiper-next');
          echo '</div>';
          // Swiper Prev
          echo '<div class="swiper-button-next text-secondary">';
          get_template_part('template-parts/svgs/svg-icon', 'swiper-prev');
          echo '</div>';
          echo '</div>';
        }
        ?>
      </div>
      <?php
    }
    ?>
  </section>

  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>