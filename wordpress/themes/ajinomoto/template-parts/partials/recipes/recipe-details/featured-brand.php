<?php extract($args['content']); ?>

<section class="brand-featured bg-red">
  <div class="container">
    <div class="brand-featured__inner text-white">
      <?php if ($heading) : ?>
        <div class="brand-featured__title">
          <h2 class="font-retail"><?php echo $heading ?></h2>
        </div>
      <?php 
        endif; 
        if ($product) : 

         if (has_post_thumbnail($product)) : ?>
        <div class="brand-featured__image">
          <div class="image-wrapper">
            <div class="image-ratio image-ratio--square">
              <?php echo wp_get_attachment_image(get_post_thumbnail_id($product), 'full', false, ['class' => 'full']); ?>
            </div>
          </div>
        </div>
        <div class="brand-featured__content">
          <h4><?php echo get_the_title($product) ?></h4>
          <?php 
          if ($description = get_field('description_product_description', $product)) {
            echo '<p>' . $description . '</p>';
          }
          ?>
          <div class="btn-wrapper">
            <a href="<?php echo $shop_now_url ?>" class="btn btn-black"><?php echo __('Shop Now', 'ajinomoto'); ?></a>
            <a href="<?php echo get_permalink($product) ?>" class="btn btn-white"><?php echo __('View Product', 'ajinomoto'); ?></a>
          </div>
        </div>
      <?php 
        endif;
      endif;
      ?>
    </div>
  </div>
  <?php if (!$hide_pattern) : ?>
    <div class="brand-featured__pattern">
      <div class="image-ratio image-ratio--square">
        <img src="<?php echo get_template_directory_uri() ?>/assets/img/bg-pattern.png" alt="">
      </div>
    </div>
  <?php endif; ?>
</section>
