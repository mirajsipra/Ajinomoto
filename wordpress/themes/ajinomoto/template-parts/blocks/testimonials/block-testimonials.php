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
  <div class="container">
    <div class="title-block">
      <h2>Hear from our happy customers</h2>
    </div>
  </div>
  <div class="testimonials-swiper">
    <div class="swiper-icon-image">
      <div class="image-ratio image-ratio--square">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/swiper-icon-img.png" alt="">
      </div>
    </div>
    <div class="swiper-init swiper">
      <div class="swiper-wrapper">
        <div class="swiper-slide">
          <div class="testimonials__block">
            <div class="testimonials__block__inner bg-light">
              <div class="row align-items-center w-100 g-0">
                <div class="col-lg-6">
                  <div class="product-block text-center">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-1.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta mt-4 pt-lg-2">
                      <h5 class="font-helvetica">Pork & Chicken Gyoza Family Pack</h5>
                      <div class="btn-wrapper mt-4">
                        <a href="#" class="btn btn-secondary">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="content-block text-block">
                    <div class="rating-stars">
                      <ul class="list-reset d-flex">
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                      </ul>
                    </div>
                    <div class="text-wrapper">
                      <h4 class="font-helvetica font-bold">“Aliquam lacinia est ultrices, ultricies magna maximus.”</h4>
                      <p>Quisque efficitur ante sit amet diam gravida iaculis ac ac nulla. Suspendisse massa nisl,
                        fringilla ut augue et, condimentum scelerisque lectus. In viverra erat ligula, a fringilla
                        tellus dictum vel</p>
                      <div class="user-meta">
                        <p><i>Henry Itondo, NY</i></p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="testimonials__block">
            <div class="testimonials__block__inner bg-light">
              <div class="row align-items-center w-100 g-0">
                <div class="col-lg-6">
                  <div class="product-block text-center">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-2.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta mt-4 pt-lg-2">
                      <h5 class="font-helvetica">Pork & Chicken Gyoza Family Pack</h5>
                      <div class="btn-wrapper mt-4">
                        <a href="#" class="btn btn-secondary">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="content-block text-block">
                    <div class="rating-stars">
                      <ul class="list-reset d-flex">
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                      </ul>
                    </div>
                    <div class="text-wrapper">
                      <h4 class="font-helvetica font-bold">“Aliquam lacinia est ultrices, ultricies magna maximus.”</h4>
                      <p>Quisque efficitur ante sit amet diam gravida iaculis ac ac nulla. Suspendisse massa nisl,
                        fringilla ut augue et, condimentum scelerisque lectus. In viverra erat ligula, a fringilla
                        tellus dictum vel</p>
                      <div class="user-meta">
                        <p><i>Henry Itondo, NY</i></p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="testimonials__block">
            <div class="testimonials__block__inner bg-light">
              <div class="row align-items-center w-100 g-0">
                <div class="col-lg-6">
                  <div class="product-block text-center">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-3.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta mt-4 pt-lg-2">
                      <h5 class="font-helvetica">Pork & Chicken Gyoza Family Pack</h5>
                      <div class="btn-wrapper mt-4">
                        <a href="#" class="btn btn-secondary">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="content-block text-block">
                    <div class="rating-stars">
                      <ul class="list-reset d-flex">
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                      </ul>
                    </div>
                    <div class="text-wrapper">
                      <h4 class="font-helvetica font-bold">“Aliquam lacinia est ultrices, ultricies magna maximus.”</h4>
                      <p>Quisque efficitur ante sit amet diam gravida iaculis ac ac nulla. Suspendisse massa nisl,
                        fringilla ut augue et, condimentum scelerisque lectus. In viverra erat ligula, a fringilla
                        tellus dictum vel</p>
                      <div class="user-meta">
                        <p><i>Henry Itondo, NY</i></p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="testimonials__block">
            <div class="testimonials__block__inner bg-light">
              <div class="row align-items-center w-100 g-0">
                <div class="col-lg-6">
                  <div class="product-block text-center">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-2.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta mt-4 pt-lg-2">
                      <h5 class="font-helvetica">Pork & Chicken Gyoza Family Pack</h5>
                      <div class="btn-wrapper mt-4">
                        <a href="#" class="btn btn-secondary">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="content-block text-block">
                    <div class="rating-stars">
                      <ul class="list-reset d-flex">
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                        <li>
                          <svg xmlns="http://www.w3.org/2000/svg" width="44" height="41" viewBox="0 0 44 41">
                            <path id="Polygon_1" data-name="Polygon 1"
                              d="M20.119,5.216a2,2,0,0,1,3.763,0l3.155,8.745a2,2,0,0,0,1.831,1.321l9.381.235a2,2,0,0,1,1.151,3.6l-7.381,5.542a2,2,0,0,0-.713,2.179l2.661,8.781a2,2,0,0,1-3.032,2.238l-7.815-5.27a2,2,0,0,0-2.236,0l-7.815,5.27a2,2,0,0,1-3.032-2.238L12.7,26.836a2,2,0,0,0-.713-2.179L4.6,19.115a2,2,0,0,1,1.151-3.6l9.381-.235a2,2,0,0,0,1.831-1.321Z"
                              fill="#da3732" />
                          </svg>
                        </li>
                      </ul>
                    </div>
                    <div class="text-wrapper">
                      <h4 class="font-helvetica font-bold">“Aliquam lacinia est ultrices, ultricies magna maximus.”</h4>
                      <p>Quisque efficitur ante sit amet diam gravida iaculis ac ac nulla. Suspendisse massa nisl,
                        fringilla ut augue et, condimentum scelerisque lectus. In viverra erat ligula, a fringilla
                        tellus dictum vel</p>
                      <div class="user-meta">
                        <p><i>Henry Itondo, NY</i></p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="swiper-button-wrapper">
      <div class="swiper-button-prev text-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="19.404" height="34.042" viewBox="0 0 19.404 34.042">
          <path id="Border" d="M19.4,17.021,2.444,34.042,0,31.591,14.625,16.982.039,2.412,2.444,0Z"
            transform="translate(19.404 34.042) rotate(180)" fill="currentColor" />
        </svg>
      </div>
      <div class="swiper-button-next text-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="19.404" height="34.042" viewBox="0 0 19.404 34.042">
          <path id="Border" d="M19.4,17.021,2.444,34.042,0,31.591,14.625,16.982.039,2.412,2.444,0Z"
            fill="currentColor" />
        </svg>
      </div>
    </div>
  </div>
</section>

 

    <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>