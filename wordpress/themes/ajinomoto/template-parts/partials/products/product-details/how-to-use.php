<?php
$how_to_use = get_field('how_to_use');
if (!empty($how_to_use) && $how_to_use['show_section']):
    $heading = $how_to_use['heading'];
    $pattern_image = $how_to_use['pattern_image'];
    $posts = $how_to_use['how_to_use'];
    $counter = count($posts);

    ?>

    <section class="product-how-to-use bg-yellow">
        <?php
        // Heading
        if ($heading) {
            echo '<div class="container"><div class="title-block text-center mx-auto">';
            echo '<h2>' . $heading . '</h2>';
            echo '</div></div>';
        }
        ?>

        <?php if (!empty($posts)): ?>
            <div class="product-swiper">
                <div class="swiper product-usage-swiper">

                    <?php if ($counter > 1): ?>
                        <div class="container swiper-button-wrapper">
                            <div class="swiper-button-next">
                                <?php get_template_part('/template-parts/svgs/svg-icon-swiper', 'next1'); ?>
                            </div>
                            <div class="swiper-button-prev">
                                <?php get_template_part('/template-parts/svgs/svg-icon-swiper', 'prev1'); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="swiper-wrapper">
                        <?php
                        foreach ($posts as $post_id) {

                            $image = $post_id['image'];
                            $title = $post_id['title'];
                            $description = $post_id['description'];

                            echo '<div class="swiper-slide"><div class="product-use__card">';
                            // Image
                            if ($image) {
                                echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
                                echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                                echo '</div></div>';
                            }

                            // Description
                            if ($title || $description) {
                                echo '<div class="content-block">';
                                if ($title) {
                                    echo '<h4>' . $title . '</h4>';
                                }
                                if ($description) {
                                    echo '<p>' . $description . '</p>';
                                }
                                echo '</div>';
                            }
                            echo '</div></div>';
                        }
                        foreach ($posts as $post_id) {

                            $image = $post_id['image'];
                            $title = $post_id['title'];
                            $description = $post_id['description'];

                            echo '<div class="swiper-slide"><div class="product-use__card">';
                            // Image
                            if ($image) {
                                echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
                                echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                                echo '</div></div>';
                            }

                            // Description
                            if ($title || $description) {
                                echo '<div class="content-block">';
                                if ($title) {
                                    echo '<h4>' . $title . '</h4>';
                                }
                                if ($description) {
                                    echo '<p>' . $description . '</p>';
                                }
                                echo '</div>';
                            }
                            echo '</div></div>';
                        }
                        foreach ($posts as $post_id) {

                            $image = $post_id['image'];
                            $title = $post_id['title'];
                            $description = $post_id['description'];

                            echo '<div class="swiper-slide"><div class="product-use__card">';
                            // Image
                            if ($image) {
                                echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
                                echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                                echo '</div></div>';
                            }

                            // Description
                            if ($title || $description) {
                                echo '<div class="content-block">';
                                if ($title) {
                                    echo '<h4>' . $title . '</h4>';
                                }
                                if ($description) {
                                    echo '<p>' . $description . '</p>';
                                }
                                echo '</div>';
                            }
                            echo '</div></div>';
                        }
                        foreach ($posts as $post_id) {

                            $image = $post_id['image'];
                            $title = $post_id['title'];
                            $description = $post_id['description'];

                            echo '<div class="swiper-slide"><div class="product-use__card">';
                            // Image
                            if ($image) {
                                echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
                                echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                                echo '</div></div>';
                            }

                            // Description
                            if ($title || $description) {
                                echo '<div class="content-block">';
                                if ($title) {
                                    echo '<h4>' . $title . '</h4>';
                                }
                                if ($description) {
                                    echo '<p>' . $description . '</p>';
                                }
                                echo '</div>';
                            }
                            echo '</div></div>';
                        }
                        ?>

                    </div>
                </div>
            </div>

            <?php if ($pattern_image): ?>
                <div class="product-bottom-image">
                    <div class="image-ratio image-ratio--square">
                       <?php echo wp_get_attachment_image($pattern_image,'full', false, ['class'=> 'full']); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
<?php endif; ?>