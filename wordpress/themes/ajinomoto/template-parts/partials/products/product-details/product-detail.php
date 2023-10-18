<section class="product-detail">
  <div class="row height-100 g-0">
    <div class="col-lg-6">
      <div class="product-meta__wrapper d-lg-none">
        <div class="container">
          <div class="breadcrumb-wrapper p-0">
          <?php
              $product = get_queried_object();
              if (is_a($product, 'WP_Post') && 'product' === $product->post_type) {

                  $taxonomies = get_object_taxonomies($product->post_type);
                  if (!empty($taxonomies)) {
                      $product_taxonomy = $taxonomies[0];
                      
                      // Get the terms associated with the current product
                      $product_terms = wp_get_post_terms($product->ID, $product_taxonomy);
                      if (!empty($product_terms)) {
                          $product_term = $product_terms[0];
                          
                          echo '<nav aria-label="breadcrumb">';
                          echo '<ol class="breadcrumb m-0">';
                          echo '<li class="breadcrumb-item text-red font-bold"><a href="' . get_post_type_archive_link('product') . '">PRODUCTS</a></li>';
                          echo '<li class="breadcrumb-item text-red font-bold active" aria-current="page">' . esc_html($product_term->name) . '</li>';
                          echo '</ol>';
                          echo '</nav>';
                      }
                  }
              }
          ?>
          </div>
          <div class="product-title mt-lg-3">
            <h1 class="font-retail"><?php the_title(); ?></h1>
          </div>
        </div>
      </div>
      <?php
          $gallery = get_field('description_gallery');
          $image_output = $thumbnail_output = '';
          if (!empty($gallery)) {
            foreach ($gallery as $image) {
              if ($image){
                $image_output .= '<div class="swiper-slide"><div class="product-detail__image"><div class="image-ratio image-ratio--square">'; 
                $image_output .= wp_get_attachment_image($image, 'full', false, ['class'=> 'full']); 
                $image_output .= '</div></div></div>'; 

                $thumbnail_output .= '<div class="swiper-slide"><div class="product-detail__thumbs"><div class="image-ratio image-ratio--square">'; 
                $thumbnail_output .= wp_get_attachment_image($image, 'full', false, ['class'=> 'full']); 
                $thumbnail_output .= '</div></div></div>'; 
            }
          }
        }
        
        if (!empty($gallery)) :
      ?>
      <div class="product-detail__swiper">
        <div class="swiper product-detail__main-swiper">
          <div class="swiper-wrapper">
          <?php echo $image_output; ?>
          </div>
          <div class="swiper-button-next">
            <?php  get_template_part('template-parts/svgs/svg-icon', 'swiper-prev'); ?>
          </div>
          <div class="swiper-button-prev">
           <?php  get_template_part('template-parts/svgs/svg-icon', 'swiper-next'); ?>
          </div>
        </div>
        <div class="swiper product-detail__thumbs-nav">
          <div class="swiper-wrapper">
          <?php echo $thumbnail_output; ?>
          </div>
        </div>

        <?php if ($logo_image = get_field('description_logo_image')) : ?>
        <div class="logo-wrapper">
          <div class="image-ratio image-ratio--square">
            <?php $image_output .= wp_get_attachment_image($logo_image, 'full', false, ['class'=> 'full']); ?>
          </div>
        </div>
        <?php endif; ?>
        
      </div>
      <?php endif; ?>
    </div>
    <div class="col-lg-6">
      <div class="product-detail__content">
        <div class="product-detail__content--inner">
          <div class="breadcrumb-wrapper d-none d-lg-block">
          <?php
              $product = get_queried_object();
              if (is_a($product, 'WP_Post') && 'product' === $product->post_type) {

                  $taxonomies = get_object_taxonomies($product->post_type);
                  if (!empty($taxonomies)) {
                      $product_taxonomy = $taxonomies;
                      
                      // Get the terms associated with the current product
                      $product_terms = wp_get_post_terms($product->ID, $product_taxonomy);
                      if (!empty($product_terms)) {
                          $product_term = $product_terms[0];
                          
                          echo '<nav aria-label="breadcrumb">';
                          echo '<ol class="breadcrumb m-0">';
                          echo '<li class="breadcrumb-item text-red font-bold"><a href="' . get_post_type_archive_link('product') . '">PRODUCTS</a></li>';
                          echo '<li class="breadcrumb-item text-red font-bold active" aria-current="page">' . esc_html($product_term->name) . '</li>';
                          echo '</ol>';
                          echo '</nav>';
                      }
                  }
              }
          ?>

          </div>
          <div class="product-title d-none d-lg-block">
            <h1 class="font-retail"><?php the_title(); ?></h1>
          </div>
          <!-- <div class="product-swatches">
            <div class="product-swatches__title">
              <h5 class="font-bold">Available Sizes:</h5>
            </div>
            <div class="product-swatches__btns">
              <ul>
                <li>
                  <div class="form-radio">
                    <input type="radio" name="size" id="size-1" checked>
                    <label for="size-1">12 oz</label>
                  </div>
                </li>
                <li>
                  <div class="form-radio">
                    <input type="radio" name="size" id="size-2">
                    <label for="size-2">64 oz</label>
                  </div>
                </li>
              </ul>
            </div>
          </div> -->
          <?php 
           if ($button = get_field('description_button')) {
            echo '<div class="btn-wrapper">';
            $target = ($button['target']) ? 'target="_blank"' : '';
            echo '<a href="' . $button['url'] . '" class="btn btn-charcoal" ' . $target . '>' . $button['title'] . '</a>';
            echo '</div>';
           }

           if ($description = get_field('description_product_description')) {
            echo '<div class="content-block"><p class="copy-md">' . $description . '</p></div>';
           }
        ?>
      
      
        </div>
      </div>
    </div>
  </div>
</section>
