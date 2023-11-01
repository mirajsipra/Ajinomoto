<?php

$hide_social_media = get_field('group_product_single_hide_social_media', 'option');
$accordion_heading = get_field('accordion_heading');
$accordion_type = get_field('accordion_type');
$accordion_image = get_field('accordion_image');
$accordion_video = get_field('accordion_video');
$accordion_data = get_field('accordion_accordions');
$counter = 1;
?>

<section class="accordion-with-image bg-red">
  <div class="container">
    <div class="row flex-lg-row-reverse">

      <!-- Image  -->
      <?php if ($accordion_type == 'image' && $accordion_image): ?>
        <div class="col-lg-6">
          <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
              <?php echo wp_get_attachment_image($accordion_image, 'full', false, ['class' => 'full']); ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Video -->
      <?php if ($accordion_type == 'video' && $accordion_video): ?>
        <div class="col-lg-6">
          <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
            <video loop autoplay muted playsinline>
                <source src="<?php echo $accordion_video ?>" type="video/mp4">
                <?php echo __('Your browser does not support the video tag.', 'ajinomoto'); ?>
            </video>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <div class="col-lg-6">
        <div class="accordion-block">
          <?php if ($accordion_heading): ?>
            <div class="product-content text-white pt-5">
              <p class="copy-xl font-retail">
                <?php echo $accordion_heading; ?>
              </p>
            </div>
          <?php
          endif;

          // Faq
          if (!empty($accordion_data)):
          ?>
            <div class="product-accordion">
              <div class="accordion accordion-flush" id="productAccordion">
                <?php foreach ($accordion_data as $faq): ?>
                  <div class="accordion-item">

                    <?php if ($faq['title']): ?>
                      <div class="accordion-header font-retail" id="productaccordion<?php echo $counter; ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse<?php echo $counter; ?>" aria-expanded="false"
                          aria-controls="collapse<?php echo $counter; ?>">
                          <h4 class="copy-lg pe-3">
                            <?php echo $faq['title']; ?>
                          </h4>
                        </button>
                      </div>
                      <?php
                    endif;

                    $type = $faq['type'];
                    $description = $faq['description'];
                    $image = $faq['image'];

                    if ($image || $description):
                      ?>
                      <div id="collapse<?php echo $counter; ?>" class="accordion-collapse collapse"
                        aria-labelledby="productaccordion<?php echo $counter; ?>" data-bs-parent="#productAccordion">
                        <div class="accordion-body text-white">
                          <?php
                          if ($type == 'text' && $description) {
                            echo '<p class="copy-md">' . $description . '</p>';
                          } elseif ($type == 'image') {
                            echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                          }
                          ?>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                  <?php $counter++; ?>
                <?php endforeach; ?>
              </div>
            </div>
          <?php
          endif;

          // Social Media
          if (!$hide_social_media): ?>
            <div class="product-icons">
              <div class="social-icon__title text-white">
                <p class="copy-lg font-retail"><?php echo __('Share', 'ajinomoto'); ?></p>
              </div>
              <div class="social-icons">
                <?php echo do_shortcode('[ajinomo_share]'); ?>
              </div>
            </div>
          <?php endif; ?>
          
        </div>
      </div>
    </div>
  </div>
  <div class="accordion-with-image__pattern">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/accordion-pattern.png" alt="">
  </div>
</section>
