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
        $args = array(
            'post_type' => 'recipe',
            'posts_per_page' => -1,
          );
          $query = new WP_Query($args);
          $all_posts = $query->get_posts();
          shuffle($all_posts);
          $random_post = reset($all_posts);
  
          // Display the random post
          if ($random_post) {
            echo '<div class="btn-wrapper">';
            echo '<a href="' . get_permalink($random_post) . '" class="btn btn-secondary">' . $button_text . '</a>';
            echo ' </div>';
          } else {
            esc_html_e('Sorry, no random posts found.');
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