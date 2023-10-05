<?php
/**
 * Template part for displaying posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package ajinomoto
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

<section class="product-detail">
  <div class="row height-100 g-0">
    <div class="col-lg-6">
      <div class="product-meta__wrapper d-lg-none">
        <div class="container">
          <div class="breadcrumb-wrapper p-0">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item text-charcoal font-bold"><a href="#">PRODUCTS</a></li>
                <li class="breadcrumb-item text-charcoal font-bold active" aria-current="page">RICE</li>
              </ol>
            </nav>
          </div>
          <div class="product-title mt-3">
            <h1 class="font-retail">Yakitori Chicken Fried Rice</h1>
          </div>
        </div>
      </div>
      <div class="product-detail__swiper">
        <div class="swiper product-detail__main-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-1.png">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-2.png">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-3.png">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-4.png">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-5.png">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-6.png">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-2.png">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-4.png">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__image">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-6.png">
                </div>
              </div>
            </div>

          </div>
          <div class="swiper-button-next">
            <svg xmlns="http://www.w3.org/2000/svg" width="15.676" height="27.501" viewBox="0 0 15.676 27.501">
              <g id="Border" transform="translate(0 27.501) rotate(-90)">
                <path id="Border-2" data-name="Border"
                  d="M15.676,13.75,1.974,27.5,0,25.521l11.815-11.8L.031,1.948,1.974,0Z"
                  transform="translate(27.501) rotate(90)" fill="#fff">
              </g>
            </svg>
          </div>
          <div class="swiper-button-prev">
            <svg xmlns="http://www.w3.org/2000/svg" width="15.676" height="27.501" viewBox="0 0 15.676 27.501">
              <g id="Border" transform="translate(15.676) rotate(90)">
                <path id="Border-2" data-name="Border"
                  d="M15.676,13.75,1.974,27.5,0,25.521l11.815-11.8L.031,1.948,1.974,0Z"
                  transform="translate(27.501) rotate(90)" fill="#fff">
              </g>
            </svg>
          </div>
        </div>
        <div class="swiper product-detail__thumbs-nav">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-1.png" class="thumb-img">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-2.png" class="thumb-img">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-3.png" class="thumb-img">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-4.png" class="thumb-img">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-5.png" class="thumb-img">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-6.png" class="thumb-img">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-2.png" class="thumb-img">
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-4.png" class="thumb-img">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="product-detail__thumbs">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-detail-img-6.png" class="thumb-img">
                </div>
              </div>
            </div>

          </div>
        </div>
        <div class="logo-wrapper">
          <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-logo.png" alt="">
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="product-detail__content">
        <div class="product-detail__content--inner">
          <div class="breadcrumb-wrapper d-none d-lg-block">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item text-red font-bold"><a href="#">PRODUCTS</a></li>
                <li class="breadcrumb-item text-red font-bold active" aria-current="page">RICE</li>
              </ol>
            </nav>
          </div>
          <div class="product-title d-none d-lg-block">
            <h1 class="font-retail">Yakitori Chicken Fried Rice</h1>
          </div>
          <div class="product-swatches">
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
          </div>
          <div class="btn-wrapper"><a href="#" class="btn btn-charcoal">Shop Now</a></div>
          <div class="content-block">
            <p class="copy-md">Made with grilled white meat and tender vegetables in an authentic savory sauce.<br><br>
              Ready in 3 minutes. Includes 6 servings.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="accordion-with-image bg-red">
  <div class="container">
    <div class="row flex-lg-row-reverse">
      <div class="col-lg-6">
        <div class="image-wrapper">
          <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/accordion-right-image.png" alt="">
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="accordion-block">
          <div class="product-content text-white pt-5">
            <p class="copy-xl font-retail">Yakitori (やきとり) is a traditional food in Japan that consists of a bite-sized
              chicken grilled on an open fire.</p>
          </div>
          <div class="product-accordion">
            <div class="accordion accordion-flush" id="productAccordion">
              <div class="accordion-item">
                <div class="accordion-header font-retail" id="productaccordionOne">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <h4 class="copy-lg pe-3">COOKING INSTRUCTIONS</h4>
                  </button>
                </div>
                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="productaccordionOne"
                  data-bs-parent="#productAccordion">
                  <div class="accordion-body text-white">
                    <p class="copy-md">
                      cooked rice, cooked seasoned chicken white meat cubes (chicken white meat, sweet cooking rice wine
                      (water, mirin (water, rice, alcohol, salt, koji). sugar,
                      lactic nad sugar, less than 2% of: soy sauce
                      (water, wheat, soybeans, salt, tapioca starch, soybean oil sea salt, natural flavor sauce (water,
                      wheat salt, alcohol), orange carrots. leeks, yellow
                      carrots, sweet cooking rice wine (water, mirin
                      water, rice, alcohol, salt, koji aspergillus oryzae. sugar, lactic acid), canola oil, edamame
                      soybeans, green peas, contains less than 2% of each of the
                      following: red bell peppers, roasted sweet
                      corn, onions, seaweed extract (water, kelp extract, dextrin, alcohol, salt, xanthan gum), sugar,
                      soy sauce powder (soy sauce soybeans, wheat, salt maltose
                      tri, salt, sesame oil garlic, black pepper,
                      disodium inosinate, disodium guanylate.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header font-retail" id="productaccordionTwo">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <h4 class="copy-lg pe-3">FULL INGREDIENTS</h4>
                  </button>
                </div>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="productaccordionTwo"
                  data-bs-parent="#productAccordion">
                  <div class="accordion-body text-white">
                    <p class="copy-md">
                      cooked rice, cooked seasoned chicken white meat cubes (chicken white meat, sweet cooking rice wine
                      (water, mirin (water, rice, alcohol, salt, koji). sugar,
                      lactic nad sugar, less than 2% of: soy sauce
                      (water, wheat, soybeans, salt, tapioca starch, soybean oil sea salt, natural flavor sauce (water,
                      wheat salt, alcohol), orange carrots. leeks, yellow
                      carrots, sweet cooking rice wine (water, mirin
                      water, rice, alcohol, salt, koji aspergillus oryzae. sugar, lactic acid), canola oil, edamame
                      soybeans, green peas, contains less than 2% of each of the
                      following: red bell peppers, roasted sweet
                      corn, onions, seaweed extract (water, kelp extract, dextrin, alcohol, salt, xanthan gum), sugar,
                      soy sauce powder (soy sauce soybeans, wheat, salt maltose
                      tri, salt, sesame oil garlic, black pepper,
                      disodium inosinate, disodium guanylate.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <div class="accordion-header font-retail" id="productaccordionThree">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    <h4 class="copy-lg pe-3">VIEW NUTRITION</h4>
                  </button>
                </div>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="productaccordionThree"
                  data-bs-parent="#productAccordion">
                  <div class="accordion-body text-white">
                    <div class="image-wrapper">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/VIEW NUTRITION.png" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="product-icons">
            <div class="social-icon__title text-white">
              <p class="copy-lg font-retail">Share</p>
            </div>
            <div class="social-icons">
              <ul>
                <li>
                    <a href="#"><svg id="Social_Network_Facebook" data-name="Social Network/Facebook"
                      xmlns="http://www.w3.org/2000/svg" width="28.61" height="28.61" viewBox="0 0 28.61 28.61">
                      <rect id="Area" width="28.61" height="28.609" transform="translate(0 0.001)" fill="none" />
                      <path id="Facebook"
                        d="M14.305,28.61H2.861A2.864,2.864,0,0,1,0,25.748V2.861A2.864,2.864,0,0,1,2.861,0H25.749A2.864,2.864,0,0,1,28.61,2.861V25.748a2.864,2.864,0,0,1-2.861,2.861H18.6V17.838h3.667l.588-4.039H18.6V12.073c0-1.664.537-2.312,1.916-2.312h2.377V5.9l-.045-.006a20.941,20.941,0,0,0-2.924-.171,5.609,5.609,0,0,0-4.114,1.415,6.116,6.116,0,0,0-1.5,4.494V13.8H10.014v4.039h4.291v10.77Z"
                        fill="currentColor" />
                    </svg>
                  </a>
                </li>
                <li><a href="#"><svg id="Social_Network_Twitter" data-name="Social Network/Twitter"
                      xmlns="http://www.w3.org/2000/svg" width="28.61" height="28.61" viewBox="0 0 28.61 28.61">
                      <rect id="Area" width="28.61" height="28.61" transform="translate(0 0)" fill="none" />
                      <path id="Twitter"
                        d="M25.749,28.61H2.861A2.864,2.864,0,0,1,0,25.749V2.861A2.864,2.864,0,0,1,2.861,0H25.749A2.864,2.864,0,0,1,28.61,2.861V25.749A2.864,2.864,0,0,1,25.749,28.61ZM4.292,20.388v0a11.96,11.96,0,0,0,6.3,1.783,11.408,11.408,0,0,0,11.69-11.3c0-.172,0-.344-.012-.514A8.19,8.19,0,0,0,24.319,8.3a8.453,8.453,0,0,1-2.36.626,4,4,0,0,0,1.806-2.2,8.416,8.416,0,0,1-2.61.964,4.192,4.192,0,0,0-3-1.255,4.046,4.046,0,0,0-4.108,3.972,3.883,3.883,0,0,0,.106.905A11.844,11.844,0,0,1,5.685,7.163a3.881,3.881,0,0,0-.555,2,3.935,3.935,0,0,0,1.827,3.306,4.224,4.224,0,0,1-1.86-.5v.05a4.016,4.016,0,0,0,3.3,3.895,4.276,4.276,0,0,1-1.857.068,4.093,4.093,0,0,0,3.838,2.759,8.367,8.367,0,0,1-5.1,1.7A8.545,8.545,0,0,1,4.292,20.388Z"
                        fill="currentColor" />
                    </svg>
                  </a>
                </li>
                <li><a href="#"><svg id="Social_Network_Instagram" data-name="Social Network/Instagram"
                      xmlns="http://www.w3.org/2000/svg" width="28.61" height="28.61" viewBox="0 0 28.61 28.61">
                      <rect id="Area" width="28.61" height="28.61" fill="none" />
                      <path id="Instagram"
                        d="M20.027,0A8.583,8.583,0,0,1,28.61,8.583V20.027a8.583,8.583,0,0,1-8.583,8.583H8.583A8.583,8.583,0,0,1,0,20.027V8.583A8.583,8.583,0,0,1,8.583,0ZM14.305,7.153a7.153,7.153,0,1,0,7.153,7.153A7.16,7.16,0,0,0,14.305,7.153Zm8.583-2.861a1.538,1.538,0,0,0-1.431,1.431,1.431,1.431,0,1,0,2.861,0A1.538,1.538,0,0,0,22.888,4.292Zm-8.583,5.722A4.292,4.292,0,1,0,18.6,14.305,4.292,4.292,0,0,0,14.305,10.014Z"
                        fill="currentColor" fill-rule="evenodd" />
                    </svg>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="product-how-to-use bg-yellow">
  <div class="container">
    <div class="title-block text-center mx-auto">
      <h2>How to use Hondashi:<br>
        Infinitely versatile</h2>
    </div>
  </div>

  <div class="product-swiper">
    <div class="swiper product-usage-swiper">
      <div class="container swiper-button-wrapper">
        <div class="swiper-button-next">
          <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86">
            <g id="Group_233" data-name="Group 233" transform="translate(-1026 -5456)">
              <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(1026 5456)" fill="none" stroke="currentColor"
                stroke-width="1">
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
        <div class="swiper-button-prev">
          <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86">
            <g id="Group_232" data-name="Group 232" transform="translate(-1026 -5456)">
              <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(1026 5456)" fill="none" stroke="currentColor"
                stroke-width="1">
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
      </div>
      <div class="swiper-wrapper">
        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-1.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-2.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-3.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-4.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-1.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-2.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-2.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-2.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="product-use__card">
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-how-to-use-2.png" alt="">
              </div>
            </div>
            <div class="content-block">
              <h6 class="h6-6">08/21/23 NEWS</h6>
              <h4>Make an instant soup</h4>
              <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a
                fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia
                est ultrices, ultricies magna
                maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="product-bottom-image">
    <div class="image-ratio image-ratio--square">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/spoon-img.png" alt="">
    </div>
  </div>

</section>


<section class="featured-recipes">
  <div class="container">
    <div class="title-block text-white mb-lg-5 mb-4 pb-3">
      <h2>Featured Recipes</h2>
    </div>
    <div class="featured-recipes__swiper">
      <div class="swiper-init swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="featured-recipes__card">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/featured-recipe-1.png" alt="">
                </div>
              </div>
              <div class="featured-meta text-white">
                <h4 class="fw-bold pb-lg-4 pb-2">Recipe Title</h4>
                <p>Serving Size: 3</p>
                <p class="pb-lg-2 mb-lg-1">Pre Time: 60 mins</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="featured-recipes__card">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/featured-recipe-2.png" alt="">
                </div>
              </div>
              <div class="featured-meta text-white">
                <h4 class="fw-bold pb-lg-4 pb-2">Recipe Title</h4>
                <p>Serving Size: 3</p>
                <p class="pb-lg-2 mb-lg-1">Pre Time: 60 mins</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="featured-recipes__card">
              <div class="image-wrapper">
                <div class="image-ratio image-ratio--square">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/featured-recipe-3.png" alt="">
                </div>
              </div>
              <div class="featured-meta text-white">
                <h4 class="fw-bold pb-lg-4 pb-2">Recipe Title</h4>
                <p>Serving Size: 3</p>
                <p class="pb-lg-2 mb-lg-1">Pre Time: 60 mins</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="recommended-products">
  <div class="container-xl position-relative p-0 ">
    <div class="container absolute-center">
      <div class="row">
        <div class="col-lg-3">
          <div class="content-block">
            <h2 class="font-retail">You may also like</h2>
            <div class="btn-wrapper d-none d-lg-block">
              <a href="#" class="btn btn-outline-black">All Products</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row g-0">
      <div class="col-lg-9 ms-auto">
        <div class="recommended-products__slider">
          <div class="swiper swiper-init">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-2.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Karaage</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-3.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Pork & Chicken Gyoza</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-4.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Vegetable Chow Mein</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-5.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">HONDASHI® 4.23oz Box</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-3.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Pork & Chicken Gyoza</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-4.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">Vegetable Chow Mein</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="recommended-products--card">
                  <div class="recommended-products--card--inner">
                    <div class="image-wrapper">
                      <div class="image-ratio image-ratio--square image-ratio--contain">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/static-5.png" alt="">
                      </div>
                    </div>
                    <div class="product-meta">
                      <h5 class="pb-lg-4 pb-3">HONDASHI® 4.23oz Box</h5>
                      <div class="btn-wrapper mt-auto">
                        <a href="#" class="btn btn-black">View Product</a>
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
    <div class="container d-lg-none">
      <div class="btn-wrapper mt-4 pt-3">
        <a href="#" class="btn btn-outline-black">All Products</a>
      </div>
    </div>
  </div>
</section>

</article><!-- #post-## -->
