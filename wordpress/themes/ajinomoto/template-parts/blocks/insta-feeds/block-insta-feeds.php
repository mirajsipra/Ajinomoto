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
<section class="insta-feed">
    <div class="container">
        <div class="title-block">
            <h2>Follow Us <a href="#" class="dont-break-out">@AjinomotoFoodsNorthAmerica</a></h2>
        </div>
    </div>
    <div class="insta-feed__swiper">
        <div class="swiper-init swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-1.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-2.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-3.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-4.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-5.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-6.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-7.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-2.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-3.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-1.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-4.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-4.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-5.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-6.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-7.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="insta-feed__image">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/insta-feed-2.png" alt="">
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