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
<section class="product-usage">
  <div class="container">
    <div class="row gx-xxl-5 align-items-center">
      <div class="col-lg-6">
        <div class="product-usage__showcase">
          <div class="swiper swiper--images">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="image-wrapper">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/way--1.png" alt="">
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="image-wrapper">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/way--2.png" alt="">
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="image-wrapper">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/way--3.png" alt="">
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="image-wrapper">
                  <div class="image-ratio image-ratio--square">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/way--1.png" alt="">
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-navigations d-lg-none">
              <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86">
                  <g id="Group_232" data-name="Group 232" transform="translate(-1026 -5456)">
                    <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(1026 5456)" fill="none"
                      stroke="currentColor" stroke-width="1">
                      <circle cx="43" cy="43" r="43" stroke="none" />
                      <circle cx="43" cy="43" r="42.5" fill="none" />
                    </g>
                    <g id="Border" transform="translate(1076.25 5486.281) rotate(90)">
                      <path id="Border-2" data-name="Border"
                        d="M14.5,12.719,1.826,25.439,0,23.607,10.929,12.69.029,1.8,1.826,0Z"
                        transform="translate(25.439) rotate(90)" fill="currentColor" />
                    </g>
                  </g>
                </svg>
              </div>
              <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86">
                  <g id="Group_233" data-name="Group 233" transform="translate(-1026 -5456)">
                    <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(1026 5456)" fill="none"
                      stroke="currentColor" stroke-width="1">
                      <circle cx="43" cy="43" r="43" stroke="none" />
                      <circle cx="43" cy="43" r="42.5" fill="none" />
                    </g>
                    <g id="Border" transform="translate(1076.25 5486.281) rotate(90)">
                      <path id="Border-2" data-name="Border"
                        d="M14.5,12.719,1.826,25.439,0,23.607,10.929,12.69.029,1.8,1.826,0Z"
                        transform="translate(0 14.5) rotate(-90)" fill="currentColor" />
                    </g>
                  </g>
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="product-usage__text-content">
          <div class="swiper swiper--text-content">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="content-block">
                  <h5>WAYS TO USE AJI-NO-MOTO®</h5>
                  <h2>Enhance real ingredients</h2>
                  <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                    fringilla tellus dictum vel. Aliquam erat volutpat.
                    Aliquam lacinia est ultrices, ultricies magna
                    maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat
                    volutpat.</p>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="content-block">
                  <h5>WAYS TO USE AJI-NO-MOTO®</h5>
                  <h2>Enhance real ingredients</h2>
                  <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                    fringilla tellus dictum vel. Aliquam erat volutpat.
                    Aliquam lacinia est ultrices, ultricies magna
                    maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat
                    volutpat. Aliquam lacinia est ultrices, ultricies magna maximus.</p>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="content-block">
                  <h5>WAYS TO USE AJI-NO-MOTO®</h5>
                  <h2>Enhance real ingredients</h2>
                  <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                    fringilla tellus dictum vel. Aliquam erat volutpat.
                    Aliquam lacinia est ultrices, ultricies magna
                    maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat
                    volutpat.</p>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="content-block">
                  <h5>WAYS TO USE AJI-NO-MOTO®</h5>
                  <h2>Enhance real ingredients</h2>
                  <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                    fringilla tellus dictum vel. Aliquam erat volutpat.
                    Aliquam lacinia est ultrices, ultricies magna
                    maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat
                    volutpat.</p>
                </div>
              </div>
            </div>
            <div class="swiper-navigations d-none d-lg-flex">
              <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86">
                  <g id="Group_232" data-name="Group 232" transform="translate(-1026 -5456)">
                    <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(1026 5456)" fill="none"
                      stroke="currentColor" stroke-width="1">
                      <circle cx="43" cy="43" r="43" stroke="none" />
                      <circle cx="43" cy="43" r="42.5" fill="none" />
                    </g>
                    <g id="Border" transform="translate(1076.25 5486.281) rotate(90)">
                      <path id="Border-2" data-name="Border"
                        d="M14.5,12.719,1.826,25.439,0,23.607,10.929,12.69.029,1.8,1.826,0Z"
                        transform="translate(25.439) rotate(90)" fill="currentColor" />
                    </g>
                  </g>
                </svg>
              </div>
              <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86">
                  <g id="Group_233" data-name="Group 233" transform="translate(-1026 -5456)">
                    <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(1026 5456)" fill="none"
                      stroke="currentColor" stroke-width="1">
                      <circle cx="43" cy="43" r="43" stroke="none" />
                      <circle cx="43" cy="43" r="42.5" fill="none" />
                    </g>
                    <g id="Border" transform="translate(1076.25 5486.281) rotate(90)">
                      <path id="Border-2" data-name="Border"
                        d="M14.5,12.719,1.826,25.439,0,23.607,10.929,12.69.029,1.8,1.826,0Z"
                        transform="translate(0 14.5) rotate(-90)" fill="currentColor" />
                    </g>
                  </g>
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="product-usage__pattern">
    <div class="image-ratio image-ratio--square">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/usage-pattern.png" alt="">
    </div>
  </div>
</section>
<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>
