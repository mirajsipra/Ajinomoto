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

    <section class="brand-story">

        <?php
        // Background Image
        if ($background_image = get_field('background_image')) {
            echo '<div class="brand-story__bg">';
            echo wp_get_attachment_image($background_image, 'full', false, ['class' => 'full']);
            echo '</div>';
        }

        echo '<div class="brand-story__slider-with-content"><div class="container">';

        // Gallery
        $gallery = get_field('gallery');
        if (!empty($gallery)) {
            echo '<div class="brand-story__swiper"><div class="swiper brandStory"><div class="swiper-wrapper">';
            foreach ($gallery as $image) {
                echo '<div class="swiper-slide"><div class="brand-story-image"><div class="image-ratio image-ratio--square">';
                echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                echo '</div></div></div>';
            }
            foreach ($gallery as $image) {
                echo '<div class="swiper-slide"><div class="brand-story-image"><div class="image-ratio image-ratio--square">';
                echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                echo '</div></div></div>';
            }
            foreach ($gallery as $image) {
                echo '<div class="swiper-slide"><div class="brand-story-image"><div class="image-ratio image-ratio--square">';
                echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                echo '</div></div></div>';
            }
            echo '</div></div></div>';
        }

        // Brand Story Content
        $heading = get_field('heading');
        $description = get_field('description');
        $button = get_field('button');

        if ($heading || $description || $button) {
            echo '<div class="brand-story__headline"><div class="row">';

            // Heading
            if ($heading) {
                echo '<div class="col-md-5"><div class="title-block text-white">';
                echo '<h1>' . $heading . '</h1>';
                echo '</div></div>';
            }

            // Description
            if ($description || $button) {
                echo '<div class="col-md-7"><div class="content-block text-white">';

                if ($description) {
                   echo '<p>' . $description . '</p>';
                }
                if ($button) {
                    $target = ($button['target']) ? 'target="blank"' : '';
                    echo '<div class="btn-wrapper">';
                    echo ' <a href="' . $button['url'] . '" class="btn btn-red" ' . $target . '>' . $button['title'] . '</a>';
                    echo '</div>';
                }
                echo '</div></div>';
            }

            echo '</div></div>';
        }
        echo '</div></div>';
        ?>

    </section>

    <?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>