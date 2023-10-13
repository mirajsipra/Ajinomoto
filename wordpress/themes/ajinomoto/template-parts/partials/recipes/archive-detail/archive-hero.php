<?php extract($args['content']); ?>
<section class="hero-recipe bg-red">

    <?php
    if ($title || $description || $button) {
        echo '<div class="container"><div class="content-block text-center text-white">';
        if ($title) {
            echo '<h2>' . $title . '</h2>';
        }
        if ($description) {
            echo '<p>' . $description . '</p>';
        }
        if ($button) {
            echo '<div class="btn-wrapper">';
            $target = ($button['target']) ? 'target="_blank"' : '';
            echo '<a href="' . $button['url'] . '" class="btn btn-secondary" ' . $target . '>' . $button['title'] . '</a>';
            echo '</div>';
        }
        echo '</div> </div>';
    }

    if ($image_left) {
        echo '<div class="hero-recipe--left-image"><div class="image-ratio image-ratio--square">';
        echo wp_get_attachment_image($image_left, 'full', false, ['class' => 'full']);
        echo '</div></div>';
    }

    if ($image_right) {
        echo '<div class="hero-recipe--right-image"><div class="image-ratio image-ratio--square">';
        echo wp_get_attachment_image($image_right, 'full', false, ['class' => 'full']);
        echo '</div></div>';
    }
    ?>

</section>