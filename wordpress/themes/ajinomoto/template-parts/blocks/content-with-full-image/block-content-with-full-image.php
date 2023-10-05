<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="<?php echo get_template_directory_uri(); ?>/' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

  $row_direction = (get_field('reverse_column')) ? 'flex-lg-row-reverse' : '';

  ?>
 <section class="content-with-full-image">
  <div class="content-with-full-image__text-content">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="title-block">
            <h1>We help Asian Restaurants grow and thrive</h1>
          </div>
        </div>
        <div class="col-md-7">
          <div class="content-block">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus lectus felis, eget ornare magna
            congue vel. Cras bibendum lobortis felis, sit amet ullamcorper metus
            tristique quis. Phasellus
            commodo mauris libero.<br><br>

            Fusce aliquet tortor vitae ante efficitur, ac convallis Leo tempus. Suspendisse potenti. Pellentesque
            interdum mollis ipsum nec pellentesque. Mauris scelerisque feugiat purus eu
            ultricies. Vestibulum
            pharetra nibh id felis tempus dapibus.
          </div>
          <div class="btn-wrapper">
            <a href="#" class="btn btn-black">Call to Action</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="content-with-full-image__image">
    <div class="container">
      <div class="image-wrapper">
        <div class="image-ratio image-ratio--square">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-banner.png" alt="">
        </div>
      </div>
    </div>
  </div>
</section>
 <!-- Two BG option for __text-content if content-with-full-image--filled class is added
    BG options are --------- bg-charcoal or bg-red -------->
<!-- <section class="content-with-full-image content-with-full-image--filled flex-column-reverse">

   <div class="content-with-full-image__text-content bg-charcoal">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="title-block">
            <h1>We help Asian Restaurants grow and thrive</h1>
          </div>
        </div>
        <div class="col-md-7">
          <div class="content-block">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus lectus felis, eget ornare magna
            congue vel. Cras bibendum lobortis felis, sit amet ullamcorper metus
            tristique quis. Phasellus
            commodo mauris libero.<br><br>

            Fusce aliquet tortor vitae ante efficitur, ac convallis Leo tempus. Suspendisse potenti. Pellentesque
            interdum mollis ipsum nec pellentesque. Mauris scelerisque feugiat purus eu
            ultricies. Vestibulum
            pharetra nibh id felis tempus dapibus.
          </div>
          <div class="btn-wrapper">
            <a href="#" class="btn btn-black">Call to Action</a>
          </div>
        </div>
      </div>
      <div class="content-with-full-image__pattern">
        <div class="image-ratio image-ratio--square">
          <img src="<?php //echo get_template_directory_uri(); ?>/assets/img/content-with-full-image--pattern.png" alt="">
        </div>
      </div>
    </div>
  </div>
  <div class="content-with-full-image__image">
    <div class="container">
      <div class="image-wrapper">
        <div class="image-ratio image-ratio--square">
          <img src="<?php //echo get_template_directory_uri(); ?>/assets/img/static-banner.png" alt="">
        </div>
      </div>
    </div>
  </div> 
</section> -->

  <!-- Two BG option for __text-content if content-with-full-image--filled class is added
      BG options are --------- bg-charcoal or bg-red -------->
      
<!-- <section class="content-with-full-image content-with-full-image--filled">
  <div class="content-with-full-image__text-content bg-red">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="title-block">
            <h1>We help Asian Restaurants grow and thrive</h1>
          </div>
        </div>
        <div class="col-md-7">
          <div class="content-block">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus lectus felis, eget ornare magna
            congue vel. Cras bibendum lobortis felis, sit amet ullamcorper metus
            tristique quis. Phasellus
            commodo mauris libero.<br><br>

            Fusce aliquet tortor vitae ante efficitur, ac convallis Leo tempus. Suspendisse potenti. Pellentesque
            interdum mollis ipsum nec pellentesque. Mauris scelerisque feugiat purus eu
            ultricies. Vestibulum
            pharetra nibh id felis tempus dapibus.
          </div>
          <div class="btn-wrapper">
            <a href="#" class="btn btn-black">Call to Action</a>
          </div>
        </div>
      </div>
      <div class="content-with-full-image__pattern">
        <div class="image-ratio image-ratio--square">
          <img src="<?php //echo get_template_directory_uri(); ?>/assets/img/content-with-full-image--pattern.png" alt="">
        </div>
      </div>
    </div>
  </div>
  <div class="content-with-full-image__image">
    <div class="container">
      <div class="image-wrapper">
        <div class="image-ratio image-ratio--square">
          <img src="<?php //echo get_template_directory_uri(); ?>/assets/img/static-banner.png" alt="">
        </div>
      </div>
    </div>
  </div>
</section> -->


  <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>