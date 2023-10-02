<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

    $selected_terms = get_field('categories');

foreach($selected_terms as $term){
 
    $term_id = $term['category'];
    echo $term_id;

   $term =  get_term($term_id);
 
   echo $term->name;

   $image = get_field('category_image', $term);
  
}
  ?>

<section class="collections">
    <div class="container">
        <?php 
        if ($heading = get_field('heading')) {
          echo '<div class="title-block"><h2>' . $heading . '</h2></div>';
        }
        ?>
       
        <div class="collections-swiper">
            <div class="swiper-init swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="collection-card has-badge">
                            <a href="#" class="collection-card__inner d-block">
                                <span class="badge">Japan’s #1 <br>
                                    Gyoza Brand
                                </span>
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                                    </div>
                                </div>
                                <div class="text-wrapper mt-3 pt-1">
                                    <p>View All Dumplings</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="collection-card">
                            <a href="#" class="collection-card__inner d-block">
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                                    </div>
                                </div>
                                <div class="text-wrapper mt-3 pt-1">
                                    <p>View All Rice</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="collection-card">
                            <a href="#" class="collection-card__inner d-block">
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                                    </div>
                                </div>
                                <div class="text-wrapper mt-3 pt-1">
                                    <p>View All Dumplings</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="collection-card">
                            <a href="#" class="collection-card__inner d-block">
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                                    </div>
                                </div>
                                <div class="text-wrapper mt-3 pt-1">
                                    <p>View All Rice</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="collection-card">
                            <a href="#" class="collection-card__inner d-block">
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-1.png" alt="">
                                    </div>
                                </div>
                                <div class="text-wrapper mt-3 pt-1">
                                    <p>View All Dumplings</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="collection-card">
                            <a href="#" class="collection-card__inner d-block">
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/collection-card-img-2.png" alt="">
                                    </div>
                                </div>
                                <div class="text-wrapper mt-3 pt-1">
                                    <p>View All Rice</p>
                                </div>
                            </a>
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