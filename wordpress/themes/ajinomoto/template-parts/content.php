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

<section class="news-articles">
  <diwv class="container">
    <div class="news-articles__wrapper">
      <div class="articles-title">
        <h2>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi vitae tellus nunc</h2>
      </div>
      <div class="article-meta">
        <p>08/21/23</p>
        <a href="#" class="ms-lg-4 ms-3">NEWS</a>
      </div>
      <div class="article-featured-image">
        <div class="image-ratio image-ratio--square">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/news-and-events.png" alt="">
        </div>
      </div>
      <div class="rte generic-content">
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus lectus felis, eget ornare magna congue
          vel. Cras bibendum lobortis felis, sit amet ullamcorper metus tristique
          quis. Phasellus
          commodo mauris libero. Fusce aliquet tortor vitae ante efficitur, ac convallis Leo tempus. Suspendisse
          potenti. Pellentesque interdum mollis ipsum nec pellentesque. Mauris
          scelerisque feugiat purus eu
          ultricies. Vestibulum pharetra nibh id felis tempus dapibus.</p>

        <p>Praesent ut felis enim. Ut efficitur, dolor quis eleifend lobortis, massa felis aliquet erat, nec fringilla
          risus nunc ac leo. Integer sit amet purus nec mi aliquam scelerisque.
          Aenean quam est,
          scelerisque sed eros porttitor, molestie condimentum sem. Donec eu dignissim sem. Praesent congue tristique
          eros, eget ultricies velit iaculis ut. Suspendisse enim libero, egestas
          non tempor eu,
          aliquam quis mauris. Donec in est vel risus commodo aliquam et vel libero. Nunc sed tortor tempor augue
          placerat elementum. Quisque hendrerit porta enim. Aliquam tristique, ligula
          condimentum ultrices
          suscipit, ante metus pellentesque dui, id volutpat diam elit congue diam. Donec porta mauris vel nisl finibus
          fermentum. Proin at eros ultrices, suscipit ipsum ut, convallis dolor.
          Nulla porta
          ultricies odio sed cursus.</p>
        <p>Maecenas egestas mattis nisi, at maximus est fringilla id. Maecenas at velit in ipsum fermentum imperdiet.
          Etiam pulvinar ligula quam, a pretium nisi varius ac. Aliquam velit enim,
          auctor et varius
          ac, vestibulum et metus. Nulla ipsum lorem, vehicula eu urna nec, vulputate placerat nulla. Suspendisse
          potenti. Sed eget nunc sit amet neque bibendum viverra sit amet et nisi. In
          hac habitasse platea
          dictumst. Curabitur sagittis sagittis lacus ac dignissim. Sed vel consectetur lectus. Mauris ac porta justo.
          Aenean ut augue vel sapien imperdiet consectetur at euismod sapien.
          Donec in nulla elit.</p>
      </div>
    </div>
  </div>
</section>
<section class="brand-featured bg-red">
  <div class="container">
    <div class="brand-featured__inner text-white">
      <div class="brand-featured__title">
        <h2 class="font-retail">Featured</h2>
      </div>
      <div class="brand-featured__image">
        <div class="image-wrapper">
          <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/brand-featured-1.png" alt="">
          </div>
        </div>
      </div>
      <div class="brand-featured__content">
        <h4>HONDASHI® 4.23oz Box</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi vitae tellus
          nunc.<br><br>
          Aenean accumsan lectus placerat tellus scelerisque, et bibendum dui faucibus. Ut vehicula nisi a hendrerit
          finibus.
        </p>
        <div class="btn-wrapper">
          <a href="#" class="btn btn-black">Shop Now</a>
          <a href="#" class="btn btn-white">View Product</a>
        </div>
      </div>
    </div>
  </div>
  <div class="brand-featured__pattern">
    <div class="image-ratio image-ratio--square">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/bg-pattern.png" alt="">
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

</article><!-- #post-## -->
