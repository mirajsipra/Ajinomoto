<?php
extract($args['content']);
if (!$hide_section && isset($posts) && is_array($posts) && !empty($posts)) :
?>

<section class="product-how-to-use bg-yellow <?php the_ID(); ?>">
    <?php
    // Heading
    if ($heading) {
        echo '<div class="container"><div class="title-block text-center mx-auto">';
        echo '<h2>' . $heading . '</h2>';
        echo '</div></div>';
    }
    ?>

    <div class="product-swiper">
        <?php if(!empty($posts)) : ?>
        <div class="swiper product-usage-swiper">
            <div class="container swiper-button-wrapper">
                <div class="swiper-button-next">
                    <?php get_template_part('/template-parts/svgs/svg-icon-swiper', 'next1'); ?>
                </div>
                <div class="swiper-button-prev">
                    <?php get_template_part('/template-parts/svgs/svg-icon-swiper', 'prev1'); ?>
                </div>
            </div>
            <div class="swiper-wrapper">
                <?php
                foreach ($posts as $post_id) :
                    $post = $post_id['post']; 
        
                    ?>
                    <div class="swiper-slide">
                        <div class="product-use__card">
                            <?php if (has_post_thumbnail($post)) : ?>
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <?php echo wp_get_attachment_image(get_post_thumbnail_id($post), 'full', false, ['class' => 'full']); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="content-block">
                                <h4><a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo get_the_title($post); ?></a></h4>
                                <p><?php echo get_the_excerpt($post); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php
                foreach ($posts as $post_id) :
                    $post = $post_id['post']; 
        
                    ?>
                    <div class="swiper-slide">
                        <div class="product-use__card">
                            <?php if (has_post_thumbnail($post)) : ?>
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <?php echo wp_get_attachment_image(get_post_thumbnail_id($post), 'full', false, ['class' => 'full']); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="content-block">
                                <h4><a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo get_the_title($post); ?></a></h4>
                                <p><?php echo get_the_excerpt($post); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php
                foreach ($posts as $post_id) :
                    $post = $post_id['post']; 
        
                    ?>
                    <div class="swiper-slide">
                        <div class="product-use__card">
                            <?php if (has_post_thumbnail($post)) : ?>
                                <div class="image-wrapper">
                                    <div class="image-ratio image-ratio--square">
                                        <?php echo wp_get_attachment_image(get_post_thumbnail_id($post), 'full', false, ['class' => 'full']); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="content-block">
                                <h4><a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo get_the_title($post); ?></a></h4>
                                <p><?php echo get_the_excerpt($post); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php if (!$hide_pattern) : ?>
        <div class="product-bottom-image">
            <div class="image-ratio image-ratio--square">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/spoon-img.png" alt="">
            </div>
        </div>
    <?php endif; ?>
</section>

<?php endif;
wp_reset_postdata(); //
?>
